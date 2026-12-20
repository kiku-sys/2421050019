<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ - Web truyện tranh</title>
    <link rel="stylesheet" href="style.css">
</head>
<style>
    body{
        display: flex;
        flex-direction: column;
        min-height: 90vh;
    }
    .noi_dung{
        flex: 1; 
    }
    footer{
        width: 100%;
    }
</style>
<body>
    <?php
        // Lấy giá trị 'trang' trên URL, nếu không có thì mặc định là 'trangchu'
        $trang_hien_tai = isset($_GET['trang']) ? $_GET['trang'] : 'trangchu';
    ?>

    <!-- Đầu trang -->
    <header>
        <!-- Danh mục -->
        <nav class="danh-muc">
            <ul class="danh-sach-muc">
                <a class="lien-ket-muc "href="index.php?trang=trangchu"><img class="logo" src="anh/logomangatoon.svg"></a>
                <li class="muc <?php echo ($trang_hien_tai == 'trangchu') ? 'dang-chon' : ''; ?>"><a class="lien-ket-muc "href="index.php?trang=trangchu">Trang chủ</a></li>
                <li class="muc <?php echo ($trang_hien_tai == 'manga') ? 'dang-chon' : ''; ?>"><a class="lien-ket-muc" href="index.php?trang=manga">Manga</a></li>
                <li class="muc <?php echo ($trang_hien_tai == 'manhwa') ? 'dang-chon' : ''; ?>"><a class="lien-ket-muc" href="index.php?trang=manhwa">Manhwa</a></li>
                <li class="muc <?php echo ($trang_hien_tai == 'manhua') ? 'dang-chon' : ''; ?>"><a class="lien-ket-muc" href="index.php?trang=manhua">Manhua</a></li>
            </ul>
        </nav>
        <div class="dang-nhap">
            <a class="nut-bam lien-ket-muc" href="index.php?trang=dangnhap">Đăng nhập</a>
            <a class="nut-bam lien-ket-muc" href="index.php?trang=timkiem">🔍 Tìm kiếm</a>
        </div>
    </header>
    <div class="noi_dung">
        <?php
            include('connect.php');
            if(isset($_GET['trang'])){
                switch($_GET['trang']){
                    case "trangchu":
                        include("trangchu.php");
                        break;
                    case "pagelayout":
                        include("pagelayout.php");
                        break;
                    case "manga":
                        include("manga.php");
                        break;
                    case "manhwa":
                        include("manhwa.php");
                        break;
                    case "manhua":
                        include("manhua.php");
                        break;
                    case "chitiet":
                        include("chitiet.php");
                        break;
                    case "dangnhap":
                        include("dangnhap.php");
                        break;
                    case "danhsach":
                        include("danhsach.php");
                        break;
                    case "themtruyen":
                        include("themtruyen.php");
                        break;
                    case "xoa":
                        include("xoa.php");
                        break;
                    case "capnhat":
                        include("capnhat.php");
                        break;
                    case "doctruyen":
                        include("doctruyen.php");
                        break;
                    case "timkiem":
                        include("timkiem.php");
                        break;
                } 
            }
        ?>
    </div>
   
    <!-- Chân trang -->
    <footer >
        <div class="chan-trang" >
           <div class="anh-chan-trang">
                <div class="logo">
                    <img class="avata" src="anh/email.jpg" alt="">
                    <br>
                </div>
                <div class="logo">
                    <img class="avata" src="anh/fb.jpg" alt="">
                </div>
                <div class="logo">
                    <img class="avata" src="anh/ins.jpg" alt="">
                </div>
           </div>
           <div class="chu-chan-trang">
                <div class="thong-tin">
                    <br>
                    <h3>Mangatoon</h3>
                    <p>support@mangatoon.mobi</p>
                </div>
                <div class="thong-tin">
                    <br><br>
                    <h3>Tiếng Việt</h3>
                    <p>@mangatoon_VI</p>
                </div>
                <div class="thong-tin">
                    <br><br>
                    <h3>Instagram</h3>
                    <p>@mangatoon.mobi</p>
                </div>
           </div>
        </div>
    </footer>
</body>
</html>
