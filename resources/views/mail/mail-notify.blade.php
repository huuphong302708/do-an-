<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Xác nhận đơn hàng</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    {{-- Thông tin người đặt hàng --}}
    <h2 style="color: #FE980F;">Cảm ơn {{ $data['name'] }} đã đặt hàng tại E-Shopper!</h2>
    <p><b>Email:</b> {{ $data['email'] }}</p>
    <p><b>Số điện thoại:</b> {{ $data['phone'] }}</p>

    {{-- Bảng danh sách sản phẩm trong đơn --}}
    <h3>Chi tiết đơn hàng:</h3>
    <table border="1" cellpadding="8" cellspacing="0" width="100%" style="border-collapse: collapse;">
        <thead>
            <tr style="background: #FE980F; color: #fff;">
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['cart'] as $item)
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td>${{ number_format($item['price']) }}</td>
                    <td>{{ $item['qty'] }}</td>
                    <td>${{ number_format($item['price'] * $item['qty']) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Tổng tiền đơn hàng --}}
    <p style="margin-top: 15px;"><b>Tạm tính:</b> ${{ number_format($data['tongTien']) }}</p>
    <p><b>Eco Tax:</b> ${{ number_format($data['ecoTax']) }}</p>
    <p style="font-size: 18px; color: #FE980F;"><b>Tổng thanh toán: ${{ number_format($data['tongCuoi']) }}</b></p>
</body>
</html>
