<!DOCTYPE html>
<html>
<head>
    <title> Pemesanan Tiket Transportasi</title>
</head>
<body>

<h2><b><i>Pemesanan Tiket Transportasi</b></i></h2>

<form method="post">
    <label>Nama Penumpang:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Pilih Transportasi:</label><br>
    <select name="transportasi" required>
        <option value="Kereta">Kereta (Rp 100.000)</option>
        <option value="Pesawat">Pesawat (Rp 500.000)</option>
        <option value="Kapal">Kapal (Rp 200.000)</option>
        <option value="Bus">Bus (Rp 80.000)</option>
    </select><br><br>

    <label>Jumlah Tiket:</label><br>
    <input type="number" name="tiket" min="1" required><br><br>

    <button type="submit" name="pesan">Pesan Tiket</button>
</form>

<?php
if (isset($_POST['pesan'])) {
    $nama = $_POST['nama'];
    $jenis = $_POST['transportasi'];
    $tiket = (int)$_POST['tiket'];

    // Tentukan harga tiket
    if ($jenis == "Kereta") {
        $harga = 100000;
    } elseif ($jenis == "Pesawat") {
        $harga = 500000;
    } elseif ($jenis == "Kapal") {
        $harga = 200000;
    } else {
        $harga = 80000;
    }

    // Hitung total
    $total = $harga * $tiket;

    // Diskon jika beli >= 3 tiket
    $diskon = 0;
    if ($tiket >= 3) {
        $diskon = 0.15;
    }

    $potongan = $total * $diskon;
    $total_bayar = $total - $potongan;

    // Cetak tiket perjalanan
    echo "<hr>";
    echo "<h3><b><i>=== Tiket Perjalanan ===</h3></b></i>";
    echo "Nama Penumpang : $nama <br>";
    echo "Transportasi   : $jenis <br>";
    echo "Harga per Tiket: Rp " . number_format($harga, 0, ',', '.') . "<br>";
    echo "Jumlah Tiket   : $tiket <br>";
    echo "Total Harga    : Rp " . number_format($total, 0, ',', '.') . "<br>";
    echo "Diskon         : " . ($diskon * 100) . "%<br>";
    echo "Potongan       : Rp " . number_format($potongan, 0, ',', '.') . "<br>";
    echo "Total Bayar    : Rp " . number_format($total_bayar, 0, ',', '.') . "<br>";
    echo "<h3>=======================</h3>";
}
?>

</body>
</html>  