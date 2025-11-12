<html>
<head>
    <title>Jumlah Hari dalam Bulan</title>
</head>
<body>
<h1>Jumlah Hari dalam Bulan Ini</h1>

<form method="post">
    <input type="submit" name="cekHari" value="Tampilkan Jumlah Hari Bulan Ini">
</form>

<?php
if (isset($_POST['cekHari'])) {
    $bulan = date("n");
    $tahun = date("Y");

    switch ($bulan) {
        case 1: case 3: case 5: case 7: case 8: case 10: case 12:
            $hari = 31;
            break;
        case 4: case 6: case 9: case 11:
            $hari = 30;
            break;
        case 2:
            if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0))
                $hari = 29;
            else
                $hari = 28;
            break;
        default:
            $hari = 0;
    }

    echo "<p>Bulan sekarang adalah <b>" . date("F Y") . "</b></p>";
    echo "<p>Jumlah hari dalam bulan ini adalah <b>$hari</b> hari.</p>";
}
?>

</body>
</html>