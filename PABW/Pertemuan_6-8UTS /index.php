<?php
session_start();

// Inisialisasi penyimpanan sementara (pengganti tabel database)
if (!isset($_SESSION['transaksi'])) {
    $_SESSION['transaksi'] = [];
}

// Logika Hitung Diskon
function hitungDiskon($total_belanja) {
    if ($total_belanja >= 100000) {
        $persen = 0.10; // 10%
    } elseif ($total_belanja >= 50000) {
        $persen = 0.05; // 5%
    } else {
        $persen = 0.0;  // 0%
    }
    
    $diskon_rp = $total_belanja * $persen;
    $total_bayar = $total_belanja - $diskon_rp;
    
    return [
        'persen' => $persen * 100,
        'diskon_rp' => $diskon_rp,
        'total_bayar' => $total_bayar
    ];
}

// Proses Tambah (Create)
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama_pelanggan'];
    $belanja = (float) $_POST['total_belanja'];
    
    $hitung = hitungDiskon($belanja);
    
    $idBaru = uniqid();
    $_SESSION['transaksi'][$idBaru] = [
        'id' => $idBaru,
        'nama_pelanggan' => $nama,
        'total_belanja' => $belanja,
        'diskon' => $hitung['diskon_rp'],
        'total_bayar' => $hitung['total_bayar'],
        'tanggal' => date('Y-m-d H:i:s')
    ];
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Proses Hapus (Delete)
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    unset($_SESSION['transaksi'][$id]);
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Ambil Data untuk Edit jika ada
$editData = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    if (isset($_SESSION['transaksi'][$id])) {
        $editData = $_SESSION['transaksi'][$id];
    }
}

// Proses Update
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $nama = $_POST['nama_pelanggan'];
    $belanja = (float) $_POST['total_belanja'];
    
    $hitung = hitungDiskon($belanja);
    
    if (isset($_SESSION['transaksi'][$id])) {
        $_SESSION['transaksi'][$id]['nama_pelanggan'] = $nama;
        $_SESSION['transaksi'][$id]['total_belanja'] = $belanja;
        $_SESSION['transaksi'][$id]['diskon'] = $hitung['diskon_rp'];
        $_SESSION['transaksi'][$id]['total_bayar'] = $hitung['total_bayar'];
    }
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Transaksi & Diskon Belanja</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f9f9f9; }
        h2 { color: #333; text-align: center; }
        form { background: #fff; padding: 15px; border-radius: 5px; margin: 0 auto 25px auto; box-shadow: 0 0 5px rgba(0,0,0,0.1); width: 350px; }
        input[type="text"], input[type="number"] { width: 100%; padding: 8px; margin: 5px 0 15px 0; box-sizing: border-box; }
        button { background: #007BFF; color: white; border: none; padding: 10px 15px; cursor: pointer; border-radius: 3px; }
        button:hover { background: #0056b3; }
        
        /* Tabel dibuat di tengah dengan lebar 85% dan batas maksimal 950px */
        table { 
            width: 85%; 
            max-width: 950px;
            margin: 0 auto; 
            border-collapse: collapse; 
            background: #fff; 
            box-shadow: 0 0 5px rgba(0,0,0,0.1); 
        }
        
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background-color: #007BFF; color: white; }
        a { color: #d9534f; text-decoration: none; }
        a.edit { color: #f0ad4e; margin-right: 10px; }
    </style>
</head>
<body>

    <h2>Aplikasi Transaksi & Diskon Belanja</h2>

    <!-- Form Tambah / Edit -->
    <form action="" method="POST">
        <h3><?php echo $editData ? 'Edit Transaksi' : 'Tambah Transaksi Baru'; ?></h3>
        <?php if($editData): ?>
            <input type="hidden" name="id" value="<?php echo $editData['id']; ?>">
        <?php endif; ?>

        <label>Nama Pelanggan:</label>
        <input type="text" name="nama_pelanggan" value="<?php echo htmlspecialchars($editData['nama_pelanggan'] ?? ''); ?>" required>

        <label>Total Belanja (Rp):</label>
        <input type="number" name="total_belanja" value="<?php echo $editData['total_belanja'] ?? ''; ?>" required>

        <button type="submit" name="<?php echo $editData ? 'update' : 'tambah'; ?>">
            <?php echo $editData ? 'Update Data' : 'Simpan'; ?>
        </button>
        <?php if($editData): ?>
            <a href="<?php echo $_SERVER['PHP_SELF']; ?>" style="margin-left: 10px; color: #555;">Batal</a>
        <?php endif; ?>
    </form>

    <!-- Tabel Data (Read) -->
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>Total Belanja</th>
                <th>Diskon</th>
                <th>Total Bayar</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $dataTransaksi = array_reverse($_SESSION['transaksi']);
            $no = 1;
            
            if (empty($dataTransaksi)) {
                echo "<tr><td colspan='7'>Belum ada data transaksi.</td></tr>";
            } else {
                foreach ($dataTransaksi as $row) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama_pelanggan']) . "</td>";
                    echo "<td>Rp " . number_format($row['total_belanja'], 0, ',', '.') . "</td>";
                    echo "<td>Rp " . number_format($row['diskon'], 0, ',', '.') . "</td>";
                    echo "<td>Rp " . number_format($row['total_bayar'], 0, ',', '.') . "</td>";
                    echo "<td>" . $row['tanggal'] . "</td>";
                    echo "<td>
                            <a class='edit' href='?edit=" . $row['id'] . "'>Edit</a> 
                            <a href='?hapus=" . $row['id'] . "' onclick='return confirm(\"Yakin ingin hapus?\")'>Hapus</a>
                          </td>";
                    echo "</tr>";
                }
            }
            ?>
        </tbody>
    </table>

</body>
</html>
