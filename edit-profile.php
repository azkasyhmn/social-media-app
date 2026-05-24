<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: auth.php");
    exit;
}

$db_file = 'users.json';
$email = $_SESSION['user']['email'];
$users = json_decode(file_get_contents($db_file), true);
$currentUser = $users[$email];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $users[$email]['display_name'] = $_POST['display_name'];

    $users[$email]['username'] = $_POST['username'];
    $users[$email]['bio'] = $_POST['bio'];

    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $target_dir = "uploads/";
        $file_extension = pathinfo($_FILES["profile_pic"]["name"], PATHINFO_EXTENSION);
        $new_filename = uniqid() . "." . $file_extension;
        $target_file = $target_dir . $new_filename;

        if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file)) {
            $users[$email]['profile_pic'] = $target_file;
        }
    }

    file_put_contents($db_file, json_encode($users, JSON_PRETTY_PRINT));
    
    $_SESSION['user'] = $users[$email];
    $_SESSION['user']['email'] = $email;
    
    header("Location: profile.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="mobile-container">
    <div class="top-nav">
        <a href="profile.php" class="back-btn"><i data-lucide="chevron-left"></i></a>
    </div>

    <form class="edit-form" method="POST" enctype="multipart/form-data">
        <div class="edit-avatar-section">
            <label for="file-input" class="avatar-wrapper">
                <div class="avatar-placeholder" style="background-image: url('<?php echo $currentUser['profile_pic'] ?? 'img/default.jpg'; ?>'); background-size: cover;"></div>
                <div class="camera-icon-circle">
                    <i data-lucide="camera"></i>
                </div>
                <input type="file" id="file-input" name="profile_pic" style="display: none;" accept="image/*">
            </label>
        </div>

        <div class="input-field">
            <label>Name</label>
            <input type="text" name="display_name" value="<?php echo $currentUser['display_name']; ?>">
        </div>
        <div class="input-field">
            <label>Username</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($currentUser['username']); ?>">
        </div>

        <div class="input-field">
            <label>Bio</label>
            <textarea name="bio" maxlength="100"><?php echo htmlspecialchars($currentUser['bio'] ?? ''); ?></textarea>
        </div>

        <button type="submit" class="btn-save">Save</button>
    </form>
</div>
    <script>lucide.createIcons();</script>
</body>
</html>