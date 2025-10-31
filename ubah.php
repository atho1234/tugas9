<?php
require_once 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

$errors = [];
// ambil data awal
$stmt = $mysqli->prepare("SELECT * FROM stock WHERE id_stock = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    header('Location: index.php');
    exit;
}
$item = $res->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_stock'] ?? '');
    $jumlah = (int)($_POST['jumlah_stock'] ?? 0);
    $harga = str_replace(',', '.', trim($_POST['harga'] ?? '0'));

    if ($nama === '') $errors[] = 'Nama stock wajib diisi.';
    if ($jumlah < 0) $errors[] = 'Jumlah tidak boleh negatif.';
    if (!is_numeric($harga)) $errors[] = 'Harga harus angka.';

    if (empty($errors)) {
        $u = $mysqli->prepare("UPDATE stock SET nama_stock = ?, jumlah_stock = ?, harga = ? WHERE id_stock = ?");
        $u->bind_param('sidi', $nama, $jumlah, $harga, $id);
        if ($u->execute()) {
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Gagal update: ' . $u->error;
        }
    }
} else {
    // nilai default form dari DB
    $_POST['nama_stock'] = $item['nama_stock'];
    $_POST['jumlah_stock'] = $item['jumlah_stock'];
    $_POST['harga'] = $item['harga'];
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Ubah Stock</title>
  <style>body{font-family:Arial;padding:20px} label{display:block;margin-top:8px}</style>
</head>
<body>
  <h1>Ubah Stock</h1>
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
    <label>Harga
      <input type="text" name="harga" value="<?php echo htmlspecialchars($_POST['harga'] ?? '0'); ?>" required>
    </label>
    <button type="submit">Update</button>
    <a href="index.php">Batal</a>
  </form>
</body>
</html>
