<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $category = $request->category;

        $products = Product::with('category')

            ->when($search, function ($query) use ($search) {

                $query->where('name', 'like', '%' . $search . '%');

            })

            ->when($category, function ($query) use ($category) {

                $query->where('category_id', $category);

            })

            ->latest()
            ->paginate(10);

        $totalProducts = Product::count();

        $totalCategories = Category::count();

        $lowStock = Product::where('stock', '>', 0)
            ->where('stock', '<', 20)
            ->count();

        $outOfStock = Product::where('stock', 0)
            ->count();

        $categories = Category::all();

        return view('products.index', compact(
            'products',
            'totalProducts',
            'totalCategories',
            'lowStock',
            'outOfStock',
            'categories'
        ));
    }

    public function create()
    {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required',
            'name' => 'required|string|max:255',
            'unit' => 'required|string',
            'stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:20',
            'selling_price' => 'required|numeric|min:0',
            'purchase_price' => 'required|numeric|min:0',
            'weight_size' => 'nullable|string|max:255',
            'storage_location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {

            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => 'required',
            'name' => 'required|string|max:255',
            'unit' => 'required|string',
            'stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:20',
            'selling_price' => 'required|numeric|min:0',
            'purchase_price' => 'required|numeric|min:0',
            'weight_size' => 'nullable|string|max:255',
            'storage_location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image')) {

            if ($product->image) {
                \Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        } else {
            unset($validated['image']);
        }

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diupdate');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {

            \Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus');
    }
}