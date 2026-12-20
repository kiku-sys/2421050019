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
        button { padding: 8px 15px; cursor: pointer; }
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
                /* width: 100px; */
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
    </style>
</head>
<body>
    <div class=tim-kiem>
         <h2>Tim kiem truyen</h2>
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
    <?php if ($ketQua): ?>
        <?php if (mysqli_num_rows($ketQua) > 0): ?>
            <?php while ($rowTimKiem = mysqli_fetch_assoc($ketQua)): ?>
                <a href="index.php?trang=chitiet&id=<?= $rowTimKiem['id'] ?>">
                    <div class="container">
                        <div class="trai">
                            <img src="<?= ($rowTimKiem['poster']) ?>">
                        </div>
                        <div class="phai">
                            <p>Tên truyện: <?= ($rowTimKiem['ten']) ?></p>
                            <p>Nhóm dịch: <?= ($rowTimKiem['nhom_dich']) ?></p>
                        </div>
                    </div>
                </a>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Không tìm thấy truyện phù hợp.</p>
        <?php endif; ?>
    <?php endif; ?>
</div>
</body>
</html>