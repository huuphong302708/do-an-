<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function add(Request $request)
    {
        // Lấy thông tin sản phẩm
        $id = $request->id;
        $qty = 1;
        if ($request->qty && $request->qty > 0) {
            $qty = (int) $request->qty;
        }

        $product = Product::find($id);
        if (!$product) {
            return response()->json(['error' => 'Không tìm thấy sản phẩm'], 404);
        }

        // Tạo mảng sản phẩm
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

        // Tính qty
        if (session()->has('cart')) {
            $getSession = session()->get('cart');
            $flag = 1;

            foreach ($getSession as $key => $value) {
                if ($value['id'] == $id) {
                    $getSession[$key]['qty'] = $getSession[$key]['qty'] + $qty;
                    session()->put('cart', $getSession);
                    $flag = 0;
                }
            }

            if ($flag == 1) {
                session()->push('cart', $array);
            }
        } else {
            session()->push('cart', $array);
        }

        // Tính tổng số lượng giỏ hàng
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

    // Hiển thị giỏ hàng
    public function index()
    {
        $cart = session()->get('cart', []);

        $tongTien = 0;
        foreach ($cart as $item) {
            $tongTien = $tongTien + ($item['price'] * $item['qty']);
        }

        $ecoTax = 0;
        if ($tongTien > 0) {
            $ecoTax = 2;
        }
        $tongCuoi = $tongTien + $ecoTax;

        return view('frontend.cart.index', compact('cart', 'tongTien', 'ecoTax', 'tongCuoi'));
    }

    // Cập nhật tăng giảm xóa giỏ hàng
    public function update(Request $request)
    {
        $id = $request->id;
        $type = $request->type;

        $getSession = session()->get('cart', []);
        $newQty = 0;
        $thanhTien = 0;

        foreach ($getSession as $key => $value) {
            if ($value['id'] == $id) {
                if ($type == 'up') {
                    $getSession[$key]['qty'] = $getSession[$key]['qty'] + 1;
                    $newQty = $getSession[$key]['qty'];
                    $thanhTien = $getSession[$key]['price'] * $newQty;
                } elseif ($type == 'down') {
                    $getSession[$key]['qty'] = $getSession[$key]['qty'] - 1;
                    if ($getSession[$key]['qty'] <= 0) {
                        unset($getSession[$key]);
                        $newQty = 0;
                    } else {
                        $newQty = $getSession[$key]['qty'];
                        $thanhTien = $getSession[$key]['price'] * $newQty;
                    }
                } elseif ($type == 'delete') {
                    unset($getSession[$key]);
                    $newQty = 0;
                }
            }
        }

        $getSession = array_values($getSession);
        session()->put('cart', $getSession);

        $totalQty = 0;
        $tongTien = 0;
        foreach ($getSession as $item) {
            $totalQty = $totalQty + $item['qty'];
            $tongTien = $tongTien + ($item['price'] * $item['qty']);
        }

        $ecoTax = 0;
        if ($tongTien > 0) {
            $ecoTax = 2;
        }
        $tongCuoi = $tongTien + $ecoTax;

        return response()->json([
            'newQty'    => $newQty,
            'thanhTien' => number_format($thanhTien),
            'tongTien'  => number_format($tongTien),
            'ecoTax'    => number_format($ecoTax),
            'tongCuoi'  => number_format($tongCuoi),
            'totalQty'  => $totalQty,
        ]);
    }
}
