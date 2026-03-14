<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kode factory HARUS ada di dalam sini
        \App\Models\Book::factory()->count(20)->create(); 
    }
}
