<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Post;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin awal -- SEGERA GANTI kata sandinya setelah login pertama.
        $admin = User::firstOrNew(['email' => 'admin@aerustudio.com']);
        $admin->forceFill([
            'name' => 'Admin Aeru Studio', 'phone' => '081234567890',
            'password' => 'ganti-password-ini', 'is_admin' => true,
        ])->save();

        $cat = [
            'mens'        => Category::create(['name' => 'Pria',    'slug' => 'mens',        'sort_order' => 1, 'description' => 'Jelajahi koleksi eksklusif pakaian dan aksesori pria kami.']),
            'womens'      => Category::create(['name' => 'Wanita',  'slug' => 'womens',      'sort_order' => 2, 'description' => 'Jelajahi koleksi eksklusif pakaian dan aksesori wanita kami.']),
            'accessories' => Category::create(['name' => 'Aksesori', 'slug' => 'accessories', 'sort_order' => 3, 'description' => 'Jam tangan, bola, dan perlengkapan olahraga pilihan.']),
        ];

        $deskripsi = "Your Arsenal pride just got cooler. Designed in collaboration with London-based, Italian-inspired streetwear brand Aries, the Arsenal x Aries Bolt T-shirt is the dream t-shirt you've been waiting for.";
        $detail = [
            'Heat-applied reflective retro cannon and Highbury-inspired temple graphics at chest',
            'Heat-applied reflective Aries slogan on the front',
            'Tonal bolt stripes pattern',
            'Regular, unisex fit',
            'For men, we recommend sizing up from your usual Arsenal size',
            'Our male model (6\' 1") wears a size Large and has a 34.5" chest, 28.5" waist',
            'Our female model (5\' 9") wears a size Small and has a 32" bust, 28" waist',
        ];

        // [nama, harga, label, jenis, kategori] -- data produk asli dari website lama
        $produk = [
            ['Home Jersey 24/25', 500000, 'New', 'Sports', 'mens'],
            ['Running Shoes', 700000, 'Best Seller', 'Sports', 'mens'],
            ['Football', 300000, 'New', 'Sports', 'accessories'],
            ['Sports Watch', 1500000, 'New', 'Sports', 'accessories'],
            ['Basketball', 350000, 'New', 'Sports', 'accessories'],
            ['T-Shirt Fashion', 250000, 'New', 'Fashion', 'mens'],
            ['Casual Sneakers', 450000, 'Best Seller', 'Fashion', 'mens'],
            ['Jeans', 300000, 'New', 'Fashion', 'mens'],
            ['Hoodie', 500000, 'New', 'Fashion', 'mens'],
            ['Shirt', 400000, 'Best Seller', 'Fashion', 'mens'],
            ['Away Jersey 24/25', 500000, 'New', 'Sports', 'mens'],
            ['Shoes', 700000, 'Best Seller', 'Sports', 'mens'],
            ['Football Shirt', 300000, 'New', 'Sports', 'mens'],
            ['Sports Watch 1', 1500000, 'New', 'Sports', 'accessories'],
            ['Basketball v1', 350000, 'New', 'Sports', 'accessories'],
            ['T-Shirt Fashion', 250000, 'New', 'Fashion', 'womens'],
            ['Casual Sneakers', 450000, 'Best Seller', 'Fashion', 'womens'],
            ['Suits', 300000, 'New', 'Fashion', 'mens'],
            ['Jacket', 500000, 'New', 'Fashion', 'womens'],
            ['Dress', 400000, 'Best Seller', 'Fashion', 'womens'],
        ];

        foreach ($produk as $i => [$nama, $harga, $label, $jenis, $kat]) {
            $slug = Str::slug($nama);
            if (Product::where('slug', $slug)->exists()) {
                $slug .= '-' . ($i + 1);
            }
            Product::create([
                'category_id' => $cat[$kat]->id, 'name' => $nama, 'slug' => $slug, 'type' => $jenis,
                'badge' => $label, 'price' => $harga, 'stock' => 15,
                'description' => $deskripsi, 'details' => $detail,
                'color' => 'Red', 'product_code' => 'U06' . (692 + $i), 'material' => '100% polyester',
                'is_special' => in_array($i, [0, 3, 10, 19], true),
            ]);
        }

        foreach ([
            ['Rina Maharani', 'Jakarta', 5, 'Kualitas jersey-nya bagus banget, bahannya adem dan jahitannya rapi. Proses pesan lewat WhatsApp juga cepat dan ramah.'],
            ['Dimas Pratama', 'Bandung', 5, 'Desainnya beda dari yang lain. Pengiriman cepat dan barang sesuai foto. Pasti repeat order.'],
            ['Salsabila Putri', 'Bekasi', 4, 'Hoodie-nya nyaman dipakai, ukuran pas sesuai size chart. Admin responsif waktu saya tanya stok.'],
            ['Kevin Anggara', 'Surabaya', 5, 'Sneakers-nya keren dan ringan. Packing aman, sampai dengan kondisi sempurna.'],
        ] as [$nama, $kota, $rating, $isi]) {
            Testimonial::create(['name' => $nama, 'city' => $kota, 'rating' => $rating, 'body' => $isi, 'is_published' => true]);
        }

        foreach ([
            ['Koleksi Sport 24/25 Telah Hadir', 'news', 'Jersey Home dan Away musim 24/25 kini tersedia dalam jumlah terbatas.', 'Aeru Studio resmi meluncurkan Sport Collection untuk musim 24/25. Tersedia jersey Home dan Away dengan desain eksklusif dalam jumlah terbatas. Pesan sekarang melalui website dan selesaikan pembayaran lewat WhatsApp.'],
            ['Pop-up Store Aeru Studio', 'event', 'Kunjungi pop-up store kami dan coba langsung koleksi terbaru.', 'Nantikan pop-up store Aeru Studio. Ikuti Instagram @aeru.studio untuk informasi tanggal dan lokasi terbaru.'],
            ['Diskon 10% Pembelian Pertama', 'promo', 'Gunakan kode AERU10 untuk pembelian pertamamu.', 'Gunakan kode kupon AERU10 di halaman keranjang untuk mendapat diskon 10% dengan minimal belanja Rp 300.000. Berlaku selama persediaan kupon masih ada.'],
        ] as [$judul, $tipe, $ringkas, $isi]) {
            Post::create(['title' => $judul, 'slug' => Str::slug($judul), 'type' => $tipe, 'excerpt' => $ringkas, 'body' => $isi, 'published_at' => now()]);
        }

        Coupon::create(['code' => 'AERU10', 'type' => 'percent', 'value' => 10, 'min_subtotal' => 300000]);
        Coupon::create(['code' => 'HEMAT50', 'type' => 'fixed', 'value' => 50000, 'min_subtotal' => 500000]);
    }
}
