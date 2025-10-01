<!DOCTYPE html>
<html>
<head>
    <title>Layanan Laundry</title>
</head>
<body>

<h2><b><i>Layanan Laundry</b></i></h2>

<form method="post">
    <label>Nama Pelanggan:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Jenis Layanan:</label><br>
    <select name="layanan" required>
        <option value="Laundry Kiloan">Laundry Kiloan (Rp 7.000/kg)</option>
        <option value="Laundry Express">Laundry Express (Rp 10.000/kg)</option>
        <option value="Laundry Satuan">Laundry Satuan (Rp 5.000/pcs)</option>
    </select><br><br>

    <label>Jumlah (kg/pcs):</label><br>
    <input type="number" name="jumlah" min="1" required><br><br>

    <button type="submit" name="proses">Hitung Biaya</button>
</form>

<?php
if (isset($_POST['proses'])) {
    $nama = $_POST['nama'];
    $layanan = $_POST['layanan'];
    $jumlah = (int)$_POST['jumlah'];

    // Tarif
    if ($layanan == "Laundry Kiloan") {
        $tarif = 7000;
    } elseif ($layanan == "Laundry Express") {
        $tarif = 10000;
    } else {
        $tarif = 5000;
    }

    // Hitung total
    $total = $tarif * $jumlah;

    // Aturan diskon
    $diskon = 0;
    if ($layanan != "Laundry Satuan") { // Diskon hanya berlaku untuk kg
        if ($jumlah >= 10) {
            $diskon = 0.20;
        } elseif ($jumlah >= 5) {
            $diskon = 0.10;
        }
    }

    $potongan = $total * $diskon;
    $total_bayar = $total - $potongan;

    // Struk laundry
    echo "<hr>";
    echo "<h3><b><i>=== Struk Laundry ===</h3></b></i>";
    echo "Nama Pelanggan : $nama <br>";
    echo "Jenis Layanan : $layanan <br>";
    echo "Jumlah : $jumlah (kg/pcs)<br>";
    echo "Tarif : Rp " . number_format($tarif, 0, ',', '.') . "<br>";
    echo "Total Harga : Rp " . number_format($total, 0, ',', '.') . "<br>";
    echo "Diskon : " . ($diskon * 100) . "%<br>";
    echo "Potongan : Rp " . number_format($potongan, 0, ',', '.') . "<br>";
    echo "Total Bayar : Rp " . number_format($total_bayar, 0, ',', '.') . "<br>";
    echo "<h3>=====================</h3>";
}
?>

</body>
</html>