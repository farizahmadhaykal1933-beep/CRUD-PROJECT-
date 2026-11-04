<?php
include 'koneksi.php';

$err_pelapor = "";
$err_kelas = "";
$err_kategori = "";
$err_judul = "";
$err_deskripsi = "";
$err_global = "";

if (isset($_POST['submit'])) {
    $tanggal     = $_POST['tanggal'];
    $pelapor    = $_POST['pelapor'];
    $kelas   = $_POST['kelas'];
    $kategori = $_POST['kategori'];
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi']; 


    $valid = true;

        // 3. Validasi Nama dengan Regex (huruf, spasi, titik, koma)
    if (!preg_match("/^[a-zA-Z\s.,]+$/", $pelapor )) {
        $err_pelapor = "Nama hanya boleh berisi huruf, spasi, titik (.), dan koma (,)!";
        $valid = false;
    } 

    if (empty($kelas)) {
        $err_kelas = "Kelas tidak boleh kosong!";
        $valid = false;
    }

    if (empty($kategori)) {
         $err_kategori = "Kategori tidak boleh kosong!";
         $valid = false;
    }

    if (empty($judul)) {
         $err_judul = "judul tidak boleh kosong!";
         $valid = false;
    } 

    if (empty($deskripsi)) {
         $err_deskripsi = "deskripsi tidak boleh kosong!";
         $valid = false;
    }

    // Jika semua validasi lolos, maka simpan ke database
    if ($valid) {
        $query = mysqli_query($koneksi, "INSERT INTO tb_laporan (tanggal, pelapor, kelas, kategori, judul, deskripsi ) VALUES ('$tanggal','$pelapor','$kelas','$kategori','$judul','$deskripsi')");
        if ($query) {
            header("Location: tampilLaporan.php");
            exit();
        } else {
            $err_global = "Gagal menyimpan data ke database!";
        }
    }
}
?>

<!DOCTYPE html>
<head>
    <meta charset="UTF-8">
    <title>Tambah Laporan</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-xl font-bold mb-4 text-gray-800">Tambah Laporan</h2>

        <!-- Pesan Error Global (jika gagal koneksi/query) -->
        <?php if (!empty($err_global)) : ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded relative mb-4 text-sm">
                <?= $err_global; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            
        <div>
                <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                <input type="date" name="tanggal" value="<?= isset($_POST['tanggal']) ? htmlspecialchars($_POST['tanggal']) : ''; ?>" required 
                    class="mt-1 block w-full rounded-md border border-gray-300 p-2 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Pelapor</label>
            <input type="text" name="pelapor" value="<?= isset($_POST['pelapor']) ? htmlspecialchars($_POST['pelapor']) : ''; ?>" required                                 
            class="mt-1 block w-full rounded-md border <?= !empty($err_pelapor) ? 'border-red-500 bg-red-50' : 'border-gray-300'; ?> p-2 focus:outline-none">
              
            <!-- Pesan error khusus Nama di bawah input -->
                <?php if (!empty($err_pelapor)) : ?>
                    <p class="text-red-500 text-xs mt-1"><?= $err_pelapor; ?></p>
                <?php endif; ?>
            </div>

            <!-- Input Kelas -->
            <div>
                <label class="block text-sm font-medium text-gray-700">Kelas</label>
                <input type="text" name="kelas" placeholder="Contoh: XI - 1" value="<?= isset($_POST['kelas']) ? htmlspecialchars($_POST['kelas']) : ''; ?>" required 
                    class="mt-1 block w-full rounded-md border border-gray-300 p-2 focus:outline-none">
            </div>

            <div> 
    <label class="block text-sm font-medium text-gray-700">Kategori</label> 
    <select name="kategori" required class="mt-1 block w-full rounded-md border border-gray-300 p-2 focus:outline-none focus:border-blue-500"> 
        <option value="">-- Pilih Kategori --</option> 
        <option value="Fasilitas" <?= (isset($_POST['kategori']) && $_POST['kategori'] == 'Fasilitas') ? 'selected' : ''; ?>>Fasilitas</option> 
        <option value="Kebersihan" <?= (isset($_POST['kategori']) && $_POST['kategori'] == 'Kebersihan') ? 'selected' : ''; ?>>Kebersihan</option> 
        <option value="Jaringan" <?= (isset($_POST['kategori']) && $_POST['kategori'] == 'Jaringan') ? 'selected' : ''; ?>>Jaringan</option> 
    </select> 
</div>

                     <div>
                <label class="block text-sm font-medium text-gray-700">Judul</label>
                <input type="text" name="judul" value="<?= isset($_POST['judul']) ? htmlspecialchars($_POST['judul']) : ''; ?>" required 
                    class="mt-1 block w-full rounded-md border border-gray-300 p-2 focus:outline-none">
            </div>


            <div>
                <label class="block text-sm font-medium text-gray-700">Deskripsi</label>
                <input type="text" name="deskripsi" value="<?= isset($_POST['deskripsi']) ? htmlspecialchars($_POST['deskripsi']) : ''; ?>" required 
                    class="mt-1 block w-full rounded-md border border-gray-300 p-2 focus:outline-none">
            </div>

            <!-- Button Simpan -->
            <div class="flex items-center justify-between pt-2">
                <button type="submit" name="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 cursor-pointer">Simpan</button>
                <a href="tampilLaporan.php" class="text-gray-600 hover:underline text-sm">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>