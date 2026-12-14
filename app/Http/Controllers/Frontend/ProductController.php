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
        $dataImages = [];
        if ($request->hasFile('image')) {
            $folder = public_path('upload/product/' . Auth::id());
            if (!file_exists($folder)) {
                mkdir($folder, 0777, true);
            }

            foreach ($request->file('image') as $file) {
                $name = time() . '_' . $file->getClientOriginalName();
                $name329 = 'hinh329_' . $name;
                $name85 = 'hinh85_' . $name;

                $image = Image::read($file);
                $image->save($folder . '/' . $name);
                $image->resize(329, 380)->save($folder . '/' . $name329);
                $image->resize(85, 84)->save($folder . '/' . $name85);

                $dataImages[] = $name;
            }
        }

        $imageJson = null;
        if (!empty($dataImages)) {
            $imageJson = json_encode($dataImages);
        }

        Product::create([
            'id_user'     => Auth::id(),
            'name'        => $request->name,
            'price'       => $request->price,
            'id_category' => $request->id_category,
            'id_brand'    => $request->id_brand,
            'status'      => $request->status,
            'sale'        => $sale,
            'image'       => $imageJson,
            'company'     => $request->company,
            'detail'      => $request->detail,
        ]);

        return redirect()->route('account.my-product')->with('success', 'Thêm sản phẩm thành công!');
    }
}
