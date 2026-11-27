<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('sort_order')->get();

        $allMenus = MenuItem::with('category')
            ->where('is_available', true)
            ->orderByDesc('is_signature')
            ->orderBy('id')
            ->get();

        $signatureMenus = $allMenus->where('is_signature', true)->take(4)->values();

        $highlightMenus = $allMenus
            ->whereIn('slug', [
                'uji-matcha-hening',
                'cokelat-rempah-nusantara',
                'croissant-mentega-almond',
                'brioche-srikaya-mentega-asin',
            ])
            ->values();

        if ($highlightMenus->count() < 4) {
            $highlightMenus = $allMenus->where('is_signature', false)->take(4)->values();
        }

        $seasonalMenu = $allMenus->firstWhere('is_seasonal', true);
        $testimonials = Testimonial::orderBy('featured_order')->take(3)->get();

        $now = now('Asia/Jakarta');
        $isWeekend = $now->isWeekend();
        $openHour = 8;
        $closeHour = $isWeekend ? 23 : 22;
        $currentMinutes = ($now->hour * 60) + $now->minute;
        $isOpen = $currentMinutes >= ($openHour * 60) && $currentMinutes < ($closeHour * 60);

        $storeInfo = [
            'name' => 'Arahpulang Coffee — Ruang Singgah Kemang',
            'short_address' => 'Jl. Kemang Timur No. 42, Jakarta Selatan',
            'full_address' => 'Jl. Kemang Timur No. 42, Bangka, Kec. Mampang Prapatan, Kota Jakarta Selatan 12730',
            'maps_url' => 'https://maps.google.com/?q=Kemang+Timur+Jakarta+Selatan',
            'whatsapp' => '6281234567890',
            'instagram' => '@arahpulang.kopi',
            'weekday_hours' => 'Senin – Jumat · 08:00 – 22:00 WIB',
            'weekend_hours' => 'Sabtu – Minggu · 08:00 – 23:00 WIB',
            'today_hours' => $isWeekend ? '08:00 – 23:00 WIB' : '08:00 – 22:00 WIB',
            'is_open' => $isOpen,
            'current_time_wib' => $now->format('H:i').' WIB',
            'facilities' => [
                'Wi-Fi Cepat 150 Mbps',
                'Stopkontak Setiap Meja',
                'Indoor AC & Slow Bar',
                'Teras Taman Teduh',
                'Musholla Nyaman',
                'Parkir Luas',
            ],
        ];

        $cart = MenuController::buildCartPayload($request);

        $galleryPhotos = [
            ['src' => '/images/story-1.jpg', 'caption' => 'Ruang utama berlapis kayu jati dan cahaya senja'],
            ['src' => '/images/story-2.jpg', 'caption' => 'Seduhan V60 presisi di sudut slow bar'],
            ['src' => '/images/story-3.jpg', 'caption' => 'Pastry panggang pagi dan kopi susu hangat'],
            ['src' => '/images/story-4.jpg', 'caption' => 'Sudut baca tenang dengan piringan hitam'],
            ['src' => '/images/story-5.jpg', 'caption' => 'Biji Arabika Nusantara pilihan roastery kami'],
        ];

        return view('home', [
            'categories' => $categories,
            'allMenus' => $allMenus,
            'signatureMenus' => $signatureMenus,
            'highlightMenus' => $highlightMenus,
            'seasonalMenu' => $seasonalMenu,
            'testimonials' => $testimonials,
            'storeInfo' => $storeInfo,
            'cart' => $cart,
            'galleryPhotos' => $galleryPhotos,
            'activeCategory' => $request->query('category', 'semua'),
        ]);
    }
}
