@extends('layouts.app')
@section('title', 'Add a Book')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="font-fairy text-3xl text-center">✦ Add a New Book ✦</h1>

    {{-- progress toward 100 --}}
    <div class="mt-4 mb-6">
        <div class="flex justify-between text-sm font-bold"><span>Products uploaded</span><span>{{ $total }} / 100</span></div>
        <div class="h-3 rounded-full bg-lav-soft overflow-hidden border border-lav">
            <div class="h-full bg-gradient-to-r from-moss to-gold" style="width: {{ min(100, $total) }}%"></div>
        </div>
    </div>

    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data"
          class="bg-white/80 rounded-3xl border-2 border-gold p-6">
        @csrf
        @include('products._form')
        <button class="mt-5 w-full rounded-full bg-moss hover:bg-moss-dark text-cream font-bold py-3 text-xl">✦ Upload Book</button>
    </form>
</div>
@endsection
