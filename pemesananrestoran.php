<!DOCTYPE html>
<html>
<head>
    <title> Pemesanan Makanan di Restoran</title>
</head>
<body>

<h2><b><i> Pemesanan Makanan di Restoran</b></i></h2>

<form method="post">
    <label>Nama Pelanggan:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Pilih Menu Makanan:</label><br>
    <select name="menu" required>
        <option value="Nasi Goreng">Nasi Goreng (Rp 20.000)</option>
        <option value="Mie Ayam">Mie Ayam (Rp 15.000)</option>
        <option value="Soto">Soto (Rp 18.000)</option>
        <option value="Bakso">Bakso (Rp 12.000)</option>
    </select><br><br>

    <label>Jumlah Porsi:</label><br>
    <input type="number" name="porsi" min="1" required><br><br>

    <button type="submit" name="pesan">Pesan Makanan</button>
</form>

<?php
if (isset($_POST['pesan'])) {
    $nama = $_POST['nama'];
    $menu = $_POST['menu'];
    $porsi = (int)$_POST['porsi'];

    // Tentukan harga sesuai menu
    if ($menu == "Nasi Goreng") {
        $harga = 20000;
    } elseif ($menu == "Mie Ayam") {
        $harga = 15000;
    } elseif ($menu == "Soto") {
        $harga = 18000;
    } else {
        $harga = 12000;
    }

    // Hitung total harga
    $total = $harga * $porsi;

    // Tentukan diskon
    $diskon = 0;
    if ($porsi >= 10) {
        $diskon = 0.25;
    } elseif ($porsi >= 5) {
        $diskon = 0.15;
    }

    $potongan = $total * $diskon;
    $total_bayar = $total - $potongan;

    // Cetak nota
    echo "<hr>";
    echo "<h3><b><i>=== Nota Pembelian ===</h3></b></i>";
    echo "Nama Pelanggan : $nama <br>";
    echo "Menu Makanan   : $menu <br>";
    echo "Harga per Porsi: Rp " . number_format($harga, 0, ',', '.') . "<br>";
    echo "Jumlah Porsi   : $porsi <br>";
    echo "Total Harga    : Rp " . number_format($total, 0, ',', '.') . "<br>";
    echo "Diskon         : " . ($diskon * 100) . "%<br>";
    echo "Potongan Harga : Rp " . number_format($potongan, 0, ',', '.') . "<br>";
    echo "Total Bayar    : Rp " . number_format($total_bayar, 0, ',', '.') . "<br>";
    echo "<h3>=======================</h3>";
}
?>

</body>
</html>