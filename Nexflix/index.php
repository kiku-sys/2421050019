<?php
include('connect.php');
$sqlTheLoai = "SELECT * FROM the_loai";
$resultTheLoai = mysqli_query($conn, $sqlTheLoai);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ - Netflix</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Đầu trang -->
    <header>
        <!-- Danh mục -->
        <nav class="danh-muc">
            <ul class="danh-sach-muc">
                <img class="logo" src="./upload/logo.svg">
                <li class="muc dang-chon"><a class="lien-ket-muc "href="index.php?trang=trangchu">Trang chủ</a></li>
                <li class="muc"><a class="lien-ket-muc" href="a">Nhân vật</a></li>
                <li class="muc"><a class="lien-ket-muc" href="a">Series</a></li>
                <li class="muc"><a class="lien-ket-muc" href="index.php?trang=phim">Phim</a></li>
                <li class="muc"><a class="lien-ket-muc" href="a">Mới & Phổ biến</a></li>
                <li class="muc"><a class="lien-ket-muc" href="a">Netflix của tôi</a></li>
                <li class="muc"><a class="lien-ket-muc" href="a">Duyệt tìm theo ngôn ngữ</a></li>
            </ul>
        </nav>
        <div class="chuc-nang">
            <img class="avata" src="../ảnh/avt.jpg" alt="">
        </div>
    </header>
    <!-- Nội dung trang -->
    <main>
        <?php
        include('connect.php');
        if(isset($_GET['trang'])){
            switch($_GET['trang']){
                case "trangchu":
                    include("trangchu.php");
                    break;
                case "phim":
                    include("phim.php");
                    break;
                case "chitietphim":
                    include("chitietphim.php");
                    break;
                case "dangxuat":
                    session_destroy();
                    header('location: dangnhap.php');
                    break;
            } 
        }
    ?>
    </main>
    <!-- Chân trang -->
    <footer>
        <div class="the-loai">
            <h3>Nhân vật</h3>
            <div class="nhan-vat">
                <div class="anh-nhan-vat">
                    <img src="./upload/avt1.png" alt="">
                </div>
                <div class="anh-nhan-vat">
                    <img src="./upload/avt2.png" alt="">
                </div>
                <div class="anh-nhan-vat">
                    <img src="./upload/avt3.png" alt="">
                </div>
                <div class="anh-nhan-vat">
                    <img src="./upload/avt1.png" alt="">
                </div>
                <div class="anh-nhan-vat">
                    <img src="./upload/avt3.png" alt="">
                </div>
            </div>
        </div>
        <div class="mo-ta">
            <div class="ul">
                <div class="li">Mô tả âm thanh</div>
                <div class="li">Việc làm</div>
                <div class="li">Tùy chọn Cookie</div>
            </div>
            <div class="ul">
                <div class="li">Thẻ quà tặng</div>
                <div class="li">Điều khoản sử dụng</div>
                <div class="li">Thông tin doanh nghiệp</div>
            </div>
            <div class="ul">
                <div class="li">Trung tâm đa phương tiện</div>
                <div class="li">Quyền riêng tư</div>
                <div class="li">Liên hệ với chúng tôi</div>
            </div>
            <div class="ul">
                <div class="li">Quan hệ với nhà đầu tư</div>
                <div class="li">Thông báo pháp lý</div>
            </div>
        </div>
    </footer>
    <script src="script.js"></script>
</body>
</html>
<!-- <iframe src="https://www.youtube.com/embed/nm1hA18q_Ws?si=P32Ctu5-68iqTcMA" ></iframe> -->