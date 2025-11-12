<html>
<head>
    <title>Tahun Kabisat</title>
</head>
<body>
<h1>Menentukan Tahun Kabisat</h1>

<form method="post">
    Masukkan Tahun: 
    <input type="number" name="tahun" required>
    <input type="submit" name="cekKabisat" value="Cek">
</form>

<?php
if (isset($_POST['cekKabisat'])) {
    $tahun = $_POST['tahun'];

    if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0))
        echo "<p>Tahun $tahun adalah <b>tahun kabisat</b>.</p>";
    else
        echo "<p>Tahun $tahun <b>bukan tahun kabisat</b>.</p>";
}
?>

</body>
</html>
