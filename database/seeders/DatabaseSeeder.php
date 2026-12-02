<?php

namespace Database\Seeders;

use App\Models\KitchenMenu;
use App\Models\KitchenUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $chef = KitchenUser::updateOrCreate(
            ['email' => 'admin@kitchensynch.id'],
            [
                'nama' => 'Chef Kitchen Synch',
                'tanggal_lahir' => '15 Mei 2002',
                'jenis_kelamin' => 'Pria',
                'nomor_hp' => '081234567890',
                'alamat' => 'Jl. Sudirman No. 10, Bengkalis - Riau',
                'password' => Hash::make('kitchen123'),
                'gambar' => 'chef_admin.png',
            ]
        );

        $barista = KitchenUser::updateOrCreate(
            ['email' => 'raka@kitchensynch.id'],
            [
                'nama' => 'Raka Pratama (Barista)',
                'tanggal_lahir' => '22 Agustus 2003',
                'jenis_kelamin' => 'Pria',
                'nomor_hp' => '085274472585',
                'alamat' => 'Jl. Ahmad Yani No. 24, Bengkalis - Riau',
                'password' => Hash::make('kitchen123'),
                'gambar' => 'kasir_demo.png',
            ]
        );

        $menus = [
            [
                'id_user' => $chef->id,
                'nama_jasa' => 'Nasi Goreng Spesial',
                'deskripsi_singkat' => 'Stasiun Penggorengan (FRY) • Est. 8 mnt • Rp 32.000',
                'uraian_deskripsi' => 'Nasi goreng bumbu rempah smoky dengan telur mata sapi, potongan ayam, kerupuk renyah, dan acar segar. Diproses cepat di Stasiun Penggorengan Kitchen-Synch.',
                'rating' => 5,
                'gambar' => 'nasi_goreng.png',
            ],
            [
                'id_user' => $chef->id,
                'nama_jasa' => 'Ayam Bakar Madu',
                'deskripsi_singkat' => 'Stasiun Panggangan (GRILL) • Est. 15 mnt • Rp 36.000',
                'uraian_deskripsi' => 'Ayam kampung ungkep dibakar dengan olesan madu kecap manis, disajikan hangat bersama lalapan segar dan sambal terasi khas Kitchen-Synch.',
                'rating' => 5,
                'gambar' => 'ayam_bakar.png',
            ],
            [
                'id_user' => $chef->id,
                'nama_jasa' => 'Ayam Geprek Sambal Bawang',
                'deskripsi_singkat' => 'Stasiun Penggorengan (FRY) • Est. 10 mnt • Rp 28.000',
                'uraian_deskripsi' => 'Ayam goreng krispi digeprek dengan sambal bawang pedas pilihan dan disajikan bersama nasi putih hangat.',
                'rating' => 5,
                'gambar' => 'ayam_geprek.png',
            ],
            [
                'id_user' => $chef->id,
                'nama_jasa' => 'Sate Ayam 10 Tusuk',
                'deskripsi_singkat' => 'Stasiun Panggangan (GRILL) • Est. 14 mnt • Rp 34.000',
                'uraian_deskripsi' => 'Sate dada ayam bakar arang dengan bumbu kacang kental, bawang merah iris, lontong/nasi, dan kecap manis.',
                'rating' => 4,
                'gambar' => 'sate_ayam.png',
            ],
            [
                'id_user' => $chef->id,
                'nama_jasa' => 'Ikan Gurame Bakar',
                'deskripsi_singkat' => 'Stasiun Panggangan (GRILL) • Est. 18 mnt • Rp 68.000',
                'uraian_deskripsi' => 'Gurame segar bakar bumbu jimbaran spesial untuk 2 porsi, cocok untuk makan bersama di area kafe Kitchen-Synch.',
                'rating' => 5,
                'gambar' => 'gurame_bakar.png',
            ],
            [
                'id_user' => $chef->id,
                'nama_jasa' => 'Mie Goreng Jawa',
                'deskripsi_singkat' => 'Stasiun Penggorengan (FRY) • Est. 7 mnt • Rp 27.000',
                'uraian_deskripsi' => 'Mie telur goreng kecap manis dengan sayuran segar, suwiran ayam kampung, dan taburan bawang goreng.',
                'rating' => 4,
                'gambar' => 'mie_goreng.png',
            ],
            [
                'id_user' => $barista->id,
                'nama_jasa' => 'Es Kopi Susu Gula Aren',
                'deskripsi_singkat' => 'Stasiun Minuman (BAR) • Est. 3 mnt • Rp 22.000',
                'uraian_deskripsi' => 'Espresso arabika pilihan dipadukan dengan susu segar creamy dan sirup gula aren murni. Rekomendasi cepat saji dari Stasiun Bar.',
                'rating' => 5,
                'gambar' => 'kopi_susu.png',
            ],
            [
                'id_user' => $barista->id,
                'nama_jasa' => 'Es Teh Manis',
                'deskripsi_singkat' => 'Stasiun Minuman (BAR) • Est. 2 mnt • Rp 8.000',
                'uraian_deskripsi' => 'Teh melati segar racikan khas disajikan dingin dengan es kristal. Beban stasiun ringan, siap dalam 2 menit.',
                'rating' => 5,
                'gambar' => 'es_teh.png',
            ],
        ];

        foreach ($menus as $menu) {
            KitchenMenu::updateOrCreate(
                ['nama_jasa' => $menu['nama_jasa']],
                $menu
            );
        }
    }
}
