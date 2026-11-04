<?php
include 'koneksi.php';
$id = (int) ($_GET ['id'] ?? 0);
  if($id > 0)
     $start = mysqli_prepare($koneksi, "DELETE FROM tb_laporan WHERE id_laporan = ?");
     mysqli_stmt_bind_param($start, "i", $id);
     mysqli_stmt_execute($start);

     mysqli_stmt_close($start);
     header("location: tampilLaporan.php");
     exit;
     ?>