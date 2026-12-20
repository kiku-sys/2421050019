<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <style>
        body{
            margin: 0px;
        }
        ul{
            margin: 0px;
        }
        nav{
            background-color: pink;
        }
        ul{
            display: flex;
            gap: 20px;
        }
        li{
            list-style: none;
            padding: 10px;
            a{
                text-decoration: none;
                color: black;
                font-weight: bold;
            }
            a:hover{
                background-color: grey;
            }
        }
    </style>
</head>
<body>
    <?php
        session_start();
        if(!isset($_SESSION['dangNhapThanhCong']) && !$_SESSION['dangNhapThanhCong'] == "sucses"){
            header('location: dangnhap.php');
        }
    ?>
    <nav>
        <ul>
            <li><a href="index.php?trang=nhacungcap">Nhà cung cấp</a></li>
            <li><a href="index.php?trang=themmoi">Thêm mới</a></li>
            <li><a href="index.php?trang=dangxuat">Đăng xuất</a></li>
        </ul>
    </nav>
    <?php
        include('connect.php');
        if(isset($_GET['trang'])){
            switch($_GET['trang']){
                case "nhacungcap":
                    include("nhacungcap.php");
                    break;
                case "themmoi":
                    include("themmoi.php");
                    break;
                case "capnhat":
                    include("capnhat.php");
                    break;
                case "xoa":
                    include("xoa.php");
                    break;
                case "dangxuat":
                    session_destroy();
                    header('location: dangnhap.php');
                    break;
            } 
        }
    ?>
</body>
</html>