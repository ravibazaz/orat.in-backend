<?php

namespace App\Http\Controllers\web_api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Laravel\Passport\HasApiTokens;
use App\Models\User;
use Validator;
use Hash;
use Illuminate\Http\JsonResponse;
use App\Models\admin\Order;
use App\Models\admin\OrderProduct;
use App\Models\admin\UserAddress;
use App\Models\admin\Wishlist;
use App\Models\ProductVariant;
use App\Models\Product;
use App\Models\admin\Cart;
use App\Models\admin\CartProduct;
use App\Models\admin\ProductSize;
use App\Models\admin\ProductPriceSlab;
use App\Models\admin\Coupon;
use App\Models\admin\TaxSetting;
use App\Models\admin\Newsletter;
use Mail;
use App\Mail\sendingEmail;
use App\Models\admin\GiftCard;
use App\Models\admin\GiftOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Http\Controllers\web_api\ProductApiController;

class UserController extends Controller
{
    private function resolveFrontendUrl(Request $request): string
    {
        $candidates = [
            $request->input('site_url'),
            $request->input('frontend_url'),
            $request->header('Origin'),
            $request->headers->get('Referer'),
            env('FRONTEND_URL'),
            'https://orat.in',
        ];

        foreach ($candidates as $url) {
            if (empty($url) || !is_string($url)) {
                continue;
            }

            $parsed = parse_url(trim($url));
            if (empty($parsed['scheme']) || empty($parsed['host'])) {
                continue;
            }

            $scheme = strtolower($parsed['scheme']);
            if (!in_array($scheme, ['http', 'https'], true)) {
                continue;
            }

            $base = $scheme . '://' . $parsed['host'];
            if (!empty($parsed['port'])) {
                $base .= ':' . $parsed['port'];
            }

            return rtrim($base, '/') . '/';
        }

        return 'https://orat.in/';
    }

