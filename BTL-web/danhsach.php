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
        }

        .xoa{
            color: red;
        }

        img{
            width: 100%;

        }
        .poster{
            width: 10%;
            
        }
    </style>
</head>
<body>
    <h1>Danh sách truyện</h1><a class="them" href="index.php?trang=themtruyen">Thêm</a>
    <table>
        <tr>
            <th>id</th>
            <th>Tên</th>
            <th>Danh mục</th>
            <th>Thể loại</th>
            <th>Nhóm dịch</th>
            <th>Trạng thái</th>
            <th>Số chương</th>
            <th>Nội dung</th>
            <th>Poster</th>
            <th>Chức năng</th>
        </tr>
        <?php
            include('connect.php');
            $sql = "SELECT t.*, dm.ten_danh_muc, tl.ten_the_loai 
                    FROM truyen t 
                    JOIN danh_muc dm ON t.danh_muc_id = dm.id 
                    JOIN the_loai tl ON t.the_loai_id = tl.id";
            $ketQua = mysqli_query($conn, $sql);
            while($row = mysqli_fetch_assoc($ketQua)){         
        ?>
        <tr>
            <td><?php echo $row['id'] ?></td>
            <td style="width:15%;"><?php echo $row['ten'] ?></td>
            <td><?php echo $row['ten_danh_muc'] ?></td>
            <td><?php echo $row['ten_the_loai'] ?></td>
            <td><?php echo $row['nhom_dich'] ?></td>
            <td><?php echo $row['trang_thai'] ?></td>
            <td><?php echo $row['so_chuong'] ?></td>
            <td style="width:35%;"><?php echo $row['noi_dung'] ?></td>
            <td class="poster"><img src="<?php echo $row['poster'] ?>" alt=""></td>
            <td>
                <a href="index.php?trang=capnhat&id=<?php echo $row['id'] ?>">Cập nhật</a>
                <a href="index.php?trang=xoa&id=<?php echo $row['id'] ?>" class="xoa" onclick="return confirm('Bạn có chắc chắn muốn xóa truyện này không?')">Xóa</a>
            </td>
        </tr>
        <?php 
            }
        ?>
    </table>
</body>
</html>