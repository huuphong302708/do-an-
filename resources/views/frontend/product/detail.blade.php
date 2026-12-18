@extends('frontend.layouts.app')

@section('title', 'Product Detail | E-Shopper')

@section('content')
<div class="product-details">
    <div class="col-sm-5">
        <div class="view-product">
            @if(!empty($images) && isset($images[0]))
                <a href="{{ asset('upload/product/' . $images[0]) }}" rel="prettyPhoto" id="zoom-link">
                    <img src="{{ asset('upload/product/hinh329_' . $images[0]) }}" alt="" id="main-image" />
                    <h3>ZOOM</h3>
                </a>
            @else
                <a href="{{ asset('frontend/images/product-details/1.jpg') }}" rel="prettyPhoto" id="zoom-link">
                    <img src="{{ asset('frontend/images/product-details/1.jpg') }}" alt="" id="main-image" />
                    <h3>ZOOM</h3>
                </a>
            @endif
        </div>

        @if(!empty($images))
            <div id="similar-product" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner">
                    @for($slide = 0; $slide < 3; $slide++)
                        <div class="item @if($slide == 0) active @endif">
                            @foreach($images as $img)
                                <a href="#" class="small-image-link">
                                    <img src="{{ asset('upload/product/hinh85_' . $img) }}" alt="" class="small-image" width="85" height="84" />
                                </a>
                            @endforeach
                        </div>
                    @endfor
                </div>

                <a class="left item-control" href="#similar-product" data-slide="prev">
                    <i class="fa fa-angle-left"></i>
                </a>
                <a class="right item-control" href="#similar-product" data-slide="next">
                    <i class="fa fa-angle-right"></i>
                </a>
            </div>
        @endif
    </div>

    <div class="col-sm-7">
        <div class="product-information">
            @if($product->status == 0)
                <img src="{{ asset('frontend/images/product-details/new.jpg') }}" class="newarrival" alt="" />
            @endif
            <h2>{{ $product->name }}</h2>
            <p>Web ID: {{ $product->id }}</p>
            <img src="{{ asset('frontend/images/product-details/rating.png') }}" alt="" />
            <span>
                <span>US ${{ number_format($product->price) }}</span>
                <label>Quantity:</label>
                <input type="text" value="1" id="cart-qty" />
                <button type="button" class="btn btn-fefault cart" id="btn-add-cart-detail" data-id="{{ $product->id }}">
                    <i class="fa fa-shopping-cart"></i>
                    Add to cart
                </button>
            </span>
            <p><b>Availability:</b> In Stock</p>
            <p>
                <b>Condition:</b>
                @if($product->status == 1)
                    Sale {{ $product->sale }}%
                @else
                    New
                @endif
            </p>
            <p>
                <b>Brand:</b>
                @if($brand)
                    {{ $brand->name }}
                @endif
            </p>
            <a href=""><img src="{{ asset('frontend/images/product-details/share.png') }}" class="share img-responsive" alt="" /></a>
        </div>
    </div>
</div>

<div class="category-tab shop-details-tab">
    <div class="col-sm-12">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#details" data-toggle="tab">Details</a></li>
            <li><a href="#companyprofile" data-toggle="tab">Company Profile</a></li>
        </ul>
    </div>
    <div class="tab-content">
        <div class="tab-pane fade active in" id="details" style="padding: 15px;">
            <p>{{ $product->detail }}</p>
        </div>
        <div class="tab-pane fade" id="companyprofile" style="padding: 15px;">
            <p>{{ $product->company }}</p>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
    $(document).ready(function () {
        $("a[rel^='prettyPhoto']").prettyPhoto();

        $('.small-image-link').click(function (e) {
            e.preventDefault();
            var hinhNho = $(this).find('img').attr('src');
            var hinhLon = hinhNho.replace('hinh85_', 'hinh329_');
            var hinhGoc = hinhNho.replace('hinh85_', '');

            $('#main-image').attr('src', hinhLon);
            $('#zoom-link').attr('href', hinhGoc);
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#btn-add-cart-detail').click(function () {
            var productId = $(this).data('id');
            var qty = $('#cart-qty').val();

            $.ajax({
                type: 'POST',
                url: "{{ url('/cart/add') }}",
                data: {
                    id: productId,
                    qty: qty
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
