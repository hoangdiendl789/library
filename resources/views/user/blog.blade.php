<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ sơ của tôi</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');

        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f3f4f6;
            color: #333;
        }

        .profile-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 25px;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .back-button {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            text-decoration: none;
            color: #007BFF;
            font-weight: 500;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .back-button:hover {
            color: #0056b3;
            transform: translateX(-5px);
        }

        .back-button svg {
            margin-right: 8px;
            width: 18px;
            height: 18px;
            fill: #007BFF;
            transition: all 0.3s ease;
        }

        .back-button:hover svg {
            fill: #0056b3;
        }

        .profile-header {
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #007BFF, #0056b3);
            color: white;
            padding: 20px;
            border-radius: 12px 12px 0 0;
            position: relative;
        }

        .profile-header::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.1);
            pointer-events: none;
            border-radius: 12px 12px 0 0;
        }

        .profile-header img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 20px;
            border: 3px solid white;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .profile-header img:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.6);
        }

        .profile-header h2 {
            margin: 0;
            font-size: 26px;
            font-weight: 600;
        }

        .profile-header p {
            margin: 5px 0 0;
            font-size: 14px;
        }

        .profile-content {
            margin-top: 20px;
        }

        .profile-content h3 {
            font-size: 20px;
            color: #e57373;
            margin-bottom: 15px;
        }

        .profile-content .info {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            animation: slideIn 0.5s ease;
        }

        .profile-content .info label {
            font-weight: 500;
            color: #444;
            flex: 0 0 130px;
            font-size: 16px;
        }

        .profile-content .info span {
            color: #0056b3;
            font-size: 16px;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            background-color: #007BFF;
            color: #ffffff;
            text-decoration: none;
            font-size: 16px;
            border-radius: 6px;
            font-weight: 500;
            text-align: center;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background-color: #0056b3;
            box-shadow: 0 4px 10px rgba(0, 123, 255, 0.3);
            transform: translateY(-2px);
        }

        .btn:active {
            transform: translateY(1px);
        }

        @media (max-width: 768px) {
            .profile-container {
                padding: 15px;
            }

            .profile-header {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .profile-header img {
                margin-bottom: 15px;
            }

            .profile-content .info label {
                flex: 0 0 100px;
            }
        }
    </style>
</head>
<body>

<div class="profile-container">
    <a href="{{ route('home') }}" class="back-button">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z"/></svg>
    </a>

    <div class="profile-header">
        <img src="{{ asset('storage/images/'.Auth::user()->avatar) }}" alt="Profile Picture">
        <div>
            <h2>{{  Auth::user()->name }}</h2>
            <p>Username: {{  Auth::user()->user_name }}</p>
        </div>
    </div>

    <div class="profile-content">
        <h3>Thông tin cá nhân</h3>
        <div class="info">
            <label>Tên đầy đủ:</label>
            <span>{{  Auth::user()->name }}</span>
        </div>
        <div class="info">
            <label>Số điện thoại:</label>
            <span>{{  Auth::user()->phone }}</span>
        </div>
        <div class="info">
            <label>Địa chỉ:</label>
            <span>{{  Auth::user()->address }}</span>
        </div>
        <div class="info">
            <label>Sinh nhật:</label>
            <span>{{  Auth::user()->birthday }}</span>
        </div>
        <div class="info">
            <label>Email:</label>
            <span>{{  Auth::user()->email }}</span>
        </div>

        <a href="{{ route('edit-user', ['id'=>Auth::id()]) }}" class="btn">Chỉnh sửa hồ sơ</a>
    </div>
</div>

</body>
</html>
