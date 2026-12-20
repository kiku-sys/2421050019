<?php
    if(isset($_POST['ten']) && 
        isset($_POST['nguoidaidien']) &&
        isset($_POST['thongtin']) &&
        isset($_POST['ngaytao'])){
            $ten = $_POST['ten'];
            $nguoiDaiDien = $_POST['nguoidaidien'];
            $thongTin = $_POST['thongtin'];
            $ngayTao = $_POST['ngaytao'];
            if(!empty($ten) &&
            !empty($nguoiDaiDien) &&
            !empty($thongTin) &&
            !empty($ngayTao)){
                $sql = "INSERT INTO `nha_cung_cap`(`ten`, `nguoi_dai_dien`, `thong_tin_chi_tiet`, `ngay_tao`) 
                        VALUES ('$ten','$nguoiDaiDien','$thongTin','$ngayTao')";

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=nhacungcap");
                }
                else{
                    echo "thêm không thành công!";
                }
            }else{
                echo "Vui lòng nhập đầy đủ thông tin!";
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
    <h1>Thêm mới nhà cung cấp</h1>
    <form action="index.php?trang=themmoi" method="POST">
        <div>
            <p>Tên</p>
            <input name="ten" type="text">
        </div>
        <div>
            <p>Người đại diện</p>
            <input name="nguoidaidien" type="text">
        </div>
        <div>
            <p>Thông tin chi tiết</p>
            <input name="thongtin" type="text">
        </div>
        <div>
            <p>Ngày tạo</p>
            <input name="ngaytao" type="text">
        </div>
        <div>
           <button>Thêm</button>
        </div>
    </form>
</body>
</html>