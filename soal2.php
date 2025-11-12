<html>
<head>
    <title>Upah Mingguan</title>
</head>
<body>
<h1>Menghitung Upah Mingguan Karyawan</h1>

<form method="post">
    Jumlah jam kerja seminggu: 
    <input type="number" name="jam" required>
    <input type="submit" name="hitungUpah" value="Hitung Upah">
</form>

<?php
if (isset($_POST['hitungUpah'])) {
    $jam = $_POST['jam'];
    $upahNormal = 2000;
    $upahLembur = 3000;

    if ($jam > 48) {
        $jamLembur = $jam - 48;
        $totalUpah = (48 * $upahNormal) + ($jamLembur * $upahLembur);
    } else {
        $totalUpah = $jam * $upahNormal;
    }

    echo "<p>Total jam kerja: $jam jam</p>";
    echo "<p>Total upah yang diterima: Rp " . number_format($totalUpah, 0, ',', '.') . "</p>";
}
?>

</body>
</html>