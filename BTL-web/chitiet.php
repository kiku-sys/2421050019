<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .container{
            display: flex; width: 70%; margin: 20px auto;
            img {
                width: 250px;
                height: 335px;
                object-fit: fill;
                border-radius: 8px;
            }
        }
        .trai{
            width: 25%;
            padding-left: 100px;
        }
        .phai{ width: 75%; padding-left: 50px;}
        .ten{
            display:flex;
            gap:30px;
        }
        h1{
            font-size: 29px;
            margin:0;
        }
        .theLoai{
            font-size: 14px;
            color:#888888;
            width:70%
        }
        .trangThai{
            margin-top:10px;
            color:#FF5B3B;
        }
        .chap{
            width: 60%;
            margin: 20px auto;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .chapter{
            background-color: rgba(230, 160, 186, 0.494);
            width: 150px;
            height: 60px;
            display: inline-block;
            border-radius: 10px;
            text-decoration: none;
            display: flex;
            justify-content: center;
            align-items: center;
            color: black;
            
        }
        .btn-chap {
            display: inline-block;
            padding: 10px 18px;
            background-color: rgba(230, 160, 186, 0.494);
            color: #333;
            text-decoration: none;
            border-radius: 6px;
        }
        .trailer {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            width: 65%;
            margin: 20px auto;
            padding-left: 17vh;
        }
        h2{
            padding-left: 25vh;
        }
    </style>
</head>
<body>
    <?php
        $id = $_GET['id'];
        $sql = "SELECT t.*, dm.ten_danh_muc, tl.ten_the_loai
                FROM truyen t 
                JOIN danh_muc dm ON t.danh_muc_id = dm.id 
                JOIN the_loai tl ON t.the_loai_id = tl.id
                where t.id = '$id'";
        $ketQua = mysqli_query($conn, $sql);
        $phim = mysqli_fetch_assoc($ketQua);
    ?>
    <div class="container">
        <div class="trai">
            <img src="<?php echo $phim['poster'] ?>" alt="">
        </div>
        <div class="phai">
            <div class="ten">
                <h1><?php echo $phim['ten'] ?></h1>
                <div class="trangThai"><?php echo $phim['trang_thai'] ?></div>
            </div>
            
            <p class="theLoai" style="margin-top:5px;"><?php echo $phim['ten_the_loai'] ?></p>
            <p style="color:#666">Nhóm dịch: <?php echo $phim['nhom_dich'] ?></p>
            <p class="theLoai"><?php echo $phim['noi_dung'] ?></p>
        </div>
    </div>
        <h2 style="margin-left: 150px;">Chapter</h2>
    <div class="trailer">
        
        <?php
            $sqlchap = "SELECT * FROM chapter c
                        Where c.truyen_id = '$id'
                        ";
            $ketQuaChap = mysqli_query($conn, $sqlchap);
            
            while($row= mysqli_fetch_assoc($ketQuaChap)){
        ?>
            <a class="btn-chap" href="doctruyen.php?id=<?php echo $row['id'] ?>"><?php echo $row['ten_chap'] ?></a>
        <?php
            }
        ?>
        <a class="btn-chap" href="#" onclick="alert('Đang cập nhật...'); return false;">Chapter 3</a>
        <a class="btn-chap" href="#" onclick="alert('Đang cập nhật...'); return false;">Chapter 4</a>
        <a class="btn-chap" href="#" onclick="alert('Đang cập nhật...'); return false;">Chapter 5</a>
        <a class="btn-chap" href="#" onclick="alert('Đang cập nhật...'); return false;">Chapter 6</a>
        <a class="btn-chap" href="#" onclick="alert('Đang cập nhật...'); return false;">Chapter 7</a>
        <a class="btn-chap" href="#" onclick="alert('Đang cập nhật...'); return false;">Chapter 8</a>
        <a class="btn-chap" href="#" onclick="alert('Đang cập nhật...'); return false;">Chapter 9</a>
        <a class="btn-chap" href="#" onclick="alert('Đang cập nhật...'); return false;">Chapter 10</a>
        <a class="btn-chap" href="#" onclick="alert('Đang cập nhật...'); return false;">Chapter 11</a>
        <a class="btn-chap" href="#" onclick="alert('Đang cập nhật...'); return false;">Chapter 12</a>
    </div>
    

</body>
</html>