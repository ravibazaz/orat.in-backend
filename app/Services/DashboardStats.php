<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Admin dashboard figures. Periods are India time (the database stores UTC).
 *
 * Definitions (also shown on the dashboard):
 *  - Order status groups: Successful = Delivered; Cancelled = Cancelled / Returned / Refunded / Failed;
 *    In process = every other status (Placed, Order Confirmed, Dispatched, …).
 *  - Net sales = order totals (after discount, incl. tax) of all orders that are not cancelled.
 *  - Payments come from payment_attempts (recorded from the day this was deployed).
 */
class DashboardStats
{
    public const TZ = 'Asia/Kolkata';
    public const CANCELLED = ['cancelled', 'canceled', 'returned', 'refunded', 'failed'];
    public const SUCCESS = ['delivered'];
    private const CUSTOMER_TYPES = ['customer', 'guest'];

    /** [startUtc, endUtc, startLocal, endLocal, label] for a named range or a custom from/to (Y-m-d, inclusive). */
    public static function period(string $range = 'month', ?string $from = null, ?string $to = null): array
    {
        $now = Carbon::now(self::TZ);
        [$start, $end, $label] = match ($range) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->addDay()->startOfDay(), 'Today'],
            'yesterday' => [$now->copy()->subDay()->startOfDay(), $now->copy()->startOfDay(), 'Yesterday'],
            'last7' => [$now->copy()->subDays(6)->startOfDay(), $now->copy()->addDay()->startOfDay(), 'Last 7 days'],
            'last30' => [$now->copy()->subDays(29)->startOfDay(), $now->copy()->addDay()->startOfDay(), 'Last 30 days'],
            'year' => [$now->copy()->startOfYear(), $now->copy()->addDay()->startOfDay(), 'This year'],
            'all' => [Carbon::create(2000, 1, 1, 0, 0, 0, self::TZ), $now->copy()->addDay()->startOfDay(), 'All time'],
            'custom' => self::custom($from, $to, $now),
            default => [$now->copy()->startOfMonth(), $now->copy()->addDay()->startOfDay(), 'This month'],
        };
        return [$start->copy()->utc(), $end->copy()->utc(), $start, $end, $label];
    }

    private static function custom(?string $from, ?string $to, Carbon $now): array
    {
        try {
            $s = Carbon::parse($from ?: $now->toDateString(), self::TZ)->startOfDay();
            $e = Carbon::parse($to ?: $from ?: $now->toDateString(), self::TZ)->addDay()->startOfDay();
        } catch (\Throwable $ex) {
            return [$now->copy()->startOfMonth(), $now->copy()->addDay()->startOfDay(), 'This month'];
        }
        if ($e <= $s) [$s, $e] = [$e->copy()->subDay(), $s->copy()->addDay()];
        return [$s, $e, $s->format('d M Y') . ' – ' . $e->copy()->subDay()->format('d M Y')];
    }

    private static function statusGroupSql(string $col = 'o.status'): string
    {
        $q = fn ($list) => "'" . implode("','", $list) . "'";
        return "CASE WHEN LOWER(TRIM($col)) IN (" . $q(self::CANCELLED) . ") THEN 'cancelled'"
            . " WHEN LOWER(TRIM($col)) IN (" . $q(self::SUCCESS) . ") THEN 'success' ELSE 'in_process' END";
    }

    private static function notCancelled($query, string $col = 'o.status')
    {
        return $query->where(function ($w) use ($col) {
            $w->whereNull($col)->orWhereRaw("LOWER(TRIM($col)) NOT IN ('" . implode("','", self::CANCELLED) . "')");
        });
    }

    /** All figures for one period. */
    public function summary(Carbon $start, Carbon $end): array
    {
        $orders = DB::table('orders as o')->whereBetween('o.created_at', [$start, $end->copy()->subSecond()]);

        $byStatus = (clone $orders)
            ->selectRaw(self::statusGroupSql() . ' AS grp, COUNT(*) AS n, COALESCE(SUM(o.total_amount),0) AS amount')
            ->groupBy('grp')->get()->keyBy('grp');
        $group = fn ($g) => ['count' => (int) ($byStatus[$g]->n ?? 0), 'amount' => (float) ($byStatus[$g]->amount ?? 0)];

        $valid = self::notCancelled(clone $orders);
        $money = (clone $valid)->selectRaw('COUNT(*) n, COALESCE(SUM(o.total_amount),0) net, COALESCE(SUM(o.subtotal),0) gross,
            COALESCE(SUM(o.discount),0) discount, COALESCE(SUM(o.tax_amount),0) tax, COUNT(DISTINCT o.user_id) buyers')->first();

        $lines = DB::table('order_products as op')->join('orders as o', 'o.id', '=', 'op.order_id')
            ->whereBetween('o.created_at', [$start, $end->copy()->subSecond()]);
        self::notCancelled($lines);
        $items = (clone $lines)->selectRaw('COALESCE(SUM(op.quantity),0) qty,
            COALESCE(SUM(CASE WHEN op.gift_id IS NOT NULL THEN op.amount END),0) gift_sales,
            COUNT(DISTINCT CASE WHEN op.gift_id IS NOT NULL THEN o.id END) gift_orders')->first();

        $buyerIds = (clone $valid)->distinct()->pluck('o.user_id')->filter()->all();
        $returning = $buyerIds ? DB::table('orders')->whereIn('user_id', $buyerIds)->where('created_at', '<', $start)
            ->distinct()->count('user_id') : 0;
        $guestOrders = (clone $valid)->join('users as u', 'u.id', '=', 'o.user_id')->where('u.is_guest', 1)->count();

        $payments = DB::table('payment_attempts')->whereBetween('created_at', [$start, $end->copy()->subSecond()])
            ->selectRaw('status, COUNT(*) n, COALESCE(SUM(amount),0) amount')->groupBy('status')->get()->keyBy('status');
        $pay = fn ($s) => ['count' => (int) ($payments[$s]->n ?? 0), 'amount' => (float) ($payments[$s]->amount ?? 0)];
        $finished = $pay('paid')['count'] + $pay('failed')['count'] + $pay('abandoned')['count'];

        $validCount = (int) $money->n;
        return [
            'net_sales' => (float) $money->net,
            'gross_sales' => (float) $money->gross,
            'discount' => (float) $money->discount,
            'tax' => (float) $money->tax,
            'orders' => $validCount,
            'orders_all' => array_sum(array_map(fn ($g) => $g['count'], [$group('success'), $group('in_process'), $group('cancelled')])),
            'aov' => $validCount ? round($money->net / $validCount, 2) : 0,
            'items_sold' => (int) $items->qty,
            'gift_sales' => (float) $items->gift_sales,
            'gift_orders' => (int) $items->gift_orders,
            'status' => ['success' => $group('success'), 'in_process' => $group('in_process'), 'cancelled' => $group('cancelled')],
            'buyers' => (int) $money->buyers,
            'returning_buyers' => $returning,
            'new_buyers' => max(0, (int) $money->buyers - $returning),
            'guest_orders' => $guestOrders,
            'registered_orders' => max(0, $validCount - $guestOrders),
            'new_customers' => DB::table('users')->whereIn('user_type', self::CUSTOMER_TYPES)->whereNull('deleted_at')
                ->whereBetween('created_at', [$start, $end->copy()->subSecond()])->count(),
            'payments' => [
                'paid' => $pay('paid'), 'failed' => $pay('failed'), 'abandoned' => $pay('abandoned'), 'pending' => $pay('created'),
                'success_rate' => $finished ? round($pay('paid')['count'] * 100 / $finished, 1) : null,
            ],
        ];
    }

    /** Percent change vs the previous period of the same length (null when there is nothing to compare). */
    public static function change(float $now, float $before): ?float
    {
        if ($before == 0) return $now == 0 ? 0.0 : null;
        return round(($now - $before) * 100 / $before, 1);
    }

    /** Net sales + orders per day (ranges up to ~3 months) or per month, India time, gaps filled with 0. */
    public function trend(Carbon $startLocal, Carbon $endLocal): array
    {
        $monthly = $startLocal->diffInDays($endLocal) > 92;
        $fmt = $monthly ? '%Y-%m' : '%Y-%m-%d';
        $rows = self::notCancelled(DB::table('orders as o'))
            ->whereBetween('o.created_at', [$startLocal->copy()->utc(), $endLocal->copy()->utc()->subSecond()])
            ->selectRaw("DATE_FORMAT(CONVERT_TZ(o.created_at, '+00:00', '+05:30'), '$fmt') AS k, COALESCE(SUM(o.total_amount),0) sales, COUNT(*) orders")
            ->groupBy('k')->get()->keyBy('k');

        $labels = $sales = $orders = [];
        $cursor = $monthly ? $startLocal->copy()->startOfMonth() : $startLocal->copy();
        while ($cursor < $endLocal && count($labels) < 400) {
            $k = $cursor->format($monthly ? 'Y-m' : 'Y-m-d');
            $labels[] = $cursor->format($monthly ? 'M Y' : 'd M');
            $sales[] = round((float) ($rows[$k]->sales ?? 0), 2);
            $orders[] = (int) ($rows[$k]->orders ?? 0);
            $monthly ? $cursor->addMonth() : $cursor->addDay();
        }
        return ['labels' => $labels, 'sales' => $sales, 'orders' => $orders, 'monthly' => $monthly];
    }

    public function topProducts(Carbon $start, Carbon $end, int $limit = 5): array
    {
        $q = DB::table('order_products as op')->join('orders as o', 'o.id', '=', 'op.order_id')
            ->leftJoin('products as p', 'p.id', '=', 'op.product_id')
            ->whereNotNull('op.product_id')
            ->whereBetween('o.created_at', [$start, $end->copy()->subSecond()]);
        return self::notCancelled($q)
            ->selectRaw('op.product_id, MAX(p.product_title) title, MAX(p.sku) sku, MAX(p.product_thumbail) thumb,
                SUM(op.quantity) qty, COALESCE(SUM(op.amount),0) revenue')
            ->groupBy('op.product_id')->orderByDesc('revenue')->limit($limit)->get()->all();
    }

    public function recentOrders(int $limit = 8): array
    {
        return DB::table('orders as o')->leftJoin('users as u', 'u.id', '=', 'o.user_id')
            ->selectRaw('o.id, o.order_number, o.total_amount, o.status, o.created_at, ' . self::statusGroupSql() . " AS grp,
                COALESCE(NULLIF(TRIM(CONCAT(COALESCE(o.first_name,''),' ',COALESCE(o.last_name,''))),''), u.name) AS customer, u.is_guest")
            ->orderByDesc('o.id')->limit($limit)->get()->all();
    }

    /** Store-wide numbers (not tied to the selected period). */
    public function totals(): array
    {
        $now = Carbon::now(self::TZ);
        $tile = function (Carbon $s) use ($now) {
            $q = self::notCancelled(DB::table('orders as o'))->whereBetween('o.created_at', [$s->copy()->utc(), $now->copy()->utc()]);
            $r = $q->selectRaw('COALESCE(SUM(o.total_amount),0) sales, COUNT(*) orders')->first();
            return ['sales' => (float) $r->sales, 'orders' => (int) $r->orders];
        };
        $openCarts = DB::table('carts as c')->whereExists(fn ($e) => $e->select(DB::raw(1))->from('cart_products as cp')->whereColumn('cp.cart_id', 'c.id'));
        return [
            'today' => $tile($now->copy()->startOfDay()),
            'month' => $tile($now->copy()->startOfMonth()),
            'year' => $tile($now->copy()->startOfYear()),
            'products_published' => DB::table('products')->where('prod_status', 'Published')->count(),
            'products_all' => DB::table('products')->count(),
            'customers' => DB::table('users')->where('user_type', 'customer')->whereNull('deleted_at')->count(),
            'guests' => DB::table('users')->where('user_type', 'guest')->whereNull('deleted_at')->count(),
            'open_carts' => (clone $openCarts)->count(),
            'open_carts_value' => (float) (clone $openCarts)->sum('c.total_amount'),
            'in_process_now' => DB::table('orders as o')->whereRaw(self::statusGroupSql() . " = 'in_process'")->count(),
            'payments_tracked_since' => DB::table('payment_attempts')->min('created_at'),
        ];
    }
}
