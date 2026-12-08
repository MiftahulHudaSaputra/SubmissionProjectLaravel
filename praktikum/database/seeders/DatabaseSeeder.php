<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Book;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
        Anggota::create(['nama' => 'Andi']);
        Anggota::create(['nama' => 'Budi']);
        Anggota::create(['nama' => 'Citra']);
        Book::create(['judul' => 'Pemrograman Web']);
        Book::create(['judul' => 'Basis Data']);
        Peminjaman::create(['anggota_id' => 1, 'book_id' => 1, 'tanggal_pinjam' => '2026-12-01']);
        Peminjaman::create(['anggota_id' => 1, 'book_id' => 2, 'tanggal_pinjam' => '2026-12-02']);
        Peminjaman::create(['anggota_id' => 2, 'book_id' => 2, 'tanggal_pinjam' => '2026-12-03']);
    }
}
