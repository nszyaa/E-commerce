<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::with('items.book')
            ->where('user_id', auth()->id())
            ->first();

        return view('cart.index', compact('cart'));
    }

    public function add($bookId)
    {
        $user = auth()->user();
        $book = Book::findOrFail($bookId);

        if ($book->stock < 1) {
            return redirect()->back()->with('error', 'Stok buku habis');
        }

        $cart = Cart::firstOrCreate([
            'user_id' => $user->id
        ]);

        $item = CartItem::where('cart_id', $cart->id)
            ->where('book_id', $bookId)
            ->first();

        if ($item) {

            if ($item->quantity >= $book->stock) {
                return redirect()->back()
                    ->with('error', 'Jumlah melebihi stok tersedia');
            }

            $item->increment('quantity');

        } else {

            CartItem::create([
                'cart_id' => $cart->id,
                'book_id' => $bookId,
                'quantity' => 1
            ]);
        }

        return redirect()->back()->with('success', 'Buku ditambahkan ke keranjang');
    }

    public function remove($id)
    {
        $item = CartItem::findOrFail($id);

        if ($item->cart->user_id !== auth()->id()) {
            abort(403);
        }

        $item->delete();

        return redirect()->back()->with('success', 'Item dihapus dari keranjang');
    }

        public function updateQuantity(Request $request, $id)
    {
        $item = CartItem::findOrFail($id);

        if ($item->cart->user_id !== auth()->id()) {
            abort(403);
        }

        $book = $item->book;
        $action = $request->input('action');

        if ($action === 'increase') {

            if ($item->quantity >= $book->stock) {
                return redirect()->back()
                    ->with('error', 'Jumlah melebihi stok tersedia');
            }

            $item->increment('quantity');
        }

        if ($action === 'decrease') {
            if ($item->quantity > 1) {
                $item->decrement('quantity');
            } else {
                $item->delete();
            }
        }

        return redirect()->back();
    }

    public function checkout()
    {
        $cart = Cart::with('items.book')
            ->where('user_id', auth()->id())
            ->first();

        if (!$cart || $cart->items->count() == 0) {
            return redirect()->back()->with('error', 'Keranjang kosong');
        }

        DB::beginTransaction();

        try {

            $total = 0;

            // ✅ Validasi stok + hitung total
            foreach ($cart->items as $item) {

                $book = $item->book;

                if (!$book) {
                    throw new \Exception('Buku tidak ditemukan');
                }

                if ($book->stock < $item->quantity) {
                    throw new \Exception('Stok buku "' . $book->title . '" tidak mencukupi');
                }

                $total += $book->price * $item->quantity;
            }

            // ✅ Buat order (status otomatis pending)
            $order = Order::create([
                'user_id' => auth()->id(),
                'total_price' => $total,
                'status' => 'pending'
            ]);

            // ✅ Simpan order item + kurangi stok
            foreach ($cart->items as $item) {

                $book = $item->book;

                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $book->id,
                    'quantity' => $item->quantity,
                    'price' => $book->price
                ]);

                $book->decrement('stock', $item->quantity);
            }

            // ✅ Kosongkan cart
            $cart->items()->delete();

            DB::commit();

            return redirect()->route('cart.index')
                ->with('success', 'Checkout berhasil');

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    public function orders()
    {
        $orders = Order::with('items.book')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function orderDetail($id)
    {
        $order = Order::with('items.book')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    // 🔥 Admin Only
    public function updateOrder($id)
    {
        $order = Order::findOrFail($id);

        $order->status = 'completed';
        $order->save();

        return redirect()->back();
    }
}