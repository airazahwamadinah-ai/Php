<!DOCTYPE html>
<html>
<head>
    <title>Pemesana Tiket Bioskop</title>
</head>
<body>

<h2><b><i>Pemesanan Tiket Bioskop</i></b></h2>

<form method="post">
    <label>Nama Pembeli:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Pilih Jenis Film:</label><br>
    <select name="film" required>
        <option value="2D">2D (Rp 40.000)</option>
        <option value="3D">3D (Rp 60.000)</option>
        <option value="IMAX">IMAX (Rp 100.000)</option>
    </select><br><br>

    <label>Jumlah Tiket:</label><br>
    <input type="number" name="jumlah" min="1" required><br><br>

    <button type="submit" name="pesan">Pesan Tiket</button>
</form>

<?php
if (isset($_POST['pesan']))    {
    $nama = $_POST['nama'];
    $film = $_POST['film'];
    $jumlah = (int)$_POST['jumlah'];

    // Harga tiket
    if ($film == "2D") {
        $harga = 40000;
    } elseif ($film == "3D") {
        $harga = 60000;
    } else {
        $harga = 100000;
    }

    // Total harga
    $total = $harga * $jumlah;

    // Diskon
    $diskon = 0;
    if ($jumlah >= 5) {
        $diskon = 0.20;
    } elseif ($jumlah >= 3) {
        $diskon = 0.10;
    }

    $potongan = $total * $diskon;
    $total_bayar = $total - $potongan;

    echo "<hr>";
    echo "<h3><b><i>=== Struk Pemesanan ===</h3></b></i>";
    echo "Nama Pembeli   : $nama <br>";
    echo "Jenis Film     : $film <br>";
    echo "Harga per Tiket: Rp " . number_format($harga, 0, ',', '.') . "<br>";
    echo "Jumlah Tiket   : $jumlah <br>";
    echo "Total Harga    : Rp " . number_format($total, 0, ',', '.') . "<br>";
    echo "Diskon         : " . ($diskon * 100) . "%<br>";
    echo "Potongan Harga : Rp " . number_format($potongan, 0, ',', '.') . "<br>";
    echo "Total Bayar    : Rp " . number_format($total_bayar, 0, ',', '.') . "<br>";
    echo "<h3>========================</h3>";
}
?>

</body>
</html>