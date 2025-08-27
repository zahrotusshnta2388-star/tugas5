<?php
// Ambil nilai jari-jari & tinggi dari form POST
$jari   = filter_input(INPUT_POST, 'jari', FILTER_VALIDATE_FLOAT);
$tinggi = filter_input(INPUT_POST, 'tinggi', FILTER_VALIDATE_FLOAT);

$luas = null;

if ($jari !== false && $jari !== null && $tinggi !== false && $tinggi !== null) {
    // Rumus Luas Tabung = 2πr(r+t)
    $luas = 2 * M_PI * $jari * ($jari + $tinggi);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Luas Tabung (POST)</title>
  <style>
    body { 
      font-family: Arial, sans-serif; 
      background: #fff0f6; /* pink muda background */
      padding: 20px; 
    }
    h1 { 
      text-align: center; 
      margin-bottom: 20px; 
      color: #c2185b; /* pink tegas */
    }
    .card { 
      background: #f8bbd0; /* pink solid */
      max-width: 420px; 
      margin: auto; 
      padding: 20px;
      border-radius: 12px; 
      box-shadow: 0 4px 12px rgba(194,24,91,0.4); 
    }
    form { display: grid; gap: 12px; }
    label { color: #880e4f; font-weight: bold; }
    input, button { 
      padding: 10px; 
      border-radius: 6px; 
      border: 1px solid #ad1457; 
    }
    input:focus { outline: 2px solid #ec407a; }
    button { 
      background: #d81b60; /* hot pink */
      color: #fff; 
      font-weight: bold; 
      cursor: pointer; 
      border: none;
    }
    button:hover { background: #ad1457; }
    .result { 
      margin-top: 15px; 
      padding: 12px; 
      background: #f48fb1; 
      border-radius: 6px; 
      color: #4a0d27; 
      font-weight: bold;
    }
    .rumus { 
      margin-top: 10px; 
      padding: 10px; 
      background: #fce4ec; 
      border-radius: 6px; 
      border: 1px solid #d81b60;
    }
  </style>
</head>
<body>
  <h1>Hitung Luas Tabung (Metode POST)</h1>
  <div class="card">
    <form method="post" action="">
      <label>Masukkan Jari-jari (r):</label>
      <input type="number" step="0.01" name="jari" required value="<?= $jari ?? '' ?>">
      
      <label>Masukkan Tinggi (t):</label>
      <input type="number" step="0.01" name="tinggi" required value="<?= $tinggi ?? '' ?>">
      
      <button type="submit">Hitung</button>
    </form>

    <?php if ($luas !== null): ?>
      <div class="result">
        <h3>Hasil Perhitungan</h3>
        <div class="rumus">
          <strong>Rumus:</strong><br>
          Luas = 2 × π × r × (r + t)  
        </div>
        <p>Jari-jari (r) = <?= $jari ?></p>
        <p>Tinggi (t) = <?= $tinggi ?></p>
        <p><strong>Luas Tabung = <?= number_format($luas, 2, ',', '.') ?> satuan²</strong></p>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
