<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request)
    {
        $id = $request->id;
        $qty = 1;
        if ($request->qty && $request->qty > 0) {
            $qty = (int) $request->qty;
        }

        $product = Product::find($id);
        if (!$product) {
            return response()->json(['error' => 'Không tìm thấy sản phẩm'], 404);
        }

        $image = '';
        if ($product->image) {
            $arrImage = json_decode($product->image, true);
            if (!empty($arrImage) && isset($arrImage[0])) {
                $image = $arrImage[0];
            }
        }

        $array = [
            'id'    => $product->id,
            'name'  => $product->name,
            'price' => $product->price,
            'image' => $image,
            'qty'   => $qty,
        ];

        session()->push('cart', $array);

        $cart = session()->get('cart');
        $totalQty = 0;
        foreach ($cart as $item) {
            $totalQty = $totalQty + $item['qty'];
        }

        return response()->json([
            'totalQty' => $totalQty,
            'cart'     => $cart,
        ]);
    }
}
