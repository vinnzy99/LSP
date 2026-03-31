<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>
        <form action="function/auth.php" method="POST">
            <div class="form-group">
                <label>Email :</label>
                <input type="email" name="email" placeholder="Masukan Email Anda" required>
            </div>

            <div class="form-group">
                <label>Password :</label>
                <input type="password" name="password" placeholder="Masukan Password Anda" required>
            </div>

            <button type="submit" name="login" class="btn-login">Masuk</button>
        </form>
        <div class="reg-link">
            Belum Punya Akun?<a href="register.php">Daftar Disini</a>
        </div>
    </div>
</body>
</html>