<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductTag\AssignTagRequest;
use App\Http\Requests\Admin\ProductTag\RemoveTagRequest;
use App\Models\ProductTag;
use App\Models\Product;
use App\Models\Tag;
use App\Services\ProductTagService;
use Illuminate\Http\Request;

class ProductTagController extends Controller
{
    protected ProductTagService $service;

    public function __construct(ProductTagService $service)
    {
        $this->service = $service;
    }

    /**
     * List all product-tag assignments with optional filters
     */
    public function index(Request $request)
    {
        $query = ProductTag::with(['product', 'tag']);

        // optional filters
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }
        if ($request->filled('tag_id')) {
            $query->where('tag_id', $request->tag_id);
        }
        if ($request->filled('product_type')) {
            $query->where('product_type', $request->product_type);
        }

        $items = $query->paginate(20);

        return view('admin.product-tags.index', compact('items'));
    }

    /**
     * Show form to assign a tag
     */
    public function create()
    {
        $products = Product::select('id','name')->get();
        $tags = Tag::select('id','name')->get();
        return view('admin.product-tags.create', compact('products', 'tags'));
    }

    /**
     * Store a new tag assignment
     */
    public function store(AssignTagRequest $request)
    {
        $data = $request->only(['product_id','tag_id','product_type']);
        $this->service->assignTag($data);

        return redirect()->route('admin.product-tags.index')
            ->with('success', 'Tag assigned successfully.');
    }

    /**
     * Show form to edit an assignment
     */
    public function edit(ProductTag $productTag)
    {
        $products = Product::select('id','name')->get();
        $tags = Tag::select('id','name')->get();
        return view('admin.product-tags.edit', compact('productTag','products','tags'));
    }

    /**
     * Update an assignment
     */
    public function update(AssignTagRequest $request, ProductTag $productTag)
    {
        $productTag->update($request->only(['product_id','tag_id','product_type']));
        return redirect()->route('admin.product-tags.index')
            ->with('success', 'Assignment updated successfully.');
    }

    /**
     * Delete an assignment
     */
    public function destroy(ProductTag $productTag)
    {
        $productTag->delete();
        return redirect()->route('admin.product-tags.index')
            ->with('success','Assignment removed.');
    }

    /**
     * Show form to remove by attributes
     */
    public function removeForm()
    {
        return view('admin.product-tags.remove');
    }

    /**
     * Remove assignments by given attributes
     */
    public function removeByAttributes(RemoveTagRequest $request)
    {
        $filters = $request->only(['product_id','tag_id','product_type']);

        $deleted = $this->service->removeByAttributes($filters);

        return redirect()->route('admin.product-tags.index')
            ->with('success', "$deleted assignments removed.");
    }
}
