<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Vendor;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['vendor', 'category'])
            ->orderByDesc('id')
            ->paginate(15);

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $vendors = Vendor::all();
        $categories = Category::all();

        return view('admin.products.create', compact('vendors', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|min:3',
            'price' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:active,draft,out_of_stock',
            'description' => 'nullable',
            'images.*' => 'image|max:2048',
        ]);

        $product = Product::create([
            'vendor_id' => $request->vendor_id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . time(),
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        // upload images
        if ($request->hasFile('images')) {
            foreach ($request->images as $img) {
                $path = $img->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created.');
    }

    public function edit(Product $product)
    {
        $vendors = Vendor::all();
        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'vendors', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|min:3',
            'price' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
            'status' => 'required|in:active,draft,out_of_stock',
            'description' => 'nullable',
            'images.*' => 'image|max:2048',
        ]);

        $product->update([
            'vendor_id' => $request->vendor_id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => $product->slug,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->images as $img) {
                $path = $img->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $img) {
            \Storage::disk('public')->delete($img->image_path);
            $img->delete();
        }

        $product->delete();

        return redirect()->back()->with('success', 'Product deleted.');
    }
    public function deleteImage($id)
    {
        $image = ProductImage::findOrFail($id);

        \Storage::disk('public')->delete($image->image_path);

        $image->delete();

        return back()->with('success', 'Image deleted.');
    }

}
