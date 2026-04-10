<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Product;
use App\Services\FeatureAccessService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!FeatureAccessService::check(auth()->user(), 'product-showcase')) {
                abort(403, 'This feature requires the Product Showcase add-on.');
            }
            return $next($request);
        });
    }
    
    public function index(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        
        $query = \App\Models\Product::whereHas('card', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->with('card');

        if ($request->has('search') && $request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('status') && $request->status !== '') {
            $query->where('is_active', $request->status);
        }

        if ($request->has('card_id') && $request->card_id) {
            $query->where('card_id', $request->card_id);
        }

        $products = $query->latest()->paginate(15);

        return view('products.index', compact('products'));
    }

    public function show(\App\Models\Product $product)
    {
        $this->authorize('update', $product->card);
        return view('products.show', compact('product'));
    }

    public function create(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $cards = $user->cards()->where('is_active', true)->get();
        return view('products.create', compact('cards'));
    }

    public function edit(Product $product)
    {
        $this->authorize('update', $product->card);
        $cards = auth()->user()->cards()->where('is_active', true)->get();
        return view('products.edit', compact('product', 'cards'));
    }

    public function store(Request $request)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $card = $user->cards()->where('is_active', true)->first();

        if (!$card) {
            return back()->with('error', 'Please create a card first.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'currency' => 'nullable|string|size:3',
            'image_url' => 'nullable|url',
            'product_url' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $maxOrder = $card->products()->max('sort_order') ?? 0;

        $product = $card->products()->create([
            ...$validated,
            'sort_order' => $maxOrder + 1,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        return back()->with('success', 'Product added successfully.');
    }

    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product->card);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'currency' => 'nullable|string|size:3',
            'image_url' => 'nullable|url',
            'product_url' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $product->update($validated);

        return back()->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $this->authorize('update', $product->card);

        $product->delete();

        return back()->with('success', 'Product deleted.');
    }

    public function toggle(Product $product)
    {
        $this->authorize('update', $product->card);

        $product->update(['is_active' => !$product->is_active]);

        return back();
    }

    public function reorder(Request $request, Card $card)
    {
        $this->authorize('update', $card);

        $validated = $request->validate([
            'products' => 'required|array',
            'products.*' => 'exists:products,id',
        ]);

        foreach ($validated['products'] as $index => $productId) {
            Product::where('id', $productId)->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}
