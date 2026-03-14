<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();                // id buku
            $table->string('title');     // judul buku
            $table->string('author');    // penulis
            $table->integer('price');    // harga
            $table->integer('stock');    // stok
            $table->text('description')->nullable(); // deskripsi (boleh kosong)
            $table->string('image')->nullable();
            $table->timestamps();        // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
