<?php
session_start();
$db_file = 'users.json';

if (!file_exists($db_file) || file_get_contents($db_file) == '[]') {
    file_put_contents($db_file, json_encode(new stdClass())); 
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $file_content = file_get_contents($db_file);
    $users = json_decode($file_content, true);
    
    if (!is_array($users)) { $users = []; }

    if (isset($_POST['register'])) {
        $display_name = $_POST['display_name'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        if (isset($users[$email])) {
            $error = "Email sudah terdaftar!";
        } else {
            $users[$email] = [
                'display_name' => $display_name,
                'username' => $username,
                'password' => $password
            ];
            
            if (file_put_contents($db_file, json_encode($users, JSON_PRETTY_PRINT))) {
                $success = "Registrasi berhasil! Silakan login.";
            } else {
                $error = "Gagal menyimpan data.";
            }
        }
    }

    if (isset($_POST['login'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

        if (isset($users[$email]) && $users[$email]['password'] === $password) {
            $_SESSION['user'] = $users[$email];
            $_SESSION['user']['email'] = $email;
            $_SESSION['login_success_alert'] = true; 
            header("Location: index.php");
            exit;
        } else {
            $error = "Email atau Password salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
</head>

<?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'logout'): ?>
    <script>
        alert("Anda telah berhasil logout.");
        window.history.replaceState({}, document.title, window.location.pathname);
    </script>
<?php endif; ?>

<body>
    <div class="mobile-container auth-page">
    <h1 id="auth-title">Login</h1>
    <div class="auth-card">
        <div class="auth-tabs">
            <div class="tab-btn active" id="tab-login" onclick="showAuth('login')">Login</div>
            <div class="tab-btn" id="tab-register" onclick="showAuth('register')">Register</div>
        </div>

        <div class="form-viewport">
            <div class="form-wrapper" id="formWrapper">
                
                <form class="auth-form" method="POST">
                    <div class="input-group">
                        <input type="email" name="email" placeholder="Email" required>
                    </div>
                    <div class="input-group">
                        <input type="password" name="password" placeholder="Password" required>
                    </div>
                    <button type="submit" name="login" class="btn-primary">Login</button>
                </form>

                <form class="auth-form" method="POST">
                    <div class="input-group">
                        <input type="text" name="display_name" placeholder="Name" required>
                    </div>
                    <div class="input-group">
                        <input type="text" name="username" placeholder="Username" required>
                    </div>
                    <div class="input-group">
                        <input type="email" name="email" placeholder="Email" required>
                    </div>
                    <div class="input-group">
                        <input type="password" name="password" placeholder="Password" required>
                    </div>
                    <button type="submit" name="register" class="btn-primary">Register</button>
                </form>

            </div>
        </div>
    </div>
</div>
</body>
</html>