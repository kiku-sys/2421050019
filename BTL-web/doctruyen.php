<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
    <style>
        body{
            margin: 0px;
        }
        main{
            width: 60%;
            min-height: 100vh;
            margin: 20px auto;
        }
        h1{
            display: flex;
            justify-content: center;
        }
        h2{
            display: flex;
            justify-content: center;
        }
        main img {
            display: block;
            width: 100%;
            height: auto;
            margin: 0 auto;
        }
        .dieu-huong-chap{
            display:flex;
            gap:50px;
            justify-content:center;
        }
        .btn-chap{
            background-color: rgba(230, 160, 186, 0.494);
            color: #333;
            text-decoration: none;
            border-radius:20px;
            margin:20px;
            padding:10px;
        }
    </style>
<body>
    <main>
        <?php
            include("connect.php");
            $id = $_GET['id'];
            $sqlchap = "SELECT chapter.*, truyen.ten
                FROM chapter
                JOIN truyen ON chapter.truyen_id = truyen.id
                WHERE chapter.id = $id";
            $ketQuaChap = mysqli_query($conn, $sqlchap);
            $chap = mysqli_fetch_assoc($ketQuaChap);
            $noi_dung = $chap['noi_dung'];

            // Tách danh sách đường dẫn ảnh
            $ds_anh = json_decode($noi_dung, true);
            if (!is_array($ds_anh)) {
                $ds_anh = explode('|', $noi_dung);
            }

        ?>
        <h1><?php echo $chap['ten'] ?></h1>
        <h2><?php echo $chap['ten_chap'] ?></h2>
        <?php
        if (empty($noi_dung) || $noi_dung == '[]') {
            echo "<script>alert('Đang cập nhật...');</script>";
        } else {
            foreach ($ds_anh as $anh) {
        ?>
                <img src="<?php echo $anh ?>" alt="Ảnh truyện">
        <?php
            }
        }
        ?>
        <div class="dieu-huong-chap">
            <a class="btn-chap" href="#">« Chương trước</a>
            <a class="btn-chap" href="#">Chương sau »</a>
        </div>
    </main>
</body>
</html>