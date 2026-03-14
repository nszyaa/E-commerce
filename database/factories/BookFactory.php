<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
        public function definition(): array
{
    $daftarJudul = [
        'Laskar Pelangi', 'Bumi Manusia', 'Filosofi Kopi', 'Negeri 5 Menara', 
        'Perahu Kertas', 'Sang Pemimpi', 'Pulang', 'Laut Bercerita', 
        'Dilan 1990', 'Garis Waktu', 'Ayat-Ayat Cinta', 'Rumah Kaca',
        'Anak Semua Bangsa', 'Jejak Langkah', 'Cantik Itu Luka', 'Hujan',
        'Ronggeng Dukuh Paruk', 'Tenggelamnya Kapal Van der Wijck'
    ];

    $prefix = ['Kisah', 'Misteri', 'Catatan', 'Rahasia', 'Petualangan', 'Memoar'];

    return [
        // Gak pake unique() lagi, tapi kita kreasikan biar beda tiap baris
        'title' => fake()->randomElement($prefix) . ' ' . fake()->randomElement($daftarJudul), 
        'author' => fake()->name(),
        'price' => fake()->numberBetween(45000, 150000),
        'stock' => fake()->numberBetween(5, 100),
        'description' => 'Sebuah karya sastra yang mendalam tentang kehidupan.',
        'image' => null,
    ];
}

}
