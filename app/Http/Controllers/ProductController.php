<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        confirmDelete('Delete this product','Data will be deleted permanently');
        $products = Product::with('category:id,category_name')->select('id','product_name','slug','category_id','description','image','is_active')->get()->map(function($q){
            $q->image = asset('storage/product/'.$q->image);
            return $q;
        });

        return view('product.index', compact('products'));
    }

    public function create()
    {
        return view('product.create');
    }
}
