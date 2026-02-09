<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator</title>
</head>
<body>
    <h1>KALKULATOR</h1>

    <form action="index.php" method="post">
        <input type="text" name="angka1" placeholder="Angka 1">
        <input type="text" name="angka2" placeholder="Angka 2">
        <select name="operator">
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select>
        <button type="submit" name="eksekusi">eksekusi</button>
    </form>
</body>
</html>

<?php
if (isset($_POST['eksekusi'])) {
    $angka1 = (float) $_POST['angka1'];
    $angka2 = (float) $_POST['angka2'];
    $operator = $_POST['operator'];
    $hasil = 0;

    if ($operator == "+") {
        $hasil = $angka1 + $angka2;
    } elseif ($operator == "-") {
        $hasil = $angka1 - $angka2;
    } elseif ($operator == "*") {
        $hasil = $angka1 * $angka2;
    } elseif ($operator == "/") {
        if ($angka2 == 0) {
            echo "Tidak bisa dibagi nol!";
            exit;
        }
        $hasil = $angka1 / $angka2;
    }

    echo "Hasil : $hasil";
}
?>