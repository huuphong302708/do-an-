<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Http\Requests\Frontend\ProductRequest;

class ProductController extends Controller
{
    public function myProduct()
    {
        $products = Product::where('id_user', Auth::id())->orderBy('id', 'desc')->get();
        return view('frontend.product.my-product', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('frontend.product.add-product', compact('categories', 'brands'));
    }

    public function store(ProductRequest $request)
    {
        $sale = 0;
        if ($request->status == 1 && $request->sale) {
            $sale = $request->sale;
        }

        Product::create([
            'id_user'     => Auth::id(),
            'name'        => $request->name,
            'price'       => $request->price,
            'id_category' => $request->id_category,
            'id_brand'    => $request->id_brand,
            'status'      => $request->status,
            'sale'        => $sale,
            'company'     => $request->company,
            'detail'      => $request->detail,
        ]);

        return redirect()->route('account.my-product')->with('success', 'Thêm sản phẩm thành công!');
    }
}
