@extends('frontend.layouts.app')

@section('title', 'Home | E-Shopper')


@section('slide')
    @include('frontend.layouts.slide')
@endsection


@section('content')
    <div class="features_items">
        <h2 class="title text-center">Features Items</h2>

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
                            <a href="{{ url('/product/detail/' . $product->id) }}" class="btn btn-default add-to-cart">
                                <i class="fa fa-shopping-cart"></i>Add to cart
                            </a>
                        </div>
                        <div class="product-overlay">
                            <div class="overlay-content">
                                <h2>${{ number_format($product->price) }}</h2>
                                <p><a href="{{ url('/product/detail/' . $product->id) }}" style="color: #fff;">{{ $product->name }}</a></p>
                                <a href="{{ url('/product/detail/' . $product->id) }}" class="btn btn-default add-to-cart">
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
    </div>
@endsection