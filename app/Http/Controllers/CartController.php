<?php
namespace App\Http\Controllers;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Inertia\Inertia;
class CartController extends Controller
{
    public function checkoutCart(){
        return Inertia::render('CheckoutCart');
    }
    private function getUserCart(){
        return Cart::with(['items.product','items.variant'])->firstOrCreate([
            'user_id' => auth()->id()
        ]);
    }
    public function getCart(){
        $cart = $this->getUserCart();
        return response()->json([
            'items' => $cart->items->map(function ($item) {
                $product = $item->product;
                $variant = $item->variant;
                return [
                    'product_id' => $item->product_id,
                    'slug' => $product->slug,
                    'variant_id' => $item->variant_id,
                    'title' => $product->title,
                    'image' => $product->main_image,
                    'price' => $variant?->price ?? $product->price,
                    'finalPrice' => ($variant?->price ?? $product->price)
                        - (($variant?->price ?? $product->price) * $product->discount / 100),
                    'color' => $variant?->color_name,
                    'size' => $variant?->size,
                    'quantity' => $item->quantity,
                ];
            }),
        ]);
    }
    public function mergeCart(Request $request){
        $cart = $this->getUserCart();
        $items = $request->input('items', []);
        foreach ($items as $item) {
            $productId = $item['product_id'];
            $variantId = $item['variant_id'] ?? null;
            $qty = $item['quantity'] ?? 1;
            $existing = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $productId)
                ->where('variant_id', $variantId)
                ->first();
            if ($existing) {
                $existing->quantity += $qty;
                $existing->save();
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $productId,
                    'variant_id' => $variantId,
                    'quantity' => $qty,
                ]);
            }
        }
        return response()->json([
            'message' => 'سبد خرید با موفقیت ادغام شد'
        ]);
    }
    public function addCart(Request $request){
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'nullable|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);
        $cart = $this->getUserCart();
        $product_id = $request->input('product_id');
        $variant_id = $request->input('variant_id');
        $qty = $request->input('quantity');
        $product = Product::findOrFail($product_id);
        if ($product->stock < $qty) {
            return response()->json([
                'message' => 'موجودی محصول کافی نیست.'
            ], 422);
        }
        $existing = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product_id)
            ->where('variant_id', $variant_id)
            ->first();
        if ($existing) {
            $existing->quantity += $qty;
            $existing->save();
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product_id,
                'variant_id' => $variant_id,
                'quantity' => $qty,
            ]);
        }
    }
    public function deleteOnce(Request $request){
        $cart = $this->getUserCart();
        $variantId = $request->variant_id ?? null;
        $query = CartItem::query()->where('cart_id', $cart->id)
            ->where('product_id',$request->product_id);
        if ($variantId !== null) {
            $query->where('variant_id', $variantId);
        } else {
            $query->whereNull('variant_id');
        }
        $query->delete();
    }
    public function updateCartItemQuantity(Request $request){
        $cart = $this->getUserCart();
        $variantId = $request->variant_id ?? null;
        $query = CartItem::query()->where('cart_id', $cart->id)
            ->where('product_id',$request->product_id);
        if ($variantId !== null) {
            $query->where('variant_id', $variantId);
        } else {
            $query->whereNull('variant_id');
        }
        $item = $query->firstOrFail();
        if ($item->product->stock < $request->quantity) {
            return response()->json([
                'message' => 'موجودی محصول کافی نیست.'
            ], 422);
        }
        $query->update([
            'quantity' => $request->quantity
        ]);
    }
    public function clearCart(){
        $cart = $this->getUserCart();
        $cart->items()->delete();
    }
    public function checkoutShippingPage(){
        $addresses = auth()->user()->addresses()->get();
        return Inertia::render('CheckoutShipping',[
            'addresses' => $addresses,
            'address' => session('checkout_address_id')
        ]);
    }
    public function selectAddress(Request $request){
        $validated = $request->validate([
            'checkout_address_id' => 'required|integer|exists:shipping_addresses,id',
        ]);
        $address = auth()->user()
            ->addresses()
            ->findOrFail($validated['checkout_address_id']);
        session()->put('checkout_address_id', $address->id);
    }
    public function checkoutPaymentPage(){
        return Inertia::render('CheckoutPayment');
    }
    public function storeOrder(Request $request){
        $cart = $this->getUserCart();
        $checkoutAddressId = session('checkout_address_id');
        if ($cart->items->isEmpty() || $checkoutAddressId === null){
            return redirect()->route('checkout-shipping')->with('error','لطفا یک آدرس انتخاب کنید');
        }
        $result = DB::transaction(function () use ($cart,$checkoutAddressId) {
            $totalPrice = 0;
            $totalDiscount = 0;
            $orderItems = [];
            foreach ($cart->items as $item) {
                if ($item->product->stock < $item->quantity) {
                    return redirect()
                        ->route('checkout-cart')
                        ->with('error', 'موجودی یکی از محصولات کافی نیست.');
                }
                $price = $item->variant_id
                    ? $item->variant->price
                    : $item->product->price;
                $itemTotal = $price * $item->quantity;
                $itemDiscountAmount = $itemTotal * $item->product->discount / 100;
                $totalPrice += $itemTotal;
                $totalDiscount += $itemDiscountAmount;
                $orderItems[] = [
                    'product_id' => $item->product_id,
                    'variant_id' => $item->variant_id,
                    'quantity' => $item->quantity,
                    'price' => $price,
                    'discount_amount' => $itemDiscountAmount,
                ];
            }
            $amount = $totalPrice - $totalDiscount;
            $shippingCost = $amount >= 5000000 ? 0 : 80000;
            $amount += $shippingCost;
            $order = Order::create([
                'user_id' => auth()->id(),
                'total_price' => $totalPrice,
                'discount_amount' => $totalDiscount,
                'amount' => $amount,
                'shipping_address_id' => $checkoutAddressId,
                'expires_at' => now()->addHour(),
            ]);
            foreach ($orderItems as $orderItem) {
                $order->orderItems()->create([
                    'product_id' => $orderItem['product_id'],
                    'variant_id' => $orderItem['variant_id'],
                    'quantity' => $orderItem['quantity'],
                    'price' => $orderItem['price'],
                    'discount_amount' => $orderItem['discount_amount'],
                ]);
            }
            return $order;
        });
        $response = Http::post(
            config('services.zarinpal.base_url').'pg/v4/payment/request.json',
            [
                'merchant_id' => config('services.zarinpal.merchant_id'),
                'amount' => $result->amount,
                'callback_url' => route('payment-verify'),
                'description' => 'تست پرداخت سفارش',
                'currency' => 'IRT',
                'metadata' => [
                        'order_id' => (string) $result->id,
                ]
            ]
        );
        $data = $response->json();
        if ($data['data']['code'] != 100) throw new Exception();
        $result->update([
            'authority' => $data['data']['authority'],
        ]);
        session()->forget('checkout_address_id');
        $cart->items()->delete();
        return Inertia::location(config('services.zarinpal.base_url').'pg/StartPay/'.$data['data']["authority"]);
    }
    public function verify(Request $request){
        $status = $request->query('Status');
        $authority = $request->query('Authority');
        $order = Order::with([
            'orderItems.product',
            'orderItems.variant',
        ])->where('authority',$authority)->firstOrFail();
        if($status !== 'OK'){
            return Inertia::render('PaymentFailed',['order' => $order]);
        }
        if ($order->payment_status === 'paid') {
            return Inertia::render('PaymentSuccess', ['order' => $order]);
        }
        $response = Http::post(
            config('services.zarinpal.base_url').'pg/v4/payment/verify.json',
            [
                'merchant_id' => config('services.zarinpal.merchant_id'),
                'amount' => $order->amount,
                'authority' => $order->authority,
            ]
        );
        $data = $response->json();
        if(!empty($data['errors'])) return Inertia::render('PaymentFailed',['order' => $order]);
        if($data['data']['code'] == 100 || $data['data']['code'] == 101){
            DB::transaction(function () use ($order, $data) {
                $order->update([
                    'payment_status' => 'paid',
                    'ref_id' => $data['data']['ref_id'],
                    'paid_at' => now(),
                ]);
                foreach ($order->orderItems as $item) {
                    if ($item->product->stock < $item->quantity) {
                        return Inertia::render('PaymentFailed', [
                            'order' => $order,
                        ]);
                    }
                    if ($item->variant_id) {
                        $item->variant->decrement('stock', $item->quantity);
                        $item->product->decrement('stock', $item->quantity);
                    } else {
                        $item->product->decrement('stock', $item->quantity);
                    }
                }
            });
            return Inertia::render('PaymentSuccess', ['order' => $order]);
        }
        return Inertia::render('PaymentFailed',['order' => $order]);
    }
}
