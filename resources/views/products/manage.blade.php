@extends('layouts.app')
@section('title', 'Manage Books')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="font-fairy text-2xl">Manage Books</h1>
    <a href="{{ route('products.create') }}" class="rounded-full bg-moss hover:bg-moss-dark text-cream px-5 py-2 font-bold">+ Add Book</a>
</div>

<div class="bg-white/80 rounded-2xl border-2 border-gold-soft overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-lav-soft text-lav-deep uppercase text-sm">
            <tr>
                <th class="p-3">Picture</th><th class="p-3">Title</th><th class="p-3">Category</th>
                <th class="p-3">Price</th><th class="p-3">Stock</th><th class="p-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gold-soft">
            @forelse($products as $product)
                <tr>
                    <td class="p-3"><img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-12 h-16 object-cover rounded-t-full rounded-b-md border"></td>
                    <td class="p-3 font-bold">{{ $product->name }}</td>
                    <td class="p-3">{{ $product->category->name }}</td>
                    <td class="p-3">₱{{ number_format($product->price, 2) }}</td>
                    <td class="p-3">{{ $product->stock }}</td>
                    <td class="p-3 text-right whitespace-nowrap">
                        <a href="{{ route('products.edit', $product) }}" class="text-lav-deep font-bold hover:underline">Edit</a>
                        <form method="POST" action="{{ route('products.destroy', $product) }}" class="inline ml-3"
                              onsubmit="return confirm('Delete this book?')">
                            @csrf @method('DELETE')
                            <button class="text-red-700 font-bold hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-8 text-center text-moss">No books uploaded yet ✧</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $products->links() }}</div>
@endsection
