<?php
    if(isset($_POST['tenTruyen'])
        && isset($_POST['danhMuc'])
        && isset($_POST['theLoai'])
        && isset($_POST['nhomDich'])
        && isset($_POST['trangThai'])
        && isset($_POST['soChuong'])
        && isset($_POST['trailer']))
        {
            $tenTruyen = $_POST['tenTruyen'];
            $danhMuc = $_POST['danhMuc'];
            $theLoai = $_POST['theLoai'];
            $nhomDich = $_POST['nhomDich'];
            $trangThai = $_POST['trangThai'];
            $soChuong = $_POST['soChuong'];
            $trailer = $_POST['trailer'];
            if(!empty($tenTruyen)
                && !empty($danhMuc)
                && !empty($theLoai)
                && !empty($nhomDich)
                && !empty($trangThai)
                && !empty($soChuong)
                && !empty($trailer))
            {
                //người dùng nhập đủ thông tin
                #########Bắt đầu xử lý thêm ảnh
                // Xử lý ảnh
                
                $target_dir = "anh/";
                $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
                move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file);

                // $uploadOk = 1;
                // $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

                // // Kiểm tra xem file ảnh có hợp lệ không
                // if(isset($_POST["submit"])) {
                //     $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
                //     if($check !== false) {
                //         $uploadOk = 1;
                //     } else {
                //         echo "File không phải là ảnh.";
                //         $uploadOk = 0;
                //     }
                // }

                // // Kiểm tra nếu file đã tồn tại
                // if (file_exists($target_file)) {
                //     echo "File này đã tồn tại trên hệ thông";
                //     $uploadOk = 2;
                // }

                // Kiểm tra kích thước file
                // if ($_FILES["fileToUpload"]["size"] > 500000) {
                //     echo "File quá lớn";
                //     $uploadOk = 0;
                // }

                // // Cho phép các định dạng file ảnh nhất định
                // if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
                // && $imageFileType != "gif" ) {
                //     echo "Chỉ những file JPG, JPEG, PNG & GIF mới được chấp nhận.";
                //     $uploadOk = 0;
                // }
                
                #########Kết thúc xử lý ảnh
                // if($uploadOk == 0){
                //     echo "File của bạn chưa được tải lên";
                // }
                // else{
                //     if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                        #code cũ
                        $sqlPhim = "INSERT INTO `truyen`(`ten`, `danh_muc_id`, `the_loai_id`, `nhom_dich`, `trang_thai`, `so_chuong`, `noi_dung`, `poster`)
                                    VALUES ('$tenTruyen','$danhMuc','$theLoai','$nhomDich','$trangThai','$soChuong','$trailer','$target_file')";
                            if(mysqli_query($conn, $sqlPhim)){
                                header("location: index.php?trang=danhsach");
                        
                        }
                        else{
                            echo "thêm không thành công!";
                        }
                //     }
                // }   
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
    <style>
        form{
            width: 30%;
            margin: 20px auto;
            padding: 20px;
            background-color: antiquewhite;
        }
    </style>
</head>
<body>
    <h1>Thêm mới truyện</h1>
    <form action="index.php?trang=themtruyen" method="POST" enctype="multipart/form-data">
        <div>
            <p>Tên</p>
            <input name="tenTruyen" type="text">
        </div>
        <div>
            <p>Danh mục</p>
            <select name="danhMuc">
                <?php
                $sqlDanhMuc = "SELECT * FROM danh_muc";
                $ketQuaDanhMuc = mysqli_query($conn, $sqlDanhMuc);
                while($row = mysqli_fetch_assoc($ketQuaDanhMuc)){
                ?>
                    <option value="<?= $row['id'] ?>">
                        <?= $row['ten_danh_muc'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div>
            <p>Thể loại</p>
            <select name="theLoai" id="">
                 <?php
                    $sqlTheLoai = "select * from the_loai";
                    $ketQuaTheLoai = mysqli_query($conn, $sqlTheLoai);
                    while($row = mysqli_fetch_assoc($ketQuaTheLoai)){     
                ?>
                    <option value="<?php echo $row['id'] ?>"><?php echo $row['ten_the_loai'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div>
            <p>Nhóm dịch</p>
            <input name="nhomDich" type="text">
        </div>
         <div>
            <p>Trạng thái</p>
            <input name="trangThai" type="text">
        </div>
        <div>
            <p>Số chương</p>
            <input name="soChuong" type="number">
        </div>
        <div>
            <p>Nội dung</p>
            <input name="trailer" type="text">
        </div>
        <div>
            <p>Poster</p>
            <input name="fileToUpload" type="file">
        </div>
        <div>
<button>Thêm</button>
        </div>
    </form>
</body>
</html>