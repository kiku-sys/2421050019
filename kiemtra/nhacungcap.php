<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table{
            width: 100%;
        }
        tr,th,td{
            border: 1px solid black;
        }

        a{
            text-decoration: none;
            margin:5px;
            color:black;
        }
        .capnhat{
            color:blue;
        }
        .xoa{
            color: red;
        }
    </style>
</head>
<body>
    <h1>Danh sách nhà cung cấp</h1>
    <table>
        <tr>
            <th>Mã nhận diện</th>
            <th>Tên </th>
            <th>Người đại diện</th>
            <th>Thông tin chi tiết</th>
            <th>Thời gian tạo</th>
            <th>Chức năng</th>
        </tr>
        <?php
            $sql = "select * from nha_cung_cap";
            $ketQua = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($ketQua)){         
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td><?php echo $row['ten'] ?></td>
            <td><?php echo $row['nguoi_dai_dien'] ?></td>
            <td><?php echo $row['thong_tin_chi_tiet'] ?></td>
            <td><?php echo $row['ngay_tao'] ?></td>
            <td>
                <a class="capnhat" href="index.php?trang=capnhat&id=<?php echo $row['id'] ?>">Cập nhật</a>
                <a class="xoa" href="index.php?trang=xoa&id=<?php echo $row['id'] ?>">Xóa</a>
            </td>
        </tr>
        <?php 
            }
        ?>
    </table>
</body>
</html>