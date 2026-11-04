<?php
include 'koneksi.php';

// Ambil ID dari URL dengan aman
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data laporan berdasarkan ID menggunakan Prepared Statement
$stmt = mysqli_prepare($koneksi, "SELECT * FROM tb_laporan WHERE id_laporan = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$laporan = mysqli_fetch_assoc($result); 

// Jika data tidak ditemukan
if (!$laporan) {
    die("Data laporan tidak ditemukan.");
}

$error = "";

// Proses Update saat tombol Simpan Perubahan ditekan
if (isset($_POST['edit'])) {
    $tanggal   = trim($_POST['tanggal']);
    $kelas     = trim($_POST['kelas']);
    $kategori  = trim($_POST['kategori']);
    $judul     = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);
    $pelapor   = trim($_POST['pelapor']);
    $status    = trim($_POST['status']);

    // Validasi sederhana
    if (empty($tanggal) || empty($kelas) || empty($kategori) || empty($judul) || empty($deskripsi) || empty($pelapor) || empty($status)) {
        $error = "Semua kolom wajib diisi!";
    } else {
        // Query Update menggunakan Prepared Statement
        $stmt_update = mysqli_prepare($koneksi, "UPDATE tb_laporan SET tanggal = ?, kelas = ?, kategori = ?, judul = ?, deskripsi = ?, pelapor = ?, status = ? WHERE id_laporan = ?");
        mysqli_stmt_bind_param($stmt_update, 'sssssssi', $tanggal, $kelas, $kategori, $judul, $deskripsi, $pelapor, $status, $id);
        
        if (mysqli_stmt_execute($stmt_update)) {
            header("Location: tampilLaporan.php");
            exit();
        } else {
            $error = "Gagal memperbarui data laporan!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Laporan</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 p-8">
    <div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4">Edit Data Laporan</h2>

        <?php if (!empty($error)) : ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4 text-sm">
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal</label>
                <input type="date" name="tanggal" value="<?= htmlspecialchars($laporan['tanggal'] ?? ''); ?>" required 
                    class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Pelapor</label>
                <input type="text" name="pelapor" value="<?= htmlspecialchars($laporan['pelapor'] ?? ''); ?>" required 
                    class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Kelas</label>
                <input type="text" name="kelas" value="<?= htmlspecialchars($laporan['kelas'] ?? ''); ?>" required 
                    class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Kategori</label>
                <select name="kategori" required class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:border-blue-500">
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Fasilitas" <?= ($laporan['kategori'] ?? '') == 'Fasilitas' ? 'selected' : ''; ?>>Fasilitas</option>
                    <option value="Kebersihan" <?= ($laporan['kategori'] ?? '') == 'Kebersihan' ? 'selected' : ''; ?>>Kebersihan</option>
                    <option value="Jaringan" <?= ($laporan['kategori'] ?? '') == 'Jaringan' ? 'selected' : ''; ?>>Jaringan</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Judul</label>
                <input type="text" name="judul" value="<?= htmlspecialchars($laporan['judul'] ?? ''); ?>" required 
                    class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Deskripsi</label>
                <textarea name="deskripsi" required rows="4"
                    class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:border-blue-500 h-32 resize-y"><?= htmlspecialchars($laporan['deskripsi'] ?? $laporan['deskirpsi'] ?? ''); ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Status</label>
                <!-- PERBAIKAN: name diubah dari "kategori" menjadi "status" -->
                <!-- PERBAIKAN: Pengecekan 'selected' dicocokkan dengan field 'status' bawaan db, bukan 'pelapor' -->
                <select name="status" required class="w-full border border-gray-300 rounded p-2 focus:outline-none focus:border-blue-500">
                    <option value=""> --- Pilih Option --- </option>
                    <option value="Dilaporkan" <?= ($laporan['status'] ?? '') == 'Dilaporkan' ? 'selected' : ''; ?>>Dilaporkan</option>
                    <option value="Diproses" <?= ($laporan['status'] ?? '') == 'Diproses' ? 'selected' : ''; ?>>Diproses</option>
                    <option value="Selesai" <?= ($laporan['status'] ?? '') == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                </select>
            </div>

            <div class="flex items-center justify-between pt-2">
                <button type="submit" name="edit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 cursor-pointer">Simpan Perubahan</button>
                <a href="tampilLaporan.php" class="text-gray-600 text-sm hover:underline">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
