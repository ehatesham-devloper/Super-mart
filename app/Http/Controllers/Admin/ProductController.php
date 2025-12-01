<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $products = Product::with('category')->latest()->get();
    return view('admin.products.index', compact('products'));
}

    /**
     * Generate slug from name
     */
    private function generateSlug($name)
    {
        // Convert to lowercase
        $slug = strtolower($name);
        
        // Replace spaces with hyphens
        $slug = str_replace(' ', '-', $slug);
        
        // Remove special characters (keep only alphanumeric and hyphens)
        $slug = preg_replace('/[^a-z0-9-]/', '', $slug);
        
        // Replace multiple hyphens with single hyphen
        $slug = preg_replace('/-+/', '-', $slug);
        
        // Trim hyphens from start and end
        $slug = trim($slug, '-');
        
        return $slug;
    }


    /**
     * Show the form for creating a new resource.
     */
   public function create()
{
    $categories = Category::orderBy('name')->get();
    return view('admin.products.create', compact('categories'));
}


    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255|unique:products,slug',
        'price' => 'required|numeric|min:0',
        'category_id' => 'required|exists:categories,id',
    ]);

    // Auto-generate slug from name if not provided
    $slug = $request->slug ?? $this->generateSlug($request->name);

    $product = Product::create([
        'category_id' => $request->category_id,
        'sku' => $request->sku,
        'name' => $request->name,
        'slug' => $slug,
        'short_description' => $request->short_description,
        'description' => $request->description,
        'price' => $request->price,
        'sale_price' => $request->sale_price,
        'stock' => $request->stock ?? 0,
        'status' => $request->status ?? 1,
    ]);

    // Save Images
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $index => $image) {
            $fileName = time() . rand(1,999) . '.' . $image->extension();
            $image->move(public_path('uploads/products'), $fileName);

            ProductImage::create([
                'product_id' => $product->id,
                'file_path' => 'uploads/products/' . $fileName,
                'is_main' => $index == 0 ? 1 : 0,
                'position' => $index,
            ]);
        }
    }

    return redirect()->route('admin.products.index')->with('success', 'Product added successfully');
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
 public function edit($id)
{
    $product = Product::with('images')->findOrFail($id);
    $categories = Category::orderBy('name')->get();

    return view('admin.products.edit', compact('product', 'categories'));
}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id);

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'slug' => 'nullable|string|max:255|unique:products,slug,' . $product->id,
                'price' => 'required|numeric|min:0',
                'category_id' => 'required|exists:categories,id',
            ]);

            // Auto-generate slug from name if not provided
            $slug = $request->slug ?? $this->generateSlug($request->name);

            // Update product with all provided fields
            $updateData = [
                'category_id'       => $request->category_id,
                'name'              => $request->name,
                'slug'              => $slug,
                'price'             => $request->price,
                'status'            => $request->status ?? 1,
            ];

            // Add optional fields only if provided
            if ($request->has('sku')) {
                $updateData['sku'] = $request->sku;
            }
            if ($request->has('short_description')) {
                $updateData['short_description'] = $request->short_description;
            }
            if ($request->has('description')) {
                $updateData['description'] = $request->description;
            }
            if ($request->has('sale_price')) {
                $updateData['sale_price'] = $request->sale_price;
            }
            if ($request->has('stock')) {
                $updateData['stock'] = $request->stock;
            }

            // Perform the update
            $product->update($updateData);

            // Upload New Images
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $fileName = time() . rand(1, 9999) . '.' . $image->extension();
                    $image->move(public_path('uploads/products'), $fileName);

                    ProductImage::create([
                        'product_id' => $product->id,
                        'file_path' => 'uploads/products/' . $fileName,
                        'is_main' => 0,
                        'position' => 0,
                    ]);
                }
            }

            return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return back()->with('error', 'Error updating product: ' . $e->getMessage())->withInput();
        }
    }


    /**
     * Delete a product image
     */
    public function deleteImage($id)
    {
        $image = ProductImage::findOrFail($id);
        $productId = $image->product_id;

        // Delete file from storage
        if (file_exists(public_path($image->file_path))) {
            @unlink(public_path($image->file_path));
        }

        // Delete record from database
        $image->delete();

        // Return with success message
        return back()->with('success', 'Image deleted successfully');
    }


public function destroy($id)
{
    $product = Product::findOrFail($id);

    // Delete all images
    foreach ($product->images as $img) {
        if (file_exists(public_path($img->file_path))) {
            unlink(public_path($img->file_path));
        }
        $img->delete();
    }

    // Delete product
    $product->delete();

    return back()->with('success', 'Product deleted');
}

}
