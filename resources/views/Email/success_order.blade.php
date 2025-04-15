<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hóa Đơn</title>
    {{-- <link rel="stylesheet" type="text/css" href="/clients/css/email_success_order.css"> bị lỗi chưa fix kịp --}}
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f8f8;
            padding: 20px;
            color: #333;
        }

        .invoice-container {
            background: #fff;
            padding: 30px;
            max-width: 800px;
            margin: auto;
            box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        h1 {
            text-align: center;
            color: #444;
            margin-bottom: 30px;
        }

        .section {
            margin-bottom: 30px;
        }

        .section h2 {
            color: #0077cc;
            margin-bottom: 15px;
            border-bottom: 1px solid #ccc;
            padding-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
        }

        .total p {
            font-size: 16px;
            margin: 5px 0;
        }

        .grand-total {
            font-size: 18px;
            color: #e60000;
            font-weight: bold;
            margin-top: 10px;
        }

        .footer {
            text-align: center;
            font-style: italic;
            color: #555;
            margin-top: 40px;
        }

    </style>
</head>
<body>
    <div class="invoice-container">
        <h1>HÓA ĐƠN MUA HÀNG</h1>

        <div class="section">
            <h2>Thông tin người nhận</h2>
            <p><strong>Họ và tên:</strong>{{ $data['guest_name'] }}</p>
            <p><strong>Số điện thoại:</strong> {{ $data['phone'] }}</p>
            <p><strong>Địa chỉ:</strong> {{ $data['address'] }}</p>
            <p><strong>Ghi chú:</strong> {{ $data['note'] != "" ? $data['note'] : "Không có"}}</p>
        </div>

        <div class="section">
            <h2>Chi tiết đơn hàng</h2>
            <table>
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Số lượng</th>
                        <th>Đơn giá</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($carts as $key => $value)
                    <tr>
                        <td>{{ $value->book_name }}</td>
                        <td>{{ $value->quantity }}</td>
                        <td>{{ number_format( $value->book_price ) }}đ</td>
                        <td>{{ number_format($data['total'] / count($carts) ) }}đ</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="section total">
            <p><strong>Tổng tiền hàng:</strong> {{ number_format($data['subtotal']) }}đ</p>
            <p><strong>Phí vận chuyển:</strong> 30,000đ</p>
            <p><strong>Thuế (10%):</strong>{{ number_format($data['vat']) }}đ</p>
            <p class="grand-total"><strong>Tổng thanh toán:</strong> {{ number_format($data['total']) }}đ</p>
        </div>

        <div class="footer">
            <p>Cảm ơn quý khách đã mua hàng!</p>
        </div>
    </div>
</body>
</html>

