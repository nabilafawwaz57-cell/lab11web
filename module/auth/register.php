<?php
$db = new Database();

$errors = [];
$nama = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($nama === "" || $email === "" || $password === "") {
        $errors[] = "Semua field wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    } elseif (strlen($password) < 8) {
        $errors[] = "Password minimal 8 karakter.";
    } else {
        if ($db->findUserByEmail($email)) {
            $errors[] = "Email sudah terdaftar.";
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            if ($db->registerUser($nama, $email, $passwordHash)) {
                header("Location: /auth/login");
                exit;
            } else {
                $errors[] = "Registrasi gagal.";
            }
        }
    }
}
?>

<h2>Registrasi</h2>

<?php foreach ($errors as $error): ?>
    <p style="color:red;"><?= htmlspecialchars($error) ?></p>
<?php endforeach; ?>

<form method="POST">
    <label>Nama</label><br>
    <input type="text" name="nama" value="<?= htmlspecialchars($nama) ?>"><br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>"><br><br>

    <label>Password</label><br>
    <input type="password" name="password"><br><br>

    <button type="submit">Daftar</button>
</form>