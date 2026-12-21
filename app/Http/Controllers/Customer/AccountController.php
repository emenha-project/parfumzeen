<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $ordersQuery = Order::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhereRaw('LOWER(customer_email) = ?', [strtolower($user->email)]);
        });

        $stats = [
            'total_orders' => (clone $ordersQuery)->count(),
            'active_orders' => (clone $ordersQuery)->whereIn('order_status', ['pending', 'confirmed', 'packed', 'shipped', 'in_transit'])->count(),
            'delivered_orders' => (clone $ordersQuery)->where('order_status', 'delivered')->count(),
            'total_spent' => (clone $ordersQuery)->where('payment_status', 'paid')->sum('grand_total'),
        ];

        $recentOrders = (clone $ordersQuery)->with('items')->latest()->take(5)->get();

        return view('pages.account.dashboard', compact('user', 'stats', 'recentOrders'));
    }

    public function orders(Request $request)
    {
        $user = Auth::user();

        $query = Order::with('items.review')
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhereRaw('LOWER(customer_email) = ?', [strtolower($user->email)]);
            })
            ->latest();

        $status = $request->input('status');
        if ($status && in_array($status, ['pending', 'confirmed', 'packed', 'shipped', 'in_transit', 'delivered', 'cancelled'])) {
            $query->where('order_status', $status);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('pages.account.orders', compact('user', 'orders', 'status'));
    }

    public function showOrder(string $orderNumber)
    {
        $user = Auth::user();

        $order = Order::with(['items.product', 'items.review'])
            ->where('order_number', $orderNumber)
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhereRaw('LOWER(customer_email) = ?', [strtolower($user->email)]);
            })
            ->firstOrFail();

        // Ensure order is linked to user account for future queries
        if (!$order->user_id) {
            $order->update(['user_id' => $user->id]);
        }

        return view('pages.account.order-show', compact('user', 'order'));
    }

    public function storeReview(Request $request, string $orderNumber)
    {
        $user = Auth::user();

        $order = Order::with('items')
            ->where('order_number', $orderNumber)
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhereRaw('LOWER(customer_email) = ?', [strtolower($user->email)]);
            })
            ->firstOrFail();

        if ($order->order_status !== 'delivered') {
            return back()->with('error', 'Ulasan hanya dapat ditulis setelah pesanan diterima.');
        }

        $validated = $request->validate([
            'order_item_id' => ['required', 'integer'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'rating.required' => 'Pilih rating bintang terlebih dahulu.',
            'comment.required' => 'Tuliskan komentar ulasan Anda.',
            'comment.min' => 'Ulasan minimal 5 karakter.',
        ]);

        $orderItem = OrderItem::where('id', $validated['order_item_id'])
            ->where('order_id', $order->id)
            ->firstOrFail();

        if (!$orderItem->product_id) {
            return back()->with('error', 'Produk untuk item ini sudah tidak tersedia.');
        }

        $alreadyReviewed = Review::where('order_item_id', $orderItem->id)->exists();
        if ($alreadyReviewed) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk produk ini pada pesanan tersebut.');
        }

        Review::create([
            'product_id' => $orderItem->product_id,
            'user_id' => $user->id,
            'order_item_id' => $orderItem->id,
            'customer_name' => $user->name,
            'customer_city' => $order->customer_city ?? $user->city,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'is_verified_buyer' => true,
        ]);

        // Refresh product aggregate rating & review count
        $product = Product::find($orderItem->product_id);
        if ($product) {
            $avg = Review::where('product_id', $product->id)->avg('rating');
            $count = Review::where('product_id', $product->id)->count();
            $product->update([
                'rating' => round((float) $avg, 2),
                'reviews_count' => $count,
            ]);
        }

        return redirect()->route('account.orders.show', $order->order_number)
            ->with('success', 'Terima kasih! Ulasan Anda untuk ' . $orderItem->product_name . ' telah diterbitkan.');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('pages.account.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil & alamat pengiriman utama Anda berhasil disimpan.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Password saat ini tidak sesuai.',
            ]);
        }

        $user->update(['password' => $validated['password']]);

        return back()->with('success', 'Password akun Anda berhasil diperbarui.');
    }
}
