<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $categories = Category::with('parent')->orderBy('id','desc')->get();
    return view('admin.categories.index', compact('categories'));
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
          $categories = Category::whereNull('parent_id')->get(); // only main categories
         return view('admin.categories.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255|unique:categories,slug',
        'description' => 'nullable|string',
        'status' => 'nullable|boolean',
    ]);

    // Auto-generate slug from name if not provided
    $slug = $request->slug ?? $this->generateSlug($request->name);

    Category::create([
        'parent_id'  => $request->parent_id ?? null,
        'name'       => $request->name,
        'slug'       => $slug,
        'description'=> $request->description,
        'status'     => $request->status ?? 1,
    ]);

    return redirect()->route('admin.categories.index')->with('success', 'Category created successfully');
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
    $category = Category::findOrFail($id);
    $categories = Category::whereNull('parent_id')->where('id','!=',$id)->get();
    return view('admin.categories.edit', compact('category','categories'));
}


    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
{
    $category = Category::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255|unique:categories,slug,' . $category->id,
        'description' => 'nullable|string',
        'status' => 'nullable|boolean',
    ]);

    // Auto-generate slug from name if not provided or if name changed
    $slug = $request->slug ?? $this->generateSlug($request->name);

    $category->update([
        'parent_id'   => $request->parent_id ?? null,
        'name'        => $request->name,
        'slug'        => $slug,
        'description' => $request->description,
        'status'      => $request->status ?? 1,
    ]);

    return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully');
}


    /**
     * Remove the specified resource from storage.
     */
   public function destroy($id)
{
    $category = Category::findOrFail($id);
    
    // Delete all child categories first
    $category->children()->delete();
    
    // Delete the category
    $category->delete();
    
    return back()->with('success', 'Category deleted successfully');
}

}
