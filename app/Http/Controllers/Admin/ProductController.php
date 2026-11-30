<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Vaccination;
use App\Services\PublicImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    // List all products
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->paginate(30);
        return view('admin.products.index', compact('products'));
    }

    // Show create form
    public function create()
    {
        return view('admin.products.create');
    }

    // Store product
    public function store(Request $request, PublicImageOptimizer $imageOptimizer)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:chick,big_chicken,egg,feed,vaccine', // ✅ added vaccine
            'hatch_date' => 'nullable|date',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|dimensions:max_width=6000,max_height=6000|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $imageOptimizer->store($request->file('image'), 'products');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully');
    }

    // Show edit form
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    // Update product
    public function update(Request $request, Product $product, PublicImageOptimizer $imageOptimizer)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:chick,big_chicken,egg,feed,vaccine', // ✅ added vaccine
            'hatch_date' => 'nullable|date',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|dimensions:max_width=6000,max_height=6000|max:5120',
        ]);

        if ($request->hasFile('image')) {
            $oldImage = $product->image;
            $data['image'] = $imageOptimizer->store($request->file('image'), 'products');
        }

        $product->update($data);
        if (!empty($oldImage)) Storage::disk('public')->delete($oldImage);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully');
    }

    // Delete product
    public function destroy(Product $product)
    {
        $image = DB::transaction(function () use ($product) {
            $locked = Product::whereKey($product->id)->lockForUpdate()->firstOrFail();
            $hasOrderHistory = Order::where('product_id', $locked->id)
                ->orWhereHas('items', fn ($query) => $query->where('product_id', $locked->id))
                ->exists();

            if ($hasOrderHistory || Vaccination::where('product_id', $locked->id)->exists()) {
                throw ValidationException::withMessages(['product' => 'This product is linked to order or vaccination history and cannot be deleted. Set its stock to zero instead.']);
            }

            $image = $locked->image;
            $locked->delete();
            return $image;
        });

        if ($image) Storage::disk('public')->delete($image);
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully');
    }
}
