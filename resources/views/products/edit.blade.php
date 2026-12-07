@extends('layouts.app')
@section('title', 'Edit ' . $product->name)

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="font-fairy text-3xl text-center">✦ Edit Book ✦</h1>

    <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data"
          class="mt-6 bg-white/80 rounded-3xl border-2 border-gold p-6">
        @csrf
        @method('PUT')
        @include('products._form')
        <button class="mt-5 w-full rounded-full bg-moss hover:bg-moss-dark text-cream font-bold py-3 text-xl">Save Changes</button>
    </form>
</div>
@endsection
