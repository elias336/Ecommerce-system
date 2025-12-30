<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    // Show all products
    public function index()
    {
        $products = Product::latest()->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    // Show create product form
    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('admin.products.create', compact('categories', 'tags'));
    }

    // Store new product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,category_id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'product_type' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cost_tiers' => 'nullable|array',
            'cost_tiers.*.min_quantity' => 'required_with:cost_tiers|integer|min:1',
            'cost_tiers.*.price' => 'required_with:cost_tiers|numeric|min:0.01',
            'tags' => 'nullable|string',
        ]);

        // Map frontend values to database ENUM
        $productTypeMap = [
            'ontime' => 'one_time',
            'restock' => 'restock',
            'subscription' => 'subscription',
            'digital' => 'digital',
            'service' => 'service',
        ];
        $validated['product_type'] = $productTypeMap[strtolower(trim($validated['product_type']))] ?? 'one_time';

        $validated['user_id'] = auth()->id() ?? 1;
        $validated['reference'] = Str::random(10) . time();
        $validated['status'] = 'active';
        $validated['additional_image'] = null;
        $validated['sold_count'] = 0;

        // Handle price tiers
        if ($request->has('cost_tiers') && !empty($request->cost_tiers)) {
            $priceTiers = [];
            foreach ($request->cost_tiers as $tier) {
                $priceTiers[] = [
                    'price' => (float) $tier['price'],
                    'stock' => (int) $tier['min_quantity'],
                ];
            }
            usort($priceTiers, fn($a, $b) => $a['stock'] <=> $b['stock']);
            $validated['price_tiers'] = json_encode($priceTiers);
        } else {
            $validated['price_tiers'] = null;
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $validated['image'] = $request->file('image')->storeAs('products', $imageName, 'public');
        }

        $product = Product::create($validated);

        // Handle tags
        if ($request->has('tags') && !empty($request->tags)) {
            try {
                $tagsArray = json_decode($request->tags, true);
                if (is_array($tagsArray) && !empty($tagsArray)) {
                    foreach ($tagsArray as $tagName) {
                        $tag = Tag::firstOrCreate(
                            ['name' => strtolower(trim($tagName))],
                            ['description' => null]
                        );
                        DB::table('product_tag')->insert([
                            'product_id' => $product->product_id,
                            'tag_id' => $tag->tag_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            } catch (\Exception $e) {
                \Log::error('Error attaching tags: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully!');
    }

    // Show form to edit a product
    public function edit(Product $product)
    {
        $categories = Category::all();
        $tags = Tag::all();
        $currentTags = $product->tags()->pluck('name')->toArray();
        return view('admin.products.edit', compact('product', 'categories', 'tags', 'currentTags'));
    }

    // Update product
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,category_id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'product_type' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cost_tiers' => 'nullable|array',
            'cost_tiers.*.min_quantity' => 'required_with:cost_tiers|integer|min:1',
            'cost_tiers.*.price' => 'required_with:cost_tiers|numeric|min:0.01',
            'tags' => 'nullable|string',
            'remove_image' => 'nullable|boolean',
        ]);

        // Map frontend values to database ENUM
        $productTypeMap = [
            'ontime' => 'one_time',
            'restock' => 'restock',
            'subscription' => 'subscription',
            'digital' => 'digital',
            'service' => 'service',
        ];
        $validated['product_type'] = $productTypeMap[strtolower(trim($validated['product_type']))] ?? 'one_time';

        // Handle price tiers
        if ($request->has('cost_tiers') && !empty($request->cost_tiers)) {
            $priceTiers = [];
            foreach ($request->cost_tiers as $tier) {
                $priceTiers[] = [
                    'price' => (float) $tier['price'],
                    'stock' => (int) $tier['min_quantity'],
                ];
            }
            usort($priceTiers, fn($a, $b) => $a['stock'] <=> $b['stock']);
            $validated['price_tiers'] = json_encode($priceTiers);
        } else {
            $validated['price_tiers'] = null;
        }

        // Handle image
        if ($request->has('remove_image') && $request->remove_image) {
            if ($product->image) {
                \Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = null;
        } elseif ($request->hasFile('image')) {
            if ($product->image) {
                \Storage::disk('public')->delete($product->image);
            }
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $validated['image'] = $request->file('image')->storeAs('products', $imageName, 'public');
        }

        $product->update($validated);

        // Handle tags
        if ($request->has('tags')) {
            try {
                $tagsArray = json_decode($request->tags, true);
                $tagIds = [];
                if (is_array($tagsArray) && !empty($tagsArray)) {
                    foreach ($tagsArray as $tagName) {
                        $tag = Tag::firstOrCreate(
                            ['name' => strtolower(trim($tagName))],
                            ['description' => null]
                        );
                        $tagIds[] = $tag->tag_id;
                    }
                    $product->tags()->sync($tagIds);
                } else {
                    $product->tags()->detach();
                }
            } catch (\Exception $e) {
                \Log::error('Error updating tags: ' . $e->getMessage());
            }
        } else {
            $product->tags()->detach();
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }

    // Delete product
    public function destroy(Product $product)
    {
        if ($product->image) {
            \Storage::disk('public')->delete($product->image);
        }
        $product->tags()->detach();
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }

    // Toggle product status
    public function toggleStatus(Product $product)
    {
        $product->status = $product->status === 'active' ? 'inactive' : 'active';
        $product->save();

        return back()->with('success', 'Product status updated!');
    }

    // View single product
    public function show(Product $product)
    {
        $product->load(['category', 'tags', 'user']);
        return view('admin.products.show', compact('product'));
    }
}
