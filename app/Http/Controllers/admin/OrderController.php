<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\admin\Order;
use App\Models\admin\OrderProduct;
use App\Models\OrderProductCustomTailorDetail;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
class OrderController extends Controller
{
    public function orderList(){
        $data['title']='order Lists';
        $order_query = DB::table('orders')
            ->select('orders.*', 'order_products.product_id', 'order_products.gift_id' , 'users.name as user_name')
            ->join('order_products', 'order_products.order_id', '=', 'orders.id')
            ->join('users', 'orders.user_id', '=', 'users.id'); 
         $Order = $order_query->where('order_products.product_id','!=',"")->orderBy('orders.id', 'desc')->groupBy('orders.id')->get();
        $data['Order'] = $Order;
        return view('admin.pages.order.order_list',$data);
    }
    public function customtailoreds(){
        $data['title']='order Lists';
        $data['Order'] = OrderProductCustomTailorDetail::with(['user'])->orderBy('id','DESC')->get();
        return view('admin.pages.order.order_custom_tailored_list',$data);
    }
    public function details($order_id){
        $data['title']='order Add';
        $data['Order'] = Order::with(['user','useraddress','orderproduct','giftorder'])->where('id',$order_id)->first();
        $data['OrderProduct'] = OrderProduct::where('order_id',$order_id)->get();
 
        return view('admin.pages.order.details',$data);
    }
    public function status(){
        $data['title']='order Status';
        return view('admin.pages.order.order_status',$data);
    }
    public function update_status(){
        $data['title']='order update status';
        return view('admin.pages.order.order_update_status',$data);
    }

