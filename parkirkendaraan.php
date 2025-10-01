<!DOCTYPE html>
<html>
<head>
    <title>Parkir Kendaraan</title>
</head>
<body>

<h2><b><i>Parkir Kendaraan</b></i></h2>

<form method="post">
    <label>Plat Nomor Kendaraan:</label><br>
    <input type="text" name="plat" required><br><br>

    <label>Jenis Kendaraan:</label><br>
    <select name="jenis" required>
        <option value="Motor">Motor (Rp 2.000/jam)</option>
        <option value="Mobil">Mobil (Rp 5.000/jam)</option>
        <option value="Bus">Bus (Rp 10.000/jam)</option>
    </select><br><br>

    <label>Lama Parkir (jam):</label><br>
    <input type="number" name="jam" min="1" required><br><br>

    <button type="submit" name="hitung">Hitung Biaya Parkir</button>
</form>

<?php
if (isset($_POST['hitung'])) {
    $plat = $_POST['plat'];
    $jenis = $_POST['jenis'];
    $jam = (int)$_POST['jam'];

    // Tentukan tarif per jam
    if ($jenis == "Motor") {
        $tarif = 2000;
    } elseif ($jenis == "Mobil") {
        $tarif = 5000;
    } else {
        $tarif = 10000;
    }

    // Hitung total
    $total = $tarif * $jam;

    // Diskon jika lebih dari 10 jam
    $diskon = 0;
    if ($jam > 10) {
        $diskon = 0.10;
    }

    $potongan = $total * $diskon;
    $total_bayar = $total - $potongan;

    // Cetak karcis
    echo "<hr>";
    echo "<h3><b><i>=== Karcis Parkir ===</h3></b></i>";
    echo "Plat Nomor   : $plat <br>";
    echo "Jenis Kendaraan : $jenis <br>";
    echo "Lama Parkir  : $jam jam<br>";
    echo "Tarif per Jam: Rp " . number_format($tarif, 0, ',', '.') . "<br>";
    echo "Total Harga  : Rp " . number_format($total, 0, ',', '.') . "<br>";
    echo "Diskon       : " . ($diskon * 100) . "%<br>";
    echo "Potongan     : Rp " . number_format($potongan, 0, ',', '.') . "<br>";
    echo "Total Bayar  : Rp " . number_format($total_bayar, 0, ',', '.') . "<br>";
    echo "<h3>====================</h3>";
}
?>

</body>
</html>