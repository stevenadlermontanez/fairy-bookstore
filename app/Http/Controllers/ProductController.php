<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // READ: storefront with search, category filter, sorting, pagination
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        match ($request->input('sort')) {
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default      => $query->latest('id'),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    // Admin table (Edit / Delete buttons)
    public function manage()
    {
        $products = Product::with('category')->latest('id')->paginate(15);

        return view('products.manage', compact('products'));
    }

    // CREATE form
    public function create()
    {
        return view('products.create', [
            'categories' => Category::orderBy('name')->get(),
            'total' => Product::count(),
        ]);
    }

    // CREATE: save product + image
    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $categoryId = $this->resolveCategory($request);

        $data['category_id'] = $categoryId;
        $data['image'] = $request->file('image')->store('products', 'public');
        unset($data['new_category']);

        Product::create($data);

        // go back to the form so you can upload the next one quickly
        return redirect()->route('products.create')
            ->with('success', '"' . $data['name'] . '" added to the shelves!')
            ->with('last_category', $categoryId);
    }

    // READ: detail page
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    // UPDATE: keep old image unless a new one is chosen
    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request, false);
        $data['category_id'] = $this->resolveCategory($request);
        unset($data['new_category']);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($product->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        } else {
            unset($data['image']);
        }

        $product->update($data);

        return redirect()->route('products.manage')->with('success', 'Product updated successfully');
    }

    // DELETE: remove record + image file
    public function destroy(Product $product)
    {
        Storage::disk('public')->delete($product->image);
        $product->delete();

        return redirect()->route('products.manage')->with('success', 'Product deleted successfully');
    }

    private function validated(Request $request, bool $imageRequired): array
    {
        return $request->validate([
            'name'         => 'required|string|max:255',
            'category_id'  => 'required_without:new_category|nullable|exists:categories,id',
            'new_category' => 'nullable|string|max:100',
            'price'        => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'description'  => 'nullable|string|max:500',
            'image'        => ($imageRequired ? 'required' : 'nullable') . '|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);
    }

    // a typed "new category" wins over the dropdown
    private function resolveCategory(Request $request): int
    {
        if ($request->filled('new_category')) {
            return Category::firstOrCreate(['name' => trim($request->new_category)])->id;
        }

        return (int) $request->category_id;
    }
}
