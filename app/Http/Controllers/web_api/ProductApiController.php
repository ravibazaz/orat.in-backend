<?php

namespace App\Http\Controllers\web_api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Campaign;
use Illuminate\Support\Facades\DB;
use App\Models\admin\Designer;
use App\Models\admin\PearlGlory;
use App\Models\admin\Event;
use App\Models\admin\CelebrityCloset;
use App\Models\admin\ProductDetailsBanner;
use App\Models\admin\CmsSetting;
use App\Models\admin\GiftCard;
use App\Models\admin\GiftOrder;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\admin\ProductSize;
use App\Models\admin\Order;
use App\Models\admin\OrderProduct;
use App\Models\admin\Cart;
use App\Models\admin\CartProduct;
use App\Models\admin\Category;
use App\Models\admin\ProductPriceSlab;
use App\Models\admin\Style;
use App\Models\admin\Pattern;
use App\Models\admin\Fabric;
use App\Models\admin\Edit;
use App\Models\admin\ProductOccution;
use App\Models\admin\TaxSetting;
use App\Models\OrderProductCustomTailorDetail;
use App\Models\admin\QueryManagements;
use Mail;
use App\Models\admin\Coupon;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\admin\UserAddress;
use App\Models\ProductColorImage;
use App\Models\RecentlyViewed;
use App\Models\admin\ProductPageBanner;
use App\Models\admin\BestSellerBanner;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Services\CheckoutPaymentService;
use App\Services\CheckoutPaymentException;

class ProductApiController extends Controller
{
    private function getVelocityUsername()
    {
        return '+919147072826';
    }

    private function getVelocityPassword()
    {
        return 'Orat.in@123';
    }

    private function getVelocityChannelId()
    {
        return '2113680';
    }

    private function getVelocityPickupLocation()
    {
        return 'LADLIJU STYLELAB PRIVATE LIMITED';
    }

    private function getVelocityWarehouseId()
    {
        return 'WHXLNX';
    }

    private function velocityFindFirstValueByKeys($data, array $keys)
    {
        if (!is_array($data)) {
            return null;
        }

        foreach ($keys as $k) {
            if (array_key_exists($k, $data) && $data[$k] !== null && $data[$k] !== '') {
                return $data[$k];
            }
        }

        foreach ($data as $v) {
            if (is_array($v)) {
                $found = $this->velocityFindFirstValueByKeys($v, $keys);
                if ($found !== null && $found !== '') {
                    return $found;
                }
            }
        }

        return null;
    }

    private function getVelocityBaseUrl()
    {
        return 'https://shazam.velocity.in/custom/api/v1';
    }

    private function addVelocityAuthHeader(array $headers, $token, $scheme)
    {
        $token = (string) $token;
        switch ($scheme) {
            case 'plain':
                $headers[] = 'Authorization: ' . $token;
                break;
            case 'token':
                $headers[] = 'Authorization: Token ' . $token;
                break;
            case 'x-access-token':
                $headers[] = 'x-access-token: ' . $token;
                break;
            case 'bearer':
            default:
                $headers[] = 'Authorization: Bearer ' . $token;
                break;
        }
        return $headers;
    }

    private function getVelocityToken()
    {
        $cacheKey = 'velocity_api_token';
        $cached = Cache::get($cacheKey);
        if (!empty($cached) && is_string($cached)) {
            return $cached;
        }

        $username = $this->getVelocityUsername();
        $password = $this->getVelocityPassword();

        $payload = [
            'username' => $username,
            'password' => $password,
        ];

        $response = $this->velocityRequest('/auth-token', $payload, false);
        if (!is_array($response) || empty($response['token'])) {
            Log::error('Velocity auth-token response missing token: ' . json_encode($response));
            return null;
        }

        $token = (string) $response['token'];
        Cache::put($cacheKey, $token, now()->addMinutes(50));
        return $token;
    }

    private function velocityRequest($path, array $payload = [], $useAuth = true, $debug = false, $retryOn401 = true, $authScheme = 'plain')
    {
        try {
            $url = $this->getVelocityBaseUrl() . $path;
            $isAuthToken = $path === '/auth-token';
            $headers = [
                'Content-Type: ' . ($isAuthToken ? 'application/x-www-form-urlencoded' : 'application/json'),
            ];

            if ($useAuth) {
                $token = $this->getVelocityToken();
                if (empty($token)) {
                    return $debug ? [
                        '_velocity_error' => true,
                        'stage' => 'auth_token',
                        'message' => 'Unable to obtain Velocity token from /auth-token',
                    ] : null;
                }
                $headers = $this->addVelocityAuthHeader($headers, $token, $authScheme);
            }

            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => $isAuthToken ? http_build_query($payload) : json_encode($payload),
                CURLOPT_HTTPHEADER => $headers,
            ]);

            $raw = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $curlErr = curl_error($curl);
            curl_close($curl);

            if (!empty($curlErr)) {
                Log::error('Velocity API curl error: ' . $curlErr);
                return $debug ? [
                    '_velocity_error' => true,
                    'stage' => 'curl',
                    'url' => $url,
                    'http_code' => $httpCode,
                    'curl_error' => $curlErr,
                    'raw' => $raw,
                ] : null;
            }

            if ($httpCode < 200 || $httpCode >= 300) {
                // If token is stale/invalid, clear cache and retry once with a fresh token.
                if ($useAuth && $httpCode === 401 && $retryOn401) {
                    Cache::forget('velocity_api_token');
                    // Try different auth header formats; Velocity sometimes expects token without Bearer.
                    $schemes = ['plain', 'bearer', 'token', 'x-access-token'];
                    foreach ($schemes as $scheme) {
                        $resp = $this->velocityRequest($path, $payload, $useAuth, $debug, false, $scheme);
                        // If we get a non-error array OR debug error that is not 401, stop.
                        if (is_array($resp)) {
                            $isError = !empty($resp['_velocity_error']);
                            $is401 = $isError && isset($resp['http_code']) && (int) $resp['http_code'] === 401;
                            if (!$is401) {
                                return $resp;
                            }
                        }
                    }
                    return $this->velocityRequest($path, $payload, $useAuth, $debug, false, 'plain');
                }

                Log::error('Velocity API HTTP error: ' . $httpCode . ' URL: ' . $url . ' Response: ' . $raw);
                return $debug ? [
                    '_velocity_error' => true,
                    'stage' => 'http',
                    'url' => $url,
                    'http_code' => $httpCode,
                    'raw' => $raw,
                    'auth_scheme' => $useAuth ? $authScheme : null,
                ] : null;
            }

            $data = json_decode($raw, true);
            if (!is_array($data)) {
                Log::error('Velocity API non-JSON response: ' . $raw);
                return $debug ? [
                    '_velocity_error' => true,
                    'stage' => 'json',
                    'url' => $url,
                    'http_code' => $httpCode,
                    'raw' => $raw,
                ] : null;
            }

