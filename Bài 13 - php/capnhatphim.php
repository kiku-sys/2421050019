<?php
    $id = $_GET['id'];
    $sqlphim = "select * from phim where id = $id";
    $ketQua = mysqli_query($conn, $sqlphim);
    $phim = mysqli_fetch_assoc($ketQua);
    if(isset($_POST['tenPhim']) && 
        isset($_POST['thoiLuong']) &&
        isset($_POST['nam']) &&
        isset($_POST['gioiThieu'])&&
        isset($_POST['daoDien'])&&
        isset($_POST['trailer'])){
            $tenPhim = $_POST['tenPhim'];
            $thoiLuong = $_POST['thoiLuong'];
            $nam = $_POST['nam'];
            $gioiThieu = $_POST['gioiThieu'];
            $daoDien = $_POST['daoDien'];
            $trailer = $_POST['trailer'];
            if(!empty($tenPhim) &&
            !empty($thoiLuong) &&
            !empty($nam) &&
            !empty($gioiThieu) &&
            !empty($daoDien) &&
            !empty($trailer)){

                $target_file = $phim['poster'];
                if (isset($_FILES["fileToUpload"]) && $_FILES["fileToUpload"]["error"] == 0) {
                $target_dir = "upload/";
                $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
                move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file);
                }
                $sql = "UPDATE `phim` 
                    SET `ten_phim`='$tenPhim',`thoi_luong`='$thoiLuong',`nam`='$nam',`gioi_thieu`='$gioiThieu',`dao_dien_id`='$daoDien',`trailer`='$trailer',`poster`='$target_file' 
                    WHERE `id`= $id";

                if(mysqli_query($conn, $sql)){
                    header("location: index.php?trang=phim");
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
    <h1>Cập nhật phim</h1>
    <form action="index.php?trang=capnhatphim&id=<?php echo $id ?>" method="POST" enctype="multipart/form-data">
        <div>
            <p>Tên phim</p>
            <input name="tenPhim" value="<?php echo $phim['ten_phim'] ?>" type="text">
        </div>
        <div>
            <p>Thời lượng</p>
            <input name="thoiLuong" value="<?php echo $phim['thoi_luong'] ?>" type="number">
        </div>
        <div>
            <p>Năm</p>
            <input name="nam" value="<?php echo $phim['nam'] ?>" type="text">
        </div>
        <div>
            <p>Giới thiệu</p>
            <input name="gioiThieu" value="<?php echo $phim['gioi_thieu'] ?>" type="text">
        </div>
        <div>
            <p>Đạo diễn</p>
            <input name="daoDien" value="<?php echo $phim['dao_dien_id'] ?>" type="text">
        </div>
        <div>
            <p>Trailer</p>
            <input name="trailer" value="<?php echo $phim['trailer'] ?>" type="text">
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