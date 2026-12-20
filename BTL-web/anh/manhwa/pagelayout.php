<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .layout{
            width: 75%;
            margin:  auto;
            padding-bottom:50px;
        }
        .danh-sach-truyen{
        /* width:90%; */
        display:flex;
        justify-content: space-between;
        flex-wrap: wrap; /* Cho phép tự xuống hàng */
        gap: 100px 10px;
        margin: 10px auto;
    }
    a{
        text-decoration: none;
        color: black;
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
    </style>
</head>
<body>
    <div class="layout">
        <?php
            $id_the_loai = $_GET['the_loai_id'];
            $sql = "SELECT `ten_the_loai` FROM `the_loai` WHERE id = $id_the_loai";
            $ketQua = mysqli_query($conn, $sql);
            $row = mysqli_fetch_assoc($ketQua);
            $ten_the_loai = $row['ten_the_loai'];
        ?>
        <h1><?php echo $ten_the_loai ?></h1>
        <div class="danh-sach-truyen">
            <?php
            // include('connect.php');
            // 1. Truy vấn lấy 6 truyện có thể loại chứa chữ 'Hài hước'
                
                $sql_truyen = "SELECT * FROM truyen t
                            WHERE t.the_loai_id = $id_the_loai
                            ORDER BY t.id ASC";
                $kq_truyen = mysqli_query($conn, $sql_truyen);

            // 2. Vòng lặp in ra từng ô truyện
                if (mysqli_num_rows($kq_truyen) > 0) {
                    while ($truyen = mysqli_fetch_assoc($kq_truyen)) {
                        echo '    <a href="index.php?trang=chitiet&id=' . $truyen['id'] . '" class="truyen">';
                        echo '    <img src="' . $truyen['poster'] . '" alt="' . $truyen['ten'] . '">';
                        echo '    <p class="ten-truyen">' . $truyen['ten'] . '</p>'; // Hiện thêm tên truyện bên dưới ảnh
                        echo '</a>';
                    }
                } else {
                    echo '<p>Chưa có truyện thuộc thể loại này.</p>';
                }
            ?>
        </div>
    </div>
</html>