<?php

namespace Database\Seeders;

use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@inventaris.test'],
            [
                'name' => 'Admin Inventaris',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        $user = User::updateOrCreate(
            ['email' => 'user@inventaris.test'],
            [
                'name' => 'Budi Peminjam',
                'role' => 'user',
                'password' => Hash::make('password'),
            ]
        );

        $elektronik = Category::firstOrCreate(
            ['name' => 'Elektronik'],
            ['description' => 'Perangkat komputer, proyektor, dan kelistrikan']
        );

        $audiovisual = Category::firstOrCreate(
            ['name' => 'Audio Visual'],
            ['description' => 'Kamera, mikrofon, tripod, dan perlengkapan dokumentasi']
        );

        $perlengkapan = Category::firstOrCreate(
            ['name' => 'Perlengkapan'],
            ['description' => 'Kabel, tas perangkat, dan aksesoris pendukung']
        );

        $proyektor = Item::firstOrCreate(
            ['code' => 'INV-2026-001'],
            [
                'category_id' => $elektronik->id,
                'name' => 'Proyektor Epson EB-X500',
                'description' => 'Termasuk kabel HDMI, kabel power, dan tas proyektor',
                'stock' => 3,
                'condition' => 'baik',
            ]
        );

        $kamera = Item::firstOrCreate(
            ['code' => 'INV-2026-002'],
            [
                'category_id' => $audiovisual->id,
                'name' => 'Kamera Canon EOS M50',
                'description' => 'Lensa kit 15-45mm, baterai cadangan, dan SD Card 64GB',
                'stock' => 2,
                'condition' => 'baik',
            ]
        );

        Item::firstOrCreate(
            ['code' => 'INV-2026-003'],
            [
                'category_id' => $perlengkapan->id,
                'name' => 'Kabel HDMI 10 Meter',
                'description' => 'Kabel HDMI Braided High-Speed',
                'stock' => 5,
                'condition' => 'baik',
            ]
        );

        if (Borrowing::count() === 0) {
            // Contoh 1: Peminjaman yang sudah disetujui dan sedang dipinjam
            Borrowing::create([
                'item_id' => $proyektor->id,
                'user_id' => $user->id,
                'borrower_name' => $user->name,
                'borrower_contact' => '081234567890',
                'quantity' => 1,
                'borrow_date' => now()->subDays(1)->toDateString(),
                'due_date' => now()->addDays(2)->toDateString(),
                'status' => 'dipinjam',
                'notes' => 'Digunakan untuk presentasi kegiatan seminar',
            ]);
            $proyektor->decrement('stock', 1);

            // Contoh 2: Pengajuan baru dari user yang menunggu persetujuan admin
            Borrowing::create([
                'item_id' => $kamera->id,
                'user_id' => $user->id,
                'borrower_name' => $user->name,
                'borrower_contact' => '081234567890',
                'quantity' => 1,
                'borrow_date' => now()->toDateString(),
                'due_date' => now()->addDays(3)->toDateString(),
                'status' => 'pending',
                'notes' => 'Dokumentasi kegiatan praktikum kampus',
            ]);
        }
    }
}
