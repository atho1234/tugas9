<?php
require_once 'koneksi.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_stock'] ?? '');
    $jumlah = (int)($_POST['jumlah_stock'] ?? 0);
    $harga = str_replace(',', '.', trim($_POST['harga'] ?? '0'));

    if ($nama === '') $errors[] = 'Nama stock wajib diisi.';
    if ($jumlah < 0) $errors[] = 'Jumlah tidak boleh negatif.';
    if (!is_numeric($harga)) $errors[] = 'Harga harus angka.';

    if (empty($errors)) {
        $stmt = $mysqli->prepare("INSERT INTO stock (nama_stock, jumlah_stock, harga) VALUES (?, ?, ?)");
        $stmt->bind_param('sid', $nama, $jumlah, $harga);
        if ($stmt->execute()) {
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Gagal menyimpan: ' . $stmt->error;
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Tambah Stock</title>
  <style>body{font-family:Arial;padding:20px} label{display:block;margin-top:8px}</style>
</head>
<body>
  <h1>Tambah Stock</h1>
  <?php if($errors): ?>
    <div style="color:red">
      <ul><?php foreach($errors as $e) echo "<li>".htmlspecialchars($e)."</li>"; ?></ul>
    </div>
  <?php endif; ?>
  <form method="post" action="">
    <label>Nama stock
      <input type="text" name="nama_stock" value="<?php echo htmlspecialchars($_POST['nama_stock'] ?? ''); ?>" required>
    </label>
    <label>Jumlah
      <input type="number" name="jumlah_stock" value="<?php echo htmlspecialchars($_POST['jumlah_stock'] ?? '0'); ?>" min="0" required>
    </label>
    <label>Harga (contoh 15000 atau 15000.50)
      <input type="text" name="harga" value="<?php echo htmlspecialchars($_POST['harga'] ?? '0'); ?>" required>
    </label>
    <button type="submit">Simpan</button>
    <a href="index.php">Batal</a>
  </form>
</body>
</html>
