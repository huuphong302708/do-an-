@extends('frontend.layouts.app')

@section('title', 'Checkout | E-Shopper')

@section('content')
<section id="cart_items">
    <div class="breadcrumbs">
        <ol class="breadcrumb">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li class="active">Check out</li>
        </ol>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/checkout') }}" method="POST">
        @csrf

        {{-- Thông tin người mua hoặc form đăng ký nhanh --}}
        <div class="shopper-informations" style="margin-bottom: 30px;">
            <div class="row">
                <div class="col-sm-6">
                    @if(Auth::check() && Auth::user()->level == 0)
                        <div class="shopper-info">
                            <p>Thông tin người đặt hàng</p>
                            <p><b>Họ tên:</b> {{ Auth::user()->name }}</p>
                            <p><b>Email:</b> {{ Auth::user()->email }}</p>
                            <p><b>Số điện thoại:</b> {{ Auth::user()->phone }}</p>
                            <p><b>Địa chỉ:</b> {{ Auth::user()->address }}</p>
                        </div>
                    @else
                        <div class="signup-form">
                            <h2>Đăng ký nhanh để đặt hàng!</h2>
                            <input type="text" name="name" placeholder="Name *" value="{{ old('name') }}" />
                            <input type="email" name="email" placeholder="Email *" value="{{ old('email') }}" />
                            <input type="password" name="password" placeholder="Password *" />
                            <input type="text" name="phone" placeholder="Phone *" value="{{ old('phone') }}" />
                            <input type="text" name="address" placeholder="Address" value="{{ old('address') }}" />
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Bảng xem lại giỏ hàng và tổng tiền --}}
        <div class="review-payment">
            <h2>Review & Payment</h2>
        </div>

        <div class="table-responsive cart_info">
            <table class="table table-condensed">
                <thead>
                    <tr class="cart_menu">
                        <td class="image">Item</td>
                        <td class="description"></td>
                        <td class="price">Price</td>
                        <td class="quantity">Quantity</td>
                        <td class="total">Total</td>
                    </tr>
                </thead>
                <tbody>
                    @if(empty($cart))
                        <tr>
                            <td colspan="5" class="text-center" style="padding: 30px;">
                                Giỏ hàng đang trống.
                            </td>
                        </tr>
                    @else
                        @foreach($cart as $item)
                            <tr>
                                <td class="cart_product">
                                    @if(!empty($item['image']))
                                        <img src="{{ asset('upload/product/hinh85_' . $item['image']) }}" alt="" width="85" height="84">
                                    @else
                                        <img src="{{ asset('frontend/images/cart/one.png') }}" alt="" width="85" height="84">
                                    @endif
                                </td>
                                <td class="cart_description">
                                    <h4><a href="{{ url('/product/detail/' . $item['id']) }}">{{ $item['name'] }}</a></h4>
                                    <p>Web ID: {{ $item['id'] }}</p>
                                </td>
                                <td class="cart_price">
                                    <p>${{ number_format($item['price']) }}</p>
                                </td>
                                <td class="cart_quantity">
                                    <p>{{ $item['qty'] }}</p>
                                </td>
                                <td class="cart_total">
                                    <p class="cart_total_price">${{ number_format($item['price'] * $item['qty']) }}</p>
                                </td>
                            </tr>
                        @endforeach
                        <tr>
                            <td colspan="3">&nbsp;</td>
                            <td colspan="2">
                                <table class="table table-condensed total-result">
                                    <tr>
                                        <td>Cart Sub Total</td>
                                        <td>${{ number_format($tongTien) }}</td>
                                    </tr>
                                    <tr>
                                        <td>Eco Tax</td>
                                        <td>${{ number_format($ecoTax) }}</td>
                                    </tr>
                                    <tr class="shipping-cost">
                                        <td>Shipping Cost</td>
                                        <td>Free</td>
                                    </tr>
                                    <tr>
                                        <td>Total</td>
                                        <td><span>${{ number_format($tongCuoi) }}</span></td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        @if(!empty($cart))
            <div style="text-align: right; margin-bottom: 40px;">
                <button type="submit" class="btn btn-primary" style="margin-top: 0; padding: 10px 30px;">Order</button>
            </div>
        @endif
    </form>
</section>
@endsection
