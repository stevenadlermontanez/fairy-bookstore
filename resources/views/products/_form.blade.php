{{-- Shared by create + edit. $product is only set when editing. --}}
@php $editing = isset($product); @endphp
<div class="grid sm:grid-cols-2 gap-4">
    <div class="sm:col-span-2">
        <label class="font-bold">Book Title</label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required autofocus
               class="w-full rounded-xl border-2 border-lav px-3 py-2 bg-white">
    </div>

    <div>
        <label class="font-bold">Category</label>
        <select name="category_id" class="w-full rounded-xl border-2 border-lav px-3 py-2 bg-white">
            <option value="">— choose —</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id ?? session('last_category')) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="font-bold">…or type a new category</label>
        <input type="text" name="new_category" value="{{ old('new_category') }}" placeholder="e.g. Fairy Tales"
               class="w-full rounded-xl border-2 border-lav px-3 py-2 bg-white">
    </div>

    <div>
        <label class="font-bold">Price (₱)</label>
        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price ?? '') }}" required
               class="w-full rounded-xl border-2 border-lav px-3 py-2 bg-white">
    </div>
    <div>
        <label class="font-bold">Stock</label>
        <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock ?? '') }}" required
               class="w-full rounded-xl border-2 border-lav px-3 py-2 bg-white">
    </div>

    <div class="sm:col-span-2">
        <label class="font-bold">Short note <span class="font-normal text-moss">(optional, one line is plenty)</span></label>
        <input type="text" name="description" maxlength="500" value="{{ old('description', $product->description ?? '') }}"
               class="w-full rounded-xl border-2 border-lav px-3 py-2 bg-white">
    </div>

    <div class="sm:col-span-2">
        <label class="font-bold">Picture {{ $editing ? '(leave empty to keep the current one)' : '' }}</label>
        <div class="flex items-center gap-4 mt-1">
            <img id="preview" src="{{ $editing ? $product->image_url : '' }}" alt=""
                 class="w-24 h-32 object-cover rounded-t-full rounded-b-xl border-2 border-gold-soft bg-lav-soft {{ $editing ? '' : 'hidden' }}">
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" {{ $editing ? '' : 'required' }}
                   onchange="const p=document.getElementById('preview'); p.src=URL.createObjectURL(this.files[0]); p.classList.remove('hidden');"
                   class="flex-1 rounded-xl border-2 border-lav px-3 py-2 bg-white">
        </div>
    </div>
</div>
