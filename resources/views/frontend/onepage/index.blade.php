@extends('frontend.layouts.app')

@section('title', 'Home | E-Shopper')

{{-- Gọi phần Slide banner lên trang chủ --}}
@section('slide')
    @include('frontend.layouts.slide')
@endsection

{{-- Nội dung chính nằm ở cột bên phải (9 cột) --}}
@section('content')
    <div class="features_items">
        <h2 class="title text-center">Features Items</h2>

        @for($i = 1; $i <= 6; $i++)
            <div class="col-sm-4">
                <div class="product-image-wrapper">
                    <div class="single-products">
                        <div class="productinfo text-center">
                            <img src="{{ asset('frontend/images/home/product' . $i . '.jpg') }}" alt="" />
                            <h2>$56</h2>
                            <p>Easy Polo Black Edition</p>
                            <a href="#" class="btn btn-default add-to-cart">
                                <i class="fa fa-shopping-cart"></i>Add to cart
                            </a>
                        </div>
                        <div class="product-overlay">
                            <div class="overlay-content">
                                <h2>$56</h2>
                                <p>Easy Polo Black Edition</p>
                                <a href="#" class="btn btn-default add-to-cart">
                                    <i class="fa fa-shopping-cart"></i>Add to cart
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="choose">
                        <ul class="nav nav-pills nav-justified">
                            <li><a href="#"><i class="fa fa-plus-square"></i>Add to wishlist</a></li>
                            <li><a href="#"><i class="fa fa-plus-square"></i>Add to compare</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        @endfor
    </div>
@endsection