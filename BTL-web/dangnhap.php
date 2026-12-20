<?php
    if(isset($_POST['tenDangNhap']) && isset($_POST['matKhau'])){
        $tenDangNhap = $_POST['tenDangNhap'];
        $matKhau = $_POST['matKhau'];

        if ($tenDangNhap=="admin" && $matKhau=="123"){
            //echo "Đăng nhập thành công";
            session_start();
            $_SESSION['dangNhapThanhCong'] = "sucses";
            header('location: danhsach.php'); //chuyển hướng sang trang chủ
        }elseif($tenDangNhap=="admin" && $matKhau=="1234"){
            session_start();
            $_SESSION['dangNhapThanhCong'] = "sucses";
            header('location: index.php');
        } else {
            echo "Tên đăng nhập hoặc mật khẩu không chính xác";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Đăng nhập</h1>
    <!-- khi nào dùng get và ... với thông tin quan trọng thì dùng post, get thường để lấy thông tin giao diện -->
    <form action="dangnhap.php" method="POST">
        <div>
            <p>Tên đăng nhập</p>
            <input name="tenDangNhap" type="text">
        </div>
         <div>
            <p>Mật khẩu</p>
            <input name="matKhau" type="password">
        </div>
         <div>
            <button>Đăng nhập</button>
        </div>

    </form>
</body>
</html>