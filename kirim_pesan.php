<?php
// kirim_pesan.php
function h($s){ return htmlspecialchars($s, ENT_QUOTES); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#kontak');
    exit;
}

$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$hp = trim($_POST['hp'] ?? '');
$pesan = trim($_POST['pesan'] ?? '');
$waktu = date('Y-m-d H:i:s');

if ($nama === '' || $email === '' || $hp === '' || $pesan === '') {
    // balik ke form jika ada yg kosong
    echo "<p>Semua field wajib diisi. <a href='index.php#kontak'>Kembali</a></p>";
    exit;
}

// simpan ke file messages.txt
$line = "$waktu\t$nama\t$hp\t$email\t" . str_replace(["\r","\n","\t"], ' ', $pesan) . PHP_EOL;
file_put_contents('messages.txt', $line, FILE_APPEND | LOCK_EX);

// Anda bisa mengganti redirect ini sesuai kebutuhan (mis. ke halaman terima kasih)
header('Location: index.php#kontak?sent=1');
exit;
