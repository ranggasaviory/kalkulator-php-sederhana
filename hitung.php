<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Perhitungan</title>
    <style>
        body { 
            font-family: 'Segoe UI', sans-serif; 
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #eceff1;
        }
        .hasil-box { 
            background: white;
            padding: 40px; 
            width: 350px; 
            border-radius: 16px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            text-align: center;
        }
        .label-hasil { color: #888; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; }
        h1 { margin: 10px 0; font-size: 48px; color: #00796b; }
        .detail { color: #555; margin-bottom: 30px; font-size: 18px; }
        .back-link { 
            display: inline-block;
            padding: 12px 24px;
            background-color: #f0f0f0;
            text-decoration: none; 
            color: #444; 
            font-weight: 600;
            border-radius: 8px;
            transition: 0.3s;
        }
        .back-link:hover {
            background-color: #e0e0e0;
        }
    </style>
</head>
<body>

<div class="hasil-box">
    <?php
    if (isset($_POST['hitung'])) {
        $angka1 = $_POST['angka1'];
        $angka2 = $_POST['angka2'];
        $operator = $_POST['operator'];
        $hasil = 0;

        switch ($operator) {
            case '+': $hasil = $angka1 + $angka2; break;
            case '-': $hasil = $angka1 - $angka2; break;
            case 'x': $hasil = $angka1 * $angka2; break;
            case ':': 
                $hasil = ($angka2 != 0) ? ($angka1 / $angka2) : "Infinity"; 
                break;
        }

        echo "<div class='label-hasil'>Hasil Akhir</div>";
        echo "<h1>$hasil</h1>";
        echo "<div class='detail'>$angka1 $operator $angka2</div>";
    }
    ?>
    <a href="kalkulator.php" class="back-link">Hitung Lagi</a>
</div>

</body>
</html>