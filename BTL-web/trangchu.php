<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ - Web truyện tranh</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Nội dung trang -->
    <main>
        <div class="khoi">
            <!-- Bên trái -->
            <div class="ben-trai">
                <img src="anh/circle-left.jpg">
            </div>
            <div class="giua">
                <div class="bia">
                    <?php
                    // 1. Truy vấn lấy danh sách ảnh từ SQL (lấy tối đa 5 ảnh mới nhất)
                        $sql = "(SELECT poster FROM banner ORDER BY id DESC)";
                        $ket_qua = mysqli_query($conn, $sql);
                    // 2. Dùng vòng lặp in từng thẻ <img> ra giao diện
                        while ($dong = mysqli_fetch_assoc($ket_qua)) {
                            echo '<img class="anh-banner" src="' . $dong['poster'] . '" alt="">';
                        }
                    ?>
                </div>
                <!-- Lịch sử đọc -->
                <div class="the-loai">
                    <div class="ten-the-loai">
                        <h1>Lịch sử đọc</h1>
                    </div>
                    <div class="danh-sach-truyen">
                        <?php
                        // 1. Truy vấn lấy 6 
                            $sql = "SELECT id, ten, poster FROM truyen ORDER BY RAND() DESC LIMIT 5";
                            $kq = mysqli_query($conn, $sql);

                        // 2. Vòng lặp in ra từng ô truyện
                            while ($truyen = mysqli_fetch_assoc($kq)) {
                        ?>
                                <a href="index.php?trang=chitiet&id=<?php echo $truyen['id'] ?>" class="truyen">
                                    <img src="<?php echo $truyen['poster'] ?>" alt="<?php echo $truyen['ten'] ?>">
                                    <p class="ten-truyen"><?php echo $truyen['ten'] ?></p>
                                </a>
                        <?php } ?>
                    </div>
                </div>
                <!-- Thể loại -->
                <?php
                    $sql = "select * from the_loai";
                    $ketQua = mysqli_query($conn, $sql);
                    while($row = mysqli_fetch_assoc($ketQua)){  
                        $the_loai_id = $row['id'];        
                ?>
                <div class="the-loai">
                    <div class="ten-the-loai">
                        <h1><?php echo $row['ten_the_loai'] ?></h1>
                        <h2>
                            <a class="xem-tiep" href="index.php?trang=pagelayout&the_loai_id=<?php echo $the_loai_id; ?>">Xem tiếp ></a>                
                        </h2>
                    </div>
                    <div class="danh-sach-truyen">
                        <?php
                        // 1. Truy vấn lấy 5 truyện có thể loại chứa chữ 'Hài hước'
                            $sql_truyen = "SELECT * FROM truyen t
                                        WHERE t.the_loai_id = $the_loai_id
                                        ORDER BY t.id ASC
                                        LIMIT 5";
                            $kq_truyen = mysqli_query($conn, $sql_truyen);

                        // 2. Vòng lặp in ra từng ô truyện
                            if (mysqli_num_rows($kq_truyen) > 0) {
                                while ($truyen = mysqli_fetch_assoc($kq_truyen)) {
                        ?>
                                    <a href="index.php?trang=chitiet&id=<?php echo $truyen['id'] ?>" class="truyen">
                                        <img src="<?php echo $truyen['poster'] ?>" alt="<?php echo $truyen['ten'] ?>">
                                        <p class="ten-truyen"><?php echo $truyen['ten'] ?></p>
                                    </a>
                        <?php           
                                }
                            } else {
                                echo '<p>Chưa có truyện thuộc thể loại này.</p>';
                            }
                        ?>
                    </div>
                </div>
                <?php } ?>
            </div>
            <div class="ben-phai">
                <img src="anh/circle-right.jpg">
            </div>
        </div>
    </main>
</body>
</html>
