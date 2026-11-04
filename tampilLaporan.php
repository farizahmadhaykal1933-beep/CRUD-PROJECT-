
<?php
    include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Laporan</title>
</head>
<script src="https://cdn.tailwindcss.com"></script>
<body class="bg-gray-100 p-6">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold">Data Laporan</h2><br>
    <a href="index.php">&laquo; kembali ke menu utama</a>
    <a href="tambahLaporan.php">+ tambah laporan</a>
    <br><br>
    <table class="w-full border-collapse border border-gray-300 text-sm text-left=">
        <thead class="text-gray-700 font-semibold ">
        <tr>
            <th class="border border-gray-300  px-4 py-2 text-center">no</th>
            <th class="border border-gray-300 px-4 py-2">Tanggal</th>
            <th class="border border-gray-300 px-4 py-2">Pelapor</th>
            <th class="border border-gray-300 px-4 py-2">Kelas</th>
            <th class="border border-gray-300 px-4 py-2">Kategori</th>
            <th class="border border-gray-300 px-4 py-2">Judul</th>
            <th class="border border-gray-300 px-4 py-2">Deskripsi</th>
            <th class="border border-gray-300 px-4 py-2">Status</th>
            <th class="border border-gray-300 px-4 py-2">Aksi</th>
        </tr>

        <?php
            // Ambil data dari tabel tb_siswa
            $query = mysqli_query($koneksi, "SELECT * FROM tb_laporan");
            $no = 1;

            while ($row = mysqli_fetch_assoc($query)) {
                echo "<tr class='hover:bg-gray-50'>";
                echo "<td class='border border-gray-300 px-4 py-2 text-center'>" . $no++ . "</td>";
                echo "<td class='border border-gray-300 px-4 py-2'>" . htmlspecialchars($row['tanggal']) . "</td>";
                echo "<td class='border border-gray-300 px-4 py-2'>" . htmlspecialchars($row['pelapor']) . "</td>";
                echo "<td class='border border-gray-300 px-4 py-2'>" . htmlspecialchars($row['kelas']) . "</td>";
                echo "<td class='border border-gray-300 px-4 py-2'>" . htmlspecialchars($row['kategori']) . "</td>";
                echo "<td class='border border-gray-300 px-4 py-2'>" . htmlspecialchars($row['judul']) . "</td>";
                echo "<td class='border border-gray-300 px-4 py-2'>" . htmlspecialchars($row['deskripsi']) . "</td>";
                echo "<td class='border border-gray-300 px-4 py-2'>" . htmlspecialchars($row['status']) . "</td>";
                echo "<td>";
                echo "<a href='editLaporan.php?id=" . $row['id_laporan'] . "'>edit</a> | ";
                echo "<a href='hapusLaporan.php?id=" . $row['id_laporan'] . "' onclick=\"return confirm('Apakah Anda yakin ingin menghapus data ini?')\">hapus</a>";
                echo "</td>";
                echo "</tr>";
            }
        ?>
    </table>
</body>
</html>