<?php
include('connect.php');
    $id = $_GET['id'];
    $sqlphim = "select * from truyen where id = $id";
    $ketQua = mysqli_query($conn, $sqlphim);
    $phim = mysqli_fetch_assoc($ketQua);
    if(isset($_POST['ten']) && 
        isset($_POST['danhMuc']) &&
        isset($_POST['theLoai']) &&
        isset($_POST['nhomDich'])&&
        isset($_POST['trangThai'])&&
        isset($_POST['soChuong'])&&
        isset($_POST['noiDung'])){
            $ten = $_POST['ten'];
            $danhMuc = $_POST['danhMuc'];
            $theLoai = $_POST['theLoai'];
            $nhomDich = $_POST['nhomDich'];
            $trangThai = $_POST['trangThai'];
            $soChuong = $_POST['soChuong'];
            $noiDung = $_POST['noiDung'];
            if(!empty($ten) &&
            !empty($danhMuc) &&
            !empty($theLoai) &&
            !empty($nhomDich) &&
            !empty($trangThai) &&
            !empty($soChuong) &&
            !empty($noiDung)){

                $target_file = $phim['poster'];
                if (isset($_FILES["fileToUpload"]) && $_FILES["fileToUpload"]["error"] == 0) {
                $target_dir = "anh/";
                $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
                move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file);
                }
                $sql = "UPDATE `truyen` 
                SET `ten`= '$ten',`danh_muc_id`= '$danhMuc' ,`the_loai_id`='$theLoai',`nhom_dich`='$nhomDich',`trang_thai`='$trangThai',`so_chuong`='$soChuong',`noi_dung`='$noiDung',`poster`='$target_file' 
                WHERE `id`= $id";

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=danhsach");
                }else{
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
    <title>Cập nhật phim</title>
</head>
<body>
    
    <?php
    ?>
    <h1>Cập nhật</h1>
    <form action="index.php?trang=capnhat&id=<?php echo $id ?>" method="POST" enctype="multipart/form-data">
        <div>
            <p>Tên</p>
            <input name="ten" value="<?php echo $phim['ten'] ?>" type="text">
        </div>
        <div>
            <p>Danh mục</p>
            <input name="danhMuc" value="<?php echo $phim['danh_muc_id'] ?>" type="number">
        </div>
        <div>
            <p>Thể loại</p>
            <input name="theLoai" value="<?php echo $phim['the_loai_id'] ?>" type="number">
        </div>
        <div>
            <p>Nhóm dịch</p>
            <input name="nhomDich" value="<?php echo $phim['nhom_dich'] ?>" type="text">
        </div>
        <div>
            <p>Trạng thái</p>
            <input name="trangThai" value="<?php echo $phim['trang_thai'] ?>" type="text">
        </div>
        <div>
            <p>Số chương</p>
            <input name="soChuong" value="<?php echo $phim['so_chuong'] ?>" type="number">
        </div>
        <div>
            <p>Nội dung</p>
            <input name="noiDung" value="<?php echo $phim['noi_dung'] ?>" type="text">
        </div>
        <div>
            <p>Poster</p>
            <img src="<?php echo $phim['poster'] ?>" width="120" alt="Poster cũ"><br>
            <input name="fileToUpload" type="file">
        </div>
        <div>
           <button>Cập nhật</button>
        </div>
    </form>
</body>
</html>