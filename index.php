<?php
// Inisialisasi variabel untuk menyimpan data
$suhu_awal = '';
$dari_skala = 'C';
$ke_skala = 'F';
$hasil = null;
$rumus = '';

// Memproses data ketika tombol diklik (Method POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $suhu_awal = filter_input(INPUT_POST, 'suhu_awal', FILTER_VALIDATE_FLOAT);
    $dari_skala = $_POST['dari_skala'];
    $ke_skala = $_POST['ke_skala'];

    if ($suhu_awal !== false && $suhu_awal !== null) {
        // 1. Ubah suhu awal ke skala Celsius terlebih dahulu (sebagai jembatan)
        switch ($dari_skala) {
            case 'C': $celsius = $suhu_awal; break;
            case 'F': $celsius = ($suhu_awal - 32) * 5/9; break;
            case 'K': $celsius = $suhu_awal - 273.15; break;
            case 'R': $celsius = $suhu_awal * 5/4; break;
        }

        // 2. Konversi dari Celsius ke skala tujuan
        switch ($ke_skala) {
            case 'C': 
                $hasil = $celsius; 
                $rumus = "Skala sama, tidak ada perubahan.";
                break;
            case 'F': 
                $hasil = ($celsius * 9/5) + 32; 
                $rumus = "($suhu_awal °$dari_skala ke Celsius) × 9/5 + 32";
                break;
            case 'K': 
                $hasil = $celsius + 273.15; 
                $rumus = "($suhu_awal °$dari_skala ke Celsius) + 273.15";
                break;
            case 'R': 
                $hasil = $celsius * 4/5; 
                $rumus = "($suhu_awal °$dari_skala ke Celsius) × 4/5";
                break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konverter Suhu Modern</title>
    <style>
        :root {
            --bg-gradient: linear-gradient(135deg, #0f172a, #1e293b);
            --card-bg: rgba(255, 255, 255, 0.03);
            --border-color: rgba(255, 255, 255, 0.1);
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --accent-color: #38bdf8;
            --accent-hover: #0ea5e9;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: var(--bg-gradient);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 40px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        h2 {
            font-size: 24px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .subtitle {
            color: var(--text-muted);
            font-size: 14px;
            text-align: center;
            margin-bottom: 32px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 8px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input[type="number"], select {
            width: 100%;
            padding: 14px 16px;
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            color: var(--text-main);
            font-size: 16px;
            transition: all 0.3s ease;
            outline: none;
        }

        input[type="number"]:focus, select:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
        }

        .grid-select {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        button {
            width: 100%;
            padding: 16px;
            background: var(--accent-color);
            border: none;
            border-radius: 12px;
            color: #0f172a;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-top: 8px;
        }

        button:hover {
            background: var(--accent-hover);
            transform: translateY(-1px);
        }

        button:active {
            transform: translateY(1px);
        }

        .result-box {
            margin-top: 32px;
            padding: 24px;
            background: rgba(56, 189, 248, 0.06);
            border: 1px solid rgba(56, 189, 248, 0.2);
            border-radius: 16px;
            text-align: center;
            animation: fadeIn 0.4s ease-out;
        }

        .result-val {
            font-size: 32px;
            font-weight: 700;
            color: var(--accent-color);
            margin-bottom: 4px;
        }

        .result-formula {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 8px;
            font-style: italic;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Konverter Suhu</h2>
    <p class="subtitle">Konversi cepat antar skala Celsius, Fahrenheit, Kelvin, & Reamur</p>

    <form method="POST" action="">
        <div class="form-group">
            <label for="suhu_awal">Nilai Suhu</label>
            <input type="number" step="any" name="suhu_awal" id="suhu_awal" placeholder="Masukkan angka..." value="<?php echo htmlspecialchars($suhu_awal); ?>" required>
        </div>

        <div class="form-group grid-select">
            <div>
                <label for="dari_skala">Dari</label>
                <select name="dari_skala" id="dari_skala">
                    <option value="C" <?php if ($dari_skala == 'C') echo 'selected'; ?>>Celsius (°C)</option>
                    <option value="F" <?php if ($dari_skala == 'F') echo 'selected'; ?>>Fahrenheit (°F)</option>
                    <option value="K" <?php if ($dari_skala == 'K') echo 'selected'; ?>>Kelvin (K)</option>
                    <option value="R" <?php if ($dari_skala == 'R') echo 'selected'; ?>>Reamur (°R)</option>
                </select>
            </div>
            <div>
                <label for="ke_skala">Ke</label>
                <select name="ke_skala" id="ke_skala">
                    <option value="C" <?php if ($ke_skala == 'C') echo 'selected'; ?>>Celsius (°C)</option>
                    <option value="F" <?php if ($ke_skala == 'F') echo 'selected'; ?>>Fahrenheit (°F)</option>
                    <option value="K" <?php if ($ke_skala == 'K') echo 'selected'; ?>>Kelvin (K)</option>
                    <option value="R" <?php if ($ke_skala == 'R') echo 'selected'; ?>>Reamur (°R)</option>
                </select>
            </div>
        </div>

        <button type="submit">Konversi Sekarang</button>
    </form>

    <?php if ($hasil !== null): ?>
        <div class="result-box">
            <label>Hasil Konversi</label>
            <div class="result-val">
                <?php echo round($hasil, 2) . " °" . $ke_skala; ?>
            </div>
            <p style="font-size: 14px; color: var(--text-main);">
                <?php echo $suhu_awal . " °" . $dari_skala . " sama dengan " . round($hasil, 2) . " °" . $ke_skala; ?>
            </p>
            <div class="result-formula">
                Rumus: <?php echo $rumus; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

</body>
</html>