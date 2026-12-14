@extends('frontend.layouts.app')

@section('title', 'My Product | E-Shopper')

@section('content')
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="table-responsive cart_info" style="border: 1px solid #E6E4DF; margin-bottom: 20px;">
    <table class="table table-condensed" style="margin-bottom: 0;">
        <thead>
            <tr class="cart_menu" style="background: #FE980F; color: #fff; height: 50px;">
                <td>Id</td>
                <td>Name</td>
                <td>Image</td>
                <td>Price</td>
                <td colspan="2">Action</td>
            </tr>
        </thead>
        <tbody>
            @if($products->isEmpty())
                <tr>
                    <td colspan="6" class="text-center" style="padding: 20px;">
                        Không có mặt hàng nào
                    </td>
                </tr>
            @else
                @foreach($products as $product)
                    @php
                        $images = json_decode($product->image, true);
                    @endphp
                    <tr>
                        <td><a href="">{{ $product->id }}</a></td>
                        <td><a href="">{{ $product->name }}</a></td>
                        <td>
                            @if(!empty($images) && isset($images[0]))
                                <img src="{{ asset('upload/product/' . $product->id_user . '/hinh85_' . $images[0]) }}" alt="">
                            @else
                                <span style="color: #999;">Chưa có ảnh</span>
                            @endif
                        </td>
                        <td class="cart_price">
                            <p>${{ number_format($product->price) }}</p>
                        </td>
                        <td>
                            <a href="{{ url('/account/edit-product/' . $product->id) }}"><i class="fa fa-edit" style="font-size: 18px;"></i></a>
                        </td>
                        <td>
                            <a href="{{ url('/account/delete-product/' . $product->id) }}" onclick="return confirm('Bạn có chắc muốn xoá sản phẩm này?')"><i class="fa fa-times" style="font-size: 18px;"></i></a>
                        </td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>
</div>

<div style="text-align: right; margin-bottom: 30px;">
    <a href="{{ route('account.add-product') }}" class="btn btn-primary" style="margin-top: 0;">Add New</a>
</div>
@endsection
