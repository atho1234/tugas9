<?php
require_once 'koneksi.php';
$result = $mysqli->query("SELECT * FROM stock ORDER BY id_stock DESC");
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Daftar Stock</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:Arial,Helvetica,sans-serif;margin:24px}
    table{border-collapse:collapse;width:100%;max-width:900px}
    th,td{border:1px solid #ddd;padding:8px;text-align:left}
    th{background:#f4f4f4}
    a.button{display:inline-block;padding:8px 12px;margin:6px 0;background:#2d89ef;color:#fff;text-decoration:none;border-radius:6px}
    .actions a{margin-right:6px}
  </style>
  <script>
    function confirmDelete(name, url){
      if(confirm('Hapus stock "'+name+'"?')) location.href = url;
    }
  </script>
</head>
<body>
  <h1>Daftar Stock</h1>
  <a class="button" href="tambah.php">+ Tambah Stock</a>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Nama Stock</th>
        <th>Jumlah</th>
        <th>Harga</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php if($result && $result->num_rows): ?>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?php echo htmlspecialchars($row['id_stock']); ?></td>
            <td><?php echo htmlspecialchars($row['nama_stock']); ?></td>
            <td><?php echo (int)$row['jumlah_stock']; ?></td>
            <td><?php echo number_format($row['harga'],2,',','.'); ?></td>
            <td class="actions">
              <a href="ubah.php?id=<?php echo $row['id_stock']; ?>">Ubah</a>
              <a href="javascript:void(0)" onclick="confirmDelete('<?php echo addslashes(htmlspecialchars($row['nama_stock'])); ?>','hapus.php?id=<?php echo $row['id_stock']; ?>')">Hapus</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr><td colspan="5">Belum ada data stock.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</body>
</html>