    private function computeDiscountPayload($product = null, $variant = null, $basePrice = null)
    {
        $price = $basePrice;
        if ($price === null) {
            if ($variant && isset($variant->product_varient_price)) {
                $price = $variant->product_varient_price;
            } elseif ($product && isset($product->price)) {
                $price = $product->price;
            } else {
                $price = 0;
            }
        }

        $discountType = null;
        $discountValue = 0;

        if ($variant && !empty($variant->discount_type)) {
            $discountType = $variant->discount_type;
        } elseif ($product && !empty($product->discount_type)) {
            $discountType = $product->discount_type;
        }

        if ($variant && isset($variant->discount_amount)) {
            $discountValue = $variant->discount_amount;
        } elseif ($product && isset($product->discount)) {
            $discountValue = $product->discount;
        }

        $discountValue = is_numeric($discountValue) ? (float) $discountValue : 0;

        $discountPrice = 0;
        $saleprice = $price;

        if ($discountType === 'percentage' && $discountValue > 0) {
            $discountPrice = ($price * $discountValue) / 100;
            $saleprice = $price - $discountPrice;
        } elseif ($discountType === 'flat' && $discountValue > 0) {
            $discountPrice = $discountValue;
            $saleprice = $price - $discountPrice;
        }

        if ($saleprice < 0) {
            $saleprice = 0;
        }

        return [
            'discount_type' => $discountType,
            'discount_amount' => $discountValue,
            'discount_price' => round($discountPrice, 2),
            'saleprice' => round($saleprice, 0),
        ];
    }



    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|max:75|unique:users|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            'password' => 'required',
            'c_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            $json_resp['status'] = false;
            $json_resp['message'] = $validator->errors()->all();
            return response()->json($json_resp);
        }

        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $input['user_type'] = 'customer';
        $user = User::create($input);
        $success['token'] =  $user->createToken('MyApp')->accessToken;
        $success['name'] =  $user->name;

        $siteUrl = $this->resolveFrontendUrl($request);
        $data = array(
            'name' => $user->name,
            'email' => $user->email,
            'welcome_code' => env('WELCOME_COUPON_CODE', 'WELCOME10'),
            'welcome_discount' => env('WELCOME_DISCOUNT_TEXT', '10%'),
            'customer_email' => $user->email,
            'for_admin' => false,
            'site_url' => $siteUrl,
            'site_host' => parse_url($siteUrl, PHP_URL_HOST),
            'subject_mail' => 'Welcome, ' . $user->name . ' !'
        );
        try {
            Mail::send('emails.registration', $data, function ($message) use ($data) {
                $message->to($data['email']);
                $message->subject($data['subject_mail']);
                $message->from(config('mail.from.address'), config('mail.from.name'));
            });
        } catch (\Throwable $e) {
            \Log::error('Registration email send failed for email=' . $user->email . ' reason=' . $e->getMessage());
        }

        // admin → Settings → Notification (falls back to ADMIN_EMAIL in .env)
        $adminEmails = \App\Models\AppSetting::adminNotificationEmails();
        if (!empty($adminEmails)) {
            $adminData = $data;
            $adminData['email'] = $adminEmails[0];
            $adminData['admin_recipients'] = $adminEmails;
            $adminData['for_admin'] = true;
            $adminData['subject_mail'] = 'New User Registered - ' . $user->name;
            try {
                Mail::send('emails.registration', $adminData, function ($message) use ($adminData) {
                    $message->to($adminData['admin_recipients']);
                    $message->subject($adminData['subject_mail']);
                    $message->from(config('mail.from.address'), config('mail.from.name'));
                });
            } catch (\Throwable $e) {
                \Log::error('Admin registration email send failed for email=' . $user->email . ' reason=' . $e->getMessage());
            }
        }

        $json_resp['status'] = true;
        $json_resp['data'] = $user;
        $json_resp['message'] = 'User register successfully.';
        return response()->json($json_resp);
    }

    public function login(Request $request)
    {
        if ($request->has('logintype')) {
            if ($request->logintype == 'google') {
                // Never trust the email sent by the browser: ask Google who the access token belongs to.
                $google = $this->verifyGoogleAccessToken((string) data_get($request->userDetailsg, 'access_token'));
                if (!$google) {
                    return response()->json(['success' => false, 'message' => 'Google sign-in could not be verified. Please try again.'], 401);
                }

                $ussr = User::where('email', $google['email'])->where('user_type', 'customer')->first();
                if (!$ussr) {
                    if (User::where('email', $google['email'])->exists()) {
                        return response()->json(['success' => false, 'message' => 'This email cannot be used for Google sign-in.'], 403);
                    }
                    $ussr = new User;
                    $ussr->email = $google['email'];
                    $ussr->name = $google['name'] ?: (string) data_get($request->userDetailsg, 'name', '');
                    $ussr->user_type = 'customer';
                    $ussr->status = 1;
                }
                $ussr->googleId = $google['sub'];
                $ussr->save();

                return response()->json([
                    'success' => true,
                    'data' => [
                        'token' => $ussr->createToken('appToken')->accessToken,
                        'user' => $ussr,
                    ],
                    'message' => 'User login successfully.'
                ]);
            }
            // Facebook login is not offered on the site and cannot be verified without the app secret.
            return response()->json(['success' => false, 'message' => 'This sign-in method is not available.'], 400);
        } else {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);


            if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                $user = Auth::user();
                // $tokenResult = $user->createToken('MyApp');
                $token = $user->createToken('appToken')->accessToken; // Use plainTextToken instead of accessToken
                // $token = $tokenResult->plainTextToken; // Use plainTextToken instead of accessToken

                return response()->json([
                    'success' => true,
                    'data' => [
                        'token' => $token,
                        'user' => $user,
                    ],
                    'message' => 'User login successfully.'
                ]);
            } else {
                return response()->json(['error' => 'Wrong Email or password'], 401);
            }
        }
    }


    /**
     * Validate a Google OAuth access token with Google and return its verified
     * identity, or null. The token must be issued for our client ID and the
     * email must be verified by Google.
     */
    private function verifyGoogleAccessToken(string $accessToken): ?array
    {
        $clientId = (string) config('services.google.client_id');
        if ($accessToken === '' || $clientId === '') {
            return null;
        }

        try {
            $info = Http::timeout(10)->get('https://oauth2.googleapis.com/tokeninfo', ['access_token' => $accessToken]);
            if (!$info->successful()) {
                return null;
            }
            $t = $info->json();
            $audience = $t['aud'] ?? ($t['azp'] ?? null);
            $verified = filter_var($t['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);
            if ($audience !== $clientId || !$verified || empty($t['email']) || empty($t['sub'])) {
                return null;
            }

            $profile = Http::timeout(10)->withToken($accessToken)->get('https://www.googleapis.com/oauth2/v3/userinfo');
            $name = $profile->successful() && ($profile->json('sub') === $t['sub']) ? (string) $profile->json('name', '') : '';

            return ['email' => strtolower($t['email']), 'sub' => (string) $t['sub'], 'name' => $name];
        } catch (\Throwable $e) {
            \Log::warning('Google token verification failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Checkout as guest: no account or password needed.
     * Every call creates a separate guest identity (user_type "guest", placeholder login email,
     * the typed email kept in guest_email for order emails) and returns a token for it, so the
     * normal address -> payment -> place_order flow works unchanged. A guest never gets access
     * to an existing account or to another guest's orders, whatever email is typed.
     */
    public function guest_checkout(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'required|digits:10',
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->all()], 422);
        }

        $guest = new User;
        $guest->name = trim($request->name);
        $guest->email = 'guest-' . Str::uuid() . '@guest.invalid';
        $guest->guest_email = strtolower(trim($request->email));
        $guest->phone_no = $request->phone;
        $guest->user_type = 'guest';
        $guest->is_guest = true;
        $guest->status = 1;
        $guest->save();

        $user = $guest->toArray();
        $user['email'] = $guest->guest_email; // show the real email in the shop (e.g. Razorpay prefill)

        return response()->json([
            'success' => true,
            'data' => [
                'token' => $guest->createToken('guestCheckout')->accessToken,
                'user' => $user,
            ],
            'message' => 'Continuing as guest.',
        ]);
    }

    public function data(Request $request)
    {
        return response()->json(Auth::user(), 200);
    }

    public function logout(Request $request)
    {
        if (!$request->user()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->user()->token()->revoke();
        return response()->json(['message' => 'Successfully logged out']);
    }
    public function profile_update(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|max:75|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            'phone' => 'required|min:10|max:10',
        ]);

        if ($validator->fails()) {
            $json_resp['status'] = false;
            $json_resp['message'] = $validator->errors()->all();
            return response()->json($json_resp);
        }

        $input = $request->all();
        $user = User::findOrFail($request->user_id);
        if ($input['email'] != $user->email) {
            $userEmailCheck = User::where('email', '!=', $user->email)->where('email', $request->email)->where('user_type', 'customer')->first();
            if ($userEmailCheck && $userEmailCheck->email) {
                $json_resp['status'] = false;
                $json_resp['data'] = $user;
                $json_resp['message'] = 'User already exist with same email.';
                return response()->json($json_resp);
            } else {
                $user->email = $input['email'];
            }
        }
        $user->name = $input['name'];
        $user->phone_no = $input['phone'];
        $user->save();

        $data = array(
            'user' => $user,
        );
        $json_resp['status'] = true;
        $json_resp['data'] = $data;
        $json_resp['message'] = 'User updated successfully.';
        return response()->json($json_resp);
    }
    public function forgotpassword(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:75|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
        ]);

        if ($validator->fails()) {
            $json_resp['status'] = false;
            $json_resp['message'] = $validator->errors()->all();
            return response()->json($json_resp);
        }

        $input = $request->all();
        $user = User::where('email', $request->email)->where('user_type', 'customer')->first();
        if ($input['email'] == $user->email) {
            $userEmailCheck = User::where('email', $user->email)->where('user_type', 'customer')->first();
            if ($userEmailCheck && $userEmailCheck->email) {
                $token = Str::random(64);
                $userEmailCheck->remember_token = $token;
                $userEmailCheck->save();
                $mailData = [
                    'type' => 'sender',
                    'status_message' => 'Thank you for submitting your query',
                    'name' => $user->name,
                    'email' => $request->email,
                ];
                $passwordn = uniqid();
                $userEmailCheck->password = bcrypt($passwordn);
                $userEmailCheck->save();

                $siteUrl = $this->resolveFrontendUrl($request);
                $data = array(
                    'name' => $user->name,
                    'email' => $user->email,
                    'token' => $token,
                    'passwordn' => $passwordn,
                    'site_url' => $siteUrl,
                    'site_host' => parse_url($siteUrl, PHP_URL_HOST),
                    'subject_mail' => 'New password for ' . $user->name
                );
                // Mail::to($user->email)->send(new sendingEmail($mailData));
                try {
                    Mail::send('emails.password', $data, function ($message) use ($data) {
                        $message->to($data['email']);
                        $message->subject($data['subject_mail']);
                        $message->from(config('mail.from.address'), config('mail.from.name'));
                    });
                } catch (\Throwable $e) {
                    \Log::error('Forgot password email send failed for email=' . $user->email . ' reason=' . $e->getMessage());
                }
                $json_resp['status'] = true;
                $json_resp['data'] = $userEmailCheck;
                $json_resp['message'] = 'We have send password to email. Please check your email.';
                return response()->json($json_resp);
            } else {
                $json_resp['status'] = false;
                $json_resp['message'] = 'Invalid Email Id';
                return response()->json($json_resp);
            }
        } else {
            $json_resp['status'] = false;
            $json_resp['message'] = 'Invalid Email Id';
            return response()->json($json_resp);
        }
    }
    public function change_password(Request $request)
    {

        $user = User::findOrFail($request->user_id);
        $rule  =  array(
            'password'       => 'required|confirmed',
            'oldpassword' => 'required|old_password:' . $user->password,
            'password_confirmation'       => 'required'
        );

        Validator::extend('old_password', function ($attribute, $value, $parameters, $validator) {
            return Hash::check($value, current($parameters));
        }, 'Old Password does not match.');

        $validator = \Validator::make($request->all(), $rule);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->all()
            ]);
        }

        $credentials = $request->only(
            'password',
            'password_confirmation'
        );


        $user->password = bcrypt($credentials['password']);
        $user->save();
        $data = array(
            'user' => $user,
        );

        return response()->json([
            'status' => true,
            'message' => 'Password updated successfully.',
            'data' => $data
        ]);
    }
    public function reset_password(Request $request)
    {

        $user = User::findOrFail($request->user_id);
        $rule  =  array(
            'password'       => 'required|confirmed',
            'oldpassword' => 'required|old_password:' . $user->password,
            'password_confirmation'       => 'required'
        );

        Validator::extend('old_password', function ($attribute, $value, $parameters, $validator) {
            return Hash::check($value, current($parameters));
        }, 'Old Password does not match.');

        $validator = \Validator::make($request->all(), $rule);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->all()
            ]);
        }

        $credentials = $request->only(
            'password',
            'password_confirmation'
        );


        $user->password = bcrypt($credentials['password']);
        $user->save();
        $data = array(
            'user' => $user,
        );

        return response()->json([
            'status' => true,
            'message' => 'Password updated successfully.',
            'data' => $data
        ]);
    }
    public function order_history(Request $request)
    {
        $offset = $request->input('offset', 0);
        $limit = $request->input('limit', 10);
        $orders = Order::where('user_id', $request->user_id)->orderBy('id', 'desc')->offset($offset)->limit($limit)->get();

        $orderlist = array();
        foreach ($orders as $item) {
            array_push($orderlist, $this->formatOrderDetailsPayload($item));
        }

        $total = Order::where('user_id', $request->user_id)->count();

        return response()->json([
            'success' => true,
            'data' => $orderlist,
            'total' => $total,
            'offset' => $offset,
            'limit' => $limit,
            'hasMore' => ($offset + $limit) < $total,
            'message' => 'Order history',
        ]);
    }

    /**
     * Single order details for storefront order details page.
     * Body: order_id (required), user_id (optional ownership check)
     */
    public function order_details(Request $request)
    {
        $order = $this->findOrderForWebApi($request);
        if (!$order) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => 'Order not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $this->formatOrderDetailsPayload($order),
            'message' => 'Order details',
        ]);
    }

    /**
     * Build full order payload (header + products + tracking + gift wrap).
     */
    private function formatOrderDetailsPayload($item)
    {
        $orderd = array();
        $orderd['id'] = $item->id;
        $orderd['order_number'] = $item->order_number;
        $orderd['user_id'] = $item->user_id;
        $orderd['user_address_id'] = $item->user_address_id;
        $orderd['shipping_id'] = $item->shipping_id;
        $orderd['card_id'] = $item->card_id;
        $orderd['coupon'] = $item->coupon;
        $orderd['sub_total'] = $item->sub_total;
        $orderd['subtotal'] = $item->subtotal ?? $item->sub_total;
        $orderd['discount'] = $item->discount;
        $orderd['tax_amount'] = $item->tax_amount ?? null;
        $orderd['total_amount'] = $item->total_amount;
        $orderd['payment_method'] = $item->payment_method;
        $orderd['payment_status'] = $item->payment_status;
        $orderd['payment_id'] = $item->payment_id ?? null;
        $orderd['status'] = $item->status;
        $orderd['type'] = $item->type ?? null;
        $orderd['is_gift'] = (int) ($item->is_gift ?? 0);
        $orderd['created_at'] = date("F jS, Y", strtotime($item->created_at));
        $orderd['invoice_file'] = $item->invoice_file ? media_url('upload/pdf/' . $item->invoice_file) : null;
        $orderd['shipping_timing'] = $item->shipping_timing ?? null;
        $orderd['waybill_number'] = $item->waybill_number ?? null;
        $orderd['phone'] = $item->phone ?? null;
        $orderd['first_name'] = $item->first_name ?? null;
        $orderd['last_name'] = $item->last_name ?? null;
        $orderd['email'] = $item->email ?? null;
        $orderd['address1'] = $item->address1 ?? null;
        $orderd['address2'] = $item->address2 ?? null;
        $orderd['post_code'] = $item->post_code ?? null;
        $orderd['country'] = $item->country ?? null;

        $trackingDetails = null;
        if (!empty($item->waybill_number)) {
            $productApiController = new ProductApiController();
            $trackingDetails = $productApiController->getTrackingFromVelocity($item->waybill_number);
        }
        $orderd['tracking'] = $trackingDetails;

        $giftOrder = GiftOrder::where('order_id', $item->id)->first();
        if ($giftOrder) {
            $orderd['gift_order'] = [
                'id' => $giftOrder->id,
                'order_id' => $giftOrder->order_id,
                'name' => $giftOrder->name,
                'recipients_name' => $giftOrder->recipients_name,
                'recipients_email' => $giftOrder->recipients_email,
                'message' => $giftOrder->message,
            ];
        } else {
            $orderd['gift_order'] = null;
        }

        $shippingAddress = null;
        if (!empty($item->user_address_id)) {
            $addr = UserAddress::where('id', $item->user_address_id)->first();
            if ($addr) {
                $shippingAddress = [
                    'id' => $addr->id,
                    'first_name' => $addr->first_name,
                    'last_name' => $addr->last_name,
                    'email' => $addr->email,
                    'phone' => $addr->phone,
                    'address' => $addr->address,
                    'address2' => $addr->address2,
                    'zip_code' => $addr->zip_code,
                    'country' => $addr->country,
                    'state' => $addr->state ?? null,
                    'city' => $addr->city ?? null,
                ];
            }
        }
        $orderd['shipping_address'] = $shippingAddress;

        $orderproductlist = array();
        $ordersp = OrderProduct::where('order_id', $item->id)->orderBy('id', 'desc')->get();
        foreach ($ordersp as $itemp) {
            $orderproducts = array();
            if ($itemp->gift_id) {
                $productd = GiftCard::where('id', $itemp->gift_id)->first();
                if (!$productd) {
                    continue;
                }
                $orderproducts['id'] = $productd->id;
                $orderproducts['gift_id'] = $productd->id;
                $orderproducts['product_slug'] = null; // gift card, not a product page (arrays are reused per row)
                $orderproducts['product_short_description'] = $productd->short_desc;
                $orderproducts['product_title'] = $productd->title;
                $orderproducts['activevar'] = $itemp->gift_id;
                $orderproducts['sku'] = $productd->gift_card_code;
                $orderproducts['product_thumbail'] = media_url('upload/gift/' . $productd->file);
                $orderproducts['product_back_image'] = media_url('upload/gift/' . $productd->file);
                $orderproducts['cover_image'] = media_url('upload/gift/' . $productd->file);
                $orderproducts['price'] = $itemp->amount;
                $discountamount = 0;
                $tax_amount = 0;
                $saleprice = $itemp->amount;
                $tax = TaxSetting::where('id', '1')->where('status', 'active')->first();
                if (!empty($tax)) {
                    $tax_amount = ($saleprice * $tax->tax_amount) / 100;
                    $saleprice = $saleprice + $tax_amount;
                }
                $orderproducts['tax_amount'] = round($tax_amount, 2);
                $orderproducts['discount_price'] = $discountamount;
                $orderproducts['discount_amount'] = $discountamount;
                $orderproducts['saleprice'] = round($saleprice, 0);
                $orderproducts['status'] = $itemp->status;
                $orderproducts['have_an_Issue'] = $itemp->have_an_Issue;
            } else {
                $product = Product::where('id', $itemp->product_id)->first();
                if (!$product) {
                    continue;
                }

                $orderproducts['product_title'] = $product->product_title;
                $orderproducts['product_short_description'] = $product->product_short_description;
                $orderproducts['product_thumbail'] = media_url('uploads/' . $product->product_thumbail);
                $orderproducts['product_back_image'] = media_url('uploads/' . $product->product_back_image);
                $orderproducts['cover_image'] = media_url('uploads/' . $product->cover_image);
                $orderproducts['id'] = $itemp->id;
                $orderproducts['product_id'] = $itemp->product_id;
                $orderproducts['updated_at'] = $product->updated_at;
                $orderproducts['created_at'] = $product->created_at;
                $orderproducts['updated_by'] = $product->updated_by;
                $orderproducts['created_by'] = $product->created_by;
                $orderproducts['quantity'] = $product->quantity;
                $orderproducts['in_stock'] = $product->in_stock;
                $orderproducts['todays_deal_enable'] = $product->todays_deal_enable;
                $orderproducts['feature_product_enable'] = $product->feature_product_enable;
                $orderproducts['tax_enable'] = $product->tax_enable;
                $orderproducts['exhibition_enable'] = $product->exhibition_enable;
                $orderproducts['default_product_enable'] = $product->default_product_enable;
                $orderproducts['prod_status'] = $product->prod_status;
                $orderproducts['video_url'] = $product->video_url;
                $orderproducts['description'] = $product->description;
                $orderproducts['product_slug'] = $product->product_slug;
                $orderproducts['gift_id'] = null; // a product, not a gift card (arrays are reused per row)
                $orderproducts['discount_type'] = $product->discount_type;
                $orderproducts['discount'] = $itemp->discount;
                $orderproducts['sku'] = $product->sku;
                $orderproducts['designer_id'] = $product->designer_id;
                $orderproducts['brand_id'] = $product->brand_id;
                $orderproducts['sub_occution_id'] = $product->sub_occution_id;
                $orderproducts['occution_id'] = $product->occution_id;
                $orderproducts['sub_category_id'] = $product->sub_category_id;
                $orderproducts['category_id'] = $product->category_id;
                $orderproducts['campaign_id'] = $product->campaign_id;
                $orderproducts['saleprice'] = $itemp->saleprice;
                $orderproducts['status'] = $itemp->status;
                $orderproducts['have_an_Issue'] = $itemp->have_an_Issue;
                $orderproducts['varient_id'] = $itemp->varient_id;

                $prvarprice = ProductVariant::where('id', $itemp->varient_id)->first();
                if (!empty($prvarprice)) {
                    $product_size = ProductSize::where('id', $prvarprice->product_size_id)->first();
                    $orderproducts['size'] = $product_size->size ?? '';
                    $orderproducts['envpriceid'] = $prvarprice->id;
                    $orderproducts['price'] = $prvarprice->product_varient_price;
                    $orderproducts['product_fit_info'] = $prvarprice->product_fit_info;
                    $orderproducts['discount_type'] = $prvarprice->discount_type;
                    $discountamount = 0;
                    $saleprice = $prvarprice->product_varient_price;
                    if ($prvarprice->discount_type == 'percentage') {
                        $discountamount = ($prvarprice->product_varient_price * $prvarprice->discount_amount) / 100;
                        $saleprice = $prvarprice->product_varient_price - $discountamount;
                    }
                    if ($prvarprice->discount_type == 'flat') {
                        $discountamount = $itemp->discount_amount;
                        $saleprice = $prvarprice->product_varient_price - $prvarprice->discount_amount;
                    }
                    $orderproducts['discount_price'] = $discountamount;
                    $orderproducts['discount_amount'] = $prvarprice->discount_amount;
                    $orderproducts['saleprice'] = round($saleprice, 0);
                }
            }
            array_push($orderproductlist, $orderproducts);
        }
        $orderd['productslist'] = $orderproductlist;

        return $orderd;
    }

    private function findOrderForWebApi(Request $request)
    {
        $orderId = $request->input('order_id');
        if (empty($orderId)) {
            return null;
        }

        // Always scope to the logged-in customer (user_id is set from the token by BindAuthenticatedUser).
        if (empty($request->user_id)) {
            return null;
        }
        return Order::where('id', $orderId)->where('user_id', $request->user_id)->first();
    }

    public function expected_delivery_date(Request $request)
    {
        $order = $this->findOrderForWebApi($request);
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'awb' => $order->waybill_number,
                'expected_delivery_date' => $order->shipping_timing,
            ],
        ]);
    }

    public function order_tracking(Request $request)
    {
        $order = $this->findOrderForWebApi($request);
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ]);
        }
        if (empty($order->waybill_number)) {
            return response()->json([
                'success' => false,
                'message' => 'AWB not found for this order',
            ]);
        }

        $productApiController = new ProductApiController();
        $tracking = $productApiController->getTrackingFromVelocity($order->waybill_number);

        return response()->json([
            'success' => true,
            'data' => [
                'order_id' => $order->id,
                'awb' => $order->waybill_number,
                'tracking' => $tracking,
            ],
        ]);
    }

    public function cancel_order(Request $request)
    {
        $order = $this->findOrderForWebApi($request);
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ]);
        }
        if (empty($order->waybill_number)) {
            return response()->json([
                'success' => false,
                'message' => 'AWB not found for this order',
            ]);
        }

        $productApiController = new ProductApiController();
        $resp = $productApiController->cancelOrderInVelocity($order->waybill_number);

        return response()->json([
            'success' => true,
            'data' => [
                'order_id' => $order->id,
                'awb' => $order->waybill_number,
                'response' => $resp,
            ],
        ]);
    }

    public function have_an_issue(Request $request)
    {
        $products = $request->input('products');
        $gifts = $request->input('gifts');

        // Support single-product / single-gift payload as well as arrays.
        if (!is_array($products) || empty($products)) {
            if ($request->filled('product_id')) {
                $products = [[
                    'product_id' => $request->product_id,
                    'have_an_issue' => $request->have_an_issue,
                    'status' => $request->input('status'),
                ]];
            } else {
                $products = [];
            }
        }

        if (!is_array($gifts) || empty($gifts)) {
            if ($request->filled('gift_id')) {
                $gifts = [[
                    'gift_id' => $request->gift_id,
                    'have_an_issue' => $request->have_an_issue,
                    'status' => $request->input('status'),
                ]];
            } else {
                $gifts = [];
            }
        }

        if (empty($products) && empty($gifts)) {
            return response()->json([
                'success' => false,
                'message' => 'Please provide products and/or gifts',
            ]);
        }

        $validator = Validator::make(
            [
                'order_id' => $request->order_id,
                'products' => $products,
                'gifts' => $gifts,
            ],
            [
                'order_id' => 'required',
                'products' => 'nullable|array',
                'products.*.product_id' => 'required',
                'products.*.have_an_issue' => 'required',
                'gifts' => 'nullable|array',
                'gifts.*.gift_id' => 'required',
                'gifts.*.have_an_issue' => 'required',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ]);
        }

        $order = $this->findOrderForWebApi($request);
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ]);
        }

        $updated = [];
        $notFound = [
            'products' => [],
            'gifts' => [],
        ];

        foreach ($products as $productItem) {
            $productId = $productItem['product_id'] ?? null;
            $issueText = $productItem['have_an_issue'] ?? null;
            $status = $productItem['status'] ?? $request->input('status');

            $orderProduct = OrderProduct::where('order_id', $request->order_id)
                ->where('product_id', $productId)
                ->first();

            if (!$orderProduct) {
                $notFound['products'][] = $productId;
                continue;
            }

            $orderProduct->have_an_Issue = $issueText;
            $orderProduct->status = !empty($status) ? $status : 'Issue Reported';
            $orderProduct->save();

            $updated[] = [
                'id' => $orderProduct->id,
                'order_id' => $orderProduct->order_id,
                'type' => 'product',
                'product_id' => $orderProduct->product_id,
                'gift_id' => $orderProduct->gift_id,
                'have_an_Issue' => $orderProduct->have_an_Issue,
                'status' => $orderProduct->status,
            ];
        }

        foreach ($gifts as $giftItem) {
            $giftId = $giftItem['gift_id'] ?? null;
            $issueText = $giftItem['have_an_issue'] ?? null;
            $status = $giftItem['status'] ?? $request->input('status');

            $orderProduct = OrderProduct::where('order_id', $request->order_id)
                ->where('gift_id', $giftId)
                ->first();

            if (!$orderProduct) {
                $notFound['gifts'][] = $giftId;
                continue;
            }

            $orderProduct->have_an_Issue = $issueText;
            $orderProduct->status = !empty($status) ? $status : 'Issue Reported';
            $orderProduct->save();

            $updated[] = [
                'id' => $orderProduct->id,
                'order_id' => $orderProduct->order_id,
                'type' => 'gift',
                'product_id' => $orderProduct->product_id,
                'gift_id' => $orderProduct->gift_id,
                'have_an_Issue' => $orderProduct->have_an_Issue,
                'status' => $orderProduct->status,
            ];
        }

        return response()->json([
            'success' => count($updated) > 0,
            'message' => count($updated) > 0
                ? 'Issue updated successfully for ' . count($updated) . ' item(s)'
                : 'No matching order products/gifts found',
            'data' => [
                'order_id' => (int) $request->order_id,
                'items' => $updated,
                'updated_count' => count($updated),
                'not_found' => $notFound,
            ],
        ]);
    }

    public function exchange_order(Request $request)
    {
        $order = $this->findOrderForWebApi($request);
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found'], 404);
        }

        $payload = $request->input('payload');
        if (!is_array($payload)) {
            $payload = [];
        }

        // Provide defaults when frontend doesn't send them
        if (empty($payload['channel_id'])) {
            $payload['channel_id'] = env('VELOCITY_CHANNEL_ID', '');
        }
        if (empty($payload['warehouse_id'])) {
            $payload['warehouse_id'] = env('VELOCITY_WAREHOUSE_ID', 'WHXLNX');
        }
        if (!array_key_exists('request_pickup', $payload)) {
            $payload['request_pickup'] = true;
        }

        $productApiController = new ProductApiController();
        $resp = $productApiController->createReverseOrderInVelocity($payload);

        return response()->json([
            'success' => true,
            'data' => [
                'order_id' => $order ? $order->id : null,
                'response' => $resp,
            ],
        ]);
    }
    public function address_list(Request $request)
    {
        // Initialize the query builder
        // Handle offset and limit
        $offset = $request->input('offset', 0);
        $limit = $request->input('limit', 10);
        $addresss = UserAddress::where('user_id', $request->user_id)->orderBy('id', 'desc')->offset($offset)->limit($limit)->get();

        // Get the results
        $default_addressd = '';
        $addressd = array();
        $addresslist = array();
        foreach ($addresss as $key => $item) {
            $addressd['id'] = $item->id;
            $addressd['address_title'] = $item->address_title;
            $addressd['user_id'] = $item->user_id;
            $addressd['default_address'] = $item->default_address;
            $addressd['first_name'] = $item->first_name;
            $addressd['last_name'] = $item->last_name;
            $addressd['email'] = $item->email;
            $addressd['phone'] = $item->phone;
            $addressd['address'] = $item->address;
            $addressd['address2'] = $item->address2;
            $addressd['country'] = $item->country;
            $addressd['state'] = $item->state;
            $addressd['city'] = $item->city;
            $addressd['zip_code'] = $item->zip_code;
            $addressd['po_box'] = $item->po_box;
            if ($key == 0) {
                $default_addressd = $item->id;
            }

            array_push($addresslist, $addressd);
        }

        // Get total count for pagination
        $total = UserAddress::where('user_id', $request->user_id)->get()->count();

        return response()->json([
            'data' => $addresslist,
            'default_address' => $default_addressd,
            'total' => $total,
            'offset' => $offset,
            'success' => true,
            'message' => 'Address List',
            'limit' => $limit,
            'hasMore' => ($offset + $limit) < $total,
        ]);
    }
    public function add_address(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [

            'mobileno' => 'required|min:10|max:10||regex:/[0-9]/|not_regex:/[a-z]/',
            'zipcode' => 'required|min:6|max:10||regex:/[0-9]/|not_regex:/[a-z]/',

        ]);

        if ($validator->fails()) {
            $json_resp['status'] = false;
            $json_resp['message'] = $validator->errors()->all();
            return response()->json($json_resp);
        }

        $input = $request->all();
        if (!empty($input['address_id'])) {
            $user = UserAddress::where('id', $input['address_id'])->where('user_id', $input['user_id'])->firstOrFail();
        } else {
            $user = new UserAddress();
        }

        $user->user_id = $input['user_id'];
        $user->first_name = $input['firstname'];
        $user->last_name = $input['lastname'];
        $user->phone = $input['mobileno'];
        $user->address = $input['streetaddress'];
        $user->country = $input['country'];
        $user->state = $input['states'];
        $user->city = $input['city'];
        $user->zip_code = $input['zipcode'];
        $user->save();

        $json_resp['status'] = true;
        $json_resp['data'] = $user;
        $json_resp['message'] = 'Address added successfully.';
        return response()->json($json_resp);
    }
    public function delete_address(Request $request): JsonResponse
    {
        $data['Address'] = UserAddress::where('id', $request->id)->where('user_id', $request->user_id)->delete();
        $json_resp['status'] = true;
        $json_resp['data'] = $data;
        $json_resp['message'] = 'Address deleted successfully.';
        return response()->json($json_resp);
    }
    public function get_address(Request $request)
    {

        $addressd = UserAddress::where('id', $request->id)->where('user_id', $request->user_id)->first();

        $json_resp['status'] = true;
        $json_resp['data'] = $addressd;
        $json_resp['message'] = 'Address Details.';
        return response()->json($json_resp);
    }
    public function add_wishlist(Request $request): JsonResponse
    {


        $input = $request->all();

        $user = new Wishlist();

        $user->user_id = $input['user_id'];
        if ($request->has('gift_id')) {
            $user->gift_id = $input['gift_id'];
            $cartgift = CartProduct::where('gift_id', $input['gift_id'])->where('user_id', $input['user_id'])->first();
            $user->amount = $cartgift->saleprice;
            $user->gift_name = $cartgift->gift_name;
            $user->gift_recipname = $cartgift->gift_recipname;
            $user->gift_recipemail = $cartgift->gift_recipemail;
            $user->gift_message = $cartgift->gift_message;
        } else {
            $user->product_id = $input['product_id'];
        }
        $user->save();

        $json_resp['status'] = true;
        $json_resp['data'] = $user;
        $json_resp['message'] = 'Product Added to Wishlist successfully.';
        return response()->json($json_resp);
    }
    public function get_wishlist(Request $request)
    {

        $wishlist = Wishlist::where('product_id', $request->product_id)->where('user_id', $request->user_id)->first();
        if (!empty($wishlist)) {
            $json_resp['status'] = true;
            $json_resp['data'] = $wishlist;
            $json_resp['message'] = 'Wislist Details.';
            return response()->json($json_resp);
        } else {
            $json_resp['status'] = false;
            $json_resp['message'] = 'Wislist Details.';
            return response()->json($json_resp);
        }
    }
    public function remove_wishlist(Request $request): JsonResponse
    {
        if ($request->gift_id && $request->gift_id != '') {
            $data['wishlist'] = Wishlist::where('gift_id', $request->gift_id)->where('user_id', $request->user_id)->delete();
        } else {
            $data['wishlist'] = Wishlist::where('product_id', $request->product_id)->where('user_id', $request->user_id)->delete();
        }
        $json_resp['status'] = true;
        $json_resp['data'] = $data;
        $json_resp['message'] = 'Product Removed from Wishlist successfully.';
        return response()->json($json_resp);
    }
    public function get_wishlist_list(Request $request)
    {
        // Initialize the query builder
        // Handle offset and limit
        $offset = $request->input('offset', 0);
        $limit = $request->input('limit', 10);

        $wishlists = Wishlist::where('user_id', $request->user_id)->orderBy('id', 'desc')->get();

        // Get the results

        $wishlistd = array();
        $wishlistlist = array();
        $productsList = array();
        foreach ($wishlists as $key => $item) {
            if ($item->gift_id) {
                $productd = GiftCard::where('id', $item->gift_id)->first();
                $wishlistd['id'] = $productd->id;
                $wishlistd['gift_id'] = $productd->id;
                $wishlistd['product_slug'] = null; // gift card, not a product page (arrays are reused per row)
                $wishlistd['product_short_description'] = $productd->short_desc;
                $wishlistd['product_title'] = $productd->title;
                $wishlistd['activevar'] = $item->gift_id;
                $wishlistd['sku'] = $productd->gift_card_code;
                $wishlistd['product_thumbail'] = media_url('upload/gift/' . $productd->file);
                $wishlistd['product_back_image'] = media_url('upload/gift/' . $productd->file);
                $wishlistd['cover_image'] = media_url('upload/gift/' . $productd->file);
                $wishlistd['price'] = $item->amount;
                $discountamount = 0;
                $tax_amount = 0;
                $saleprice = $item->amount;
                $tax = TaxSetting::where('id', '1')->where('status', 'active')->first();
                if (!empty($tax)) {
                    $tax_amount = ($saleprice * $tax->tax_amount) / 100;
                    $saleprice = $saleprice + $tax_amount;
                }
                $wishlistd['tax_amount'] = round($tax_amount, 2);
                $wishlistd['discount_price'] = $discountamount;
                $wishlistd['discount_amount'] = $discountamount;
                $wishlistd['saleprice'] = round($saleprice, 0);
                array_push($productsList, $wishlistd['gift_id']);
            } else {
                $wishlistd['id'] = $item->id;
                $wishlistd['user_id'] = $item->user_id;
                $wishlistd['created_at'] = date("F jS, Y", strtotime($item->created_at));
                $product = Product::where('id', $item->product_id)->first();
                $wishlistd['product_title'] = $product->product_title;
                $wishlistd['product_slug'] = $product->product_slug ?? null; // product page URL: /products/{slug}
                $wishlistd['gift_id'] = null; // a product, not a gift card (arrays are reused per row)
                $wishlistd['product_short_description'] = $product->product_short_description;
                $wishlistd['product_thumbail'] = media_url('uploads/' . $product->product_thumbail);
                $wishlistd['product_back_image'] = media_url('uploads/' . $product->product_back_image);
                $wishlistd['cover_image'] = media_url('uploads/' . $product->cover_image);
                $wishlistd['product_id'] = $product->id;

                $prvarprice = ProductVariant::cardPrice($product->id);
                if (!empty($prvarprice)) {
                    $wishlistd['envpriceid'] = $prvarprice->id;
                    $wishlistd['price'] = $prvarprice->product_varient_price;
                    $wishlistd['product_fit_info'] = $prvarprice->product_fit_info;
                    $pricing = $this->computeDiscountPayload($product, $prvarprice);
                    $wishlistd['discount_type'] = $pricing['discount_type'];
                    $wishlistd['discount_amount'] = $pricing['discount_amount'];
                    $wishlistd['discount_price'] = $pricing['discount_price'];
                    $wishlistd['saleprice'] = $pricing['saleprice'];
                }
                array_push($productsList, $wishlistd['product_id']);
            }

            array_push($wishlistlist, $wishlistd);
        }

        // Get total count for pagination
        $total = Wishlist::where('user_id', $request->user_id)->get()->count();

        return response()->json([
            'data' => $wishlistlist,
            'productsList' => $productsList,
            'total' => $total,
            'offset' => $offset,
            'limit' => $limit,
            'hasMore' => ($offset + $limit) < $total,
        ]);
    }

    public function get_total_discount(Request $request)
    {

        $cartuser = Cart::where('user_id', $request->user_id)->first();
        if ($request->removeCoupon == 1) {
            $cartuser->coupon = Null;
            $cartuser->gift_code_applied = Null;
            $cartuser->save();
        }
        if ($request->couponCode) {
            $couponcount = Coupon::where('coupon_code', $request->couponCode)->get()->count();

            if ($couponcount <= 0) {
                $gifts = GiftCard::where('gift_card_code', $request->couponCode)->get()->count();
                if ($gifts <= 0) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid coupon code.'
                    ]);
                } else {

                    $giftapplied = Order::where('gift_code_applied', $request->couponCode)->get()->count();
                    if ($giftapplied > 0) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Gift code has already applied.'
                        ]);
                    } else {
                        $cartuser->gift_code_applied = $request->couponCode;
                        $cartuser->save();
                    }
                }
            } else {
                $today = date('Y-m-d');
                $couponcountdd = Coupon::where('coupon_code', $request->couponCode)->where('start_date', '<=', $today)->where('end_date', '>=', $today)->get()->count();
                if ($couponcountdd > 0) {
                    $couponapplied = Order::where('user_id', $request->user_id)->where('coupon', $request->couponCode)->get()->count();
                    if ($couponapplied > 0) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Coupon code has already applied.'
                        ]);
                    } else {
                        $coupondr = Coupon::where('coupon_code', $request->couponCode)->first();
                        $cartuser->coupon = $coupondr->id;
                        $cartuser->save();
                    }
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid coupon code.'
                    ]);
                }
            }
        }
        $cartDetails = $request->input('carts');
        $total_saleprice = 0;
        $total_price = 0;
        $total_discount = 0;
        $total_tax_amount = 0;
        $discountamount = 0;
        $priced = 0;
        $cartcountd = CartProduct::where('user_id', $request->user_id)->get()->count();
        $cartDetails =  CartProduct::where('user_id', $request->user_id)->get();
        if ($cartcountd > 0) {
            foreach ($cartDetails as $key => $item) {
                if ($item->gift_id) {
                    $saleprice = $item->saleprice;
                    $priced = $item->price;
                } else {
                    $prvarprice = ProductVariant::where('id', $item->varient_id)->first();
                    $productData = Product::where('id', $item->product_id)->first();
                    if (!empty($prvarprice)) {
                        $pricing = $this->computeDiscountPayload($productData, $prvarprice);
                        $saleprice = $pricing['saleprice'];
                        $discountamount = $pricing['discount_price'];
                        $priced = $prvarprice->product_varient_price;
                    }
                }
                $total_discount = $total_discount + round($discountamount, 0);
                $total_saleprice = $total_saleprice + round($saleprice, 0);
                $total_price = $total_price + $priced;
            }

            $priceSlab = ProductPriceSlab::where('min_price', '<=', $total_saleprice)->where('max_price', '>=', $total_saleprice)->first();
            $priceSlabdis = 0;
            if (!empty($priceSlab)) {
                if ($priceSlab->discount_type == 'Percentage') {
                    $priceSlabdis = ($total_saleprice * $priceSlab->discount_amount) / 100;
                    //$total_discount=$total_discount+$priceSlabdis;
                    $total_saleprice = $total_saleprice - $priceSlabdis;
                }
                if ($priceSlab->discount_type == 'Flat') {
                    $priceSlabdis = $priceSlab->discount_amount;
                    //$total_discount=$total_discount+$priceSlabdis;
                    $total_saleprice = $total_saleprice - $priceSlabdis;
                }
            }
            $coupondis = 0;
            $couponapplied = '';
            $cartuserd = Cart::where('user_id', $request->user_id)->first();
            if ($cartuserd->coupon) {
                $coupond = Coupon::where('id', $cartuserd->coupon)->first();
                if ($coupond->coupon_type == '1') {
                    $coupondis = ($total_saleprice * $coupond->discount) / 100;
                    $total_discount = $total_discount + $coupondis;
                    $total_saleprice = $total_saleprice - $coupondis;
                }
                if ($coupond->coupon_type == '0') {
                    $coupondis = $coupond->discount;
                    $total_discount = $total_discount + $coupondis;
                    $total_saleprice = $total_saleprice - $coupondis;
                }
                $couponapplied = $coupond->coupon_code;
            }
            if ($cartuserd->gift_code_applied) {
                $giftds = GiftCard::where('gift_card_code', $cartuserd->gift_code_applied)->first();
                $userDet = User::where('id', $request->user_id)->first();
                $order_query = DB::table('order_products')
                    ->select('order_products.*', 'orders.id as ord_id')
                    ->join('orders', 'order_products.order_id', '=', 'orders.id');
                $Orderdd = $order_query->where('order_products.gift_id', $giftds->id)->where('order_products.gift_recipemail', $userDet->email)->first();
                if ($Orderdd->gift_recipemail == $userDet->email) {
                    $giftdd = Order::where('id', $Orderdd->ord_id)->first();
                    $total_discount = $total_discount + $giftdd->total_amount;
                    $total_saleprice = $total_saleprice - $giftdd->total_amount;
                    $couponapplied = $cartuserd->gift_code_applied;
                }
            }



            $tax_amount = 0;
            $tax = TaxSetting::where('id', '1')->where('status', 'active')->first();
            if (!empty($tax)) {
                $tax_amount = ($total_saleprice * $tax->tax_amount) / 100;
                $total_saleprice = $total_saleprice + $tax_amount;
            }
            $total_tax_amount = round($tax_amount, 2);

            if ($total_saleprice > 0) {




                return response()->json([
                    'success' => true,
                    'total_discount' => $total_discount,
                    'total_amount' => $total_saleprice,
                    'total_price' => $total_price,
                    'price_slab_discount' => $priceSlabdis,
                    'couponapplied' => $couponapplied,
                    'total_tax_amount' => $total_tax_amount,
                    'message' => 'Details Found'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'total_discount' => 0,
                    'total_amount' => 0,
                    'message' => 'Error Occured'
                ]);
            }
        } else {
            return response()->json([
                'success' => false,
                'total_discount' => 0,
                'total_amount' => 0,
                'message' => 'No Details Found'
            ]);
        }
    }


    public function get_allcarts(Request $request)
    {
        $cartDetails = $request->input('carts');
        $productsd = array();
        $productslist = array();
        $cartcountd = CartProduct::where('user_id', $request->user_id)->get()->count();
        $cartDetails =  CartProduct::where('user_id', $request->user_id)->get();
        if ($cartcountd > 0) {
            foreach ($cartDetails as $key => $item) {
                if ($item->gift_id) {
                    $productd = GiftCard::where('id', $item->gift_id)->first();
                    $productsd['id'] = $productd->id;
                    $productsd['gift_id'] = $productd->id;
                    $productsd['product_slug'] = null; // gift card, not a product page (arrays are reused per row)
                    $productsd['product_short_description'] = $productd->short_desc;
                    $productsd['product_title'] = $productd->title;
                    $productsd['activevar'] = $item->gift_id;
                    $productsd['sku'] = $productd->gift_card_code;
                    $productsd['product_thumbail'] = media_url('upload/gift/' . $productd->file);
                    $productsd['product_back_image'] = media_url('upload/gift/' . $productd->file);
                    $productsd['cover_image'] = media_url('upload/gift/' . $productd->file);
                    $productsd['price'] = $item->price;
                    $productsd['size'] = '';
                    $discountamount = 0;
                    $tax_amount = 0;
                    $saleprice = $item->saleprice;
                    $tax = TaxSetting::where('id', '1')->where('status', 'active')->first();
                    if (!empty($tax)) {
                        $tax_amount = ($saleprice * $tax->tax_amount) / 100;
                        $saleprice = $saleprice + $tax_amount;
                    }
                    $productsd['tax_amount'] = round($tax_amount, 2);
                    $productsd['discount_price'] = $discountamount;
                    $productsd['discount_amount'] = $discountamount;
                    $productsd['saleprice'] = round($saleprice, 0);
                } else {
                    $productd = Product::where('id', $item->product_id)->first();
                    $productsd['id'] = $productd->id;
                    $productsd['product_short_description'] = $productd->product_short_description;
                    $productsd['product_title'] = $productd->product_title;
                    $productsd['product_slug'] = $productd->product_slug ?? null; // product page URL: /products/{slug}
                    $productsd['gift_id'] = null; // a product, not a gift card (arrays are reused per row)
                    $productsd['activevar'] = $item->varient_id;
                    $productsd['sku'] = $productd->sku;
                    $productsd['product_thumbail'] = media_url('uploads/' . $productd->product_thumbail);
                    $productsd['product_back_image'] = media_url('uploads/' . $productd->product_back_image);
                    $productsd['cover_image'] = media_url('uploads/' . $productd->cover_image);
                    $prvarprice = ProductVariant::where('id', $item->varient_id)->first();
                    $product_size = ProductSize::where('id', $prvarprice->product_size_id ?? null)->first();
                    $productsd['size'] = (isset($product_size->size)) ? $product_size->size : '';
                    if (!empty($prvarprice)) {
                        $productsd['envpriceid'] = $prvarprice->id;
                        $productsd['price'] = $prvarprice->product_varient_price;
                        $productsd['product_fit_info'] = $prvarprice->product_fit_info;
                        $pricing = $this->computeDiscountPayload($productd, $prvarprice);
                        $productsd['discount_type'] = $pricing['discount_type'];
                        $productsd['discount_amount'] = $pricing['discount_amount'];
                        $discountamount = $pricing['discount_price'];
                        $saleprice = $pricing['saleprice'];
                        $tax = TaxSetting::where('id', '1')->where('status', 'active')->first();
                        $tax_amount = 0;
                        if (!empty($tax)) {
                            $tax_amount = ($saleprice * $tax->tax_amount) / 100;
                            $saleprice = $saleprice + $tax_amount;
                        }
                        $productsd['tax_amount'] = round($tax_amount, 2);
                        $productsd['discount_price'] = $discountamount;
                        $productsd['saleprice'] = round($saleprice, 0);
                    }
                    $prvar = array();
                    $prvarlist = array();

                    $prvars = ProductVariant::where('product_id', $item->product_id)->get();
                    if (!empty($prvars)) {
                        foreach ($prvars as $key => $item) {
                            $prvar['varid'] = $item->id;
                            $prvar['product_price_enable'] = $item->product_price_enable;
                            $prvar['price'] = $item->product_varient_price;
                            $prvar['product_fit_info'] = $item->product_fit_info;
                            $pricing = $this->computeDiscountPayload($productd, $item);
                            $prvar['discount_type'] = $pricing['discount_type'];
                            $prvar['discount_amount'] = $pricing['discount_amount'];
                            $prvar['discount_price'] = $pricing['discount_price'];
                            $prvar['saleprice'] = $pricing['saleprice'];
                            $product_size = ProductSize::where('id', $item->product_size_id)->first();
                            $prvar['size'] = (isset($product_size->size)) ? $product_size->size : '';


                            array_push($prvarlist, $prvar);
                        }
                    }
                    $productsd['productvariants'] = $prvarlist;
                }

                array_push($productslist, $productsd);
            }

            return response()->json([
                'success' => true,
                'data' => $productslist,
                'message' => 'Details Found'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'data' => [],
                'message' => 'No Details Found'
            ]);
        }
    }

    public function send_abandoned_carts(Request $request): JsonResponse
    {
        $sent = $this->processAbandonedCarts();

        return response()->json([
            'status' => true,
            'sent' => $sent,
            'message' => $sent . ' abandoned cart email(s) sent.',
        ]);
    }

    public function processAbandonedCarts(): int
    {
        $hours = (int) env('ABANDONED_CART_HOURS', 1);
        if ($hours < 1) {
            $hours = 1;
        }

        $carts = Cart::where('status', 'added')
            ->whereNull('abandoned_email_sent_at')
            ->whereNotNull('user_id')
            ->where('updated_at', '<=', now()->subHours($hours))
            ->get();

        $sent = 0;
        $siteUrl = rtrim((string) env('FRONTEND_URL', 'https://orat.in'), '/') . '/';

        foreach ($carts as $cart) {
            $cartProducts = CartProduct::where('cart_id', $cart->id)->get();
            if ($cartProducts->isEmpty()) {
                continue;
            }

            $user = User::find($cart->user_id);
            // Guests did not sign up for marketing emails (and their account email is a placeholder).
            if (!$user || empty($user->email) || $user->is_guest) {
                continue;
            }

            $items = [];
            foreach ($cartProducts as $line) {
                if (!empty($line->product_id)) {
                    $product = Product::find($line->product_id);
                    $variant = ProductVariant::with('size')->find($line->varient_id);
                    if (!$product) {
                        continue;
                    }
                    $items[] = [
                        'title' => $product->product_title,
                        'size' => optional(optional($variant)->size)->size ?? '',
                        'quantity' => $line->quantity ?? 1,
                        'price' => $line->saleprice ?? $line->amount ?? 0,
                        'image' => !empty($product->product_thumbail) ? media_url('uploads/' . $product->product_thumbail) : '',
                    ];
                } elseif (!empty($line->gift_id)) {
                    $gift = GiftCard::find($line->gift_id);
                    $items[] = [
                        'title' => $gift->title ?? ($line->gift_name ?: 'Gift card'),
                        'size' => '',
                        'quantity' => $line->quantity ?? 1,
                        'price' => $line->saleprice ?? $line->amount ?? 0,
                        'image' => ($gift && !empty($gift->file)) ? media_url('upload/gift/' . $gift->file) : '',
                    ];
                }
            }

            if (empty($items)) {
                continue;
            }

            $data = [
                'name' => $user->name ?: 'Customer',
                'email' => $user->email,
                'items' => $items,
                'site_url' => $siteUrl,
                'cart_url' => $siteUrl . 'cart',
                'subject_mail' => 'You left items in your cart',
            ];

            try {
                Mail::send('emails.abandoned_cart', $data, function ($message) use ($data) {
                    $message->to($data['email']);
                    $message->subject($data['subject_mail']);
                    $message->from(config('mail.from.address'), config('mail.from.name'));
                });
                $cart->abandoned_email_sent_at = now();
                $cart->save();
                $sent++;
            } catch (\Throwable $e) {
                \Log::error('Abandoned cart email failed for cart_id=' . $cart->id . ' reason=' . $e->getMessage());
            }
        }

        return $sent;
    }

    public function add_cart(Request $request)
    {

        $user_id = $request->user_id;
        $giftDetails = $request->formData;
        if ($request->gift_id) {
            $oldorderid = 0;
            $cartcount = CartProduct::where('gift_id', $request->gift_id)->where('user_id', $request->user_id)->get()->count();
            if ($cartcount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gift has been already added into the cart'
                ]);
            } else {
                $cartqry = Cart::where('user_id', $request->user_id);
                $cart = $cartqry->first();
                $cartqrycount = $cartqry->get()->count();
                $prvarprice = GiftCard::where('id', $request->gift_id)->first();
                $discountamount = 0;
                $giftamount = 0;
                if ($giftDetails['price'] != '') {
                    $giftamount = $giftDetails['price'];
                    $saleprice = $giftamount;
                }
                if ($giftDetails['pricecustom'] != '') {
                    $giftamount = $giftDetails['pricecustom'];
                    $saleprice = $giftamount;
                }
                $tax = TaxSetting::where('id', '1')->where('status', 'active')->first();
                if (!empty($tax)) {
                    $tax_amount = ($saleprice * $tax->tax_amount) / 100;
                    $saleprice = $saleprice + $tax_amount;
                    $cart->tax_amount = $tax_amount;
                }
                if (!empty($cart) && $cartqrycount > 0) {
                    $cart->discount = $cart->discount + round($discountamount, 0);
                    $cart->sub_total = $cart->total_amount + $giftamount;
                    $cart->total_amount = $cart->total_amount + round($saleprice, 0);
                } else {
                    $cart = new Cart();
                    $cart->discount = round($discountamount, 0);
                    $cart->sub_total = $giftamount;
                    $cart->total_amount = round($saleprice, 0);
                }
                $cart->cart_number  = uniqid();
                $cart->user_id = $user_id;
                $cart->status = 'added';
                $cart->abandoned_email_sent_at = null;
                $cart->save();

                $cartProduct = new CartProduct();
                $cartProduct->gift_id = $request->gift_id;
                $cartProduct->cart_id = $cart->id;
                $cartProduct->user_id = $user_id;
                $cartProduct->price = $giftamount;
                $cartProduct->saleprice = round($saleprice, 0);
                $cartProduct->quantity = 1;
                $cartProduct->amount = $saleprice;
                $cartProduct->discount_amount = $discountamount;
                $cartProduct->gift_name = $giftDetails['name'];
                $cartProduct->gift_recipname = $giftDetails['recipname'];
                $cartProduct->gift_recipemail = $giftDetails['recipemail'];
                $cartProduct->gift_message = $giftDetails['message'];
                $cartProduct->save();




                return response()->json([
                    'success' => true,
                    'data' => $cart,
                    'message' => 'Gift added to cart.'
                ]);
            }
        } else {
            $product_id = $request->product_id;
            $varient_id = $request->varient_id;

            $oldorderid = 0;
            $cartcount = CartProduct::where('varient_id', $request->varient_id)->where('product_id', $request->product_id)->where('user_id', $request->user_id)->get()->count();
            if ($cartcount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product has been already added into the cart'
                ]);
            } else {
                $cartqry = Cart::where('user_id', $request->user_id);
                $cart = $cartqry->first();
                $cartqrycount = $cartqry->get()->count();
                $prvarprice = ProductVariant::where('id', $request->varient_id)->first();
                $discountamount = 0;
                $saleprice = $prvarprice->product_varient_price;
                if ($prvarprice->discount_type == 'percentage') {
                    $discountamount = ($prvarprice->product_varient_price * $prvarprice->discount_amount) / 100;
                    $saleprice = $prvarprice->product_varient_price - $discountamount;
                }
                if ($prvarprice->discount_type == 'flat') {
                    $discountamount = $prvarprice->discount_amount;
                    $saleprice = $prvarprice->product_varient_price - $prvarprice->discount_amount;
                }
                $tax = TaxSetting::where('id', '1')->where('status', 'active')->first();
                if (!empty($tax)) {
                    $tax_amount = ($saleprice * $tax->tax_amount) / 100;
                    $saleprice = $saleprice + $tax_amount;
                    $cart->tax_amount = $tax_amount;
                }
                if (!empty($cart) && $cartqrycount > 0) {
                    $cart->discount = $cart->discount + round($discountamount, 0);
                    $cart->sub_total = $cart->total_amount + $prvarprice->product_varient_price;
                    $cart->total_amount = $cart->total_amount + round($saleprice, 0);
                } else {
                    $cart = new Cart();
                    $cart->discount = round($discountamount, 0);
                    $cart->sub_total = $prvarprice->product_varient_price;
                    $cart->total_amount = round($saleprice, 0);
                }
                $cart->cart_number  = uniqid();
                $cart->user_id = $user_id;
                $cart->status = 'added';
                $cart->abandoned_email_sent_at = null;
                $cart->save();

                $cartProduct = new CartProduct();
                $cartProduct->product_id = $product_id;
                $cartProduct->cart_id = $cart->id;
                $cartProduct->user_id = $user_id;
                $cartProduct->varient_id = $request->varient_id;
                $cartProduct->price = $prvarprice->product_varient_price;
                $cartProduct->saleprice = round($saleprice, 0);
                $cartProduct->quantity = 1;
                $cartProduct->amount = $saleprice;
                $cartProduct->discount_type = $prvarprice->discount_type;
                $cartProduct->discount_amount = $discountamount;
                $cartProduct->save();




                return response()->json([
                    'success' => true,
                    'data' => $cart,
                    'message' => 'Product added to cart.'
                ]);
            }
        }
    }
    public function remove_cart(Request $request): JsonResponse
    {
        if ($request->gift_id && $request->gift_id != '') {
            $dacrt['gift_id'] = $request->gift_id;
            $dacrt['user_id'] = $request->user_id;
            $data['cart'] = self::cart_update($dacrt);

            $cartproductdelect = CartProduct::where('gift_id', $request->gift_id)->where('user_id', $request->user_id)->delete();
            $json_resp['status'] = true;
            $json_resp['data'] = $data;
            $json_resp['message'] = 'Gift Card Removed from cart successfully.';
            return response()->json($json_resp);
        } else {

            $cartProduct = CartProduct::where([
                ['varient_id', $request->variant_id],
                ['product_id', $request->product_id],
                ['user_id', $request->user_id],
            ])->first();

            $cartProduct->delete();
            $dacrt['gift_id'] = '';
            $dacrt['varient_id'] = $request->varient_id;
            $dacrt['product_id'] = $request->product_id;
            $dacrt['user_id'] = $request->user_id;
            $data['cart'] = self::cart_update($dacrt);
            $json_resp['status'] = true;
            $json_resp['data'] = $data;
            $json_resp['message'] = 'Product Removed from cart successfully.';
            return response()->json($json_resp);
        }
    }

    public function change_product_size(Request $request): JsonResponse
    {


        $prvarpricev = ProductVariant::where('id', $request->variant_id)->first();
        /* print_r($prvarpricev);
        die(); */
        $cartcount = CartProduct::where('varient_id', $request->variant_id)->where('product_id', $prvarpricev->product_id)->where('user_id', $request->user_id)->get()->count();
        if ($cartcount > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Product Size has been already added into the cart'
            ]);
        } else {
            $cartproductdelect = CartProduct::where('varient_id', $request->old_variant_id)->where('product_id', $prvarpricev->product_id)->where('user_id', $request->user_id)->delete();
            $dacrt['gift_id'] = '';
            $dacrt['varient_id'] = $request->variant_id;
            $dacrt['product_id'] = $prvarpricev->product_id;
            $dacrt['user_id'] = $request->user_id;
            $data['cart'] = $this->cart_update($dacrt, true);




            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'New Product size updated successfully.'
            ]);
        }
    }

    public function cart_update($data, $addPrice = false)
    {

        $cartqry = Cart::where('user_id', $data['user_id']);
        $cart = $cartqry->first();
        $cartqrycount = $cartqry->get()->count();
        $discountamount = 0;
        if ($data['gift_id'] && !empty($data['gift_id'])) {
            $cartproduct = CartProduct::where('gift_id', $data['gift_id'])->where('user_id', $data['user_id'])->first();
            $saleprice = $cartproduct->saleprice;
            $tax = TaxSetting::where('id', '1')->where('status', 'active')->first();
            if ($addPrice) {
                if (!empty($tax)) {
                    $tax_amount = ($saleprice * $tax->tax_amount) / 100;
                    $saleprice = $saleprice + $tax_amount;
                    $cart->tax_amount = $cart->tax_amount + $tax_amount;
                }
                $cart->discount = $cart->discount + round($discountamount, 0);
                $cart->sub_total = $cart->total_amount + $cartproduct->price;
                $cart->total_amount = $cart->total_amount + round($saleprice, 0);
                $cart->user_id = $data['user_id'];
                $cartProduct = new CartProduct();
                $cartProduct->gift_id = $data['gift_id'];
                $cartProduct->cart_id = $cart->id;
                $cartProduct->user_id = $data['user_id'];
                $cartProduct->price = $cartproduct->price;
                $cartProduct->saleprice = round($saleprice, 0);
                $cartProduct->quantity = 1;
                $cartProduct->amount = $saleprice;
                $cartProduct->discount_amount = $discountamount;
                $cartProduct->save();
            } else {
                if (!empty($tax)) {
                    $tax_amount = ($saleprice * $tax->tax_amount) / 100;
                    $saleprice = $saleprice + $tax_amount;
                    $cart->tax_amount = $cart->tax_amount - $tax_amount;
                }
                $cart->discount = $cart->discount - round($discountamount, 0);
                $cart->sub_total = $cart->total_amount - $cartproduct->price;
                $cart->total_amount = $cart->total_amount - round($saleprice, 0);
                $cart->user_id = $data['user_id'];
            }

            $cart->save();
        } else {
            $prvarprice = ProductVariant::where('id', $data['varient_id'])->first();
            $saleprice = (isset($prvarprice->product_varient_price) && $prvarprice->product_varient_price > 0) ? $prvarprice->product_varient_price : 0;
            if (isset($prvarprice->discount_type) && $prvarprice->discount_type == 'percentage') {
                $discountamount = ($prvarprice->product_varient_price * $prvarprice->discount_amount) / 100;
                $saleprice = $prvarprice->product_varient_price - $discountamount;
            }
            if (isset($prvarprice->discount_type) && $prvarprice->discount_type == 'flat') {
                $discountamount = $prvarprice->discount_amount;
                $saleprice = $prvarprice->product_varient_price - $prvarprice->discount_amount;
            }
            $tax = TaxSetting::where('id', '1')->where('status', 'active')->first();

            if ($addPrice) {
                if (!empty($tax)) {
                    $tax_amount = ($saleprice * $tax->tax_amount) / 100;
                    $saleprice = $saleprice + $tax_amount;
                    $cart->tax_amount = $cart->tax_amount + $tax_amount;
                }
                $cart->discount = $cart->discount + round($discountamount, 0);
                $cart->sub_total = $cart->total_amount + $saleprice;
                $cart->total_amount = $cart->total_amount + round($saleprice, 0);
                $cart->user_id = $data['user_id'];
                $cartProduct = new CartProduct();
                $cartProduct->product_id = $prvarprice->product_id;
                $cartProduct->cart_id = $cart->id;
                $cartProduct->user_id = $data['user_id'];
                $cartProduct->varient_id = $data['varient_id'];
                $cartProduct->price = $prvarprice->product_varient_price;
                $cartProduct->saleprice = round($saleprice, 0);
                $cartProduct->quantity = 1;
                $cartProduct->amount = $saleprice;
                $cartProduct->discount_type = $prvarprice->discount_type;
                $cartProduct->discount_amount = $discountamount;
                $cartProduct->save();
            } else {
                if (!empty($tax)) {
                    $tax_amount = ($saleprice * $tax->tax_amount) / 100;
                    $saleprice = $saleprice + $tax_amount;
                    $cart->tax_amount = $cart->tax_amount - $tax_amount;
                }
                $cart->discount = $cart->discount - round($discountamount, 0);
                $cart->sub_total = $cart->total_amount - ((isset($prvarprice->product_varient_price) && $prvarprice->product_varient_price > 0) ? $prvarprice->product_varient_price : 0);
                $cart->total_amount = $cart->total_amount - round($saleprice, 0);
                $cart->user_id = $data['user_id'];
            }

            $cart->save();
        }

        return $cart;
    }
    public function addnewsletter(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:75|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
        ]);

        if ($validator->fails()) {
            $json_resp['status'] = false;
            $json_resp['message'] = $validator->errors()->all();
            return response()->json($json_resp);
        }

        $input = $request->all();

        $user = new Newsletter();
        $user->email = $request->email;
        $user->ip_address = $request->ip_address;
        $user->save();

        $json_resp['status'] = true;
        $json_resp['data'] = $user;
        $json_resp['message'] = 'Email added successfully.';
        return response()->json($json_resp);
    }
}
