@extends('frontend.layouts.app')

@section('title', 'Cart | E-Shopper')

@section('content')
<section id="cart_items">
    <div class="breadcrumbs">
        <ol class="breadcrumb">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li class="active">Shopping Cart</li>
        </ol>
    </div>

    {{-- Bảng danh sách sản phẩm trong giỏ hàng --}}
    <div class="table-responsive cart_info">
        <table class="table table-condensed">
            <thead>
                <tr class="cart_menu">
                    <td class="image">Item</td>
                    <td class="description"></td>
                    <td class="price">Price</td>
                    <td class="quantity">Quantity</td>
                    <td class="total">Total</td>
                    <td></td>
                </tr>
            </thead>
            <tbody>
                @if(empty($cart))
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 30px;">
                            Giỏ hàng đang trống.
                        </td>
                    </tr>
                @else
                    @foreach($cart as $item)
                        <tr>
                            <td class="cart_product">
                                <a href="{{ url('/product/detail/' . $item['id']) }}">
                                    @if(!empty($item['image']))
                                        <img src="{{ asset('upload/product/hinh85_' . $item['image']) }}" alt="" width="85" height="84">
                                    @else
                                        <img src="{{ asset('frontend/images/cart/one.png') }}" alt="" width="85" height="84">
                                    @endif
                                </a>
                            </td>
                            <td class="cart_description">
                                <h4><a href="{{ url('/product/detail/' . $item['id']) }}">{{ $item['name'] }}</a></h4>
                                <p>Web ID: {{ $item['id'] }}</p>
                            </td>
                            <td class="cart_price">
                                <p>${{ number_format($item['price']) }}</p>
                            </td>
                            <td class="cart_quantity">
                                <div class="cart_quantity_button">
                                    <a class="cart_quantity_up" href="#" data-id="{{ $item['id'] }}"> + </a>
                                    <input class="cart_quantity_input" type="text" name="quantity" value="{{ $item['qty'] }}" autocomplete="off" size="2" readonly>
                                    <a class="cart_quantity_down" href="#" data-id="{{ $item['id'] }}"> - </a>
                                </div>
                            </td>
                            <td class="cart_total">
                                <p class="cart_total_price">${{ number_format($item['price'] * $item['qty']) }}</p>
                            </td>
                            <td class="cart_delete">
                                <a class="cart_quantity_delete" href="#" data-id="{{ $item['id'] }}"><i class="fa fa-times"></i></a>
                            </td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</section>

{{-- Khung tổng tiền giỏ hàng và nút Checkout --}}
<section id="do_action">
    <div class="heading">
        <h3>What would you like to do next?</h3>
        <p>Choose if you have a discount code or reward points you want to use or would like to estimate your delivery cost.</p>
    </div>
    <div class="row">
        <div class="col-sm-6">
            <div class="chose_area">
                <ul class="user_option">
                    <li>
                        <input type="checkbox">
                        <label>Use Coupon Code</label>
                    </li>
                    <li>
                        <input type="checkbox">
                        <label>Use Gift Voucher</label>
                    </li>
                    <li>
                        <input type="checkbox">
                        <label>Estimate Shipping & Taxes</label>
                    </li>
                </ul>
                <a class="btn btn-default update" href="{{ url('/') }}">Continue Shopping</a>
            </div>
        </div>
        <div class="col-sm-6">
            <div class="total_area">
                <ul>
                    <li>Cart Sub Total <span id="cart-sub-total">${{ number_format($tongTien) }}</span></li>
                    <li>Eco Tax <span id="cart-eco-tax">${{ number_format($ecoTax) }}</span></li>
                    <li>Shipping Cost <span>Free</span></li>
                    <li>Total <span id="cart-grand-total">${{ number_format($tongCuoi) }}</span></li>
                </ul>
                <a class="btn btn-default update" href="{{ url('/cart') }}">Update</a>
                <a class="btn btn-default check_out" href="{{ url('/checkout') }}">Check Out</a>
            </div>
        </div>
    </div>
</section>
@endsection

{{-- AJAX tăng giảm xóa giỏ hàng --}}
@section('js')
<script>
    $(document).ready(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        function updateCart(row, id, type) {
            $.ajax({
                type: 'POST',
                url: "{{ url('/cart/update') }}",
                data: {
                    id: id,
                    type: type
                },
                success: function (res) {
                    if (res.newQty == 0) {
                        row.remove();
                    } else {
                        row.find('.cart_quantity_input').val(res.newQty);
                        row.find('.cart_total_price').text('$' + res.thanhTien);
                    }

                    $('#cart-sub-total').text('$' + res.tongTien);
                    $('#cart-eco-tax').text('$' + res.ecoTax);
                    $('#cart-grand-total').text('$' + res.tongCuoi);
                    $('#cart-count').text(res.totalQty);
                }
            });
        }

        $('.cart_quantity_up').click(function (e) {
            e.preventDefault();
            var row = $(this).closest('tr');
            var id = $(this).data('id');
            updateCart(row, id, 'up');
        });

        $('.cart_quantity_down').click(function (e) {
            e.preventDefault();
            var row = $(this).closest('tr');
            var id = $(this).data('id');
            updateCart(row, id, 'down');
        });

        $('.cart_quantity_delete').click(function (e) {
            e.preventDefault();
            var row = $(this).closest('tr');
            var id = $(this).data('id');
            updateCart(row, id, 'delete');
        });
    });
</script>
@endsection
