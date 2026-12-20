<?php
    $id = $_GET['id'];
    $sql ="DELETE FROM `nha_cung_cap` where id = '$id'";
    mysqli_query($conn, $sql);
    header("location: index.php?trang=nhacungcap");
?> 