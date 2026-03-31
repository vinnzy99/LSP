<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="assets/css/register.css">
</head>
<body>
    <div class="register-container">
        <h2>Daftar Akun</h2>
        <form action="function/auth.php" method="POST">
            <div class="form-group">
                <label>Nama Lengkap :</label>
                <input type="text" name="name" placeholder="Contoh: Budi Sentoso" required>
            </div>

            <div class="form-group">
                <label>Email :</label>
                <input type="eamil" name="email" placeholder="Example@gmail.com" required>
            </div>

            <div class="form-group">
                <label>Password :</label>
                <input type="password" name="password" placeholder="Minimal 6 karakter" required>
            </div>

            <div class="form-group">
                <label>Daftar Sebagai :</label>
                <select name="role" required>
                    <option value="user">user</option>
                    <option value="admin">admin</option>
                </select>
            </div>

            <button name="register" type="submit" class="btn-register">Daftar</button>
        </form>

        <div class="login-link">
            Sudah Punya Akun?<a href="login.php">Login Disini</a>
        </div>
    </div>
</body>
</html>