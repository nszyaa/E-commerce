<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
        public function index()
    {
        $books = Book::latest()->paginate(10); //Ngambil semua data dari tabel books
        return view('books.index', compact('books')); //Ngirim ke view
    }

    public function create() //Buat nambahin
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        // Menyimpan data dari form ke database
        Book::create($request->all());

        // Setelah simpan, balikkan ke halaman daftar buku
        return redirect()->route('books.index');
    }

    public function edit($id) //Buat edit
    {
        $book = Book::findOrFail($id);
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, $id) //Buat update
    {
        $book = Book::findOrFail($id);
        $book->update($request->all());

        return redirect()->route('books.index');
    }

    public function destroy($id) //Buat hapus
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('books.index');
    }

    public function show($id) {
    $book = \App\Models\Book::findOrFail($id);
    return view('books.show', compact('book'));
}

}
