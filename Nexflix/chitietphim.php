<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .container{
            display: flex; width: 80%; margin: 20px auto;
            img {
                width: 90%;
            }
        }
        .trai{
            width: 40%;
        }
        .trailer{
            width: 50%;
            margin: auto;
        }
    </style>
</head>
<body>
    <?php
        $id = $_GET['id'];
        $sql = "select * from phim where id = '$id'";
        $ketQua = mysqli_query($conn, $sql);
        $phim = mysqli_fetch_assoc($ketQua);
    ?>
    <div class="container">
        <div class="trai">
            <img src="<?php echo $phim['poster'] ?>" alt="">
        </div>
        <div class="phai">
            <p>Tên phim: <?php echo $phim['ten_phim'] ?></p>
            <p>Năm: <?php echo $phim['nam'] ?></p>
            <p></p>
        </div>
    </div>
    <div class="trailer">
        <iframe width="560" 
        height="315" 
        src="<?php echo $phim['trailer'] ?>" 
        title="YouTube video player" 
        frameborder="0" 
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
        referrerpolicy="strict-origin-when-cross-origin" 
        allowfullscreen></iframe>
    </div>
    

</body>
</html>