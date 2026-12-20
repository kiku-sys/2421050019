<?php
    $id = $_GET['id'];
    $sqlnhacc = "SELECT * FROM `nha_cung_cap` WHERE id = $id";
    $ketQuacc = mysqli_query($conn, $sqlnhacc);
    $nhacungcap = mysqli_fetch_assoc($ketQuacc);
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
                $sql = "UPDATE `nha_cung_cap` 
                SET `ten`='$ten',`nguoi_dai_dien`='$nguoiDaiDien',`thong_tin_chi_tiet`='$thongTin',`ngay_tao`='$ngayTao' 
                WHERE id = '$id'";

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
    <?php
        
    ?>
    <h1>Cập nhật nhà cung cấp</h1>
    <form action="index.php?trang=capnhat&id=<?php echo $id ?>" method="POST">
        <div>
            <p>Tên đăng nhập</p>
            <input name="ten" value="<?php echo $nhacungcap['ten'] ?>" type="text">
        </div>
        <div>
            <p>Người Đại Diện</p>
            <input name="nguoidaidien" value="<?php echo $nhacungcap['nguoi_dai_dien'] ?>" type="text">
        </div>
        <div>
            <p>Thông tin chi tiết</p>
            <input name="thongtin" value="<?php echo $nhacungcap['thong_tin_chi_tiet'] ?>" type="text">
        </div>
        <div>
            <p>Ngày tạo</p>
            <input name="ngaytao" value="<?php echo $nhacungcap['ngay_tao'] ?>" type="text">
        </div>
        <div>
           <button>Cập nhật</button>
        </div>
    </form>
</body>
</html>