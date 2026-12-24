@extends('admin.layouts.main')

@section('content')
@php
    // Indian digit grouping: ₹1,86,950
    $inr = function ($v) {
        $n = (string) round(abs((float) $v));
        $last3 = substr($n, -3);
        $rest = substr($n, 0, -3);
        $grouped = $rest === '' ? $last3 : preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest) . ',' . $last3;
        return ((float) $v < 0 ? '-' : '') . '₹' . $grouped;
    };
    $cur = $current;
    $prev = $previous;
    $chg = function ($key) use ($cur, $prev) {
        if (!$prev) return null;
        return \App\Services\DashboardStats::change((float) data_get($cur, $key), (float) data_get($prev, $key));
    };
    $badge = function ($pct) {
        if ($pct === null) return '';
        $cls = $pct > 0 ? 'text-success' : ($pct < 0 ? 'text-danger' : 'text-muted');
        $arrow = $pct > 0 ? 'bx-up-arrow-alt' : ($pct < 0 ? 'bx-down-arrow-alt' : 'bx-minus');
        return '<small class="' . $cls . ' fw-semibold"><i class="bx ' . $arrow . '"></i>' . abs($pct) . '%</small>';
    };
    $ranges = ['today' => 'Today', 'yesterday' => 'Yesterday', 'last7' => 'Last 7 days', 'month' => 'This month', 'last30' => 'Last 30 days', 'year' => 'This year', 'all' => 'All time'];
    $st = $cur['status'];
    $pay = $cur['payments'];
    $statusColor = ['success' => 'success', 'in_process' => 'warning', 'cancelled' => 'danger'];
    $statusLabel = ['success' => 'Successful', 'in_process' => 'In process', 'cancelled' => 'Cancelled'];
