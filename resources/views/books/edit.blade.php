<x-admin-layout>
    <x-slot:title>Edit Buku - {{ $book->title }}</x-slot:title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap');

        .pm-form-page { font-family: 'DM Sans', sans-serif; max-width: 780px; margin: 0 auto; }

        .pm-back {
            display: inline-flex; align-items: center; gap: 0.4rem;
            font-size: 0.75rem; font-weight: 600; letter-spacing: 0.07em; text-transform: uppercase;
            color: #a89e95; text-decoration: none; margin-bottom: 1.75rem; transition: color 0.2s;
        }
        .pm-back:hover { color: #c07d3a; }
        .pm-back:hover svg { transform: translateX(-3px); }
        .pm-back svg { transition: transform 0.2s; }

        .pm-page-header { margin-bottom: 1.75rem; }
        .pm-page-title-small { font-size: 0.65rem; letter-spacing: 0.12em; text-transform: uppercase; color: #b5a898; font-weight: 600; margin-bottom: 0.2rem; }
        .pm-page-title { font-family: 'Playfair Display', serif; font-size: 1.65rem; font-weight: 700; color: #1a1714; }
        .pm-page-title em { font-style: italic; color: #c07d3a; }

        /* Card */
        .pm-form-card { background: #fff; border: 1px solid #ede8e0; border-radius: 20px; overflow: hidden; }

        .pm-form-card-head {
            padding: 1rem 1.75rem; background: #faf7f3; border-bottom: 1px solid #ede8e0;
            font-size: 0.65rem; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: #b5a898;
        }

        .pm-form-body { padding: 1.75rem; }

        /* Grid */
        .pm-form-grid { display: grid; grid-template-columns: 1fr; gap: 1.25rem; }
        @media (min-width: 640px) { .pm-form-grid { grid-template-columns: 1fr 1fr; } }

        .pm-field-full { grid-column: 1 / -1; }

        .pm-label {
            display: block; font-size: 0.68rem; font-weight: 700;
            letter-spacing: 0.09em; text-transform: uppercase; color: #7a6f68; margin-bottom: 0.45rem;
        }

        .pm-input, .pm-textarea, .pm-select {
            width: 100%; padding: 0.7rem 1rem;
            border: 1.5px solid #e5dfd8; border-radius: 12px;
            background: #faf7f3; font-family: 'DM Sans', sans-serif;
            font-size: 0.88rem; color: #1a1714; outline: none;
            transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
        }
        .pm-input:focus, .pm-textarea:focus {
            border-color: #c07d3a; background: #fff;
            box-shadow: 0 0 0 3px rgba(192,125,58,0.10);
        }
        .pm-input::placeholder, .pm-textarea::placeholder { color: #c8c0b8; }
        .pm-textarea { resize: vertical; min-height: 110px; }

        /* File input */
        .pm-file-wrap {
            border: 1.5px dashed #ddd6cc; border-radius: 12px;
            padding: 1rem; background: #faf7f3; cursor: pointer; transition: border-color 0.2s;
        }
        .pm-file-wrap:hover { border-color: #c07d3a; }
        .pm-file-wrap input[type="file"] { width: 100%; font-size: 0.8rem; color: #7a6f68; cursor: pointer; }
        .pm-file-wrap input[type="file"]::file-selector-button {
            background: #f3f0eb; border: 1px solid #ddd6cc; border-radius: 8px;
            padding: 0.35rem 0.85rem; font-size: 0.72rem; font-weight: 600;
            letter-spacing: 0.06em; text-transform: uppercase; color: #5a5048;
            cursor: pointer; margin-right: 0.75rem; transition: background 0.2s;
        }
        .pm-file-wrap input[type="file"]::file-selector-button:hover { background: #ede8e0; }

        /* Preview */
        .pm-preview-label { font-size: 0.68rem; font-weight: 700; letter-spacing: 0.09em; text-transform: uppercase; color: #b5a898; margin-bottom: 0.6rem; display: block; }
        .pm-preview-img { height: 120px; width: auto; border-radius: 10px; border: 1px solid #ede8e0; box-shadow: 3px 3px 0 #ddd6cc; }
        .pm-preview-empty {
            height: 80px; width: 120px; background: #f3f0eb; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.68rem; color: #c9b89a; text-transform: uppercase; letter-spacing: 0.06em;
        }

        /* Sep */
        .pm-sep { height: 1px; background: #ede8e0; margin: 1.5rem 0; }

        /* Buttons */
        .pm-form-actions { display: flex; gap: 0.75rem; flex-wrap: wrap; }

        .pm-btn-submit {
            background: #1a1714; color: #faf7f3; border: none;
            padding: 0.75rem 2rem; border-radius: 12px;
            font-family: 'DM Sans', sans-serif; font-size: 0.78rem; font-weight: 700;
            letter-spacing: 0.08em; text-transform: uppercase; cursor: pointer;
            transition: background 0.2s, transform 0.15s; box-shadow: 0 4px 14px rgba(26,23,20,0.16);
        }
        .pm-btn-submit:hover { background: #3d3530; transform: translateY(-1px); }

        .pm-btn-cancel {
            background: #f3f0eb; color: #5a5048;
            padding: 0.75rem 1.5rem; border-radius: 12px;
            font-size: 0.78rem; font-weight: 700;
            letter-spacing: 0.08em; text-transform: uppercase;
            text-decoration: none; transition: background 0.2s;
        }
        .pm-btn-cancel:hover { background: #ede8e0; }
    </style>

    <div class="pm-form-page">

        <a href="{{ route('admin.books') }}" class="pm-back">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Buku
        </a>

        <div class="pm-page-header">
            <div class="pm-page-title-small">Admin · Katalog</div>
            <h1 class="pm-page-title">Edit Buku: <em>{{ $book->title }}</em></h1>
        </div>

        <div class="pm-form-card">
            <div class="pm-form-card-head">Data Buku</div>
            <div class="pm-form-body">

                <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="pm-form-grid">

                        {{-- Judul --}}
                        <div class="pm-field-full">
                            <label class="pm-label">Judul Buku</label>
                            <input type="text" name="title" value="{{ old('title', $book->title) }}" class="pm-input" required>
                        </div>

                        {{-- Penulis --}}
                        <div>
                            <label class="pm-label">Penulis</label>
                            <input type="text" name="author" value="{{ old('author', $book->author) }}" class="pm-input" required>
                        </div>

                        {{-- Stok --}}
                        <div>
                            <label class="pm-label">Stok</label>
                            <input type="number" name="stock" value="{{ old('stock', $book->stock) }}" class="pm-input" required>
                        </div>

                        {{-- Harga --}}
                        <div>
                            <label class="pm-label">Harga (Rp)</label>
                            <input type="number" name="price" value="{{ old('price', $book->price) }}" class="pm-input" required>
                        </div>

                        {{-- Gambar --}}
                        <div>
                            <label class="pm-label">Ganti Cover (Opsional)</label>
                            <div class="pm-file-wrap">
                                <input type="file" name="image">
                            </div>
                        </div>

                        {{-- Preview --}}
                        <div class="pm-field-full">
                            <span class="pm-preview-label">Cover Saat Ini</span>
                            @if($book->image)
                                <img src="{{ asset('storage/' . $book->image) }}" class="pm-preview-img" alt="Cover">
                            @else
                                <div class="pm-preview-empty">Tidak Ada</div>
                            @endif
                        </div>

                        {{-- Deskripsi --}}
                        <div class="pm-field-full">
                            <label class="pm-label">Deskripsi</label>
                            <textarea name="description" class="pm-textarea" required>{{ old('description', $book->description) }}</textarea>
                        </div>

                    </div>

                    <div class="pm-sep"></div>

                    <div class="pm-form-actions">
                        <button type="submit" class="pm-btn-submit">Simpan Perubahan</button>
                        <a href="{{ route('admin.books') }}" class="pm-btn-cancel">Batal</a>
                    </div>

                </form>
            </div>
        </div>

    </div>

</x-admin-layout>