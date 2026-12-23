<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\History;
use App\Mail\MailNotify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    // Hiển thị trang checkout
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

        return view('frontend.checkout.index', compact('cart', 'tongTien', 'ecoTax', 'tongCuoi'));
    }

    // Đặt hàng, lưu lịch sử và gửi mail
    public function order(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        // Kiểm tra đăng nhập hoặc đăng ký nhanh
        if (Auth::check() && Auth::user()->level == 0) {
            $user = Auth::user();
        } else {
            $request->validate([
                'name'     => 'required|string|max:255',
                'email'    => 'required|email|unique:users,email',
                'password' => 'required|min:6',
                'phone'    => 'required',
            ], [
                'name.required'     => 'Vui lòng nhập họ tên.',
                'email.required'    => 'Vui lòng nhập email.',
                'email.email'       => 'Email không đúng định dạng.',
                'email.unique'      => 'Email này đã tồn tại, vui lòng đăng nhập hoặc dùng email khác.',
                'password.required' => 'Vui lòng nhập mật khẩu.',
                'password.min'      => 'Mật khẩu tối thiểu 6 ký tự.',
                'phone.required'    => 'Vui lòng nhập số điện thoại.',
            ]);

            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = bcrypt($request->password);
            $user->phone = $request->phone;
            $user->address = $request->address;
            $user->level = 0;
            $user->save();

            Auth::login($user);
        }

        // Tính tổng tiền
        $tongTien = 0;
        foreach ($cart as $item) {
            $tongTien = $tongTien + ($item['price'] * $item['qty']);
        }
        $ecoTax = 2;
        $tongCuoi = $tongTien + $ecoTax;

        // Lưu bảng histories
        $history = new History();
        $history->email = $user->email;
        $history->phone = $user->phone;
        $history->name = $user->name;
        $history->id_user = $user->id;
        $history->price = $tongCuoi;
        $history->save();

        // Gửi mail hóa đơn
        $data = [
            'subject'  => 'Xác nhận đơn hàng E-Shopper',
            'name'     => $user->name,
            'email'    => $user->email,
            'phone'    => $user->phone,
            'cart'     => $cart,
            'tongTien' => $tongTien,
            'ecoTax'   => $ecoTax,
            'tongCuoi' => $tongCuoi,
        ];

        try {
            Mail::to($user->email)->send(new MailNotify($data));
        } catch (\Exception $th) {
        }

        // Xóa giỏ hàng trong Session
        session()->forget('cart');

        return redirect()->route('home')->with('success', 'Đặt hàng thành công! Vui lòng kiểm tra email của bạn.');
    }
}