            return $data;
        } catch (\Throwable $e) {
            Log::error('Velocity API exception: ' . $e->getMessage());
            return $debug ? [
                '_velocity_error' => true,
                'stage' => 'exception',
                'message' => $e->getMessage(),
                'auth_scheme' => $useAuth ? $authScheme : null,
            ] : null;
        }
    }

    private function createVelocityForwardShipment(Order $order, UserAddress $userAddress, array $orderItems, $debug = false)
    {
        $orderId = ltrim((string) $order->order_number, '#');
        $payload = [
            'order_id' => $orderId,
            'order_date' => date('Y-m-d H:i:s', strtotime($order->created_at ?? 'now')),
            'channel_id' => $this->getVelocityChannelId(),
            'warehouse_id' => $this->getVelocityWarehouseId(),
            'billing_customer_name' => $userAddress->first_name ?? '',
            'billing_last_name' => $userAddress->last_name ?? '',
            'billing_address' => $userAddress->address ?? '',
            'billing_address_2' => $userAddress->address2 ?? '',
            'billing_city' => $userAddress->city ?? '',
            'billing_pincode' => $userAddress->zip_code ?? '',
            'billing_state' => $userAddress->state ?? '',
            'billing_country' => $userAddress->country ?? 'India',
            'billing_email' => $userAddress->email ?? '',
            'billing_phone' => $userAddress->phone ?? '',
            'shipping_is_billing' => true,
            'shipping_customer_name' => $userAddress->first_name ?? '',
            'shipping_last_name' => $userAddress->last_name ?? '',
            'shipping_address' => $userAddress->address ?? '',
            'shipping_address_2' => $userAddress->address2 ?? '',
            'shipping_city' => $userAddress->city ?? '',
            'shipping_pincode' => $userAddress->zip_code ?? '',
            'shipping_state' => $userAddress->state ?? '',
            'shipping_country' => $userAddress->country ?? 'India',
            'shipping_email' => $userAddress->email ?? '',
            'shipping_phone' => $userAddress->phone ?? '',
            'order_items' => $orderItems,
            'payment_method' => !empty($order->payment_method) ? strtoupper($order->payment_method) : 'PREPAID',
            'sub_total' => (float) ($order->subtotal ?? 0),
            'length' => 30,
            'breadth' => 30,
            'height' => 10,
            'weight' => 0.5,
            'pickup_location' => $this->getVelocityPickupLocation(),
        ];

        return $this->velocityRequest('/forward-order-orchestration', $payload, true, $debug);
    }

    public function getTrackingFromVelocity($awbNumber)
    {
        $payload = [
            'awbno' => [(string) $awbNumber],
        ];
        return $this->velocityRequest('/order-tracking', $payload, true);
    }

    public function cancelOrderInVelocity($awbNumber)
    {
        $payload = [
            'awbno' => [(string) $awbNumber],
        ];
        return $this->velocityRequest('/cancel-order', $payload, true);
    }

    public function createReverseOrderInVelocity(array $payload)
    {
        return $this->velocityRequest('/reverse-order-orchestration', $payload, true);
    }

    /**
     * Build pricing payload with discount fallback.
     */
    /**
     * Price range filter on the same listing price the API returns as `price`
     * (card variant: enabled, smallest size). CAST is required because the column is TEXT.
     */
    private function applyListingPriceRangeFilter($query, float $minPrice, float $maxPrice): void
    {
        $query->whereExists(function ($q) use ($minPrice, $maxPrice) {
            $q->select(DB::raw(1))
                ->from('product_variants')
                ->whereRaw('product_variants.id = ' . ProductVariant::cardPriceVariantIdSql('products.id'))
                ->whereRaw(
                    'CAST(product_variants.product_varient_price AS DECIMAL(12,2)) BETWEEN ? AND ?',
                    [$minPrice, $maxPrice]
                );
        });
    }

    /**
     * Sort by the same listing price the API returns as `price`.
     */
    private function applyListingPriceSort($query, string $direction = 'asc'): void
    {
        $direction = strtolower($direction) === 'desc' ? 'DESC' : 'ASC';
        $query->orderByRaw(
            '(
                SELECT CAST(pv.product_varient_price AS DECIMAL(12,2))
                FROM product_variants AS pv
                WHERE pv.id = ' . ProductVariant::cardPriceVariantIdSql('products.id') . '
            ) ' . $direction
        );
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

        // Normalize discount type when we do have a discount value but an invalid type
        if ($discountValue > 0 && !in_array($discountType, ['percentage', 'flat'], true)) {
            $discountType = 'percentage';
        }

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
            'discount_type' => $discountType ?: '',
            'discount_amount' => $discountValue,
            'discount_price' => round($discountPrice, 2),
            'saleprice' => round($saleprice, 0),
        ];
    }

    public function home_products(Request $request)
    {
        $products = Product::with([
            'tags',
            'types',
            'variants',
            'images',
            'category',
            'subCategory'
        ])->where('prod_status', 'Published')->orderBy('created_at', 'desc')->orderBy('id', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $products,
            'message' => 'Category List'
        ]);
    }
    public function home_recent_products(Request $request)
    {
        $limit = $request->input('limit', 10);

        $products = Product::where('prod_status', 'Published')
            ->inRandomOrder()
            ->limit($limit)
            ->get();
        $productsd = array();
        $productslist = array();
        foreach ($products as $key => $item) {
            $productsd['product_title'] = $item->product_title;
            $productsd['product_slug'] = $item->product_slug ?? null; // product page URL: /products/{slug}
            $productsd['product_short_description'] = $item->product_short_description;
            $productsd['id'] = $item->id;
            $productsd['product_thumbail'] = media_url('uploads/' . $item->product_thumbail);
            $prvarprice = ProductVariant::cardPrice($item->id);
            if (!empty($prvarprice)) {
                $productsd['envpriceid'] = $prvarprice->id;
                $productsd['price'] = $prvarprice->product_varient_price;
                $productsd['product_fit_info'] = $prvarprice->product_fit_info;
                $pricing = $this->computeDiscountPayload($item, $prvarprice);
                $productsd = array_merge($productsd, $pricing);
            }
            array_push($productslist, $productsd);
        }
        return response()->json([
            'success' => true,
            'data' => $productslist,
            'message' => 'Recent Product List'
        ]);
    }


    public function readytoship_products()
    {
        $product_count = Product::where('readytoship_enable', '1')->get()->count();
        $result['product_count'] = $product_count;
        return response()->json([
            'success' => true,
            'data' => $result,
            'message' => 'Ready to ship products Counts'
        ]);
    }

    /**
     * Listing query shared by products() and productFilterCounts().
     * $except skips filter facets (category_ids, size_ids, color_ids, ready_to_ship, price)
     * so a facet's counts are not narrowed by its own selection.
     * Page context (campaign, designer, occasion, ...) always applies, also when filters are ticked.
     */
    private function listingQuery(Request $request, array $except = [])
    {
        $query = Product::query()->where('prod_status', 'Published');
        $ids = fn ($key) => array_values(array_filter(array_map('intval', explode('-', (string) $request->input($key)))));
        $csvOrAll = function ($param, $column) use ($request, $query) {
            $value = $request->input($param);
            if (empty($value)) return;
            if ($value == 'all') {
                $query->where($column, '!=', '');
            } else {
                $query->whereRaw("FIND_IN_SET(?, $column)", [(int) $value]);
            }
        };

        // ?ids=12-7-30: just these products (the shop refreshes its saved "Recently viewed" list with it)
        if ($productIds = array_slice($ids('ids'), 0, 60)) {
            $query->whereIn('id', $productIds);
        }

        // products store comma-separated ids in campaign_id, category_id, occution_id, ...
        if (!empty($request->input('campaign_id'))) {
            $query->whereRaw('FIND_IN_SET(?, campaign_id)', [(int) $request->input('campaign_id')]);
        }
        if (!in_array('category_ids', $except) && $categoryIds = $ids('category_ids')) {
            $query->where(function ($q) use ($categoryIds) {
                foreach ($categoryIds as $id) $q->orWhereRaw('FIND_IN_SET(?, category_id)', [$id]);
            });
        }
        if ($occasionIds = $ids('occasion_ids')) {
            $query->where(function ($q) use ($occasionIds) {
                foreach ($occasionIds as $id) $q->orWhereRaw('FIND_IN_SET(?, occution_id)', [$id]);
            });
        }
        if (!in_array('size_ids', $except) && $sizeIds = $ids('size_ids')) {
            $query->whereHas('variants', fn ($q) => $q->whereIn('product_size_id', $sizeIds));
        }
        if (!in_array('color_ids', $except) && $colorIds = $ids('color_ids')) {
            $query->whereHas('variants', fn ($q) => $q->whereIn('product_color_id', $colorIds));
        }
        if (!in_array('ready_to_ship', $except) && $request->input('ready_to_ship') == '1') {
            $query->where('readytoship_enable', '1');
        }

        $csvOrAll('designer_id', 'designer_id');
        $csvOrAll('style_id', 'style_id');
        $csvOrAll('pattern_id', 'pattern_id');
        $csvOrAll('fabric_id', 'fabric_id');
        $csvOrAll('edit_id', 'edit_id');
        $csvOrAll('occasion_id', 'occution_id');

        if (!empty($request->input('subcategory_id'))) {
            $query->where('sub_category_id', $request->input('subcategory_id'));
        }
        if (!empty($request->input('suboccution_id'))) {
            $query->where('sub_occution_id', $request->input('suboccution_id'));
        }
        if (!empty($request->input('size_id'))) {
            $query->whereHas('variants', fn ($q) => $q->where('product_size_id', $request->input('size_id')));
        }
        if (!empty($request->input('color_id'))) {
            $query->whereHas('variants', fn ($q) => $q->where('product_color_id', $request->input('color_id')));
        }

        // Price range — same listing price used for product cards (`price`)
        if (
            !in_array('price', $except) &&
            is_numeric($request->input('min_price')) &&
            is_numeric($request->input('max_price'))
        ) {
            $this->applyListingPriceRangeFilter($query, (float) $request->input('min_price'), (float) $request->input('max_price'));
        }

        if (!empty($request->input('name'))) {
            $query->where('product_title', 'LIKE', '%' . $request->input('name') . '%');
        }

        return $query;
    }

    /**
     * Filter sheet counts for the current listing (Pernia style): how many products each
     * category / size / colour / ready-to-ship option would show, plus the listing's price range.
     * Each facet ignores its own selection, so ticking "Red" still shows the count for "Blue".
     */
    public function productFilterCounts(Request $request)
    {
        $idsFor = fn (array $except) => $this->listingQuery($request, $except)->pluck('id');

        $categories = [];
        foreach (Product::whereIn('id', $idsFor(['category_ids']))->pluck('category_id') as $csv) {
            foreach (array_unique(array_filter(array_map('trim', explode(',', (string) $csv)))) as $cid) {
                $categories[$cid] = ($categories[$cid] ?? 0) + 1;
            }
        }

        $variantCounts = function ($column, $productIds) {
            return DB::table('product_variants')
                ->whereIn('product_id', $productIds)
                ->whereNotNull($column)
                ->groupBy($column)
                ->selectRaw("$column AS option_id, COUNT(DISTINCT product_id) AS total")
                ->pluck('total', 'option_id')
                ->all();
        };

        $price = DB::table('product_variants AS pv')
            ->whereIn('pv.product_id', $idsFor(['price']))
            ->where('pv.product_price_enable', 1)
            ->whereRaw('pv.id = ' . ProductVariant::cardPriceVariantIdSql('pv.product_id'))
            ->selectRaw('MIN(CAST(pv.product_varient_price AS DECIMAL(12,2))) AS min_price, MAX(CAST(pv.product_varient_price AS DECIMAL(12,2))) AS max_price')
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'total' => $this->listingQuery($request)->count(),
                'categories' => (object) $categories,
                'sizes' => (object) $variantCounts('product_size_id', $idsFor(['size_ids'])),
                'colors' => (object) $variantCounts('product_color_id', $idsFor(['color_ids'])),
                'ready_to_ship' => $this->listingQuery($request, ['ready_to_ship'])->where('readytoship_enable', '1')->count(),
                'price' => [
                    'min' => $price && $price->min_price !== null ? (int) floor($price->min_price) : null,
                    'max' => $price && $price->max_price !== null ? (int) ceil($price->max_price) : null,
                ],
            ],
        ]);
    }

    public function products(Request $request)
    {
        $query = $this->listingQuery($request);
        // kept for the old response field `limit`: 1 when a filter facet is ticked
        $checkotherss = ($request->input('category_ids') || $request->input('occasion_ids') || $request->input('size_ids') || $request->input('color_ids')) ? 1 : 0;

        // Sorting (default: newest / latest first)
        $sortBy = $request->input('sort_by', 'newest');
        if (empty($sortBy)) {
            $sortBy = 'newest';
        }
        switch ($sortBy) {
            case 'price_asc':
                $this->applyListingPriceSort($query, 'asc');
                break;
            case 'price_desc':
                $this->applyListingPriceSort($query, 'desc');
                break;
            case 'discount_desc':
                $query->whereHas('variants', function ($q) use ($request) {
                    $q->where('discount_amount', '>', 0)->orderBy('discount_amount', 'desc');
                });
                break;
            case 'name_asc':
                $query->orderBy('product_title', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('product_title', 'desc');
                break;
            case 'oldest':
                $query->orderBy('created_at', 'asc')->orderBy('id', 'asc');
                break;
            case 'newest':
            default:
                break;
        }
        // Newest first by default, and as the tie-break for every other sort (many products share one import timestamp)
        $query->orderBy('created_at', 'desc')->orderBy('id', 'desc');

        // Handle offset and limit
        $offset = $request->input('offset', 0);
        $limit = $request->input('limit', 20);
        //$query->where('prod_status','Published')->offset($offset)->limit($limit);
        // $query->where('prod_status', 'Published');

        // Get the results
        $products = $query->get();
        /* echo "<pre>";
        echo count($products);
        print_r($products);die; */
        $productsd = array();
        $productslist = array();
        foreach ($products as $key => $item) {

            $product = $item; // already the full row from $query->get(); no need to load it again
            if (!empty($product)) {
                $productsd['product_thumbail'] = media_url('uploads/' . $product->product_thumbail);
                $productsd['product_back_image'] = media_url('uploads/' . $product->product_back_image);
                $productsd['cover_image'] = media_url('uploads/' . $product->cover_image);
                $productsd['id'] = $product->id;
                $productsd['category_id'] = $product->category_id;
                $productsd['product_id'] = $product->id;
                $productsd['updated_at'] = $product->updated_at;
                $productsd['created_at'] = $product->created_at;
                $productsd['updated_by'] = $product->updated_by;
                $productsd['created_by'] = $product->created_by;
                $productsd['quantity'] = $product->quantity;
                $productsd['in_stock'] = $product->in_stock;
                $productsd['todays_deal_enable'] = $product->todays_deal_enable;
                $productsd['feature_product_enable'] = $product->feature_product_enable;
                $productsd['tax_enable'] = $product->tax_enable;
                $productsd['exhibition_enable'] = $product->exhibition_enable;
                $productsd['default_product_enable'] = $product->default_product_enable;
                $productsd['prod_status'] = $product->prod_status;
                $productsd['video_url'] = $product->video_url;
                $productsd['description'] = $product->description;
                $productsd['product_slug'] = $product->product_slug;
                $productsd['discount_type'] = $product->discount_type;
                $productsd['discount'] = $product->discount;
                $productsd['sku'] = $product->sku;
                $productsd['designer_id'] = $product->designer_id;
                $productsd['product_short_description'] = $product->product_short_description;
                $productsd['product_title'] = $product->product_title;
                $productsd['brand_id'] = $product->brand_id;
                $productsd['sub_occution_id'] = $product->sub_occution_id;
                $productsd['occution_id'] = $product->occution_id;
                $productsd['sub_category_id'] = $product->sub_category_id;
                $productsd['category_id'] = $product->category_id;
                $productsd['campaign_id'] = $product->campaign_id;
                $prvarprice = ProductVariant::cardPrice($product->id);

                // Always return discount fields (avoid nulls when no enabled variant exists)
                $basePriceForDiscount = isset($productsd['price']) ? $productsd['price'] : ($product->price ?? 0);
                $discountPayload = $this->computeDiscountPayload($product, null, $basePriceForDiscount);
                $productsd['discount_type'] = $discountPayload['discount_type'];
                $productsd['discount_amount'] = $discountPayload['discount_amount'];
                $productsd['discount_price'] = $discountPayload['discount_price'];
                $productsd['saleprice'] = $discountPayload['saleprice'];

                if (!empty($prvarprice)) {
                    $productsd['envpriceid'] = $prvarprice->id;
                    $productsd['price'] = $prvarprice->product_varient_price;
                    $productsd['product_fit_info'] = $prvarprice->product_fit_info;

                    $discountPayload = $this->computeDiscountPayload($product, $prvarprice, $prvarprice->product_varient_price);
                    $productsd['discount_type'] = $discountPayload['discount_type'];
                    $productsd['discount_amount'] = $discountPayload['discount_amount'];
                    $productsd['discount_price'] = $discountPayload['discount_price'];
                    $productsd['saleprice'] = $discountPayload['saleprice'];
                }

                array_push($productslist, $productsd);
            }
        }

        // Get total count for pagination
        $total = $products->count();
        $datadet = array();
        if (!empty($request->input('category_ids')) && $request->has('category_ids')) {
            $datadet = Category::where('id', $request->input('category_ids'))->first();
            if (!empty($datadet) && $datadet->cover) {
                $datadet->cover = media_url('upload/category/' . $datadet->cover);
                $datadet->title = $datadet->title;
            }
        }
        //dd($datadet);
        if (!empty($request->input('designer_id')) && $request->has('designer_id')) {
            $datadet = Designer::where('id', $request->input('designer_id'))->first();
            if (!empty($datadet)) {
                $datadet->cover = media_url('upload/designer/' . $datadet->designer_cover);
                $datadet->title = $datadet->designer_name;
            }
        }
        if (!empty($request->input('designer_id')) && $request->has('designer_id')) {
            $datadet = Designer::where('id', $request->input('designer_id'))->first();
            if (!empty($datadet)) {
                $datadet->cover = media_url('upload/designer/' . $datadet->designer_cover);
                $datadet->title = $datadet->designer_name;
            }
        }
        if (!empty($request->input('campaign_id')) && $request->has('campaign_id')) {
            $datadet = Campaign::where('id', $request->input('campaign_id'))->first();
            if (!empty($datadet)) {
                $datadet->cover = media_url('upload/category/' . $datadet->cover);
                $datadet->title = $datadet->campaign_title;
                $datadet->campaign_link = $datadet->campaign_link;
                if (!empty($datadet->mobile_cover)) {
                    $datadet->mobile_cover = media_url('upload/category/' . $datadet->mobile_cover);
                }
            }
        }
        if (!empty($request->input('occasion_id')) && $request->has('occasion_id')) {
            $datadet = ProductOccution::where('id', $request->input('occasion_id'))->first();
            if (!empty($datadet)) {
                $datadet->cover = media_url('upload/occasion/' . $datadet->cover);
                $datadet->title = $datadet->title;
            }
        }
        if (!empty($request->input('style_id')) && $request->has('style_id')) {
            $datadet = Style::where('id', $request->input('style_id'))->first();
            if (!empty($datadet)) {
                $datadet->cover = media_url('upload/style/' . $datadet->cover);
                $datadet->title = $datadet->title;
            }
        }
        if (!empty($request->input('pattern_id')) && $request->has('pattern_id')) {
            $datadet = Pattern::where('id', $request->input('pattern_id'))->first();
            if (!empty($datadet)) {
                $datadet->cover = media_url('upload/pattern/' . $datadet->cover);
                $datadet->title = $datadet->title;
            }
        }
        if (!empty($request->input('fabric_id')) && $request->has('fabric_id')) {
            $datadet = Fabric::where('id', $request->input('fabric_id'))->first();
            if (!empty($datadet)) {
                $datadet->cover = media_url('upload/fabric/' . $datadet->cover);
                $datadet->title = $datadet->title;
            }
        }
        if (!empty($request->input('edit_id')) && $request->has('edit_id')) {
            $datadet = Edit::where('id', $request->input('campaign_id'))->first();
            if (!empty($datadet)) {
                $datadet->cover = media_url('upload/edit/' . $datadet->cover);
                $datadet->title = $datadet->title;
            }
        }




        return response()->json([
            'products' => $productslist,
            'datadet' => $datadet,
            'total' => $total,
            'offset' => $offset,
            'limit' => $checkotherss,
            'hasMore' => ($offset + $limit) < $total,
        ]);
        // {
        //     "category_id" : "1",
        //     "subcategory_id":"",
        //     "size_id" : "",
        //     "color_id" : "",
        //     "occution_id" : "",
        //     "suboccution_id" : "",
        //     "min_price" : "",
        //     "max_price" : "",
        //     "name" : "",
        //     "sort_by" : "",
        //     "offset" : "",
        //     "limit" : ""
        // }
    }
    public function get_productcolor_images(Request $request)
    {
        $productVarient = ProductVariant::where('id', $request->var_id)->first();
        if (!$productVarient) {
            return response()->json(['success' => false, 'data' => [], 'message' => 'Variant not found'], 404);
        }
        $prcolorimg = array();
        $prcolorimglist = array();
        $productcolorimages = ProductImage::where('varient_id', $productVarient->id)->get();
        if (!empty($productcolorimages)) {
            foreach ($productcolorimages as $key => $itemc) {
                if ($itemc->image_name) {
                    $prcolorimg['image_name'] = media_url('uploads/' . $itemc->image_name);
                    array_push($prcolorimglist, $prcolorimg);
                }
            }
        }
        return response()->json([
            'success' => true,
            'data' => $prcolorimglist,
            'message' => 'Data available'
        ]);
    }
    /**
     * Colour options for the product page ("Available Colours").
     * The same design in another colour is stored as a separate product with the same name
     * (MATSYA 355Red, 355Yellow, 355Lilac ...). Returns this product and its published siblings,
     * each with its colour (the colour of most of its variants) and thumbnail; empty when the
     * design comes in one colour only.
     */
    private function colorVariants($productd): array
    {
        $title = trim((string) $productd->product_title);
        if ($title === '') {
            return [];
        }
        $products = Product::whereRaw('UPPER(TRIM(product_title)) = ?', [mb_strtoupper($title)])
            ->where(fn ($q) => $q->where('prod_status', 'Published')->orWhere('id', $productd->id))
            ->orderBy('id')
            ->get(['id', 'product_title', 'product_slug', 'sku', 'product_thumbail']);
        if ($products->count() < 2) {
            return [];
        }

        // Main colour of each product = the colour most of its variants use
        $mainColor = ProductVariant::whereIn('product_id', $products->pluck('id'))
            ->where('product_color_id', '>', 0)
            ->selectRaw('product_id, product_color_id, COUNT(*) n')
            ->groupBy('product_id', 'product_color_id')
            ->orderByDesc('n')
            ->get()
            ->unique('product_id')
            ->pluck('product_color_id', 'product_id');
        $colors = \App\Models\admin\ProductColor::whereIn('id', $mainColor->values()->unique())->get(['id', 'title', 'color'])->keyBy('id');

        return $products->map(function ($p) use ($productd, $mainColor, $colors) {
            $color = $colors[$mainColor[$p->id] ?? 0] ?? null;
            $hex = $color && preg_match('/^#[0-9a-f]{3,8}$/i', (string) $color->color) ? $color->color : null;
            return [
                'id' => $p->id,
                'product_slug' => $p->product_slug,
                'sku' => $p->sku,
                'color_name' => $color->title ?? null,
                'color_hex' => $hex,
                'thumbnail' => $p->product_thumbail ? media_url('uploads/' . $p->product_thumbail) : null,
                'current' => $p->id === $productd->id,
            ];
        })->values()->all();
    }

    /**
     * "View Similar" / Similar Products: other published products from the same collection(s).
     * Score: each shared specific collection (menu campaign such as FESTIVE, PRET, CRAFTS OF INDIA;
     * catch-all campaigns like SHOP ALL / NEW IN that hold most products don't count) = 10,
     * same category = 6, same occasion = 3, same edit = 2, same designer = 2.
     * The product itself and its other colours (same name - shown under "Available Colours") are left out.
     */
    private function similarProducts($productd, int $limit = 10)
    {
        $ids = fn ($v) => array_values(array_filter(array_map('trim', explode(',', (string) $v)), fn ($x) => $x !== '' && $x !== '0'));

        $published = Product::where('prod_status', 'Published')
            ->get(['id', 'product_title', 'product_slug', 'product_short_description', 'product_thumbail', 'prod_status',
                   'campaign_id', 'category_id', 'occution_id', 'edit_id', 'designer_id', 'discount', 'discount_type']);

        // collections that contain most of the shop (SHOP ALL, NEW IN ...) say nothing about similarity
        $collectionSize = [];
        foreach ($published as $p) {
            foreach ($ids($p->campaign_id) as $c) {
                $collectionSize[$c] = ($collectionSize[$c] ?? 0) + 1;
            }
        }
        $catchAll = max(1, (int) floor($published->count() * 0.35));
        $specific = fn ($v) => array_values(array_filter($ids($v), fn ($c) => ($collectionSize[$c] ?? 0) <= $catchAll));

        $mine = [
            'collections' => $specific($productd->campaign_id),
            'designers' => $ids($productd->designer_id),
            'title' => mb_strtoupper(trim((string) $productd->product_title)),
        ];

        return $published
            ->reject(fn ($p) => $p->id === $productd->id || mb_strtoupper(trim((string) $p->product_title)) === $mine['title'])
            ->map(function ($p) use ($productd, $mine, $specific, $ids) {
                $score = 10 * count(array_intersect($mine['collections'], $specific($p->campaign_id)));
                if ($productd->category_id && $p->category_id == $productd->category_id) $score += 6;
                if ($productd->occution_id && $p->occution_id == $productd->occution_id) $score += 3;
                if ($productd->edit_id && $p->edit_id == $productd->edit_id) $score += 2;
                if (array_intersect($mine['designers'], $ids($p->designer_id))) $score += 2;
                $p->similarity = $score;
                return $p;
            })
            ->filter(fn ($p) => $p->similarity > 0)
            ->sortBy([['similarity', 'desc'], ['id', 'desc']])
            ->unique(fn ($p) => mb_strtoupper(trim((string) $p->product_title))) // one colour per design
            ->take($limit)
            ->values();
    }

    public function singleProduct($id)
    {
        // Accepts the numeric id (old /products/productdetails/{id} links) or the product slug
        // (/products/{slug}); everything below works with the numeric id.
        if (!ctype_digit((string) $id)) {
            $id = Product::where('product_slug', (string) $id)->value('id');
            if (!$id) {
                return response()->json(['success' => false, 'message' => 'Product not found'], 404);
            }
        }

        try {
            //DB::enableQueryLog();
            // Fetch the product with relationships
            // $product = Product::with([
            //     'tags',
            //     'types',
            //     'variants',
            //     'variants.size', // assuming you have a size relationship in ProductVariant
            //     'variants.color', // assuming you have a color relationship in ProductVariant
            //     'images',
            //     'category',
            //     'subCategory',
            //     'occasion', // assuming you have an occasion relationship
            //     'subOccasion', // assuming you have a sub-occasion relationship
            //     'designer' // assuming you have a designer relationship
            // ])->findOrFail($id);

            $product = Product::with([
                'tags',
                'types',
                'variants',
                'images',
                'category',
                'subCategory',
                'fabric',
            ])->first('id', $id);
            //dd(DB::getQueryLog());
            // Fetch similar products
            $productd = Product::where('id', $id)->first();
            if (!$productd) {
                return response()->json(['success' => false, 'message' => 'Product not found'], 404);
            }
            $productd->load(['sizeChart.columns', 'sizeChart.rows', 'sizeChart.values', 'fabric']);
            $product->id = $productd->id;
            $product->product_short_description = $productd->product_short_description;
            $product->sku = $productd->sku;
            $product->description = strip_tags($productd->description);
            $product->shipping_information = $productd->shipping_information;
            $product->note = $productd->note;
            $product->component = $productd->component;
            $product->fit = $productd->fit;
            $product->care = $productd->care; // "Care" on the product page, edited per product in admin
            $product->product_title = $productd->product_title;
            $product->product_slug = $productd->product_slug; // product page URL: /products/{slug}
            if ($productd->product_thumbail) {
                $product->product_thumbail = media_url('uploads/' . $productd->product_thumbail);
            }
            if ($productd->product_back_image) {
                $product->product_back_image = media_url('uploads/' . $productd->product_back_image);
            }
            if ($productd->cover_image) {
                $product->cover_image = media_url('uploads/' . $productd->cover_image);
            }
            $randomDetailsBanner = ProductDetailsBanner::where('status', 'active')
                ->whereNotNull('banner_image')
                ->where('banner_image', '!=', '')
                ->inRandomOrder()
                ->first();

            if ($randomDetailsBanner && $randomDetailsBanner->banner_image) {
                $product->details_banner = media_url('upload/product_details_banner/' . $randomDetailsBanner->banner_image);
                $product->details_banner_url = $randomDetailsBanner->url ?: null;
            } elseif ($productd->details_banner) {
                $product->details_banner = media_url('uploads/' . $productd->details_banner);
                $product->details_banner_url = null;
            }
            $product->quantity = $productd->quantity;
            if ($productd->designer_id != '') {
                // A product can have several designers (comma-separated designer_id)
                $productDesigners = $productd->designers_list;
                $product->designer_name = $productDesigners->pluck('designer_name')->filter()->implode(', ');
                $product->designers = $productDesigners->map(fn ($d) => ['id' => $d->id, 'designer_name' => $d->designer_name])->values();
            }
            $product->fabric_id = $productd->fabric_id;
            $fabricIds = array_values(array_filter(array_map('intval', explode(',', (string) $productd->fabric_id))));
            if (!empty($fabricIds)) {
                $fabric = Fabric::where('id', $fabricIds[0])->first();
                $product->fabric_title = $fabric->title ?? '';
                $product->fabric_slug = $fabric->slug ?? '';
            } else {
                $product->fabric_title = '';
                $product->fabric_slug = '';
            }
            $product->size_chart = $productd && $productd->sizeChart ? $this->buildSizeChartPayload($productd->sizeChart) : null;
            $product->readytoship_enable = $productd->readytoship_enable;
            $primg = array();
            $primglist = array();
            $primglistdata = array();
            $primglistm = array();
            $primglist[]['image_name'] = media_url('uploads/' . $productd->cover_image);
            $primglist[]['image_name'] = media_url('uploads/' . $productd->product_back_image);
            $productimages = ProductImage::where('product_id', $id)->get();
            if (!empty($productimages)) {
                foreach ($productimages as $key => $item) {
                    if ($item->image_name) {
                        $primg['image_name'] = media_url('uploads/' . $item->image_name);
                        array_push($primglist, $primg);
                    }
                }
            }

            $prvar = array();
            $prvarlist = array();

            $prvars = ProductVariant::where('product_id', $id)->get();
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
                    $prvar['size'] = $product_size->size ?? '';
                    $prvar['color_thumbnail'] = media_url('uploads/' . $item->color_thumbnail);
                    $prcolorimg = array();
                    $prcolorimglist = array();
                    $productcolorimages = ProductColorImage::where('product_id', $id)->where('varient_id', $item->id)->get();
                    if (!empty($productcolorimages)) {
                        foreach ($productcolorimages as $key => $itemc) {
                            if ($itemc->image_name) {
                                $prcolorimg['image_name'] = media_url('uploads/' . $itemc->image_name);
                                array_push($prcolorimglist, $prcolorimg);
                            }
                        }
                    }
                    $prvar['color_images'] = $prcolorimglist;
                    array_push($prvarlist, $prvar);
                }
            }
            $prvarprice = ProductVariant::cardPrice($id);
            if (!empty($prvarprice)) {
                $product->envpriceid = $prvarprice->id;
                $product->price = $prvarprice->product_varient_price;
                $product->product_fit_info = $prvarprice->product_fit_info;
                $pricing = $this->computeDiscountPayload($productd, $prvarprice);
                $product->discount_type = $pricing['discount_type'];
                $product->discount_amount = $pricing['discount_amount'];
                $product->discount_price = $pricing['discount_price'];
                $product->saleprice = $pricing['saleprice'];
            }
            $similarProducts = $this->similarProducts($productd);

            $sproductsd = array();
            $sproductslist = array();
            foreach ($similarProducts as $key => $item) {
                $sproductsd['product_title'] = $item->product_title;
                $sproductsd['product_slug'] = $item->product_slug ?? null; // product page URL: /products/{slug}
                $sproductsd['product_short_description'] = $item->product_short_description;
                $sproductsd['id'] = $item->id;
                $sproductsd['product_thumbail'] = media_url('uploads/' . $item->product_thumbail);
                $sproductsd['prod_status'] = $item->prod_status;
                $prvarprice = ProductVariant::cardPrice($item->id);
                if (!empty($prvarprice)) {
                    $sproductsd['envpriceid'] = $prvarprice->id;
                    $sproductsd['price'] = $prvarprice->product_varient_price;
                    $sproductsd['product_fit_info'] = $prvarprice->product_fit_info;
                    $pricing = $this->computeDiscountPayload($item, $prvarprice);
                    $sproductsd['discount_type'] = $pricing['discount_type'];
                    $sproductsd['discount_amount'] = $pricing['discount_amount'];
                    $sproductsd['discount_price'] = $pricing['discount_price'];
                    $sproductsd['saleprice'] = $pricing['saleprice'];
                }
                array_push($sproductslist, $sproductsd);
            }

            $product->variants_list = $prvarlist;
            $today = date('Y-m-d');
            $coupons = Coupon::where('start_date', '<=', $today)->where('end_date', '>=', $today)->orderBy('id', 'desc')->get();
            return response()->json([
                'product' => $product,
                'productimages' => $primglist,
                'productvariants' => $prvarlist,
                'similar_products' => $sproductslist,
                'color_variants' => $this->colorVariants($productd),
                'coupons' => $coupons,
            ]);
        } catch (\Exception $e) {
            // Log the details; don't expose internal error messages to the browser
            Log::error('singleProduct failed for id=' . $id . ': ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Unable to load product'], 500);
        }
    }

    private function buildSizeChartPayload($chart)
    {
        $cells = [];
        foreach ($chart->values as $v) {
            $cells[(string) $v->size_chart_row_id][(string) $v->size_chart_column_id] = $v->value;
        }

        return [
            'id' => $chart->id,
            'title' => $chart->title,
            'unit' => $chart->unit,
            'columns' => $chart->columns->map(function ($c) {
                return [
                    'id' => $c->id,
                    'key' => $c->key,
                    'label' => $c->label,
                    'sort_order' => $c->sort_order,
                ];
            })->values(),
            'rows' => $chart->rows->map(function ($r) use ($cells) {
                $rowCells = $cells[(string) $r->id] ?? [];

                $rowCellsObj = new \stdClass();
                foreach ($rowCells as $colId => $value) {
                    $rowCellsObj->{(string) $colId} = $value;
                }
                return [
                    'id' => $r->id,
                    'key' => $r->key,
                    'label' => $r->label,
                    'sort_order' => $r->sort_order,
                    'cells' => $rowCellsObj,
                ];
            })->values(),
        ];
    }

    public function getAllCampaignDetails()
    {
        // Fetch all campaigns
        $campaigns = Campaign::with(['categories', 'designers'])->where('status','publish')->get();

        $result = [];

        foreach ($campaigns as $campaign) {
            if (!empty($campaign->cover)) {
                $campaign->cover = media_url('upload/category/' . $campaign->cover);
            }
            if (!empty($campaign->mobile_cover)) {
                $campaign->mobile_cover = media_url('upload/category/' . $campaign->mobile_cover);
            }
            if (!empty($campaign->icon)) {
                $campaign->icon = media_url('upload/category/' . $campaign->icon);
            }
            // Get all categories related to the campaign
            $categories = $campaign->categories;

            // Get all designers related to the campaign
            $designers = $campaign->designers;
            $styles = $campaign->style;
            $edits = $campaign->edit;
            $patterns = $campaign->pattern;
            $fabrics = $campaign->fabric;
            $occasions = $campaign->occasion;

            // Get 6 random products related to the campaign
            $products = Product::where('prod_status', 'Published')
                ->whereRaw('FIND_IN_SET(?, campaign_id)', [(int) $campaign->id])
                ->inRandomOrder()
                ->limit(6)
                ->get();
            $productsd = array();
            $productslist = array();
            foreach ($products as $key => $item) {
                $productsd['product_title'] = $item->product_title;
                $productsd['product_slug'] = $item->product_slug ?? null; // product page URL: /products/{slug}
                $productsd['product_short_description'] = $item->product_short_description;
                $productsd['id'] = $item->id;
                $productsd['product_thumbail'] = media_url('uploads/' . $item->product_thumbail);
                $prvarprice = ProductVariant::cardPrice($item->id);
                if (!empty($prvarprice)) {
                    $productsd['envpriceid'] = $prvarprice->id;
                    $productsd['price'] = $prvarprice->product_varient_price;
                    $productsd['product_fit_info'] = $prvarprice->product_fit_info;
                    $pricing = $this->computeDiscountPayload($item, $prvarprice);
                    $productsd = array_merge($productsd, $pricing);
                }
                array_push($productslist, $productsd);
            }

            $result[] = [
                'campaign' => $campaign,
                'categories' => $categories,
                'designers' => $designers,
                'styles' => $styles,
                'edits' => $edits,
                'patterns' => $patterns,
                'fabrics' => $fabrics,
                'occasions' => $occasions,
                'random_products' => $productslist
            ];
        }

        return response()->json([
            'success' => true,
            'campaigns' => $result,
            'message' => 'Campaign details fetched successfully'
        ]);
    }

    public function home_wedding_tale(Request $request)
    {
        $limit = $request->input('limit', 10);

        $designers = Designer::where('designer_status', 'publish')
            ->where('home_positions', 'weddingt')
            ->limit($limit)
            ->get();
        $designersd = array();
        $designerslist = array();
        foreach ($designers as $key => $item) {
            $designersd['designer_name'] = $item->designer_name;
            $designersd['id'] = $item->id;
            $designersd['designer_thumbnail'] = media_url('upload/designer/' . $item->designer_thumbnail);
            $designersd['designer_cover'] = media_url('upload/designer/' . $item->designer_cover);
            array_push($designerslist, $designersd);
        }
        return response()->json([
            'success' => true,
            'data' => $designerslist,
            'message' => 'Wedding Tale List',
            'section_ttile' => CmsSetting::where('id', 12)->value('name')
        ]);
    }

    public function home_designer_discount(Request $request)
    {
        $limit = $request->input('limit', 10);

        $designers = Designer::where('designer_status', 'publish')
            ->where('home_positions', 'designerdis')
            ->limit($limit)
            ->get();
        $designersd = array();
        $designerslist = array();
        foreach ($designers as $key => $item) {
            $designersd['designer_name'] = $item->designer_name;
            $designersd['id'] = $item->id;
            $designersd['designer_thumbnail'] = media_url('upload/designer/' . $item->designer_thumbnail);
            $designersd['designer_cover'] = media_url('upload/designer/' . $item->designer_cover);
            array_push($designerslist, $designersd);
        }
        return response()->json([
            'success' => true,
            'data' => $designerslist,
            'message' => 'Designer Discount List',
            'section_ttile' => CmsSetting::where('id', 13)->value('name')
        ]);
    }

    public function home_pearl_glory(Request $request)
    {
        $limit = $request->input('limit', 3);

        $designers = PearlGlory::latest()
            ->take($limit)
            ->get();
        $designersd = array();
        $designerslist = array();
        foreach ($designers as $key => $item) {
            $designersd['title'] = $item->title;
            $designersd['id'] = $item->id;
            $designersd['banner_image'] = media_url('upload/pearl_glory/' . $item->banner_image);
            $designersd['event_date'] = $item->event_date;
            $designersd['url'] = $item->url;
            array_push($designerslist, $designersd);
        }
        return response()->json([
            'success' => true,
            'data' => $designerslist,
            'message' => 'Pearl Glory List',
        ]);
    }

    public function home_events(Request $request)
    {
        $limit = $request->input('limit', 3);

        $designers = Event::latest()
            ->take($limit)
            ->get();
        $designersd = array();
        $designerslist = array();
        foreach ($designers as $key => $item) {
            $designersd['title'] = $item->title;
            $designersd['id'] = $item->id;
            $designersd['banner_image'] = media_url('upload/events/' . $item->banner_image);
            $designersd['event_date'] = $item->event_date;
            $designersd['url'] = $item->url;
            array_push($designerslist, $designersd);
        }   
        return response()->json([
            'success' => true,
            'data' => $designerslist,
            'message' => 'Events List',
        ]);
    }

    public function home_celebrity_closet(Request $request)
    {
        $limit = $request->input('limit', 10);

        $items = CelebrityCloset::latest()
            ->take($limit)
            ->get();

        $list = [];
        foreach ($items as $item) {
            $list[] = [
                'id' => $item->id,
                'title' => $item->title,
                'banner_image' => media_url('upload/celebrity_closet/' . $item->banner_image),
                'url' => $item->url,
                'first_content' => $item->first_content,
                'second_content' => $item->second_content,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $list,
            'message' => 'Celebrity Closet List',
        ]);
    }

    public function home_highlight_designer(Request $request)
    {
        $limit = $request->input('limit', 10);
        $products = array();
        $designer = Designer::where('designer_status', 'publish')
            ->where('home_positions', 'designerhigh')
            ->first();
        if ($designer) {
            $designer->designer_thumbnail = media_url('upload/designer/' . $designer->designer_thumbnail);
        }
        if ($designer) {
            $designer->designer_cover = media_url('upload/designer/' . $designer->designer_cover);
        }
        if ($designer) {
            $products = Product::where('prod_status', 'Published')
                ->whereRaw('FIND_IN_SET(?, designer_id)', [$designer->id])
                ->orderBy('created_at', 'desc')->orderBy('id', 'desc')
                ->get();
        }
        $productsd = array();
        $productslist = array();
        foreach ($products as $key => $item) {
            $productsd['product_title'] = $item->product_title;
            $productsd['product_slug'] = $item->product_slug ?? null; // product page URL: /products/{slug}
            $productsd['product_short_description'] = $item->product_short_description;
            $productsd['id'] = $item->id;
            $productsd['product_thumbail'] = media_url('uploads/' . $item->product_thumbail);
            $prvarprice = ProductVariant::cardPrice($item->id);
            if (!empty($prvarprice)) {
                $productsd['envpriceid'] = $prvarprice->id;
                $productsd['price'] = $prvarprice->product_varient_price;
                $productsd['product_fit_info'] = $prvarprice->product_fit_info;
                $productsd['discount_type'] = $prvarprice->discount_type;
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
                $productsd['discount_price'] = $discountamount;
                $productsd['discount_amount'] = $prvarprice->discount_amount;
                $productsd['saleprice'] = round($saleprice, 0);
            }
            array_push($productslist, $productsd);
        }
        return response()->json([
            'success' => true,
            'designer' => $designer,
            'data' => $productslist,
            'message' => 'Highlight Designer List'
        ]);
    }


    public function home_highlight_designer_spot(Request $request)
    {
        $limit = (int) $request->input('limit', 6);

        $designers = Designer::where('designer_status', 'publish')
            ->where('home_positions', 'design_spotligt')
            ->orderByRaw('CASE WHEN image_positions IS NULL OR image_positions = "" THEN 999 ELSE CAST(image_positions AS UNSIGNED) END')
            ->orderBy('id', 'asc')
            ->limit($limit)
            ->get();

        $designerslist = array();
        foreach ($designers as $item) {
            $designersd = array();
            $designersd['id'] = $item->id;
            $designersd['designer_name'] = $item->designer_name;
            $designersd['designer_thumbnail'] = media_url('upload/designer/' . $item->designer_thumbnail);
            $designersd['designer_cover'] = media_url('upload/designer/' . $item->designer_cover);
            $designersd['image_positions'] = $item->image_positions;
            $designersd['home_positions'] = $item->home_positions;
            array_push($designerslist, $designersd);
        }

        // Products from the first (featured) designer — keeps existing `data` shape for compatibility
        $productslist = array();
        $featured = $designers->first();
        if ($featured) {
            $products = Product::where('prod_status', 'Published')
                ->whereRaw('FIND_IN_SET(?, designer_id)', [$featured->id])
                ->orderBy('created_at', 'desc')->orderBy('id', 'desc')
                ->limit(6)
                ->get();

            foreach ($products as $item) {
                $productsd = array();
                $productsd['product_title'] = $item->product_title;
                $productsd['product_slug'] = $item->product_slug ?? null; // product page URL: /products/{slug}
                $productsd['product_short_description'] = $item->product_short_description;
                $productsd['id'] = $item->id;
                $productsd['designer_id'] = $item->designer_id;
                $productsd['product_thumbail'] = media_url('uploads/' . $item->product_thumbail);
                $prvarprice = ProductVariant::cardPrice($item->id);
                if (!empty($prvarprice)) {
                    $productsd['envpriceid'] = $prvarprice->id;
                    $productsd['price'] = $prvarprice->product_varient_price;
                    $productsd['product_fit_info'] = $prvarprice->product_fit_info;
                    $productsd['discount_type'] = $prvarprice->discount_type;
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
                    $productsd['discount_price'] = $discountamount;
                    $productsd['discount_amount'] = $prvarprice->discount_amount;
                    $productsd['saleprice'] = round($saleprice, 0);
                }
                array_push($productslist, $productsd);
            }
        }

        return response()->json([
            'success' => true,
            'designer' => $designerslist,
            'data' => $productslist,
            'message' => 'Highlight Designer List'
        ]);
    }


    public function home_designer_saree(Request $request)
    {
        $limit = $request->input('limit', 10);

        $designers = Designer::where('designer_status', 'publish')
            ->where('home_positions', 'celebsaree')
            ->limit($limit)
            ->get();
        $designersd = array();
        $designerslist = array();
        foreach ($designers as $key => $item) {
            $designersd['designer_name'] = $item->designer_name;
            $designersd['id'] = $item->id;
            $designersd['designer_thumbnail'] = media_url('upload/designer/' . $item->designer_thumbnail);
            $designersd['designer_cover'] = media_url('upload/designer/' . $item->designer_cover);
            array_push($designerslist, $designersd);
        }
        return response()->json([
            'success' => true,
            'data' => $designerslist,
            'message' => 'Designer Discount List',
            'section_ttile' => CmsSetting::where('id', 16)->value('name')
        ]);
    }
    public function home_eid_picks(Request $request)
    {
        $limit = $request->input('limit', 10);
        $occ = ProductOccution::where('type', 'occution')->where('status', 'publish')
            ->where('home_positions', 'eid_picks')
            ->first();
        if (isset($occ->id) && $occ->id) {
            $products = Product::where('prod_status', 'Published')
                ->whereRaw('FIND_IN_SET(?, occution_id)', [(int) $occ->id])
                ->orderBy('created_at', 'desc')->orderBy('id', 'desc')
                ->limit($limit)
                ->get();
        }
        $productsd = array();
        $productslist = array();
        if (isset($products) && count($products) > 0) {
            foreach ($products as $key => $item) {
                $productsd['product_title'] = $item->product_title;
                $productsd['product_slug'] = $item->product_slug ?? null; // product page URL: /products/{slug}
                $productsd['product_short_description'] = $item->product_short_description;
                $productsd['id'] = $item->id;
                $productsd['product_thumbail'] = media_url('uploads/' . $item->product_thumbail);
                $prvarprice = ProductVariant::cardPrice($item->id);
                if (!empty($prvarprice)) {
                    $productsd['envpriceid'] = $prvarprice->id;
                    $productsd['price'] = $prvarprice->product_varient_price;
                    $productsd['product_fit_info'] = $prvarprice->product_fit_info;
                    $productsd['discount_type'] = $prvarprice->discount_type;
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
                    $productsd['discount_price'] = $discountamount;
                    $productsd['discount_amount'] = $prvarprice->discount_amount;
                    $productsd['saleprice'] = round($saleprice, 0);
                }
                array_push($productslist, $productsd);
            }
        }
        return response()->json([
            'success' => true,
            'data' => $productslist,
            'message' => 'Recent Product List',
            'section_ttile' => CmsSetting::where('id', 18)->value('name')
        ]);
    }
    public function home_handpicked_designer(Request $request)
    {
        $limit = $request->input('limit', 10);
        $homePosition = $request->input('home_positions');
        $cmsSettingIds = [
            'hand_deals' => 19,
            'jewel_cabinet' => 9,
            'stores' => 5,
            'dazzdecor' => 3,
            'for_junior' => 4,
            'women_journa' => 20,
        ];
        $cmsSettingId = $cmsSettingIds[$homePosition] ?? null;
        $sectionTitle = $cmsSettingId ? CmsSetting::where('id', $cmsSettingId)->value('name') : null;

        $designers = Designer::where('designer_status', 'publish')
            ->where('home_positions', $homePosition)
            ->limit($limit)
            ->get();
        $designersd = array();
        $designerslist = array();
        foreach ($designers as $key => $item) {
            $designersd['designer_name'] = $item->designer_name;
            $designersd['id'] = $item->id;
            $designersd['designer_thumbnail'] = media_url('upload/designer/' . $item->designer_thumbnail);
            $designersd['designer_cover'] = media_url('upload/designer/' . $item->designer_cover);
            array_push($designerslist, $designersd);
        }
        return response()->json([
            'success' => true,
            'data' => $designerslist,
            'message' => 'Designer Discount List',
            'section_ttile' => $sectionTitle

        ]);
    }
    public function giftcards_list(Request $request)
    {
        $limit = $request->input('limit', 10);

        $gifts = GiftCard::where('status', 'publish')
            ->orderBy('id', 'DESC')->get();
        $giftsd = array();
        $giftslist = array();
        foreach ($gifts as $key => $item) {
            $giftsd['id'] = $item->id;
            $giftsd['title'] = $item->title;
            $giftsd['short_desc'] = $item->short_desc;
            $giftsd['long_desc'] = $item->long_desc;
            $giftsd['price'] = $item->price;
            $giftsd['gift_card_code'] = $item->gift_card_code;
            $giftsd['file'] = media_url('upload/gift/' . $item->file);
            array_push($giftslist, $giftsd);
        }
        return response()->json([
            'success' => true,
            'data' => $giftslist,
            'message' => 'Gifts List'
        ]);
    }
    public function giftdetails($id)
    {


        $gift = GiftCard::where('id', $id)->first();

        $gift->file = media_url('upload/gift/' . $gift->file);


        return response()->json([
            'success' => true,
            'data' => $gift,
            'message' => 'Gift Details'
        ]);
    }
    /**
     * Size/price data for many product cards in one request (replaces one single-product
     * call per card). For each product: productvariants with the same varid/size/price/
     * saleprice/discount values, in the same order, as single-product/{id} returns.
     * Body: ids = [1, 2, 3] (max 100). Unknown ids are omitted.
     */
    public function product_card_prices(Request $request)
    {
        $ids = $request->input('ids', []);
        if (is_string($ids)) {
            $ids = explode(',', $ids);
        }
        $ids = array_slice(array_values(array_unique(array_filter(array_map('intval', (array) $ids)))), 0, 100);
        if (empty($ids)) {
            return response()->json(['success' => true, 'data' => (object) []]);
        }

        $products = Product::whereIn('id', $ids)->get()->keyBy('id');
        $variantsByProduct = ProductVariant::whereIn('product_id', $products->keys())->get()->groupBy('product_id');
        $sizes = ProductSize::whereIn('id', $variantsByProduct->flatten()->pluck('product_size_id')->filter()->unique())->get()->keyBy('id');

        $data = [];
        foreach ($products as $id => $product) {
            $variants = [];
            foreach ($variantsByProduct->get($id, collect()) as $variant) {
                $pricing = $this->computeDiscountPayload($product, $variant);
                $variants[] = [
                    'varid' => $variant->id,
                    'product_price_enable' => $variant->product_price_enable,
                    'price' => $variant->product_varient_price,
                    'discount_type' => $pricing['discount_type'],
                    'discount_amount' => $pricing['discount_amount'],
                    'discount_price' => $pricing['discount_price'],
                    'saleprice' => $pricing['saleprice'],
                    'size' => $sizes->get($variant->product_size_id)->size ?? '',
                ];
            }
            $data[$id] = ['productvariants' => $variants];
        }

        return response()->json(['success' => true, 'data' => (object) $data]);
    }

    /**
     * Step 1 of checkout: create the Razorpay order for the logged-in user's
     * cart. The amount is computed on the server; the client only opens
     * Razorpay Checkout with the returned order_id.
     */
    public function create_payment_order(Request $request, CheckoutPaymentService $payments)
    {
        try {
            $data = $payments->createOrder((int) $request->user()->id);
        } catch (CheckoutPaymentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], $e->status());
        } catch (\RuntimeException $e) {
            Log::error('create_payment_order failed: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Unable to start payment. Please try again.'], 502);
        }

        return response()->json(['success' => true, 'data' => $data, 'message' => 'Payment order created']);
    }

    /**
     * The shop reports what happened in the Razorpay window: "failed" (payment declined) or
     * "abandoned" (window closed without paying). Only the customer's own attempt; for the dashboard.
     */
    public function payment_attempt_status(Request $request)
    {
        $data = $request->validate([
            'razorpay_order_id' => 'required|string|max:64',
            'status' => 'required|in:failed,abandoned',
            'reason' => 'nullable|string|max:500',
        ]);
        $attempt = \App\Models\PaymentAttempt::where('razorpay_order_id', $data['razorpay_order_id'])
            ->where('user_id', $request->user()->id)->first();
        if ($attempt) {
            \App\Models\PaymentAttempt::mark($attempt->razorpay_order_id, $data['status'],
                $data['status'] === 'failed' ? ['failure_reason' => $data['reason'] ?? 'Payment failed'] : []);
        }
        return response()->json(['success' => true]);
    }

    /**
     * Step 2 of checkout: place the order only after the Razorpay payment is
     * verified (signature, owner, amount, status) and has not been used before.
     */
    public function place_order(Request $request, CheckoutPaymentService $payments)
    {
        $userId = (int) $request->user()->id;

        if (!UserAddress::where('id', $request->user_address_id)->where('user_id', $userId)->exists()) {
            return response()->json(['success' => false, 'message' => 'Please select a valid shipping address.'], 422);
        }

        // One request per payment at a time, so the same payment cannot create two orders.
        $lock = Cache::lock('place_order:' . $request->input('razorpay_payment_id'), 120);
        if (!$lock->get()) {
            return response()->json(['success' => false, 'message' => 'This payment is already being processed.'], 409);
        }

        try {
            $paymentId = $payments->verify(
                $userId,
                $request->input('razorpay_order_id'),
                $request->input('razorpay_payment_id'),
                $request->input('razorpay_signature')
            );
        } catch (CheckoutPaymentException $e) {
            $lock->release();
            return response()->json(['success' => false, 'message' => $e->getMessage()], $e->status());
        }

        try {
            $request->merge(['payment_id' => $paymentId, 'user' => ['id' => $userId]]);
            $response = $this->placeOrderAfterPayment($request);

            // A guest checkout session ends with its order: the guest token cannot be used again.
            if ($request->user()->is_guest && $response->getStatusCode() < 400) {
                $request->user()->token()?->revoke();
            }

            return $response;
        } finally {
            $lock->release();
        }
    }

    protected function placeOrderAfterPayment(Request $request)
    {

        $user = $request->user;
        $cartDetails = $request->cartDetails;

        $velocityDebug = null;
        $velocityAuthDebug = null;
        $velocityParsed = [
            'awb' => null,
            'edd' => null,
        ];

        $total_saleprice = 0;
        $total_price = 0;
        $total_discount = 0;
        $discountamount = 0;
        $priced = 0;
        $cartcountd = CartProduct::where('user_id', $user['id'])->get()->count();
        $cartDetails =  CartProduct::where('user_id', $user['id'])->get();
        if ($cartcountd > 0) {
            foreach ($cartDetails as $key => $item) {
                if ($item->gift_id) {
                    $saleprice = $item->saleprice;
                    $priced = $item->price;
                } else {
                    $prvarprice = ProductVariant::where('id', $item->varient_id)->first();
                    if (!empty($prvarprice)) {

                        $saleprice = $prvarprice->product_varient_price;
                        if ($prvarprice->discount_type == 'percentage') {
                            $discountamount = ($prvarprice->product_varient_price * $prvarprice->discount_amount) / 100;
                            $saleprice = $prvarprice->product_varient_price - $discountamount;
                        }
                        if ($prvarprice->discount_type == 'flat') {
                            $discountamount = $prvarprice->discount_amount;
                            $saleprice = $prvarprice->product_varient_price - $prvarprice->discount_amount;
                        }
                    }
                    $priced = $prvarprice->product_varient_price;
                    $productdd = Product::where('id', $prvarprice->product_id)->first();
                    $productdd->quantity = $productdd->quantity - 1;
                    $productdd->save();
                }
                $total_discount = $total_discount + round($discountamount, 0);
                $total_saleprice = $total_saleprice + round($saleprice, 0);
                $total_price = $total_price + $priced;
            }
        }
        $priceSlab = ProductPriceSlab::where('min_price', '<=', $total_saleprice)->where('max_price', '>=', $total_saleprice)->first();
        $priceSlabdis = 0;
        if (!empty($priceSlab)) {
            if ($priceSlab->discount_type == 'Percentage') {
                $priceSlabdis = ($total_saleprice * $priceSlab->discount_amount) / 100;
                $total_discount = $total_discount + $priceSlabdis;
                $total_saleprice = $total_saleprice - $priceSlabdis;
            }
            if ($priceSlab->discount_type == 'Flat') {
                $priceSlabdis = $priceSlab->discount_amount;
                $total_discount = $total_discount + $priceSlabdis;
                $total_saleprice = $total_saleprice - $priceSlabdis;
            }
        }
        $coupondis = 0;
        $couponapplied = '';
        $cartuserd = Cart::where('user_id', $user['id'])->first();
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

        $tax_amount = 0;
        $tax = TaxSetting::where('id', '1')->where('status', 'active')->first();
        if (!empty($tax)) {
            $tax_amount = ($total_saleprice * $tax->tax_amount) / 100;
            $total_saleprice = $total_saleprice + $tax_amount;
        }
        $total_tax_amount = round($tax_amount, 2);



        // Get user address to save phone number to User model
        $userAddress = UserAddress::where('id', $request->user_address_id)->first();
        if ($userAddress && !empty($userAddress->phone)) {
            // Update User model with phone number from address
            $userModel = User::where('id', $user['id'])->first();
            if ($userModel) {
                $userModel->phone_no = $userAddress->phone;
                $userModel->save();
            }
        }

        $order = new Order();
        $oldorderid = 0;
        $qry = Order::orderBy('id', 'DESC');
        $latestOrder = $qry->first();
        if ($latestOrder) {
            $oldorderid = $latestOrder->id;
            $ordnum = '#OD' . str_pad($oldorderid + 1, 10, "0", STR_PAD_LEFT);
        } else {
            $ordnum = uniqid();
        }
        $order->order_number  = $ordnum;
        $order->user_id = $user['id'];
        $order->user_address_id = $request->user_address_id;
        $order->is_gift = $request->is_gift ?? 0;
        $order->payment_id = $request->payment_id;
        $order->discount = $total_discount;
        $order->subtotal = $total_price;
        $order->total_amount = $total_saleprice;
        $order->tax_amount = $total_tax_amount;
        $order->coupon = $cartuserd->coupon;
        $order->gift_code_applied = $cartuserd->gift_code_applied;
        $order->status = 'Placed';
        $order->type = 'product_order';

        // Save phone number and address details to order
        if ($userAddress) {
            $order->phone = $userAddress->phone;
            $order->first_name = $userAddress->first_name;
            $order->last_name = $userAddress->last_name;
            $order->email = $userAddress->email;
            $order->address1 = $userAddress->address;
            $order->address2 = $userAddress->address2;
            $order->post_code = $userAddress->zip_code;
            $order->country = $userAddress->country;

            // shipping_timing and waybill_number will be set from Velocity after order creation
        }

        // Keep the customer's real email on the order (guest checkouts have a placeholder account email)
        if (empty($order->email)) {
            $order->email = User::where('id', $user['id'])->first()?->contact_email;
        }

        // First save order so we get an ID
        $order->save();

        // Save gift wrap details into gift_orders when order is marked as gift
        if (!empty($request->is_gift)) {
            $giftOrder = new GiftOrder();
            $giftOrder->order_id = $order->id;
            $giftOrder->name = $request->gift_sender_name ?? null;
            $giftOrder->recipients_name = $request->gift_recipient_name ?? null;
            $giftOrder->message = $request->gift_message ?? null;
            $giftOrder->save();
        }

        // Create shipment in Velocity and store AWB + expected delivery date if returned
        try {
            $orderItems = [];
            foreach ($cartDetails as $ordprod) {
                if ($ordprod->gift_id) {
                    continue;
                }
                $product = Product::where('id', $ordprod->product_id)->first();
                $sku = $product->sku ?? '';
                $name = $product->product_title ?? 'ORAT Item';
                $orderItems[] = [
                    'name' => $name,
                    'sku' => $sku,
                    'units' => (int) ($ordprod->quantity ?? 1),
                    'selling_price' => (float) ($ordprod->saleprice ?? $ordprod->price ?? 0),
                    'discount' => 0,
                    'tax' => 0,
                ];
            }

            if ($userAddress && count($orderItems) > 0) {
                // Debug auth-token to diagnose 401 issues on production without log access
                $velocityAuthDebug = $this->velocityRequest('/auth-token', [
                    'username' => $this->getVelocityUsername(),
                    'password' => $this->getVelocityPassword(),
                ], false, true);

                $velocityResp = $this->createVelocityForwardShipment($order, $userAddress, $orderItems, true);

                $velocityDebug = $velocityResp;

                if (!is_array($velocityResp)) {
                    Log::error('Velocity forward-order-creation failed or returned invalid response for order_id=' . $order->id . ' order_number=' . (string) $order->order_number);
                }

                if (is_array($velocityResp)) {
                    $awb = $this->velocityFindFirstValueByKeys($velocityResp, ['awb_code', 'awb', 'awbno', 'waybill', 'waybill_number', 'waybillno', 'awb_number']);
                    $edd = $this->velocityFindFirstValueByKeys($velocityResp, ['expected_delivery_date', 'edd']);

                    $velocityParsed['awb'] = $awb;
                    $velocityParsed['edd'] = $edd;

                    if (!empty($awb)) {
                        $order->waybill_number = (string) $awb;
                    }
                    if (!empty($edd)) {
                        $order->shipping_timing = (string) $edd;
                    }
                    if (!empty($awb) || !empty($edd)) {
                        $order->save();
                    } else {
                        Log::error('Velocity forward-order-creation response missing AWB/EDD for order_id=' . $order->id . ' Response=' . json_encode($velocityResp));
                    }
                }
            }
        } catch (\Throwable $e) {
            \Log::error('Failed to create Velocity shipment for order ID ' . $order->id . ': ' . $e->getMessage());
        }

        $giftcard_status = 0;
        foreach ($cartDetails as $i => $ordprod) {

            $orderProduct = new OrderProduct();
            if ($ordprod->gift_id) {
                $giftcard_status = 1;
                $orderProduct->gift_id = $ordprod->gift_id;
                $orderProduct->order_id = $order->id;
                $orderProduct->user_id = $user['id'];
                $orderProduct->price = $ordprod->price;
                $orderProduct->saleprice = $ordprod->saleprice;
                $orderProduct->quantity = $ordprod->quantity;
                $orderProduct->amount = $ordprod->saleprice;
                $orderProduct->gift_name = $ordprod->gift_name;
                $orderProduct->gift_recipname = $ordprod->gift_recipname;
                $orderProduct->gift_recipemail = $ordprod->gift_recipemail;
                $orderProduct->gift_message = $ordprod->gift_message;
            } else {
                $orderProduct->product_id = $ordprod->product_id;
                $orderProduct->order_id = $order->id;
                $orderProduct->varient_id = $ordprod->varient_id;
                $orderProduct->user_id = $user['id'];
                $orderProduct->price = $ordprod->price;
                $orderProduct->saleprice = $ordprod->saleprice;
                $orderProduct->quantity = $ordprod->quantity;
                $orderProduct->amount = $ordprod->saleprice;
                $orderProduct->discount_type = $ordprod->discount_type;
            }
            $orderProduct->save();
        }
        if ($giftcard_status == 1) {
            $order = Order::where('id', $order->id)->first();
            $order->type = 'gift_order';
            $order->save();
        }
        $deletecart = Cart::where('user_id', $user['id'])->delete();
        $deletecartProduct = CartProduct::where('user_id', $user['id'])->delete();
        $userDetails = User::where('id', $user['id'])->first();

        $orderProducts = OrderProduct::where('order_id', $order->id)->get();
        $productsd = array();
        $productslist = array();
        $giftsd = array();
        $giftslist = array();
        foreach ($orderProducts as $key => $item) {
            if ($item->gift_id) {
                $giftd = GiftCard::where('id', $item->gift_id)->first();
                $giftsd['product_thumbail'] = media_original_url('upload/gift/' . $giftd->file);
                $giftsd['product_title'] = $giftd->title;
                $giftsd['saleprice'] = $item->saleprice;
                $giftsd['quantity'] = $item->quantity ?? 1;
                $giftsd['id'] = $item->id;
                $giftsd['gift_id'] = $item->gift_id;

                array_push($giftslist, $giftsd);
                $datagift = array(
                    'name' => $userDetails->name,
                    'email' => $userDetails->contact_email,
                    'gift_code' => $giftd->gift_card_code,
                    'gift_name' => $item->gift_name,
                    'gift_recipname' => $item->gift_recipname,
                    'gift_recipemail' => $item->gift_recipemail,
                    'gift_message' => $item->gift_message,
                    'subject_mail' => 'Gift Purchase',
                    'gifts' => $giftslist
                );
                try {
                    $giftEmail = Mail::send('emails.gift_order', $datagift, function ($message) use ($datagift) {
                        $message->to($datagift['gift_recipemail']);
                        $message->subject($datagift['subject_mail']);
                        $message->from(config('mail.from.address'), config('mail.from.name'));
                    });
                } catch (\Throwable $e) {
                    Log::error('Gift email send failed for order_id=' . $order->id . ' reason=' . $e->getMessage());
                }
            } else {
                $product = Product::where('id', $item->product_id)->first();
                $productsd = array();
                $productsd['product_title'] = $product->product_title;
                $productsd['product_slug'] = $product->product_slug ?? null; // product page URL: /products/{slug}
                $productsd['product_short_description'] = $product->product_short_description;
                $productsd['id'] = $item->id;
                $productsd['product_id'] = $item->product_id;
                $productsd['quantity'] = $item->quantity ?? 1;
                $productsd['product_thumbail'] = media_original_url('uploads/' . $product->product_thumbail);
                $prvarprice = ProductVariant::where('id', $item->varient_id)->first();
                if (!empty($prvarprice)) {
                    $productsd['envpriceid'] = $prvarprice->id;
                    $productsd['price'] = $prvarprice->product_varient_price;
                    $productsd['product_fit_info'] = $prvarprice->product_fit_info;
                    $productsd['discount_type'] = $prvarprice->discount_type;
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
                    $product_size = ProductSize::where('id', $prvarprice->product_size_id)->first();
                    $productsd['size'] = $product_size->size;
                    $productsd['discount_price'] = $discountamount;
                    $productsd['discount_amount'] = $prvarprice->discount_amount;
                    $productsd['saleprice'] = round($saleprice, 0);
                }
                array_push($productslist, $productsd);
            }
        }
        $order = Order::where('id', $order->id)->first();

        $shippingAddressLines = [];
        $shippingPhone = $order->phone ?? null;
        if (!empty($order->first_name) || !empty($order->last_name)) {
            $shippingAddressLines[] = trim(($order->first_name ?? '') . ' ' . ($order->last_name ?? ''));
        }
        if (!empty($order->address1)) {
            $shippingAddressLines[] = $order->address1;
        }
        if (!empty($order->address2)) {
            $shippingAddressLines[] = $order->address2;
        }

        $addressModel = UserAddress::with(['city_name', 'state_name', 'country_name'])
            ->where('id', $order->user_address_id)
            ->first();
        $cityName = $addressModel && $addressModel->city_name ? $addressModel->city_name->name : null;
        $stateName = $addressModel && $addressModel->state_name ? $addressModel->state_name->name : null;
        $countryName = $addressModel && $addressModel->country_name ? $addressModel->country_name->name : ($order->country ?? null);
        $locationParts = array_filter([$cityName, $stateName, $order->post_code ?? null]);
        if (!empty($locationParts)) {
            $shippingAddressLines[] = implode(', ', $locationParts);
        }
        if (!empty($countryName)) {
            $shippingAddressLines[] = $countryName;
        }
        if (empty($shippingPhone) && $addressModel) {
            $shippingPhone = $addressModel->phone;
        }

        $siteUrl = env('FRONTEND_URL', 'https://orat.in');
        $origin = $request->header('Origin') ?: $request->headers->get('Referer');
        if (!empty($origin) && is_string($origin)) {
            $parsed = parse_url(trim($origin));
            if (!empty($parsed['scheme']) && !empty($parsed['host']) && in_array(strtolower($parsed['scheme']), ['http', 'https'], true)) {
                $siteUrl = $parsed['scheme'] . '://' . $parsed['host'] . (!empty($parsed['port']) ? ':' . $parsed['port'] : '');
            }
        }
        $siteUrl = rtrim($siteUrl, '/') . '/';

        $paymentMethod = !empty($order->payment_method)
            ? $order->payment_method
            : (!empty($order->payment_id) ? 'Online' : 'N/A');
        $amountPaid = !empty($order->payment_id) ? (float) $order->total_amount : 0;
        $amountDue = !empty($order->payment_id) ? 0 : (float) $order->total_amount;

        $data = array(
            'name' => $userDetails->name,
            'email' => $userDetails->contact_email,
            'order_no' => $ordnum,
            'order_date' => date('d/m/Y'),
            'order_datetime' => optional($order->created_at)->format('F j, Y g:i:s A') . ' IST',
            'order_status' => $order->status ?? 'Placed',
            'payment_method' => $paymentMethod,
            'shipping_address' => !empty($shippingAddressLines) ? implode("\n", $shippingAddressLines) : 'N/A',
            'shipping_phone' => $shippingPhone,
            'shipping_amount' => 0,
            'tax_amount' => $order->tax_amount ?? 0,
            'amount_paid' => $amountPaid,
            'amount_due' => $amountDue,
            'order_discount' => $order->discount,
            'order_sub_total' => $order->subtotal,
            'order_total_amount' => $order->total_amount,
            'site_url' => $siteUrl,
            'site_host' => parse_url($siteUrl, PHP_URL_HOST),
            'customer_email' => $userDetails->contact_email,
            'for_admin' => false,
            'subject_mail' => 'Order Confirmation',
            'products' => $productslist,
            'gifts' => $giftslist
        );
        $orderdd = Order::with(['user', 'useraddress', 'orderproduct'])->where('id', $order->id)->first();
        $pdf = PDF::loadView('pdf.invoice', compact('orderdd', 'userDetails'));
        $pdf->setOptions(['isPhpEnabled' => true, 'isRemoteEnabled' => true]);
        $filenameo = time() . "invoice.pdf";

        // Save file to the directory
        $pdf->save(public_path() . '/upload/pdf/' . $filenameo);
        $order->invoice_file = $filenameo;
        $order->save();
        try {
            $orderEmail = Mail::send('emails.order_success', $data, function ($message) use ($data) {
                $message->to($data['email']);
                $message->subject($data['subject_mail']);
                $message->from(config('mail.from.address'), config('mail.from.name'));
            });
        } catch (\Throwable $e) {
            Log::error('Order confirmation email send failed for order_id=' . $order->id . ' reason=' . $e->getMessage());
        }

        // admin → Settings → Notification (falls back to ADMIN_EMAIL in .env)
        $adminEmails = \App\Models\AppSetting::adminNotificationEmails();
        if (!empty($adminEmails)) {
            $adminData = $data;
            $adminData['email'] = $adminEmails[0];
            $adminData['admin_recipients'] = $adminEmails;
            $adminData['for_admin'] = true;
            $adminData['subject_mail'] = 'New order ' . $ordnum . ' - Order Confirmation';
            try {
                Mail::send('emails.order_success', $adminData, function ($message) use ($adminData) {
                    $message->to($adminData['admin_recipients']);
                    $message->subject($adminData['subject_mail']);
                    $message->from(config('mail.from.address'), config('mail.from.name'));
                });
            } catch (\Throwable $e) {
                Log::error('Admin order confirmation email send failed for order_id=' . $order->id . ' reason=' . $e->getMessage());
            }
        }


        return response()->json([
            'success' => true,
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'waybill_number' => $order->waybill_number,
            'velocity_auth' => $velocityAuthDebug,
            'velocity_shipment' => [
                'parsed' => $velocityParsed,
                'raw' => $velocityDebug,
            ],
            'message' => 'Placed order successfully.'
        ]);
    }
    public function search_products(Request $request)
    {
        //Initialize the query builder
        $query = Product::query();

        // Allow filtering by prod_status; default to Published for storefront traffic
        $statusFilter = $request->input('prod_status');
        if (!empty($statusFilter)) {
            $query->where('prod_status', $statusFilter);
        } else {
            $query->where('prod_status', 'Published');
        }

        // Filter by name or short description
        if ($request->filled('search_value')) {
            $search = $request->input('search_value');

            $query->where(function ($q) use ($search) {
                $q->where('product_title', 'LIKE', "%{$search}%")
                    ->orWhere('product_short_description', 'LIKE', "%{$search}%");
            });
        }

        // Handle offset and limit (with default values)
        $offset = (int) $request->input('offset', 0);
        $limit  = (int) $request->input('limit', 10);

        $query->orderBy('products.created_at', 'desc')->orderBy('products.id', 'desc');
        $query->offset($offset)->limit($limit);

        // Get the results
        $products = $query->get();
        //dd($query->toSql());
        $productsd = array();
        $productslist = array();
        foreach ($products as $key => $item) {
            $productsd['product_thumbail'] = media_url('uploads/' . $item->product_thumbail);
            $productsd['product_back_image'] = media_url('uploads/' . $item->product_back_image);
            $productsd['cover_image'] = media_url('uploads/' . $item->cover_image);
            $productsd['id'] = $item->id;
            $productsd['product_id'] = $item->id;
            $productsd['updated_at'] = $item->updated_at;
            $productsd['created_at'] = $item->created_at;
            $productsd['updated_by'] = $item->updated_by;
            $productsd['created_by'] = $item->created_by;
            $productsd['quantity'] = $item->quantity;
            $productsd['in_stock'] = $item->in_stock;
            $productsd['todays_deal_enable'] = $item->todays_deal_enable;
            $productsd['feature_product_enable'] = $item->feature_product_enable;
            $productsd['tax_enable'] = $item->tax_enable;
            $productsd['exhibition_enable'] = $item->exhibition_enable;
            $productsd['default_product_enable'] = $item->default_product_enable;
            $productsd['prod_status'] = $item->prod_status;
            $productsd['video_url'] = $item->video_url;
            $productsd['description'] = $item->description;
            $productsd['product_slug'] = $item->product_slug;
            $productsd['discount_type'] = $item->discount_type;
            $productsd['discount'] = $item->discount;
            $productsd['sku'] = $item->sku;
            $productsd['designer_id'] = $item->designer_id;
            $productsd['product_short_description'] = $item->product_short_description;
            $productsd['product_title'] = $item->product_title;
            $productsd['brand_id'] = $item->brand_id;
            $productsd['sub_occution_id'] = $item->sub_occution_id;
            $productsd['occution_id'] = $item->occution_id;
            $productsd['sub_category_id'] = $item->sub_category_id;
            $productsd['category_id'] = $item->category_id;
            $productsd['campaign_id'] = $item->campaign_id;
            $prvarprice = ProductVariant::cardPrice($item->id);
            if (!empty($prvarprice)) {
                $productsd['envpriceid'] = $prvarprice->id;
                $productsd['price'] = $prvarprice->product_varient_price;
                $productsd['product_fit_info'] = $prvarprice->product_fit_info;
                $pricing = $this->computeDiscountPayload($item, $prvarprice);
                $productsd = array_merge($productsd, $pricing);
            }

            array_push($productslist, $productsd);
        }
        //dd($productslist);
        // Get total count for pagination
        $total = Product::count();

        return response()->json([
            'data' => $productslist,
            'total' => $total,
            'offset' => $offset,
            'limit' => $limit,
            'hasMore' => ($offset + $limit) < $total,
        ]);
    }

    public function bestSellers()
    {
        // Initialize the query builder
        $query = Product::query();

        $query->join('order_products', 'products.id', '=', 'order_products.product_id')
            ->select('products.*', DB::raw('COUNT(order_products.product_id) as order_count'))
            ->groupBy('products.id')
            ->orderBy('order_count', 'desc')
            ->orderBy('products.created_at', 'desc')->orderBy('products.id', 'desc');

        // Handle offset and limit
        $offset = 0;
        $limit = 25;
        $query->offset($offset)->limit($limit);

        // Get the results
        $products = $query->get();
        $productsd = array();
        $productslist = array();
        foreach ($products as $key => $item) {
            $productsd['product_thumbail'] = media_url('uploads/' . $item->product_thumbail);
            $productsd['product_back_image'] = media_url('uploads/' . $item->product_back_image);
            $productsd['cover_image'] = media_url('uploads/' . $item->cover_image);
            $productsd['id'] = $item->id;
            $productsd['product_id'] = $item->id;
            $productsd['updated_at'] = $item->updated_at;
            $productsd['created_at'] = $item->created_at;
            $productsd['updated_by'] = $item->updated_by;
            $productsd['created_by'] = $item->created_by;
            $productsd['quantity'] = $item->quantity;
            $productsd['in_stock'] = $item->in_stock;
            $productsd['todays_deal_enable'] = $item->todays_deal_enable;
            $productsd['feature_product_enable'] = $item->feature_product_enable;
            $productsd['tax_enable'] = $item->tax_enable;
            $productsd['exhibition_enable'] = $item->exhibition_enable;
            $productsd['default_product_enable'] = $item->default_product_enable;
            $productsd['prod_status'] = $item->prod_status;
            $productsd['video_url'] = $item->video_url;
            $productsd['description'] = $item->description;
            $productsd['product_slug'] = $item->product_slug;
            $productsd['discount_type'] = $item->discount_type;
            $productsd['discount'] = $item->discount;
            $productsd['sku'] = $item->sku;
            $productsd['designer_id'] = $item->designer_id;
            $productsd['product_short_description'] = $item->product_short_description;
            $productsd['product_title'] = $item->product_title;
            $productsd['brand_id'] = $item->brand_id;
            $productsd['sub_occution_id'] = $item->sub_occution_id;
            $productsd['occution_id'] = $item->occution_id;
            $productsd['sub_category_id'] = $item->sub_category_id;
            $productsd['category_id'] = $item->category_id;
            $productsd['campaign_id'] = $item->campaign_id;
            $prvarprice = ProductVariant::cardPrice($item->id);
            if (!empty($prvarprice)) {
                $productsd['envpriceid'] = $prvarprice->id;
                $productsd['price'] = $prvarprice->product_varient_price;
                $productsd['product_fit_info'] = $prvarprice->product_fit_info;
                $productsd['discount_type'] = $prvarprice->discount_type;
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
                $productsd['discount_price'] = $discountamount;
                $productsd['discount_amount'] = $prvarprice->discount_amount;
                $productsd['saleprice'] = round($saleprice, 0);
            }

            array_push($productslist, $productsd);
        }

        // Get total count for pagination
        $total = $products->count();

        $bannerRecord = BestSellerBanner::where('status', 'published')->orderBy('updated_at', 'desc')->first();
        $bannerData = null;
        if ($bannerRecord) {
            $bannerData = [
                'id' => $bannerRecord->id,
                'title' => $bannerRecord->title,
                'subtitle' => $bannerRecord->subtitle,
                'description' => $bannerRecord->description,
                'button_text' => $bannerRecord->button_text,
                'button_url' => $bannerRecord->button_url,
                'image_url' => $bannerRecord->image_name ? media_url('upload/best_seller_banner/' . $bannerRecord->image_name) : null,
                'status' => $bannerRecord->status,
            ];
        }

        return response()->json([
            'banner' => $bannerData,
            'data' => $productslist,
            'total' => $total,
            'offset' => $offset,
            'limit' => $limit,
            'hasMore' => ($offset + $limit) < $total,
        ]);
    }

    /**
     * Top 5 best selling products by purchase count (large image display).
     */
    public function bestSellingProducts()
    {
        $products = Product::query()
            ->join('order_products', 'products.id', '=', 'order_products.product_id')
            ->where('products.prod_status', 'Published')
            ->whereNotNull('order_products.product_id')
            ->where('order_products.product_id', '!=', '')
            ->select('products.*', DB::raw('COUNT(order_products.product_id) as order_count'))
            ->groupBy('products.id')
            ->orderBy('order_count', 'desc')
            ->limit(5)
            ->get();

        $productslist = array();

        foreach ($products as $item) {
            $productsd = array();
            $productsd['id'] = $item->id;
            $productsd['product_id'] = $item->id;
            $productsd['product_title'] = $item->product_title;
            $productsd['product_slug'] = $item->product_slug;
            $productsd['designer_id'] = $item->designer_id;
            $productsd['large_image'] = !empty($item->cover_image)
                ? media_url('uploads/' . $item->cover_image)
                : media_url('uploads/' . $item->product_thumbail);
            $productsd['product_thumbail'] = media_url('uploads/' . $item->product_thumbail);
            $productsd['cover_image'] = media_url('uploads/' . $item->cover_image);
            $productsd['order_count'] = $item->order_count;

            $prvarprice = ProductVariant::where('product_id', $item->id)
                ->where('product_price_enable', 1)
                ->orderBy('id', 'desc')
                ->first();

            if (!empty($prvarprice)) {
                $productsd['envpriceid'] = $prvarprice->id;
                $productsd['price'] = $prvarprice->product_varient_price;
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
                $productsd['discount_price'] = $discountamount;
                $productsd['discount_amount'] = $prvarprice->discount_amount;
                $productsd['saleprice'] = round($saleprice, 0);
            }

            array_push($productslist, $productsd);
        }

        return response()->json([
            'success' => true,
            'data' => $productslist,
            'message' => 'Best selling products',
        ]);
    }

    public function add_custom_tailored(Request $request)
    {
        $custom_tailors = $request->formData;
        $validator = Validator::make($custom_tailors, [
            'knowemail' => 'email|max:75|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            'knowmobile' => 'max:10|regex:/[0-9]/|not_regex:/[a-z]/',

        ]);

        if ($validator->fails()) {
            $json_resp['status'] = false;
            $json_resp['message'] = $validator->errors()->all();
            return response()->json($json_resp);
        }
        $user_id = Null;
        if ($request->user_id && !empty($request->user_id)) {
            $user_id = $request->user_id;
        }

        // $order = new Order();
        // $qry = Order::orderBy('id','DESC');
        // $latestOrder=$qry->first();
        // if($latestOrder){
        //     $oldorderid= $latestOrder->id;
        //     $ordnum='#OD'.str_pad($oldorderid + 1, 10, "0", STR_PAD_LEFT);
        // }else{
        //     $ordnum=uniqid();
        // }
        // $order->order_number  = $ordnum;
        // $order->user_id = $user_id;
        // $order->discount = 0;
        // $order->subtotal = 0;
        // $order->total_amount = 0;
        // $order->tax_amount = 0;
        // $order->email = $custom_tailors['knowemail'];
        // $order->phone =$custom_tailors['knowmobile'];
        // $order->status = 'placed';
        // $order->type = 'custom_tailored';
        // $order->save();

        // $orderProduct = new OrderProduct();
        // $orderProduct->product_id= $request->product_id;
        // $orderProduct->varient_id= $request->varient_id;
        // $orderProduct->user_id= $user_id;
        // $orderProduct->price= 0;
        // $orderProduct->saleprice= 0;
        // $orderProduct->quantity= 1;
        // $orderProduct->amount= 0;
        // $orderProduct->discount_type= 0;
        // $orderProduct->save();

        $custome_tailer = new OrderProductCustomTailorDetail();
        // $custome_tailer->order_item_id=$orderProduct->id;
        // $custome_tailer->order_id=$orderProduct->order_id;
        $custome_tailer->user_id = $user_id;
        $custome_tailer->product_id = $request->product_id;
        $custome_tailer->varient_id = $request->varient_id;
        $unitType = $custom_tailors['unit_type'] ?? ($custom_tailors['unittype'] ?? null);
        if (!empty($unitType)) {
            $unitType = strtolower(trim($unitType));
            if (in_array($unitType, ['cm', 'cms', 'centimeter', 'centimeters'])) {
                $unitType = 'cms';
            }
            if (in_array($unitType, ['inch', 'inches', 'in'])) {
                $unitType = 'inches';
            }
        }
        $custome_tailer->unit_type = $unitType;
        $custome_tailer->shoulder = $custom_tailors['shoulder'];
        $custome_tailer->top_length = $custom_tailors['toplength'];
        $custome_tailer->bust = $custom_tailors['bust'];
        $custome_tailer->bottom_length = $custom_tailors['bottom_length'] ?? ($custom_tailors['bottomlengthwithheels'] ?? null);
        $custome_tailer->armhole = $custom_tailors['armhole'];
        $custome_tailer->under_bust = $custom_tailors['underbust'];
        $custome_tailer->kurta_length = $custom_tailors['kurtalengthwithheels'];
        $custome_tailer->front_length_depth = $custom_tailors['frontneckdepth'];
        $custome_tailer->sleeve_length = $custom_tailors['sleevelength'];
        $custome_tailer->crotch_length = $custom_tailors['crotchlength'];
        $custome_tailer->bicep = $custom_tailors['bicep'];
        $custome_tailer->back_neck_depth = $custom_tailors['backneckdepth'];
        $custome_tailer->eibow = $custom_tailors['elbow'];
        $custome_tailer->thigh_circumferences = $custom_tailors['thighcircumference'];
        $custome_tailer->waist = $custom_tailors['waist'];
        $custome_tailer->knee_circumferences = $custom_tailors['kneecircumference'];
        $custome_tailer->calf_circumferences = $custom_tailors['calfcircumference'];
        $custome_tailer->lower_waist = $custom_tailors['lowerwaist'];
        $custome_tailer->ankle_circumferences = $custom_tailors['anklecircumference'];
        $custome_tailer->hip = $custom_tailors['hip'];
        $custome_tailer->email = $custom_tailors['knowemail'];
        $custome_tailer->phone = $custom_tailors['knowmobile'];
        $custome_tailer->type = 'know_my_size';
        $custome_tailer->save();




        return response()->json([
            'success' => true,
            'data' => $custome_tailer,
            'message' => 'Order added successfully.'
        ]);
    }
    public function add_custom_tailored_dontknow(Request $request)
    {
        $custom_tailors = $request->formData;
        $validator = Validator::make($custom_tailors, [
            'email' => 'required|email|max:75|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            'mobile' => 'required|max:10|regex:/[0-9]/|not_regex:/[a-z]/',

        ]);

        if ($validator->fails()) {
            $json_resp['status'] = false;
            $json_resp['message'] = $validator->errors()->all();
            return response()->json($json_resp);
        }
        $user_id = Null;
        if ($request->user_id && !empty($request->user_id)) {
            $user_id = $request->user_id;
        }


        $custome_tailer = new OrderProductCustomTailorDetail();
        $custome_tailer->name = $custom_tailors['name'];
        $custome_tailer->email = $custom_tailors['email'];
        $custome_tailer->phone = $custom_tailors['mobile'];
        $custome_tailer->special_request = $custom_tailors['special_request'];
        $custome_tailer->type = 'dont_know_my_size';
        $custome_tailer->save();




        return response()->json([
            'success' => true,
            'data' => $custome_tailer,
            'message' => 'Order added successfully.'
        ]);
    }


    public function add_query_management(Request $request)
    {
        $custom_tailors = $request->formData;
        $user_id = Null;
        if ($request->user_id && !empty($request->user_id)) {
            $user_id = $request->user_id;
        }
        if ($request->type && $request->type == 'book_appointment') {
            $validator = Validator::make($custom_tailors, [
                'name' => 'required',
                'email' => 'required|email|max:75|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                'mobile' => 'required|max:10|regex:/[0-9]/|not_regex:/[a-z]/',

            ]);

            if ($validator->fails()) {
                $json_resp['status'] = false;
                $json_resp['message'] = $validator->errors()->all();
                return response()->json($json_resp);
            }
            $dateb = str_replace('/', '-', $request->bookDate);
            $book_date = date('Y-m-d', strtotime($dateb));
            $booktime = date("H:i:s A", $request->bookTime);
            $custome_tailer = new QueryManagements();
            $custome_tailer->user_id = $user_id;
            $custome_tailer->name = $custom_tailors['name'];
            $custome_tailer->email = $custom_tailors['email'];
            $custome_tailer->mobile = $custom_tailors['mobile'];
            $custome_tailer->book_date = $book_date;
            $custome_tailer->book_time = $booktime;
            $custome_tailer->book_message = $custom_tailors['book_message'];
            $custome_tailer->type = 'book_appointment';
            $custome_tailer->status = 'added';
            $custome_tailer->save();


            return response()->json([
                'success' => true,
                'data' => $custome_tailer,
                'message' => 'Appointment Booked successfully.'
            ]);
        } else {

            $custome_tailer = new QueryManagements();
            $custome_tailer->user_id = $user_id;
            $custome_tailer->product_id = $request->product_id;
            $custome_tailer->varient_id = $request->varient_id;
            $custome_tailer->name = $custom_tailors['name'];
            $custome_tailer->email = $custom_tailors['email'];
            $custome_tailer->mobile = $custom_tailors['mobile'];
            $custome_tailer->special_request = $custom_tailors['special_request'];
            $custome_tailer->type = 'custom_tailored';
            $custome_tailer->status = 'added';
            $custome_tailer->save();


            return response()->json([
                'success' => true,
                'data' => $custome_tailer,
                'message' => 'Custom Tailored added successfully.'
            ]);
        }
    }

    public function productPageBanner()
    {
        $bannerRecord = ProductPageBanner::where('status', 'published')->orderBy('updated_at', 'desc')->first();

        if (!$bannerRecord) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => 'No banner found'
            ]);
        }

        $bannerData = [
            'id' => $bannerRecord->id,
            'title' => $bannerRecord->title,
            'subtitle' => $bannerRecord->subtitle,
            'description' => $bannerRecord->description,
            'button_text' => $bannerRecord->button_text,
            'button_url' => $bannerRecord->button_url,
            'image_url' => $bannerRecord->image_name ? media_url('upload/product_page_banner/' . $bannerRecord->image_name) : null,
            'status' => $bannerRecord->status,
        ];

        return response()->json([
            'success' => true,
            'data' => $bannerData,
            'message' => 'Product page banner'
        ]);
    }

    public function bestSellerBanner()
    {
        $bannerRecord = BestSellerBanner::where('status', 'published')->orderBy('updated_at', 'desc')->first();

        if (!$bannerRecord) {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => 'No banner found'
            ]);
        }

        $bannerData = [
            'id' => $bannerRecord->id,
            'title' => $bannerRecord->title,
            'subtitle' => $bannerRecord->subtitle,
            'description' => $bannerRecord->description,
            'button_text' => $bannerRecord->button_text,
            'button_url' => $bannerRecord->button_url,
            'image_url' => $bannerRecord->image_name ? media_url('upload/best_seller_banner/' . $bannerRecord->image_name) : null,
            'status' => $bannerRecord->status,
        ];

        return response()->json([
            'success' => true,
            'data' => $bannerData,
            'message' => 'Best seller banner'
        ]);
    }
    public function generate_pdf_test(Request $request)
    {

        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://apigateway.bluedart.com/in/transportation/token/v1/login',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'ClientID: 1OnbgGTAfI8PyOzC6itdhWYnqSBaxLAt',
                'clientSecret: AsgwpiY8762OSGkj'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        $jwtd = json_decode($response);


        $curl = curl_init();


        curl_setopt_array($curl, array(

            CURLOPT_URL => 'https://apigateway.bluedart.com/in/transportation/finder/v1/GetServicesforPincode',

            CURLOPT_RETURNTRANSFER => true,

            CURLOPT_ENCODING => '',

            CURLOPT_MAXREDIRS => 10,

            CURLOPT_TIMEOUT => 0,

            CURLOPT_FOLLOWLOCATION => true,

            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

            CURLOPT_CUSTOMREQUEST => 'POST',

            CURLOPT_POSTFIELDS => '{"pinCode":"700147","profile":{"LoginID":"HOW22810","Api_type":"T","LicenceKey":"hgrgrjqsiuiv0i0mfri9gnrnkhtgvnmj"}}',

            CURLOPT_HTTPHEADER => array(

                'content-type: application/json',

                'JWTToken: ' . $jwtd->JWTToken . ''

            ),

        ));


        $response = curl_exec($curl);


        // curl_close($curl);

        // $curl = curl_init();


        // curl_setopt_array($curl, array(

        //   CURLOPT_URL => 'https://apigateway.bluedart.com/in/transportation/transit/v1/GetDomesticTransitTimeForPinCodeandProduct',

        //   CURLOPT_RETURNTRANSFER => true,

        //   CURLOPT_ENCODING => '',

        //   CURLOPT_MAXREDIRS => 10,

        //   CURLOPT_TIMEOUT => 0,

        //   CURLOPT_FOLLOWLOCATION => true,

        //   CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

        //   CURLOPT_CUSTOMREQUEST => 'POST',

        //   CURLOPT_POSTFIELDS =>'{"pPinCodeTo":"700012","pPickupTime":"13:00","pPinCodeFrom":"410203","profile":{"LoginID":"HOW22810","Api_type":"T","LicenceKey":"hgrgrjqsiuiv0i0mfri9gnrnkhtgvnmj"},"pProductCode":"A","pPudate":"09-12-2024","pSubProductCode":"P"}',

        //   CURLOPT_HTTPHEADER => array(

        //     'content-type: application/json',

        //     'JWTToken: '.$jwtd->JWTToken.''

        //   ),

        // ));


        // $response = curl_exec($curl);


        // curl_close($curl);

        echo $response;
    }


    /* SAVE RECENTLY VIEWED PRODUCT BY IP ADDRESS AND USER ID*/
    //TRIM USER HISTORY TO KEEP ONLY LAST 10 VIEWED PRODUCTS
    private function trimUserHistory($userId)
    {
        $productIds = RecentlyViewed::where('user_id', $userId)
            ->orderByDesc('updated_at')
            ->pluck('id');

        if ($productIds->count() > 10) {
            $idsToDelete = $productIds->slice(10); // skip the latest 10
            RecentlyViewed::whereIn('id', $idsToDelete)->delete();
        }
    }

    // STORE RECENTLY VIEWED PRODUCT
    public function recently_viewed_store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'ip_address' => 'required|ip',
        ]);

        if ($validate->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validate->errors()->first()
            ], 400);
        }

        if ($request->user_id && !empty($request->user_id)) {
            $recentlyViewedByIp = RecentlyViewed::where('ip_address', $request->ip_address)->where('user_id', null)->get();
            if ($recentlyViewedByIp->count() > 0) {
                foreach ($recentlyViewedByIp as $viewed) {
                    $viewed->user_id = $request->user_id;
                    $viewed->save();
                }
            }
            $recentlyViewed = RecentlyViewed::where('user_id', $request->user_id)
                ->where('product_id', $request->product_id)
                ->first();
            if (empty($recentlyViewed)) {
                $recentlyViewed = new RecentlyViewed();
                $recentlyViewed->user_id = $request->user_id;
                $recentlyViewed->product_id = $request->product_id;
                $recentlyViewed->ip_address = $request->ip_address;
                $recentlyViewed->save();
            }

            $this->trimUserHistory($request->user_id);
        } else {
            $recentlyViewed = RecentlyViewed::where('ip_address', $request->ip_address)
                ->where('product_id', $request->product_id)
                ->first();
            if (empty($recentlyViewed)) {
                $recentlyViewed = new RecentlyViewed();
                $recentlyViewed->ip_address = $request->ip_address;
                $recentlyViewed->product_id = $request->product_id;
                $recentlyViewed->save();
            }
        }
        return response()->json([
            'success' => true,
            'message' => 'Product added to recently viewed successfully.'
        ]);
    }

    public function recently_viewed_list(Request $request)
    {
        $userId = $request->user_id;
        $ipAddress = $request->ip_address;

        if ($userId && !empty($userId)) {
            $recentlyViewed = RecentlyViewed::where('user_id', $userId)
                ->orderByDesc('updated_at')
                ->get();
        } else {
            $recentlyViewed = RecentlyViewed::where('ip_address', $ipAddress)
                ->orderByDesc('updated_at')
                ->get();
        }

        $productIds = $recentlyViewed->pluck('product_id')->toArray();
        $products = Product::whereIn('id', $productIds)->get();

        $productsData = array();
        if (!$products->isEmpty()) {
            foreach ($products as $product) {
                $productData = [
                    'id' => $product->id,
                    'product_title' => $product->product_title,
                    'product_short_description' => $product->product_short_description,
                    'product_thumbail' => media_url('uploads/' . $product->product_thumbail),
                    'saleprice' => 0, // Default value if no variant found
                ];

                $variant = ProductVariant::where('product_id', $product->id)
                    ->where('product_price_enable', 1)
                    ->orderBy('id', 'desc')
                    ->first();

                if ($variant) {
                    $productData['saleprice'] = round($variant->product_varient_price, 0);
                }

                $productsData[] = $productData;
            }
        }

        return response()->json([
            'success' => true,
            'data' => $productsData
        ]);
    }
}
