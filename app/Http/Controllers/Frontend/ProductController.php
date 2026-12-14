<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Http\Requests\Frontend\ProductRequest;
use Intervention\Image\Laravel\Facades\Image;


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

        $data = [];
        if ($request->hasFile('image')) {
            if (!file_exists(public_path('upload/product'))) {
                mkdir(public_path('upload/product'), 0777, true);
            }

            foreach ($request->file('image') as $xx) {
                $image = Image::decode($xx);

                $name = time() . '_' . $xx->getClientOriginalName();
                $name_2 = 'hinh329_' . $name;
                $name_3 = 'hinh85_' . $name;

                $path = public_path('upload/product/' . $name);
                $path2 = public_path('upload/product/' . $name_2);
                $path3 = public_path('upload/product/' . $name_3);

                $image->save($path);
                $image->resize(329, 380)->save($path2);
                $image->resize(85, 84)->save($path3);

                $data[] = $name;
            }
        }

        $product = new Product();
        $product->id_user = Auth::id();
        $product->name = $request->name;
        $product->price = $request->price;
        $product->id_category = $request->id_category;
        $product->id_brand = $request->id_brand;
        $product->status = $request->status;
        $product->sale = $sale;
        $product->company = $request->company;
        $product->detail = $request->detail;
        $product->image = json_encode($data);
        $product->save();

        return redirect()->route('account.my-product')->with('success', 'Thêm sản phẩm thành công!');
    }
}
