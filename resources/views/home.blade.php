@extends('layouts.app', [
    'cart' => $cart,
    'activeCategory' => $activeCategory,
    'allMenusData' => $allMenus->map(fn ($item) => [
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
    ])->values()->all(),
])

@section('title', 'Arahpulang — Kopi & Ruang Singgah Hangat')

@section('content')
    @include('partials.navbar')

    <main>
        @include('partials.hero')
        @include('partials.story')
        @include('partials.signature-menu')
        @include('partials.seasonal-testimonials')
        @include('partials.location-reservation')
    </main>

    @include('partials.order-drawer')
@endsection