@endphp
<div class="container-xxl flex-grow-1 container-p-y">

    {{-- Period --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="mb-0">Dashboard</h4>
            <small class="text-muted">{{ $label }}@if ($prev) · compared with the previous {{ strtolower($label) === 'today' ? 'day' : 'period of the same length' }}@endif · India time</small>
        </div>
        <form method="GET" action="{{ url('admin/dashboard') }}" class="d-flex flex-wrap gap-2 align-items-center" data-no-library>
            <div class="btn-group btn-group-sm flex-wrap" role="group" aria-label="Period">
                @foreach ($ranges as $key => $text)
                    <a href="{{ url('admin/dashboard') . '?range=' . $key }}" class="btn {{ $range === $key ? 'btn-primary' : 'btn-outline-primary' }}">{{ $text }}</a>
                @endforeach
            </div>
            <input type="hidden" name="range" value="custom">
            <input type="date" name="from" value="{{ $from }}" class="form-control form-control-sm" style="width:auto" aria-label="From">
            <input type="date" name="to" value="{{ $to }}" class="form-control form-control-sm" style="width:auto" aria-label="To">
            <button class="btn btn-sm {{ $range === 'custom' ? 'btn-primary' : 'btn-outline-primary' }}">Apply</button>
        </form>
    </div>

    {{-- 1. Sales today / this month / this year (always, whatever period is selected) --}}
    <div class="row g-3 mb-3">
        @foreach (['today' => 'Sales today', 'month' => 'Sales this month', 'year' => 'Sales this year'] as $k => $title)
            <div class="col-md-4">
                <div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-primary p-2"><i class="bx bx-rupee fs-3"></i></span>
                    <div>
                        <small class="text-muted d-block">{{ $title }}</small>
                        <h4 class="mb-0">{{ $inr($totals[$k]['sales']) }}</h4>
                        <small class="text-muted">{{ $totals[$k]['orders'] }} order(s)</small>
                    </div>
                </div></div>
            </div>
        @endforeach
    </div>

    {{-- Selected period: key figures --}}
    <div class="row g-3 mb-3">
        @foreach ([
            ['Net sales', $inr($cur['net_sales']), $chg('net_sales'), 'bx-line-chart', 'success', 'After discount, incl. tax; cancelled orders excluded'],
            ['Orders', number_format($cur['orders']), $chg('orders'), 'bx-cart', 'primary', $cur['orders_all'] . ' placed incl. ' . $st['cancelled']['count'] . ' cancelled'],
            ['Average order value', $inr($cur['aov']), $chg('aov'), 'bx-receipt', 'info', 'Net sales ÷ orders'],
            ['Items sold', number_format($cur['items_sold']), $chg('items_sold'), 'bx-package', 'warning', 'Pieces in non-cancelled orders'],
            ['Discounts given', $inr($cur['discount']), $chg('discount'), 'bx-purchase-tag', 'danger', 'Coupons / cart discounts'],
            ['Tax collected', $inr($cur['tax']), $chg('tax'), 'bx-file', 'secondary', 'Tax on non-cancelled orders'],
            ['Customers who bought', number_format($cur['buyers']), $chg('buyers'), 'bx-user-check', 'primary', $cur['new_buyers'] . ' first-time · ' . $cur['returning_buyers'] . ' returning'],
            ['New customer accounts', number_format($cur['new_customers']), $chg('new_customers'), 'bx-user-plus', 'success', 'Sign-ups incl. guest checkouts'],
        ] as [$title, $value, $pct, $icon, $color, $hint])
            <div class="col-6 col-lg-3">
                <div class="card h-100"><div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="avatar-initial rounded bg-label-{{ $color }} p-2"><i class="bx {{ $icon }} fs-4"></i></span>
                        {!! $badge($pct) !!}
                    </div>
                    <small class="text-muted d-block">{{ $title }}</small>
                    <h4 class="mb-1">{{ $value }}</h4>
                    <small class="text-muted">{{ $hint }}</small>
                </div></div>
            </div>
        @endforeach
    </div>

    {{-- Sales trend --}}
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Sales trend <small class="text-muted">({{ $trend['monthly'] ? 'per month' : 'per day' }})</small></h5>
            <small class="text-muted">Net sales and number of orders</small>
        </div>
        <div class="card-body"><div id="salesTrendChart" style="min-height:300px"></div></div>
    </div>

    <div class="row g-3 mb-3">
        {{-- 2. Orders: successful / in process / cancelled --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0">Orders by status</h5></div>
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-sm-5"><div id="orderStatusChart"></div></div>
                        <div class="col-sm-7">
                            @foreach (['success', 'in_process', 'cancelled'] as $g)
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <div>
                                        <span class="badge bg-label-{{ $statusColor[$g] }}">{{ $statusLabel[$g] }}</span>
                                        <div class="small text-muted mt-1">
                                            {{ ['success' => 'Delivered', 'in_process' => 'Placed, confirmed, dispatched…', 'cancelled' => 'Cancelled / returned / refunded'][$g] }}
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <div class="fw-semibold">{{ $st[$g]['count'] }} order(s) {!! $badge($chg("status.$g.count")) !!}</div>
                                        <small class="text-muted">{{ $inr($st[$g]['amount']) }}</small>
                                    </div>
                                </div>
                            @endforeach
                            <div class="small text-muted mt-2">Right now {{ $totals['in_process_now'] }} order(s) are waiting to be completed.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Payments: paid / failed / abandoned --}}
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Payments</h5>
                    @if ($pay['success_rate'] !== null)
                        <span class="badge bg-label-primary">Success rate {{ $pay['success_rate'] }}%</span>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        @foreach ([['paid', 'Paid', 'success', 'Order placed'], ['failed', 'Failed', 'danger', 'Declined / not verified'], ['abandoned', 'Abandoned', 'secondary', 'Payment window closed'], ['pending', 'Not finished', 'warning', 'Opened, no result yet']] as [$k, $t, $c, $h])
                            <div class="col-6">
                                <div class="border rounded p-2 h-100">
                                    <span class="badge bg-label-{{ $c }}">{{ $t }}</span>
                                    <div class="fs-5 fw-semibold mt-1">{{ $pay[$k]['count'] }}</div>
                                    <small class="text-muted">{{ $inr($pay[$k]['amount']) }} · {{ $h }}</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="small text-muted mt-2">
                        @if ($totals['payments_tracked_since'])
                            Payment attempts are recorded since {{ \Carbon\Carbon::parse($totals['payments_tracked_since'])->setTimezone('Asia/Kolkata')->format('d M Y') }}.
                        @else
                            Payment attempts are recorded from now on (this tracking is new), so these start at 0.
                        @endif
                        Failed payments never create an order, so they only appear here.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        {{-- Store totals --}}
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0">Store</h5></div>
                <div class="card-body">
                    @foreach ([
                        ['Products live', number_format($totals['products_published']), 'of ' . number_format($totals['products_all']) . ' in total', url('admin/product/list')],
                        ['Customers', number_format($totals['customers']), '+ ' . $totals['guests'] . ' guest checkout(s)', url('admin/customer')],
                        ['Open carts', number_format($totals['open_carts']), $inr($totals['open_carts_value']) . ' waiting in carts', null],
                        ['Gift card sales', $inr($cur['gift_sales']), $cur['gift_orders'] . ' order(s) in this period', null],
                        ['Guest orders', number_format($cur['guest_orders']), $cur['registered_orders'] . ' by registered customers', null],
                    ] as [$t, $v, $h, $link])
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div><div class="fw-semibold">{{ $t }}</div><small class="text-muted">{{ $h }}</small></div>
                            @if ($link)<a href="{{ $link }}" class="fs-5 fw-semibold">{{ $v }}</a>@else<span class="fs-5 fw-semibold">{{ $v }}</span>@endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Top products --}}
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-header"><h5 class="mb-0">Top products <small class="text-muted">({{ $label }})</small></h5></div>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead><tr><th>Product</th><th class="text-end">Pieces</th><th class="text-end">Revenue</th></tr></thead>
                        <tbody>
                            @forelse ($topProducts as $p)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if ($p->thumb)<img src="{{ media_url('uploads/' . $p->thumb) }}" alt="" width="36" height="36" style="object-fit:cover;border-radius:4px" loading="lazy">@endif
                                            <div><div class="fw-semibold">{{ $p->title ?? 'Product #' . $p->product_id }}</div><small class="text-muted">{{ $p->sku }}</small></div>
                                        </div>
                                    </td>
                                    <td class="text-end">{{ (int) $p->qty }}</td>
                                    <td class="text-end">{{ $inr($p->revenue) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-muted text-center py-4">No sales in this period.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent orders --}}
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Recent orders</h5>
            <a href="{{ url('admin/order/list') }}" class="btn btn-sm btn-outline-primary">All orders</a>
        </div>
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead><tr><th>Order</th><th>Customer</th><th>Date</th><th>Status</th><th class="text-end">Total</th></tr></thead>
                <tbody>
                    @foreach ($recentOrders as $o)
                        <tr>
                            <td><a href="{{ url('admin/order/details/' . $o->id) }}">{{ $o->order_number ?: '#' . $o->id }}</a></td>
                            <td>{{ $o->customer ?: '—' }}@if ($o->is_guest) <span class="badge bg-label-secondary">Guest</span>@endif</td>
                            <td>{{ \Carbon\Carbon::parse($o->created_at)->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') }}</td>
                            <td><span class="badge bg-label-{{ $statusColor[$o->grp] }}">{{ ucfirst($o->status ?: 'Placed') }}</span></td>
                            <td class="text-end">{{ $inr($o->total_amount) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <p class="small text-muted">
        <strong>How these are calculated:</strong> Net sales = order totals after discount, incl. tax, of orders that are not cancelled.
        Successful = Delivered; Cancelled = Cancelled / Returned / Refunded; everything else (Placed, Order Confirmed, Dispatched…) is In process.
        Customers who bought = distinct customers with an order in the period; returning = they had ordered before it.
        Percentages compare with the previous period of the same length. All dates are India time.
    </p>
</div>
@endsection

@section('js')
<script>
    (function () {
        if (typeof ApexCharts === 'undefined') return;
        var trend = @json($trend);
        new ApexCharts(document.querySelector('#salesTrendChart'), {
            chart: { height: 300, type: 'line', toolbar: { show: false } },
            series: [
                { name: 'Net sales (₹)', type: 'area', data: trend.sales },
                { name: 'Orders', type: 'column', data: trend.orders }
            ],
            stroke: { width: [3, 0], curve: 'smooth' },
            fill: { opacity: [0.25, 0.85] },
            colors: ['#696cff', '#03c3ec'],
            labels: trend.labels,
            dataLabels: { enabled: false },
            yaxis: [
                { title: { text: 'Net sales (₹)' }, labels: { formatter: function (v) { return '₹' + Math.round(v).toLocaleString('en-IN'); } } },
                { opposite: true, title: { text: 'Orders' }, labels: { formatter: function (v) { return Math.round(v); } }, min: 0, forceNiceScale: true }
            ],
            xaxis: { tickAmount: Math.min(trend.labels.length, 12) },
            legend: { position: 'top' },
            noData: { text: 'No sales in this period' }
        }).render();

        var st = @json($current['status']);
        new ApexCharts(document.querySelector('#orderStatusChart'), {
            chart: { type: 'donut', height: 200 },
            series: [st.success.count, st.in_process.count, st.cancelled.count],
            labels: ['Successful', 'In process', 'Cancelled'],
            colors: ['#71dd37', '#ffab00', '#ff3e1d'],
            legend: { show: false },
            dataLabels: { enabled: false },
            plotOptions: { pie: { donut: { size: '70%', labels: { show: true, total: { show: true, label: 'Orders' } } } } }
        }).render();
    })();
</script>
@endsection
