<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approved Borrowers - The VIP Club</title>
    <style>
        body {
            font-family: "Comic Sans MS", sans-serif;
            margin: 20px;
            background-color: #fffbe6;
        }
        h1 {
            text-align: center;
            color: #ff5722;
        }
        table {
            width: 70%;
            margin: 20px auto;
            border-collapse: collapse;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }
        th, td {
            border: 2px dashed #ff9800;
            padding: 12px;
            text-align: center;
            font-size: 1rem;
        }
        th {
            background-color: #2aa065;
            font-weight: bold;
            color: #fff;
        }
        tr:nth-child(even) {
            background-color: #fff3e0;
        }
        tr:hover {
            background-color: #ffe0b2;
            transform: scale(1.02);
            transition: all 0.2s;
        }
        .bg-success {
            background-color: #cabf1e;
            color: white;
            font-weight: bold;
        }
        .bg-danger {
            background-color: #f44336;
            color: white;
            font-weight: bold;
        }
        a {
            display: block;
            text-align: center;
            margin-bottom: 20px;
            font-size: 1.2rem;
            text-decoration: none;
            color: #3f51b5;
            font-weight: bold;
        }
        a:hover {
            color: #673ab7;
        }
        .detail-icon {
            cursor: pointer;
            font-size: 1.2rem;
            color: #3f51b5;
        }
        .detail-icon:hover {
            color: #673ab7;
        }
    </style>
</head>
<body>
    <a href="{{ route('home') }}">👈 Quay lại</a>
    <h1>Danh sách yêu cầu đang đợi phê duyệt</h1>
    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Người mượn</th>
                <th>Ngày mượn</th>
                <th>Ngày hẹn trả</th>
                <th>Ngày duyệt</th>
                <th>Chi tiết</th>
                <th>Trạng thái</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pending as $key => $value)
                <tr>
                    <td>{{ $value->id }}</td>
                    <td>{{ $value->user_name }}</td>
                    <td>{{ $value->borrow_date }}</td>
                    <td>{{ $value->due_date }}</td>
                    <td>{{ $value->updated_at }}</td>
                    <td>
                        <a href="{{ route('detail-request', ['id' => $value->id]) }}" class="detail-icon" title="Xem chi tiết">
                            🔍
                        </a>
                    </td>
                    <td class="bg-success">
                        Chờ duyệt
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
