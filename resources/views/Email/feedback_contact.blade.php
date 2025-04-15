<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Cảm ơn vì góp ý của bạn</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #eef2f7;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      color: #333;
    }

    .email-container {
      max-width: 640px;
      margin: 40px auto;
      background-color: #fff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
    }

    .header {
      background: linear-gradient(135deg, #007bff, #00c6ff);
      color: #fff;
      padding: 32px 24px;
      text-align: center;
    }

    .header h1 {
      margin: 0;
      font-size: 28px;
      font-weight: 700;
    }

    .content {
      padding: 32px 24px;
    }

    .content p {
      font-size: 16px;
      line-height: 1.7;
      margin-bottom: 18px;
    }

    .highlight {
      font-weight: 600;
      color: #0056b3;
    }

    .section {
      margin-top: 32px;
    }

    .section-title {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 12px;
      color: #333;
    }

    .feedback-box {
      background-color: #f5f9ff;
      border-left: 5px solid #007bff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
      font-size: 15px;
    }

    .response-box {
      background-color: #fefefe;
      border-left: 5px solid #28a745;
      padding: 20px;
      border-radius: 8px;
      margin-top: 20px;
      box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
      font-size: 15px;
    }

    .btn-primary {
      display: inline-block;
      background-color: #007bff;
      color: #fff;
      padding: 12px 24px;
      text-decoration: none;
      border-radius: 8px;
      font-weight: 600;
      font-size: 15px;
      margin-top: 28px;
      box-shadow: 0 4px 12px rgba(0, 123, 255, 0.3);
      transition: all 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #0056b3;
      box-shadow: 0 6px 16px rgba(0, 123, 255, 0.45);
    }

    .footer {
      text-align: center;
      background-color: #f0f4f8;
      padding: 20px;
      font-size: 14px;
      color: #666;
      border-top: 1px solid #e0e0e0;
    }

    .footer a {
      color: #007bff;
      text-decoration: none;
      font-weight: 500;
    }
  </style>
</head>
<body>
  <div class="email-container">
    <div class="header">
      <h1>Cảm ơn vì góp ý của bạn!</h1>
    </div>
    <div class="content">
      <p>Xin chào <span class="highlight">{{ $data['name'] }}</span>,</p>
      <p>Chúng tôi rất trân trọng những góp ý từ bạn. Dưới đây là nội dung mà bạn đã gửi cho chúng tôi:</p>

      <div class="section">
        <div class="section-title">Nội dung bạn đã góp ý:</div>
        <div class="feedback-box">
          <p>"{{ $data['content'] }}"</p>
        </div>
      </div>

      <div class="section">
        <div class="section-title">Phản hồi từ chúng tôi:</div>
        <div class="response-box">
          <p>{{ $data['content_feedback'] }}</p>
        </div>
      </div>

      <p>Chúng tôi hy vọng rằng phản hồi này sẽ giúp bạn cảm thấy hài lòng và tiếp tục đồng hành cùng chúng tôi trong tương lai.</p>

      <a href="#" class="btn-primary">Khám phá thêm</a>
    </div>
    <div class="footer">
      <p><strong>{{ config('app.name') }}</strong> - Đồng hành cùng bạn.</p>
      <p>Liên hệ: <a href="mailto:support@yourdomain.com">support@yourdomain.com</a></p>
    </div>
  </div>
</body>
</html>
