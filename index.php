<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Module 1 – Quản lý giải đấu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: url('https://danviet.ex-cdn.com/files/f1/296231569849192448/2023/6/10/chum-anh-man-city-vo-dich-champions-league-6-16864337292631443793561.jpg') no-repeat center center fixed;
            background-size: cover;
        }

        .overlay {
            background: rgba(0,0,0,0.55);
            width: 100%;
            min-height: 100vh;
            padding: 40px 0;
        }

        h1, p {
            color: white;
        }

        .card {
            border-radius: 15px;
            overflow: hidden;
            transition: transform .2s;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .icon-ball {
            font-size: 45px;
            text-align: center;
            margin-bottom: 10px;
        }

        .btn-football {
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="overlay">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="fw-bold text-white">⚽ Module 1 – Quản lý Giải Bóng Đá</h1>
            <p class="text-light">Sinh viên: <b>Phan Minh Vương - B22DCVT598</b></p>
        </div>

        <div class="row g-4">

            <!-- Quản lý thông tin cầu thủ -->
            <div class="col-md-4">
                <div class="card shadow-lg p-3 bg-white">
                    <div class="icon-ball">⚽</div>
                    <h4 class="text-center">Quản lý cầu thủ</h4>
                    <p class="text-center">Thêm – Xóa – Hiển thị danh sách cầu thủ.</p>
                    <a href="players.html" class="btn btn-primary w-100 btn-football">Chọn chức năng</a>
                </div>
            </div>

            <!-- Đăng ký cầu thủ thi đấu cho trận đấu -->
            <div class="col-md-4">
                <div class="card shadow-lg p-3 bg-white">
                    <div class="icon-ball">🏆</div>
                    <h4 class="text-center">Đăng ký thi đấu</h4>
                    <p class="text-center">Chọn trận đấu – CLB – cầu thủ đăng ký.</p>
                    <a href="registration.html" class="btn btn-success w-100 btn-football">Chọn chức năng</a>
                </div>
            </div>

            <!-- Kết quả trận đấu -->
            <div class="col-md-4">
                <div class="card shadow-lg p-3 bg-white">
                    <div class="icon-ball">📊</div>
                    <h4 class="text-center">Kết quả trận đấu</h4>
                    <p class="text-center">Nhập tỷ số – Sự kiện – Lưu kết quả.</p>
                    <a href="results.html" class="btn btn-warning w-100 btn-football">Chọn chức năng</a>
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
