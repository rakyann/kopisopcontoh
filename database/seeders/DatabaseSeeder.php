<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            ['name' => 'Espresso & Signature', 'slug' => 'espresso-signature', 'sort_order' => 1],
            ['name' => 'Manual Brew', 'slug' => 'manual-brew', 'sort_order' => 2],
            ['name' => 'Non-Kopi', 'slug' => 'non-kopi', 'sort_order' => 3],
            ['name' => 'Makanan & Camilan', 'slug' => 'makanan-camilan', 'sort_order' => 4],
        ])->mapWithKeys(function (array $data) {
            $category = Category::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            return [$data['slug'] => $category->id];
        });

        $menuItems = [
            [
                'category_id' => $categories['espresso-signature'],
                'name' => 'Kopi Susu Arahpulang',
                'slug' => 'kopi-susu-arahpulang',
                'description' => 'Racikan klasik rumah kami yang memadukan double espresso house blend Arabika Jawa Barat dengan gula aren organik dan susu bertekstur lembut.',
                'tasting_notes' => 'Gula Aren Organik · Kacang Panggang · Krim Susu Lembut',
                'price' => 28000,
                'image' => '/images/menu-kopi-susu.jpg',
                'is_signature' => true,
                'is_seasonal' => false,
                'is_available' => true,
                'tags' => ['Best Seller', 'Iced / Hot', 'House Blend'],
            ],
            [
                'category_id' => $categories['espresso-signature'],
                'name' => 'Pandan Oat Cortado',
                'slug' => 'pandan-oat-cortado',
                'description' => 'Espresso manis berkarakter cokelat dipadukan dengan infusi daun pandan segar dan susu oat hangat yang ringan di tenggorokan.',
                'tasting_notes' => 'Daun Pandan Segar · Karamel · Oat Susu Hangat',
                'price' => 34000,
                'image' => '/images/menu-pandan-latte.jpg',
                'is_signature' => true,
                'is_seasonal' => false,
                'is_available' => true,
                'tags' => ['Signature', 'Plant-Based', 'Aromatic'],
            ],
            [
                'category_id' => $categories['manual-brew'],
                'name' => 'Single Origin V60 — Gayo Wine',
                'slug' => 'v60-gayo-wine',
                'description' => 'Seduhan tangan perlahan menggunakan biji Aceh Gayo proses wine natural yang menghasilkan aroma buah merah yang jernih dan manis alami.',
                'tasting_notes' => 'Anggur Merah · Ceri Hitam · Manis Gula Tebu',
                'price' => 36000,
                'image' => '/images/menu-v60.jpg',
                'is_signature' => true,
                'is_seasonal' => false,
                'is_available' => true,
                'tags' => ['Slow Bar', 'Fruity', 'Hot / Japanese Iced'],
            ],
            [
                'category_id' => $categories['manual-brew'],
                'name' => 'Cold Brew Jeruk Limau Tonic',
                'slug' => 'cold-brew-jeruk-limau',
                'description' => 'Cold brew 18 jam dari biji Flores Manggarai dengan soda tonik dingin, kulit jeruk mandarin kering, dan sedikit tangkai rosemary.',
                'tasting_notes' => 'Jeruk Mandarin · Rosemary · Kakao Halus',
                'price' => 35000,
                'image' => '/images/menu-cold-brew.jpg',
                'is_signature' => true,
                'is_seasonal' => true,
                'is_available' => true,
                'tags' => ['Seasonal', 'Refreshing', 'Ice Only'],
            ],
            [
                'category_id' => $categories['espresso-signature'],
                'name' => 'Espresso Senja Double',
                'slug' => 'espresso-senja-double',
                'description' => 'Ekstraksi ganda 1:2 dengan suhu stabil untuk menonjolkan manis alami cokelat hitam dan body yang kental.',
                'tasting_notes' => 'Cokelat Hitam 70% · Hazelnut · Crema Tebal',
                'price' => 24000,
                'image' => '/images/hero-espresso.jpg',
                'is_signature' => false,
                'is_seasonal' => false,
                'is_available' => true,
                'tags' => ['Bold', 'Classic Bar'],
            ],
            [
                'category_id' => $categories['manual-brew'],
                'name' => 'Kalita Wave — Toraja Sapan',
                'slug' => 'kalita-toraja-sapan',
                'description' => 'Seduhan flat-bottom untuk profil rasa yang seimbang, bersih, dengan jejak bunga melati dan teh hitam di akhir tegukan.',
                'tasting_notes' => 'Bunga Melati · Persik · Teh Hitam Bersih',
                'price' => 38000,
                'image' => '/images/story-2.jpg',
                'is_signature' => false,
                'is_seasonal' => true,
                'is_available' => true,
                'tags' => ['Slow Bar', 'Floral', 'Limited Lot'],
            ],
            [
                'category_id' => $categories['non-kopi'],
                'name' => 'Uji Matcha Hening',
                'slug' => 'uji-matcha-hening',
                'description' => 'Bubuk matcha ceremonial grade dari Uji, Kyoto yang dikocok dengan whisk bambu dan dituangkan di atas susu dingin bertekstur halus.',
                'tasting_notes' => 'Teh Hijau Uji · Umami Halus · Krim Vanilla',
                'price' => 36000,
                'image' => '/images/menu-matcha.jpg',
                'is_signature' => false,
                'is_seasonal' => false,
                'is_available' => true,
                'tags' => ['Ceremonial', 'Non-Kopi', 'Iced / Hot'],
            ],
            [
                'category_id' => $categories['non-kopi'],
                'name' => 'Cokelat Rempah Nusantara',
                'slug' => 'cokelat-rempah-nusantara',
                'description' => 'Cokelat murni asal Aceh Pidie yang dilelehkan bersama susu hangat, kayu manis Padang, dan sentuhan jahe bakar yang menenangkan.',
                'tasting_notes' => 'Kakao Aceh · Kayu Manis · Jahe Bakar Ringan',
                'price' => 32000,
                'image' => '/images/menu-cokelat.jpg',
                'is_signature' => false,
                'is_seasonal' => true,
                'is_available' => true,
                'tags' => ['Warm', 'House Spices', 'Comfort'],
            ],
            [
                'category_id' => $categories['makanan-camilan'],
                'name' => 'Croissant Mentega & Almond',
                'slug' => 'croissant-mentega-almond',
                'description' => 'Dipanggang segar setiap pagi dengan mentega fermentasi Perancis dan isian krim almond panggang yang renyah di luar, lembut di dalam.',
                'tasting_notes' => 'Mentega Perancis · Almond Panggang · Renyah Berlapis',
                'price' => 30000,
                'image' => '/images/menu-croissant.jpg',
                'is_signature' => false,
                'is_seasonal' => false,
                'is_available' => true,
                'tags' => ['Freshly Baked', 'Pastry'],
            ],
            [
                'category_id' => $categories['makanan-camilan'],
                'name' => 'Brioche Srikaya & Mentega Asin',
                'slug' => 'brioche-srikaya-mentega-asin',
                'description' => 'Dua lapis roti brioche susu yang dipanggang keemasan, disajikan hangat bersama selai srikaya pandan buatan dapur dan mentega garam laut.',
                'tasting_notes' => 'Brioche Hangat · Selai Srikaya Pandan · Sea Salt Butter',
                'price' => 34000,
                'image' => '/images/menu-toast.jpg',
                'is_signature' => false,
                'is_seasonal' => false,
                'is_available' => true,
                'tags' => ['All-Day Brunch', 'Sweet & Savory'],
            ],
        ];

        foreach ($menuItems as $item) {
            MenuItem::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $testimonials = [
            [
                'author_name' => 'Nadia Kusuma',
                'author_role' => 'Local Guide · Google Reviews',
                'quote' => 'Tempat paling tenang untuk menutup hari. Kopi Susu Arahpulang-nya seimbang—creamy tanpa menghilangkan karakter kopinya. Pencahayaan senjanya benar-benar bikin betah berlama-lama.',
                'rating' => 5,
                'photo' => '/images/story-1.jpg',
                'accent_theme' => 'white',
                'featured_order' => 1,
            ],
            [
                'author_name' => 'Raka Pratama',
                'author_role' => 'Penikmat Slow Bar',
                'quote' => 'Barista di slow bar sangat ramah mengajak ngobrol soal profil seduhan Gayo Wine. Colokan tersedia di tiap meja, Wi-Fi stabil, tapi atmosfernya tetap terasa hangat seperti ruang tamu sendiri.',
                'rating' => 5,
                'photo' => '/images/story-2.jpg',
                'accent_theme' => 'pink',
                'featured_order' => 2,
            ],
            [
                'author_name' => 'Sinta & Dimas',
                'author_role' => 'Pengunjung Akhir Pekan',
                'quote' => 'Brioche srikaya dan Cold Brew Jeruk Limau jadi pasangan favorit kami tiap Minggu pagi. Musiknya lembut, kursinya nyaman—benar-benar ruang singgah yang selalu dirindukan sebelum pulang.',
                'rating' => 5,
                'photo' => '/images/story-3.jpg',
                'accent_theme' => 'lime',
                'featured_order' => 3,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['author_name' => $testimonial['author_name']],
                $testimonial
            );
        }
    }
}
