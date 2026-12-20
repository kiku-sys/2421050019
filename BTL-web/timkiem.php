<?php
$tuKhoa = '';
$ketQua = false;

if (isset($_GET['timkiem']) && isset($_GET['texttimkiem'])) {
    $tuKhoa = trim($_GET['texttimkiem']);
    $sql = "SELECT * FROM truyen
            WHERE ten LIKE '%$tuKhoa%'";
    $ketQua = mysqli_query($conn, $sql);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tim kiem truyen</title>
    <style>
        body{font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;}
        input[type="text"] { padding: 8px; width: 300px; }
        button { padding: 8px 15px; background-color: rgba(230, 160, 186, 0.495);}
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .tim-kiem{
            margin: 20px auto;
        }
        .tim-truyen{
            display: flex;
            gap: 16px;
            a{
                text-decoration: none;
                color: black;
            }
            .trai{
                height: 40vh;
                img{
                    width: 30vh;
                    height: 40vh;
                    margin: auto;
                    border-radius: 10px;
                 }
            }
            .phai{
                width: 30vh;
            }
        }
        .main{
            width:75%;
            margin:auto;
        }
    </style>
</head>
<body>
<div class= "main">
    <div class=tim-kiem>
         <h2>Tìm kiếm truyện</h2>
    <form method="GET" action="index.php">
        <input type="hidden" name="trang" value="timkiem">
        <input type="text"
            name="texttimkiem"
            placeholder="Nhập tên truyện..."
            value="<?= ($tuKhoa) ?>">

        <button type="submit" name="timkiem" value="1">
            Tìm kiếm
        </button>
    </form>
    </div>
    <div class="tim-truyen">
        <?php if ($ketQua){ 
            if (mysqli_num_rows($ketQua) > 0){ 
                while ($rowTimKiem = mysqli_fetch_assoc($ketQua)){ 
        ?>
                    <a href="index.php?trang=chitiet&id=<?php echo $rowTimKiem['id'] ?>">
                        <div class="container">
                            <div class="trai">
                                <img src="<?php echo $rowTimKiem['poster'] ?>">
                            </div>
                            <div class="phai">
                                <p><?php echo $rowTimKiem['ten'] ?></p>
                            </div>
                        </div>
                    </a>
        <?php   }
            }else{
                echo '<p>Không tìm thấy truyện phù hợp.</p>';
            }
        }   ?>
    </div>
</div>
</body>
</html>