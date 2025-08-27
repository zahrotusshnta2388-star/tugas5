<?php
// Ambil nilai alas & tinggi dari form POST
$alas   = filter_input(INPUT_POST, 'alas', FILTER_VALIDATE_FLOAT);
$tinggi = filter_input(INPUT_POST, 'tinggi', FILTER_VALIDATE_FLOAT);

$luas = null;

if ($alas !== false && $alas !== null && $tinggi !== false && $tinggi !== null) {
    // Rumus Luas Segitiga
    // Luas = 1/2 × alas × tinggi
    $luas = 0.5 * $alas * $tinggi;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Luas Segitiga (POST)</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f9fafb; padding: 20px; }
    h1 { text-align: center; margin-bottom: 20px; }
    .card { background: #fff; max-width: 420px; margin: auto; padding: 20px;
            border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    form { display: grid; gap: 12px; }
    input, button { padding: 10px; border-radius: 6px; border: 1px solid #ccc; }
    button { background: #06b6d4; color: #fff; font-weight: bold; cursor: pointer; }
    button:hover { background: #0891b2; }
    .result { margin-top: 15px; padding: 12px; background: #e0f7fa; border-radius: 6px; }
    .rumus { margin-top: 10px; padding: 10px; background: #fef9c3; border-radius: 6px; }
  </style>
</head>
<body>
  <h1>Hitung Luas Segitiga (Metode POST)</h1>
  <div class="card">
    <form method="post" action="">
      <label>Masukkan Alas (a):</label>
      <input type="number" step="0.01" name="alas" required value="<?= $alas ?? '' ?>">
      
      <label>Masukkan Tinggi (t):</label>
      <input type="number" step="0.01" name="tinggi" required value="<?= $tinggi ?? '' ?>">
      
      <button type="submit">Hitung</button>
    </form>

    <?php if ($luas !== null): ?>
      <div class="result">
        <h3>Hasil Perhitungan</h3>
        <div class="rumus">
          <strong>Rumus:</strong><br>
          Luas = ½ × alas × tinggi  
        </div>
        <p>Alas = <?= $alas ?></p>
        <p>Tinggi = <?= $tinggi ?></p>
        <p><strong>Luas Segitiga = <?= number_format($luas, 2, ',', '.') ?> satuan²</strong></p>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
