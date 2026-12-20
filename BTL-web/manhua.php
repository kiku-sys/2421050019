<?php
include('connect.php');

$idTheLoai = 0;
$trangThai = '';

if(isset($_GET['idTheLoai'])){
    $idTheLoai = (int)$_GET['idTheLoai'];
}

if(isset($_GET['trangThai'])){
    $trangThai = $_GET['trangThai'];
}

$sqlManhua = "SELECT t.*, dm.ten_danh_muc, tl.ten_the_loai
             FROM truyen t
             JOIN danh_muc dm ON t.danh_muc_id = dm.id
             JOIN the_loai tl ON t.the_loai_id = tl.id
             WHERE t.danh_muc_id = 2";

if($idTheLoai != 0){
    $sqlManhua .= " AND t.the_loai_id = $idTheLoai";
}

if($trangThai != ''){
    $trangThaiSQL = mysqli_real_escape_string($conn, $trangThai);
    $sqlManhua .= " AND t.trang_thai = '$trangThaiSQL'";
}

$resultManhua = mysqli_query($conn, $sqlManhua);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .khoi-tren{
            height: 30vh;
            background-color: #ededf8;
            .kenh{
                display:flex;
                height: 50%;
                p{
                    margin: 0px;
                    padding-left: 25vh;
                    margin-top:10px;
                    color: rgb(157, 157, 157);
                }
                .k-trai{
                    width:20%;
                }
                .k-phai{
                    width:65%;
                    height: 100%;
                    .muc{
                        margin:0px;
                        background: none;
                    }
                    .lien-ket-muc:hover{
                        color:rgb(255, 84, 84);
                    }
                    .lien-ket-muc.chon-dang{
                        color:rgb(255, 84, 84);
                        
                    }
                    .danh-sach-muc{
                        margin: 0px;
                        display:flex;
                        flex-wrap: wrap;
                    }
                   
                }
            }
        }
        .khoi-duoi{
            width: 75%;
            margin: 70px auto;
        }
        .danh-sach-truyen{
        /* width:90%; */
        display:flex;
        justify-content: space-between;
        flex-wrap: wrap; /* Cho phép tự xuống hàng */
        gap: 100px 10px;
        margin: 10px auto;
    }

    .truyen{
        width: 19%;
        height: 40vh;
        img{
            height: 100%;
            width: 90%;
            margin: auto;
            border-radius: 10px;
        }
    }
    .thong-tin-truyen {
    margin-top: 8px;
}
a{
    text-decoration: none;
    color: black;
}
.ten-truyen {
    margin: 0 0 4px;
    font-size: 15px;
    font-weight: 600;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2; /* Tối đa 2 dòng cho tên dài */
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.the-loai-truyen {
    display: inline-block;
    font-size: 13px;
    color: #555;
}
    </style>
</head>
<body>
    <!-- Khối trên -->
    <div class="khoi-tren">
        <div class="kenh">
            <!-- Kênh -->
            <div class="k-trai">
                <p>Kênh</p>
            </div>
            <div class="k-phai">
                <ul class="danh-sach-muc">
                    <li class="muc"><a class="lien-ket-muc  <?= $idTheLoai == 1 ? 'chon-dang' : '' ?>"href="index.php?trang=manhua&idTheLoai=1">Hài hước</a></li>
                    <li class="muc"><a class="lien-ket-muc  <?= $idTheLoai == 2 ? 'chon-dang' : '' ?>" href="index.php?trang=manhua&idTheLoai=2">Kinh dị</a></li>
                    <li class="muc"><a class="lien-ket-muc  <?= $idTheLoai == 3 ? 'chon-dang' : '' ?>" href="index.php?trang=manhua&idTheLoai=3">Đời thường</a></li>
                    <li class="muc"><a class="lien-ket-muc  <?= $idTheLoai == 4 ? 'chon-dang' : '' ?>" href="index.php?trang=manhua&idTheLoai=4">Cổ trang</a></li>
                    <li class="muc"><a class="lien-ket-muc <?= $idTheLoai == 5 ? 'chon-dang' : '' ?>" href="index.php?trang=manhua&idTheLoai=5">Hành động</a></li>
                    <li class="muc"><a class="lien-ket-muc <?= $idTheLoai == 6 ? 'chon-dang' : '' ?>" href="index.php?trang=manhua&idTheLoai=6">Trinh thám</a></li>
                    <li class="muc"><a class="lien-ket-muc <?= $idTheLoai == 7 ? 'chon-dang' : '' ?>" href="index.php?trang=manhua&idTheLoai=7">Romance</a></li>
                    <li class="muc"><a class="lien-ket-muc " href="#">Huyền huyễn </a></li>
                    <li class="muc"><a class="lien-ket-muc " href="#">Mạo hiểm  </a></li>
                    <li class="muc"><a class="lien-ket-muc " href="#">Trùng sinh </a></li>
                    <li class="muc"><a class="lien-ket-muc " href="#">Tinh tế </a></li>
                    <li class="muc"><a class="lien-ket-muc " href="#">Sảng văn  </a></li>
                    <li class="muc"><a class="lien-ket-muc " href="#">Harem  </a></li>
                    <li class="muc"><a class="lien-ket-muc " href="#">Xuyên không   </a></li>
                    <li class="muc"><a class="lien-ket-muc " href="#">Đô thị   </a></li>
                </ul>
            </div>
        </div>
        <!-- trạng thái -->
        <div class="kenh">
<div class="k-trai">
                <p>Trạng thái</p>
            </div>
            <div class="k-phai">
                <ul class="danh-sach-muc">
                    <li class="muc"><a class="lien-ket-muc <?= $trangThai == 'Đang cập nhật' ? 'chon-dang' : '' ?>"href="index.php?trang=manhua&trangThai=Đang cập nhật">Đang cập nhật</a></li>
                    <li class="muc"><a class="lien-ket-muc <?= $trangThai == 'Full' ? 'chon-dang' : '' ?>" href="index.php?trang=manhua&trangThai=Full">Đã full</a></li>
                </ul>
            </div>
        </div>
    </div>
    <!-- khối dưới -->
    <div class="khoi-duoi">
        <div class="the-loai">
            <h2>Kênh</h2>
        </div>
            <div class="the-loai">
                <div class="danh-sach-truyen">
                    <!-- Vòng lặp hiển thị từng Phim trong thể loại đó -->
                    <?php while ($rowManhua = mysqli_fetch_assoc($resultManhua)) { ?>
                        <a href="index.php?trang=chitiet&id=<?php echo $rowManhua['id'] ?>" class="truyen">
                            <img src="<?php echo $rowManhua['poster']; ?>" alt="<?php echo $rowManhua['ten']; ?>">
                            <div class="thong-tin-truyen">
                                <h3 class="ten-truyen"><?php echo $rowManhua['ten']; ?></h3>
                                <span class="the-loai-truyen"><?php echo$rowManhua['ten_the_loai']; ?></span>
                            </div>
                        </a>                        
                    <?php } ?>
                </div>
            </div>
    </div>
</body>
</html>