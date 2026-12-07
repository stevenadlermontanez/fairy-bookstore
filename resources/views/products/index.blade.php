@extends('layouts.app')
@section('title', 'The Moss & Moonlight Bookshop')

@section('content')
{{-- Hero --}}
<section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-moss-dark via-moss to-lav-deep text-cream text-center px-6 py-12 mb-8 border-2 border-gold">
    <span class="sparkle text-2xl top-4 left-10">✦</span>
    <span class="sparkle text-lg top-10 right-16" style="animation-delay:1s">✧</span>
    <span class="sparkle text-xl bottom-6 left-1/3" style="animation-delay:2s">✦</span>
    <span class="sparkle text-lg bottom-10 right-1/4" style="animation-delay:.5s">✧</span>
    <h1 class="font-fairy text-3xl sm:text-4xl text-gold-soft">Stories Tucked Under the Mossy Oak</h1>
    <p class="mt-3 text-xl">Candlelit shelves, whispered spells and books that sparkle.</p>
</section>

{{-- Search / filter / sort --}}
<form method="GET" action="{{ route('products.index') }}" class="grid sm:grid-cols-5 gap-3 mb-8">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search for a book..."
           class="sm:col-span-2 rounded-full border-2 border-lav px-4 py-2 bg-white focus:outline-none focus:border-gold">
    <select name="category" class="rounded-full border-2 border-lav px-4 py-2 bg-white">
        <option value="">All categories</option>
        @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
        @endforeach
    </select>
    <select name="sort" class="rounded-full border-2 border-lav px-4 py-2 bg-white">
        <option value="">Newest first</option>
        <option value="price_asc" @selected(request('sort') == 'price_asc')>Price: low to high</option>
        <option value="price_desc" @selected(request('sort') == 'price_desc')>Price: high to low</option>
    </select>
    <button class="rounded-full bg-gold hover:bg-gold-deep text-moss-deep font-bold px-4 py-2">✦ Find</button>
</form>

{{-- Product grid --}}
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @forelse($products as $product)
        <a href="{{ route('products.show', $product) }}"
           class="group bg-white/80 rounded-3xl border-2 border-gold-soft hover:border-gold hover:-translate-y-1 transition p-3 shadow-sm">
            <div class="aspect-[3/4] overflow-hidden rounded-t-[999px] rounded-b-2xl bg-lav-soft">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition">
            </div>
            <div class="pt-3 px-1">
                <span class="text-sm bg-lav-soft text-lav-deep rounded-full px-2 py-0.5 font-bold">{{ $product->category->name }}</span>
                <h3 class="font-bold text-xl leading-tight mt-2">{{ $product->name }}</h3>
                <div class="flex justify-between items-center mt-2">
                    <span class="text-gold-deep font-bold text-xl">₱{{ number_format($product->price, 2) }}</span>
                    @if($product->stock == 0)
                        <span class="text-xs rounded-full bg-red-100 text-red-800 px-2 py-0.5 font-bold">Out of Stock</span>
                    @elseif($product->stock <= 5)
                        <span class="text-xs rounded-full bg-gold-soft text-gold-deep px-2 py-0.5 font-bold">Only {{ $product->stock }} left</span>
                    @else
                        <span class="text-xs text-moss">{{ $product->stock }} in stock</span>
                    @endif
                </div>
            </div>
        </a>
    @empty
        <p class="col-span-full text-center py-16 text-moss">No books found in this corner of the forest ✧</p>
    @endforelse
</div>

<div class="mt-8">{{ $products->links() }}</div>
@endsection
