<!DOCTYPE html>
<html>
<head>
    <title> Biaya Sewa Lapangan Olahraga</title>
</head>
<body>

<h2><b><i>Biaya Sewa Lapangan Olahraga</b></i></h2>

<form method="post">
    <label>Nama Penyewa:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Jenis Lapangan:</label><br>
    <select name="lapangan" required>
        <option value="Futsal">Futsal (Rp 100.000/jam)</option>
        <option value="Basket">Basket (Rp 80.000/jam)</option>
        <option value="Badminton">Badminton (Rp 50.000/jam)</option>
    </select><br><br>

    <label>Lama Sewa (jam):</label><br>
    <input type="number" name="jam" min="1" required><br><br>

    <button type="submit" name="hitung">Hitung Biaya</button>
</form>

<?php
if (isset($_POST['hitung'])) {
    $nama = $_POST['nama'];
    $lapangan = $_POST['lapangan'];
    $jam = (int)$_POST['jam'];

    // Tarif per jam
    if ($lapangan == "Futsal") {
        $tarif = 100000;
    } elseif ($lapangan == "Basket") {
        $tarif = 80000;
    } else {
        $tarif = 50000;
    }

    // Hitung total
    $total = $tarif * $jam;

    // Aturan diskon
    $diskon = 0;
    if ($jam >= 5) {
        $diskon = 0.20;
    } elseif ($jam >= 3) {
        $diskon = 0.10;
    }

    $potongan = $total * $diskon;
    $total_bayar = $total - $potongan;

    // Nota sewa
    echo "<hr>";
    echo "<h3><b><i>=== Nota Sewa Lapangan ===</h3></b></i>";
    echo "Nama Penyewa : $nama <br>";
    echo "Jenis Lapangan : $lapangan <br>";
    echo "Lama Sewa : $jam jam<br>";
    echo "Tarif per Jam : Rp " . number_format($tarif, 0, ',', '.') . "<br>";
    echo "Total Harga : Rp " . number_format($total, 0, ',', '.') . "<br>";
    echo "Diskon : " . ($diskon * 100) . "%<br>";
    echo "Potongan : Rp " . number_format($potongan, 0, ',', '.') . "<br>";
    echo "Total Bayar : Rp " . number_format($total_bayar, 0, ',', '.') . "<br>";
    echo "<h3>===========================</h3>";
}
?>

</body>
</html>