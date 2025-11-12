<html>
<head>
    <title>Upah Berdasarkan Golongan</title>
</head>
<body>
<h1>Menghitung Upah Berdasarkan Golongan</h1>

<form method="post">
    Jumlah jam kerja seminggu: 
    <input type="number" name="jam" required><br><br>

    Pilih Golongan:
    <select name="golongan" required>
        <option value="A">A - Rp 4.000,-</option>
        <option value="B">B - Rp 5.000,-</option>
        <option value="C">C - Rp 6.000,-</option>
        <option value="D">D - Rp 7.500,-</option>
    </select><br><br>

    <input type="submit" name="hitungGol" value="Hitung Upah">
</form>

<?php
if (isset($_POST['hitungGol'])) {
    $jam = $_POST['jam'];
    $golongan = $_POST['golongan'];
    $upahLembur = 3000;

    switch ($golongan) {
        case "A": $upahPerJam = 4000; break;
        case "B": $upahPerJam = 5000; break;
        case "C": $upahPerJam = 6000; break;
        case "D": $upahPerJam = 7500; break;
        default: $upahPerJam = 0; break;
    }

    if ($jam > 48) {
        $jamLembur = $jam - 48;
        $totalUpah = (48 * $upahPerJam) + ($jamLembur * $upahLembur);
    } else {
        $totalUpah = $jam * $upahPerJam;
    }

    echo "<p>Golongan: $golongan</p>";
    echo "<p>Jam kerja: $jam jam</p>";
    echo "<p>Total upah: Rp " . number_format($totalUpah, 0, ',', '.') . "</p>";
}
?>

</body>
</html>