<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    private const CART_SESSION_KEY = 'arahpulang_cart';

    public function index(Request $request): JsonResponse
    {
        $categorySlug = $request->query('category', 'semua');
        $search = trim((string) $request->query('q', ''));

        $query = MenuItem::with('category')
            ->where('is_available', true)
            ->orderByDesc('is_signature')
            ->orderBy('id');

        if ($categorySlug !== '' && $categorySlug !== 'semua') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('tasting_notes', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $items = $query->get()->map(fn (MenuItem $item) => $this->serializeMenuItem($item));

        return response()->json([
            'items' => $items,
            'total' => $items->count(),
        ]);
    }

    public function show(MenuItem $menuItem): JsonResponse
    {
        $menuItem->load('category');

        return response()->json([
            'item' => $this->serializeMenuItem($menuItem),
        ]);
    }

    public function cart(Request $request): JsonResponse
    {
        return response()->json(self::buildCartPayload($request));
    }

    public function addToCart(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'menu_item_id' => ['required', 'integer', 'exists:menu_items,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
            'service_type' => ['nullable', 'string', 'in:dine-in,takeaway'],
        ]);

        $menuItem = MenuItem::where('is_available', true)->findOrFail($validated['menu_item_id']);
        $quantity = (int) ($validated['quantity'] ?? 1);

        $cart = $request->session()->get(self::CART_SESSION_KEY, [
            'service_type' => 'dine-in',
            'items' => [],
        ]);

        if (! empty($validated['service_type'])) {
            $cart['service_type'] = $validated['service_type'];
        }

        $id = (string) $menuItem->id;
        $existingQty = $cart['items'][$id]['quantity'] ?? 0;

        $cart['items'][$id] = [
            'id' => $menuItem->id,
            'name' => $menuItem->name,
            'slug' => $menuItem->slug,
            'price' => $menuItem->price,
            'image' => $menuItem->image,
            'tasting_notes' => $menuItem->tasting_notes,
            'quantity' => min(20, $existingQty + $quantity),
        ];

        $request->session()->put(self::CART_SESSION_KEY, $cart);
        $payload = self::buildCartPayload($request);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "{$menuItem->name} ditambahkan ke daftar pesanan.",
                'cart' => $payload,
            ]);
        }

        return back()->with('cart_success', "{$menuItem->name} ditambahkan ke daftar pesanan.");
    }

    public function updateCart(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'menu_item_id' => ['nullable', 'integer'],
            'quantity' => ['nullable', 'integer', 'min:0', 'max:20'],
            'service_type' => ['nullable', 'string', 'in:dine-in,takeaway'],
        ]);

        $cart = $request->session()->get(self::CART_SESSION_KEY, [
            'service_type' => 'dine-in',
            'items' => [],
        ]);

        if (! empty($validated['service_type'])) {
            $cart['service_type'] = $validated['service_type'];
        }

        if (isset($validated['menu_item_id'], $validated['quantity'])) {
            $id = (string) $validated['menu_item_id'];
            if (isset($cart['items'][$id])) {
                if ((int) $validated['quantity'] <= 0) {
                    unset($cart['items'][$id]);
                } else {
                    $cart['items'][$id]['quantity'] = (int) $validated['quantity'];
                }
            }
        }

        $request->session()->put(self::CART_SESSION_KEY, $cart);
        $payload = self::buildCartPayload($request);

        if ($request->expectsJson()) {
            return response()->json(['cart' => $payload]);
        }

        return back();
    }

    public function removeFromCart(Request $request, int $menuItemId): JsonResponse|RedirectResponse
    {
        $cart = $request->session()->get(self::CART_SESSION_KEY, [
            'service_type' => 'dine-in',
            'items' => [],
        ]);

        unset($cart['items'][(string) $menuItemId]);
        $request->session()->put(self::CART_SESSION_KEY, $cart);

        $payload = self::buildCartPayload($request);

        if ($request->expectsJson()) {
            return response()->json(['cart' => $payload]);
        }

        return back();
    }

    public function checkoutCart(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'min:2', 'max:80'],
            'service_type' => ['required', 'string', 'in:dine-in,takeaway'],
            'order_note' => ['nullable', 'string', 'max:250'],
        ], [
            'customer_name.required' => 'Masukkan nama pemesan terlebih dahulu.',
        ]);

        $payload = self::buildCartPayload($request);

        if ($payload['count'] === 0) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Daftar pesanan masih kosong. Pilih minuman atau camilan terlebih dahulu.',
                ], 422);
            }

            return back()->with('cart_error', 'Daftar pesanan masih kosong.');
        }

        $orderCode = 'AP-'.strtoupper(substr(md5($validated['customer_name'].now()->timestamp), 0, 5));
        $serviceLabel = $validated['service_type'] === 'dine-in' ? 'Dine-In (Nikmati di Kedai)' : 'Takeaway (Siap Ambil)';

        $lines = collect($payload['items'])->map(
            fn (array $item) => "• {$item['quantity']}x {$item['name']} (Rp".number_format($item['line_total'], 0, ',', '.').')'
        )->implode("\n");

        $waMessage = "Halo Arahpulang, saya {$validated['customer_name']} ingin memesan ({$serviceLabel}):\n{$lines}\nSubtotal: {$payload['formatted_subtotal']}\nKode Pesanan: {$orderCode}";
        if (! empty($validated['order_note'])) {
            $waMessage .= "\nCatatan: {$validated['order_note']}";
        }

        $request->session()->forget(self::CART_SESSION_KEY);

        $summary = [
            'order_code' => $orderCode,
            'customer_name' => $validated['customer_name'],
            'service_label' => $serviceLabel,
            'subtotal' => $payload['formatted_subtotal'],
            'items' => $payload['items'],
            'whatsapp_url' => 'https://wa.me/6281234567890?text='.rawurlencode($waMessage),
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Pesanan {$orderCode} berhasil dicatat! Barista kami siap meracik pesanan Anda.",
                'order' => $summary,
                'cart' => self::buildCartPayload($request),
            ]);
        }

        return back()->with('order_summary', $summary);
    }

    public static function buildCartPayload(Request $request): array
    {
        $cart = $request->session()->get(self::CART_SESSION_KEY, [
            'service_type' => 'dine-in',
            'items' => [],
        ]);

        $items = collect($cart['items'] ?? [])->values()->map(function (array $item) {
            $lineTotal = $item['price'] * $item['quantity'];

            return [
                ...$item,
                'formatted_price' => 'Rp'.number_format($item['price'], 0, ',', '.'),
                'line_total' => $lineTotal,
                'formatted_line_total' => 'Rp'.number_format($lineTotal, 0, ',', '.'),
            ];
        })->all();

        $subtotal = collect($items)->sum('line_total');
        $count = collect($items)->sum('quantity');

        return [
            'service_type' => $cart['service_type'] ?? 'dine-in',
            'items' => $items,
            'count' => $count,
            'subtotal' => $subtotal,
            'formatted_subtotal' => 'Rp'.number_format($subtotal, 0, ',', '.'),
        ];
    }

    private function serializeMenuItem(MenuItem $item): array
    {
        return [
            'id' => $item->id,
            'category_id' => $item->category_id,
            'category_name' => $item->category?->name ?? 'Menu',
            'category_slug' => $item->category?->slug ?? '',
            'name' => $item->name,
            'slug' => $item->slug,
            'description' => $item->description,
            'tasting_notes' => $item->tasting_notes,
            'price' => $item->price,
            'formatted_price' => $item->formatted_price,
            'image' => $item->image,
            'is_signature' => $item->is_signature,
            'is_seasonal' => $item->is_seasonal,
            'tags' => $item->tags ?? [],
        ];
    }
}
