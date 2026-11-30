<?php
function e($data)
{
    return htmlspecialchars((string)$data, ENT_QUOTES, "UTF-8");
}

$nama = $_POST["nama"] ?? "";
$email = $_POST["email"] ?? "";
$password = $_POST["pass"] ?? "";
$tanggal = $_POST["tanggal_lahir"] ?? "";
$jenisKelamin = $_POST["jenis_kelamin"] ?? "";
$agama = $_POST["agama"] ?? "";
$hobi = $_POST["hobi"] ?? [];
$alamat = $_POST["alamat"] ?? "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
</head>
<body>
    <h2>Data Mahasiswa Diterima</h2>

    <p>Nama: <?= e($nama) ?></p>
    <p>Email: <?= e($email) ?></p>
    <p>Password: (tidak ditampilkan)</p>
    <p>Tanggal Lahir: <?= e($tanggal) ?></p>
    <p>Jenis Kelamin: <?= e($jenisKelamin) ?></p>
    <p>Agama: <?= e($agama) ?></p>
    <p>Hobi:
        <?php
        echo e(implode(", ", $hobi));
        ?>
    </p>
    <p>Alamat: <?= e($alamat) ?></p>

    <a href="form_input.php">Kembali ke Form</a>
</body>
</html>