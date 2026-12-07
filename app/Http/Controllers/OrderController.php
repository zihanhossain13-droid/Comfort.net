<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:120',
            'email' => 'nullable|email|max:190',
            'country_code' => ['nullable', 'regex:/^\+[0-9]{1,4}$/'],
            // Local part of the phone number: digits only, never more than 11 digits.
            'phone' => ['required', 'regex:/^[0-9]{6,11}$/'],
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:120',
            'area' => 'required|string|max:120',
            'postal_code' => 'required|string|max:20',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'buy_now' => 'nullable|boolean',
        ], [
            'phone.regex' => 'Phone number must be 6 to 11 digits (numbers only).',
            'country_code.regex' => 'Please select a valid country code.',
        ]);

        $fullPhone = trim(($data['country_code'] ?? '+880') . ' ' . $data['phone']);

        return DB::transaction(function () use ($data, $fullPhone) {
            $total = 0;
            $lines = [];

            foreach ($data['items'] as $line) {
                $product = Product::where('is_active', true)->findOrFail($line['product_id']);

                if ($product->stock !== null && $product->stock < $line['quantity']) {
                    abort(422, 'Insufficient stock for ' . $product->name);
                }

                $originalPrice = (float) $product->price;

$discountPercentage = min(
    100,
    max(0, (float) ($product->discount_percentage ?? 0))
);

$unitPrice = round(
    $originalPrice * (1 - ($discountPercentage / 100)),
    2
);

$subtotal = round($unitPrice * $line['quantity'], 2);

$total += $subtotal;

$lines[] = [
    $product,
    $line['quantity'],
    $unitPrice,
    $subtotal
];
            }

            $order = Order::create([
                'customer_name' => $data['customer_name'],
                // Some databases still have orders.email as NOT NULL, so store '' when no email is given.
                'email' => $data['email'] ?? '',
                'phone' => $fullPhone,
                'address' => $data['address'],
                'city' => $data['city'],
                'area' => $data['area'],
                'postal_code' => $data['postal_code'],
                'access_token' => Str::random(48),
                'total' => $total,
                'status' => 'pending',
                'payment_method' => 'Cash on Delivery',
                'user_id' => auth()->id(),
            ]);

          
foreach ($lines as [$product, $quantity, $unitPrice, $subtotal]) {
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => $quantity,
        'unit_price' => $unitPrice,
        'subtotal' => $subtotal,
    ]);

    // Reduce stock only once for each ordered product.
    if ($product->stock !== null) {
        $product->decrement('stock', $quantity);
    }
}


            // Buy Now orders a single product and must not empty the cart.
            if (auth()->check() && empty($data['buy_now'])) {
                \App\Models\CartItem::where('user_id', auth()->id())->delete();
            }

            // access_token is hidden everywhere else; the buyer's browser keeps it
            // so a guest can open "My Orders" without an account.
            return response()->json($order->load('items')->makeVisible('access_token'), 201);
        });
    }

    public function show(Order $order)
    {
        if (auth()->check() && $order->user_id && (int) $order->user_id !== (int) auth()->id()) {
            abort(403);
        }

        return $order->load('items');
    }

    public function mine(Request $request)
    {
        return Order::with('items.product')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(20);
    }

    /**
     * Guest order history: the browser sends the [id, token] pairs it saved when
     * each order was placed. Only orders whose token matches are returned.
     */
    public function lookup(Request $request)
    {
        $data = $request->validate([
            'orders' => 'required|array|min:1|max:50',
            'orders.*.id' => 'required|integer',
            'orders.*.token' => 'required|string|max:64',
        ]);

        $orders = collect($data['orders'])->map(function ($ref) {
            return Order::with('items.product')
                ->where('id', $ref['id'])
                ->where('access_token', $ref['token'])
                ->first();
        })->filter()->sortByDesc('created_at')->values();

        return response()->json($orders);
    }
}
