<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    /**
     * @param  \Illuminate\Http\Request  $request
     * @return \Inertia\Response
     */
    public function index(Request $request)
    {
        $query = Product::with('category');
        
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }
        
        $products = $query->paginate(15);
        $categories = Category::all();
        
        return Inertia::render('Products/Index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => $request->only(['category']),
        ]);
    }
    
    /**
     * @param  int  $id
     * @return \Inertia\Response
     */
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        
        return Inertia::render('Products/Show', [
            'product' => $product,
        ]);
    }
}
