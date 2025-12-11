<?php
// pesan.php
function h($s){ return htmlspecialchars($s, ENT_QUOTES); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // proses pemesanan
    $nama = trim($_POST['nama'] ?? '');
    $hp = trim($_POST['hp'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $produk = trim($_POST['produk'] ?? '');
    $harga = intval($_POST['harga'] ?? 0);
    $qty = intval($_POST['qty'] ?? 1);
    $catatan = trim($_POST['catatan'] ?? '');

    // validasi sederhana
    if ($nama === '' || $hp === '' || $produk === '') {
        $error = "Nama, HP, dan produk wajib diisi.";
    } else {
        $total = $harga * max(1, $qty);
        $waktu = date('Y-m-d H:i:s');
        $line = "$waktu\t$nama\t$hp\t$email\t$produk\t$harga\t$qty\t$total\t" . str_replace(["\r","\n","\t"], ' ', $catatan) . PHP_EOL;
        file_put_contents('orders.txt', $line, FILE_APPEND | LOCK_EX);
        $success = "Terima kasih, pesanan Anda untuk " . h($produk) . " berhasil dikirim. Total: Rp " . number_format($total,0,',','.');
    }
}

// ambil param GET jika ada
$produk = isset($_GET['produk']) ? $_GET['produk'] : ($produk ?? '');
$harga = isset($_GET['harga']) ? intval($_GET['harga']) : ($harga ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Pemesanan - <?php echo h($produk ?: 'Produk'); ?></title>
  <link rel="stylesheet" href="pesan.css" />
</head>
<body>
  <a href="index.php" class="btn-kembali">← Kembali ke Beranda</a>

  <h1>Pemesanan: <?php echo h($produk ?: 'Produk Pilihan'); ?></h1>

  <?php if(!empty($error)): ?>
    <div class="alert alert-error"><?php echo h($error); ?></div>
  <?php endif; ?>

  <?php if(!empty($success)): ?>
    <div class="alert alert-success"><?php echo h($success); ?></div>
  <?php endif; ?>

  <div class="product-detail">
    <p><strong>Produk:</strong> <?php echo h($produk); ?></p>
    <p><strong>Harga satuan:</strong> Rp <?php echo number_format($harga,0,',','.'); ?></p>
  </div>

  <form method="POST" action="pesan.php" class="order-form">
    <input type="hidden" name="produk" value="<?php echo h($produk); ?>">
    <input type="hidden" name="harga" value="<?php echo intval($harga); ?>">
    <label>Nama Lengkap</label>
    <input type="text" name="nama" required>

    <label>Nomor HP</label>
    <input type="text" name="hp" required>

    <label>Email (opsional)</label>
    <input type="email" name="email">

    <label>Jumlah</label>
    <input type="number" name="qty" value="1" min="1">

    <label>Catatan / Permintaan khusus</label>
    <textarea name="catatan" rows="3"></textarea>

    <button type="submit">Kirim Pesanan</button>
  </form>
</body>
</html>
