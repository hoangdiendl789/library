<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông báo thay đổi trạng thái đơn hàng</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f7;
            margin: 0;
            padding: 0;
            color: #333333;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            background-color: #007bff;
            color: white;
            text-align: center;
            padding: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 20px;
        }
        .content p {
            margin: 0 0 10px;
            line-height: 1.6;
            font-size: 16px;
        }
        .content .info {
            background-color: #f9f9f9;
            border: 1px solid #e0e0e0;
            padding: 15px;
            margin: 15px 0;
            border-radius: 8px;
        }
        .content .info p {
            margin: 5px 0;
        }
        .info strong {
            color: #007bff;
        }
        .footer {
            text-align: center;
            padding: 15px;
            font-size: 14px;
            color: #555555;
            background: #f9f9f9;
            border-top: 1px solid #dddddd;
        }
        .footer a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>Thông báo thay đổi trạng thái đơn hàng</h1>
        </div>
        <div class="content">
            <p>Xin chào <strong>{{ $data['name'] }}</strong>,</p>
            <p>Trạng thái đơn hàng của bạn đã được thay đổi. Dưới đây là thông tin chi tiết:</p>

            <div class="info">
                <p><strong>ID đơn hàng:</strong> {{ $data['id'] }}</p>
                <p><strong>Trạng thái trước:</strong> <span style="color: #dc3545;">{{  $data['truoc'] }}</span></p>
                <p><strong>Trạng thái hiện tại:</strong> <span style="color: #28a745;">{{  $data['sau'] }}</span></p>
            </div>

            <p>Cảm ơn bạn đã lựa chọn dịch vụ của chúng tôi!</p>
        </div>
        <div class="footer">
            <p><strong>{{ config('app.name') }}</strong> - Đồng hành cùng bạn.</p>
            <p>Liên hệ: <a href="mailto:support@yourdomain.com">support@yourdomain.com</a></p>
        </div>
    </div>
</body>
</html>