    public function change_status(Request $request)
    {
        $allowedStatuses = [
            'placed',
            'Order Confirmed',
            'Packed',
            'Dispatched',
            'Delivered',
            'Cancelled',
        ];

        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'status' => 'required|in:' . implode(',', $allowedStatuses),
        ]);

        $order = Order::findOrFail($request->order_id);
        $previousStatus = (string) $order->status;
        $order->status = $request->status;
        $order->save();

        if (strcasecmp(trim($previousStatus), trim((string) $request->status)) !== 0) {
            $products = OrderProduct::with(['product', 'variants.color', 'variants.size'])
                ->where('order_id', $order->id)
                ->get();
            $this->sendOrderStatusEmail($order, (string) $order->status, null, $this->productEmailRows($products), 'ORDER UPDATE');
        }

        return redirect('admin/order/list')->with('success', 'Order status updated successfully.');
    }

    private function sendOrderStatusEmail(Order $order, string $status, ?string $statusMessage = null, array $products = [], string $heading = 'ORDER UPDATE', ?string $subject = null): void
    {
        $user = User::find($order->user_id);
        $email = $user->contact_email ?? ($order->email ?? null);
        if (empty($email)) {
            return;
        }

        $name = $user->name ?? trim(($order->first_name ?? '') . ' ' . ($order->last_name ?? ''));
        if ($name === '') {
            $name = 'Customer';
        }

        $messages = [
            'placed' => 'Your order has been placed successfully.',
            'order confirmed' => 'Your order has been confirmed. We will start preparing it shortly.',
            'packed' => 'Your order has been packed and is ready to be dispatched.',
            'dispatched' => 'Your order has been dispatched and is on the way.',
            'delivered' => 'Your order has been delivered. We hope you enjoy it.',
            'cancelled' => 'Your order has been cancelled. If this was not expected, please contact us.',
            'issue reported' => 'An issue has been reported for a product in your order. Our team is looking into it.',
            'resolved' => 'The reported issue for a product in your order has been resolved.',
        ];
        if ($statusMessage === null) {
            $statusMessage = $messages[strtolower($status)] ?? ('Your order status has been updated to ' . $status . '.');
        }

        $siteUrl = rtrim((string) env('FRONTEND_URL', 'https://orat.in'), '/') . '/';
        $data = [
            'name' => $name,
            'email' => $email,
            'order_no' => $order->order_number,
            'status' => $status,
            'status_message' => $statusMessage,
            'products' => $products,
            'heading' => $heading,
            'site_url' => $siteUrl,
            'site_host' => parse_url($siteUrl, PHP_URL_HOST),
            'subject_mail' => $subject ?: ('Order ' . $order->order_number . ' is now ' . $status),
        ];

        try {
            Mail::send('emails.order_status', $data, function ($message) use ($data) {
                $message->to($data['email']);
                $message->subject($data['subject_mail']);
                $message->from(config('mail.from.address'), config('mail.from.name'));
            });
        } catch (\Throwable $e) {
            Log::error('Order status email send failed for order_id=' . $order->id . ' reason=' . $e->getMessage());
        }
    }

    private function productEmailRows($orderProducts): array
    {
        $rows = [];
        foreach ($orderProducts as $item) {
            if (empty($item->product_id) || empty($item->product)) {
                continue;
            }

            $image = '';
            if (!empty($item->product->product_thumbail)) {
                $image = media_url('uploads/' . $item->product->product_thumbail);
            }

            $rows[] = [
                'type' => 'product',
                'title' => $item->product->product_title ?? 'Product',
                'sku' => $item->product->sku ?? '',
                'color' => optional(optional($item->variants)->color)->title ?? '',
                'size' => optional(optional($item->variants)->size)->size ?? '',
                'quantity' => $item->quantity ?? 1,
                'price' => $item->amount ?? $item->saleprice ?? 0,
                'image' => $image,
                'issue' => trim((string) ($item->have_an_Issue ?? '')),
            ];
        }

        return $rows;
    }

    private function giftEmailRows($orderProducts): array
    {
        $rows = [];
        foreach ($orderProducts as $item) {
            if (empty($item->gift_id)) {
                continue;
            }

            $image = '';
            if (!empty(optional($item->gift)->file)) {
                $image = media_url('upload/gift/' . $item->gift->file);
            }

            $rows[] = [
                'type' => 'gift',
                'title' => optional($item->gift)->title ?: ($item->gift_name ?: 'Gift card'),
                'code' => optional($item->gift)->gift_card_code ?? '',
                'sender' => $item->gift_name ?? '',
                'recipient' => $item->gift_recipname ?? '',
                'recipient_email' => $item->gift_recipemail ?? '',
                'message' => $item->gift_message ?? '',
                'quantity' => $item->quantity ?? 1,
                'price' => $item->amount ?? $item->saleprice ?? 0,
                'image' => $image,
                'issue' => trim((string) ($item->have_an_Issue ?? '')),
            ];
        }

        return $rows;
    }

    public function change_product_status(Request $request)
    {
        $allowedStatuses = [
            'Placed',
            'Issue Reported',
            'Resolved',
            'Cancelled',
        ];

        $request->validate([
            'order_product_id' => 'required|exists:order_products,id',
            'order_id' => 'required|exists:orders,id',
            'status' => 'required|in:' . implode(',', $allowedStatuses),
        ]);

        $orderProduct = OrderProduct::with(['product', 'gift', 'variants.color', 'variants.size'])
            ->findOrFail($request->order_product_id);
        $previousStatus = (string) $orderProduct->status;
        $orderProduct->status = $request->status;
        $orderProduct->save();

        if (strcasecmp(trim($previousStatus), trim((string) $request->status)) !== 0) {
            $order = Order::find($request->order_id);
            if ($order) {
                $statusKey = strtolower(trim((string) $request->status));
                $isGift = !empty($orderProduct->gift_id);
                if ($isGift) {
                    $itemName = optional($orderProduct->gift)->title ?: ($orderProduct->gift_name ?: 'Gift card');
                    $headings = [
                        'placed' => 'GIFT CARD PLACED',
                        'issue reported' => 'GIFT ISSUE REPORTED',
                        'resolved' => 'GIFT ISSUE RESOLVED',
                        'cancelled' => 'GIFT CARD CANCELLED',
                        'canceled' => 'GIFT CARD CANCELLED',
                    ];
                    $heading = $headings[$statusKey] ?? 'GIFT CARD UPDATE';
                    $message = 'The status of gift card "' . $itemName . '" has been updated to ' . $request->status . '.';
                    $rows = $this->giftEmailRows([$orderProduct]);
                } else {
                    $itemName = optional($orderProduct->product)->product_title ?? 'your product';
                    $headings = [
                        'placed' => 'PRODUCT PLACED',
                        'issue reported' => 'ISSUE REPORTED',
                        'resolved' => 'ISSUE RESOLVED',
                        'cancelled' => 'PRODUCT CANCELLED',
                        'canceled' => 'PRODUCT CANCELLED',
                    ];
                    $heading = $headings[$statusKey] ?? 'PRODUCT STATUS UPDATE';
                    $message = 'The status of "' . $itemName . '" in your order has been updated to ' . $request->status . '.';
                    $rows = $this->productEmailRows([$orderProduct]);
                }
                $subject = $itemName . ' is now ' . $request->status;
                $this->sendOrderStatusEmail(
                    $order,
                    (string) $request->status,
                    $message,
                    $rows,
                    $heading,
                    $subject
                );
            }
        }

        $redirectTo = $request->input('redirect_to');
        if (!empty($redirectTo) && str_starts_with($redirectTo, url('/admin/'))) {
            return redirect($redirectTo)->with('success', 'Status updated successfully.');
        }

        return redirect('admin/order/details/' . $request->order_id)
            ->with('success', 'Product status updated successfully.');
    }

    public function user_order_list($cus_id){
        $data['title']='order update status';
        $data['Order'] = Order::with(['user'])->where('user_id',$cus_id)->orderBy('id','DESC')->get();
        return view('admin.pages.order.user_order_list',$data);
    }

    public function order_product_customer_details(Request $request){
        $data['custom_tailor'] = OrderProductCustomTailorDetail::where('id',$request->cus_tailor_id)->first();
        return view('admin.pages.order.order_product_custom_tailor_details',$data);
    }

}
