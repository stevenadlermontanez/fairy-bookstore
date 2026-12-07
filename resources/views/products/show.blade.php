@extends('layouts.app')
@section('title', $product->name)

@section('content')
<a href="{{ route('products.index') }}" class="text-moss hover:text-gold-deep font-bold">← Back to the shelves</a>

<div class="mt-4 grid md:grid-cols-2 gap-8 bg-white/80 rounded-3xl border-2 border-gold p-6">
    <div class="rounded-t-[999px] rounded-b-3xl overflow-hidden bg-lav-soft aspect-[3/4]">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
    </div>
    <div class="flex flex-col justify-center">
        <span class="self-start text-sm bg-lav-soft text-lav-deep rounded-full px-3 py-1 font-bold">{{ $product->category->name }}</span>
        <h1 class="font-fairy text-3xl mt-3">{{ $product->name }}</h1>
        <p class="text-3xl text-gold-deep font-bold mt-3">₱{{ number_format($product->price, 2) }}</p>
        <p class="mt-2 font-bold {{ $product->stock == 0 ? 'text-red-700' : 'text-moss' }}">
            {{ $product->stock == 0 ? 'Out of Stock' : $product->stock . ' in stock' }}
        </p>
        @if($product->description)
            <p class="mt-4 text-xl">{{ $product->description }}</p>
        @endif

        <div class="mt-6 flex gap-3">
            <a href="{{ route('products.edit', $product) }}" class="rounded-full bg-lav hover:bg-lav-deep hover:text-white px-5 py-2 font-bold">Edit</a>
            <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Delete this book?')">
                @csrf @method('DELETE')
                <button class="rounded-full bg-red-100 hover:bg-red-200 text-red-800 px-5 py-2 font-bold">Delete</button>
            </form>
        </div>
    </div>
</div>
@endsection
