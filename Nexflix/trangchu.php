<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="banner">
            <!-- <img class="banner-img" src="./banner.jpg" >  -->
            <iframe class="banner-img" src="https://www.youtube.com/embed/nm1hA18q_Ws?si=P32Ctu5-68iqTcMA" allowfullscreen ></iframe>
        </div>
        <?php while ($rowTL = mysqli_fetch_assoc($resultTheLoai)) { 
            $theLoaiId = $rowTL['id'];
            
            // Truy vấn lấy các phim thuộc thể loại hiện tại (giới hạn 5 phim)
            $sqlPhim = "SELECT p.* FROM phim p 
                        JOIN phim_the_loai ptl ON p.id = ptl.phim_id 
                        WHERE ptl.the_loai_id = $theLoaiId ";
            $resultPhim = mysqli_query($conn, $sqlPhim);
        ?>
            <div class="the-loai">
                <div class="ten-the-loai">
                    <!-- Hiển thị tên thể loại từ SQL -->
                    <h3><?php echo $rowTL['ten_the_loai']; ?></h3>
                </div>
                <div class="danh-sach-phim">
                    <!-- Vòng lặp hiển thị từng Phim trong thể loại đó -->
                    <?php while ($rowPhim = mysqli_fetch_assoc($resultPhim)) { ?>
                        <div class="phim">
                            <a href="index.php?trang=chitietphim&id=<?php echo $rowPhim['id']; ?>)">
                                <!-- Hiển thị đường dẫn poster/ảnh từ cột poster trong bảng phim -->
                                <img src="<?php echo $rowPhim['poster']; ?>" alt="<?php echo $rowPhim['ten_phim']; ?>">
                            </a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
</body>
</html>