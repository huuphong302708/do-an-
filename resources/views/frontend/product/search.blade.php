@extends('frontend.layouts.app')

@section('title', 'Search | E-Shopper')

@section('content')
    <div class="features_items">
        <h2 class="title text-center">Search Result: {{ $keyword }}</h2>

        {{-- Danh sách sản phẩm tìm được --}}
        @if($products->isEmpty())
            <p class="text-center" style="padding: 30px; font-size: 16px;">
                Không tìm thấy sản phẩm nào phù hợp.
            </p>
        @else
            @foreach($products as $product)
                @php
                    $images = json_decode($product->image, true);
                @endphp
                <div class="col-sm-4">
                    <div class="product-image-wrapper">
                        <div class="single-products">
                            <div class="productinfo text-center">
                                @if(!empty($images) && isset($images[0]))
                                    <img src="{{ asset('upload/product/hinh329_' . $images[0]) }}" alt="" />
                                @else
                                    <img src="{{ asset('frontend/images/home/product1.jpg') }}" alt="" />
                                @endif
                                <h2>${{ number_format($product->price) }}</h2>
                                <p>{{ $product->name }}</p>
                                <a href="#" class="btn btn-default add-to-cart btn-add-cart" data-id="{{ $product->id }}">
                                    <i class="fa fa-shopping-cart"></i>Add to cart
                                </a>
                            </div>
                            <div class="product-overlay">
                                <div class="overlay-content">
                                    <h2>${{ number_format($product->price) }}</h2>
                                    <p><a href="{{ url('/product/detail/' . $product->id) }}" style="color: #fff;">{{ $product->name }}</a></p>
                                    <a href="#" class="btn btn-default add-to-cart btn-add-cart" data-id="{{ $product->id }}">
                                        <i class="fa fa-shopping-cart"></i>Add to cart
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="choose">
                            <ul class="nav nav-pills nav-justified">
                                <li><a href="#"><i class="fa fa-plus-square"></i>Add to wishlist</a></li>
                                <li><a href="{{ url('/product/detail/' . $product->id) }}"><i class="fa fa-plus-square"></i>Product detail</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
@endsection

{{-- AJAX thêm giỏ hàng --}}
@section('js')
<script>
    $(document).ready(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('.btn-add-cart').click(function (e) {
            e.preventDefault();
            var productId = $(this).data('id');

            $.ajax({
                type: 'POST',
                url: "{{ url('/cart/add') }}",
                data: {
                    id: productId
                },
                success: function (res) {
                    $('#cart-count').text(res.totalQty);
                    alert('Đã thêm sản phẩm vào giỏ hàng!');
                }
            });
        });
    });
</script>
@endsection
