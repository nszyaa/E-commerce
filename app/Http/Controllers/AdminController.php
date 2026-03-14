<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use App\Models\Book;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB; // <--- WAJIB ADA BARIS INI


class AdminController extends Controller
{
public function dashboard()
{
    $totalBooks = \App\Models\Book::count();
    $totalUsers = \App\Models\User::count();
    $totalOrders = \App\Models\Order::count();
    // Revenue tetep hitung yang completed aja biar akurat
    $totalRevenue = \App\Models\Order::where('status', 'completed')->sum('total_price');

    $latestOrders = \App\Models\Order::with('user')
        ->latest()
        ->take(5)
        ->get();

    // FIX GRAFIK: Hanya ambil status 'completed' agar angka akurat & tidak ketinggian
        // Kita batasi juga 7 hari terakhir biar grafik gak kepanjangan
        $salesData = Order::where('status', 'completed')
            ->select([
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_price) as total')
            ])
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->take(7) 
            ->get();    
                
        return view('admin.dashboard', compact(
            'totalBooks',
            'totalUsers',
            'totalOrders',
            'totalRevenue',
            'latestOrders',
            'salesData'
        ));
    }


    public function orders(Request $request)
    {
        $query = \App\Models\Order::with('user')->latest();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(10);

        return view('admin.orders', compact('orders'));
    }

    public function showOrder($id)
    {
        $order = \App\Models\Order::with('user', 'items.book')
            ->findOrFail($id);

        return view('admin.order-detail', compact('order'));
    }

    // GANTI fungsi updateOrder lama kamu dengan ini:
    public function updateOrder(Request $request, $id)
    {
        // Cari ordernya
        $order = Order::findOrFail($id);

        // Validasi input status dari form
        $request->validate([
            'status' => 'required|in:pending,paid,shipped,completed,cancelled'
        ]);

        // Simpan status baru
        $order->status = $request->status;
        $order->save();

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

// Hapus fungsi updateStatus() jika ada, biar tidak bingung karena rute kamu mengarah ke updateOrder


    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,paid,shipped,completed,cancelled'
        ]);

        $order->status = $request->status;
        $order->save();

        return redirect()->back()->with('success', 'Status berhasil diperbarui');
    }

    public function books()
    {
        $books = Book::latest()->paginate(9); // bukan get()
        return view('books.index', compact('books'));
    }

    public function createBook()
    {
        return view('books.create');
    }

    public function storeBook(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
            'stock' => 'required|integer|min:0', // Tambahkan validasi stok
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('books', 'public');
        }

        Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'price' => $request->price,
            'description' => $request->description,
            'stock' => $request->stock, // WAJIB ada baris ini!
            'image' => $imagePath
        ]);

        return redirect()->route('admin.books')->with('success', 'Book added!');
    }

    public function destroyBook($id)
    {
        // 1. Cari bukunya
        $book = Book::findOrFail($id);

        // 2. Hapus gambar dari folder storage jika ada
        if ($book->image) {
            Storage::disk('public')->delete($book->image);
        }

        // 3. Hapus data dari database
        $book->delete();

        // 4. Balik ke halaman daftar buku
        return redirect()->route('admin.books')->with('success', 'Buku berhasil dihapus!');
    }

        public function editBook($id)
    {
        $book = Book::findOrFail($id);
        // Kita arahkan ke view 'books.edit'
        return view('books.edit', compact('book'));
    }

    public function updateBook(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $data = [
            'title' => $request->title,
            'author' => $request->author,
            'price' => $request->price,
            'description' => $request->description,
            'stock' => $request->stock,
        ];

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($book->image) {
                Storage::disk('public')->delete($book->image);
            }
            $data['image'] = $request->file('image')->store('books', 'public');
        }

        $book->update($data);

        return redirect()->route('admin.books')->with('success', 'Buku berhasil diperbarui!');
    }


        public function destroyOrder($id)
    {
        $order = Order::findOrFail($id);
        
        // Hapus order (jika ada relasi item, pastikan database sudah set onDelete cascade)
        $order->delete();

        return redirect()->route('admin.orders')->with('success', 'Pesanan berhasil dihapus selamanya!');
    }

        public function users()
    {
        $users = \App\Models\User::latest()->paginate(10);
        return view('admin.users', compact('users'));
    }

    public function destroyUser($id)
    {
        $user = \App\Models\User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Gak bisa hapus diri sendiri!');
        }
        $user->delete();
        return redirect()->back()->with('success', 'User berhasil dihapus!');
    }

    public function updateUserRole(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);
        $user->role = $user->role === 'admin' ? 'user' : 'admin';
        $user->save();

        return redirect()->back()->with('success', 'Role user berhasil diubah!');
    }

}