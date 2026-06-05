<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Data Mahasiswa</title>
</head>
<body>

    <h2>Form Input Biodata</h2>
    <form method="POST" action="">
        <table border="0">
            <tr>
                <td>NIM</td>
                <td>: <input type="text" name="nim" required></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>: <input type="text" name="nama" required></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>: <textarea name="alamat" rows="3" cols="20" required></textarea></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>: 
                    <input type="radio" name="jk" value="Laki-laki" required> Laki-laki
                    <input type="radio" name="jk" value="Perempuan"> Perempuan
                </td>
            </tr>
            <tr>
                <td></td>
                <td><button type="submit" name="save">Save</button></td>
            </tr>
        </table>
    </form>

    <hr>

    <?php
    if (isset($_POST['save'])) {
        // Mengambil data dari form
        $nim    = $_POST['nim'];
        $nama   = $_POST['nama'];
        $alamat = $_POST['alamat'];
        $jk     = $_POST['jk'];

        // Menampilkan Hasil
        echo "<h3>Data yang Berhasil Disimpan:</h3>";
        echo "NIM : $nim <br>";
        echo "Nama : $nama <br>";
        echo "Alamat : $alamat <br>";
        echo "Jenis Kelamin : $jk <br>";
    }
    ?>

</body>
</html>