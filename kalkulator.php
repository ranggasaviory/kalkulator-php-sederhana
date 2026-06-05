<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator Modern</title>
    <style>
        body { 
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; 
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #e0f2f1; 
        }
        .box { 
            background-color: #ffffff;
            padding: 40px; 
            width: 320px; 
            border-radius: 16px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }
        h2 { 
            text-align: center; 
            color: #00796b; 
            margin-bottom: 30px;
            font-weight: 600;
        }
        label { 
            font-weight: 500; 
            color: #444; 
            display: block; 
            margin-bottom: 8px;
            font-size: 14px;
        }
        input, select { 
            width: 100%; 
            padding: 12px; 
            margin-bottom: 20px; 
            box-sizing: border-box; 
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            background-color: #fcfcfc;
            outline: none;
            transition: border 0.3s;
        }
        input:focus, select:focus {
            border: 1px solid #00796b;
        }
        input[type="submit"] {
            background-color: #00796b;
            color: white;
            border: none;
            padding: 14px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            margin-top: 10px;
            transition: background 0.3s, transform 0.2s;
        }
        input[type="submit"]:hover {
            background-color: #004d40;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Kalkulator</h2>
    <form action="hitung.php" method="POST">
        
        <label>Angka Pertama</label>
        <input type="number" name="angka1" placeholder="Contoh: 10" required>

        <label>Pilih Operasi</label>
        <select name="operator">
            <option value="+">Penjumlahan (+)</option>
            <option value="-">Pengurangan (-)</option>
            <option value="x">Perkalian (x)</option>
            <option value=":">Pembagian (:)</option>
        </select>

        <label>Angka Kedua</label>
        <input type="number" name="angka2" placeholder="Contoh: 5" required>

        <input type="submit" name="hitung" value="Hitung Sekarang">
        
    </form>
</div>

</body>
</html>