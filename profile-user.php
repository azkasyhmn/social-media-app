<?php
session_start();

$db_users = 'users.json';
$db_posts = 'posts.json';

$target_email = $_GET['email'] ?? '';

if (isset($_SESSION['user']['email']) && $target_email === $_SESSION['user']['email']) {
    header("Location: profile.php");
    exit;
}

if (empty($target_email)) {
    die("Error: Email tidak ditemukan di URL.");
}

$users = file_exists($db_users) ? json_decode(file_get_contents($db_users), true) : [];

if (isset($users[$target_email])) {
    $target_user = $users[$target_email];
    $target_user['email'] = $target_email; 
} else {
    $target_user = null;
}

if (!$target_user) {
    echo "<h2>User tidak ditemukan!</h2>";
    echo "Email yang dicari: " . htmlspecialchars($target_email);
    exit;
}

$all_posts = file_exists($db_posts) ? json_decode(file_get_contents($db_posts), true) : [];

$user_posts = array_filter($all_posts, function($p) use ($target_email) {
    return isset($p['email']) && $p['email'] === $target_email;
});
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="js/script.js"></script>
</head>
<body>
    <div class="mobile-container">
    <div class="top-bar">
        <i data-lucide="more-vertical"></i>
    </div>

    <section class="profile-header">
        <div class="profile-pic" style="background-image: url('<?php echo $target_user['profile_pic'] ?? 'img/userprofile.png'; ?>');"></div>
    <div class="name-container">
        <h2 class="profile-name"><?php echo htmlspecialchars($target_user['display_name']); ?></h2>
    </div>
        <span class="profile-handle">@<?php echo htmlspecialchars($target_user['username']); ?></span>
    </section>

    <section class="profile-stats">
        <div class="stat-item"><strong>0</strong> Following</div>
        <div class="stat-divider"></div>
        <div class="stat-item"><strong>0</strong> Followers</div>
        <div class="stat-divider"></div>
        <div class="stat-item"><strong><?php echo count($user_posts); ?></strong> Post</div>
    </section>

    <div class="profile-bio">
        <p><?php 
            echo isset($_SESSION['user']['bio']) && !empty($_SESSION['user']['bio']) 
            ? htmlspecialchars($_SESSION['user']['bio']) : "Belum ada bio."; 
        ?></p>
    </div>
    
    <div class="profile-actions">
        <button type="button" id="btn-follow-toggle" class="btn-follow" data-status="follow">
        Follow
    </button>
    </div>

    <div class="profile-tabs">
        <div class="tab-item active" onclick="switchTab(0)">
            <i data-lucide="grid"></i>
        </div>
        <div class="tab-item" onclick="switchTab(1)">
            <i data-lucide="clapperboard"></i>
        </div>
        <div class="tab-item" onclick="switchTab(2)">
            <i data-lucide="refresh-cw"></i>
        </div>
        <div class="tab-indicator"></div>
    </div>

    <div class="tab-view-container">
        <div class="tab-content-wrapper" id="contentWrapper">
            
            <section class="photo-grid">
                <?php if (empty($user_posts)): ?>
                    <div class="empty-state" style="grid-column: span 3; text-align: center; padding: 40px; color: #888;">
                        Belum ada postingan.
                    </div>
                <?php else: ?>
                    <?php foreach ($user_posts as $post): ?>
                        <div class="grid-item" style="background-image: url('<?php echo htmlspecialchars($post['image']); ?>'); background-size: cover; background-position: center;"></div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>

            <section class="reels-grid">
                <div class="empty-state">Belum ada video</div>
            </section>

            <section class="tagged-grid">
                <div class="empty-state">Belum ada foto yang ditandai</div>
            </section>

        </div>
    </div>

    <nav class="bottom-nav">
        <a href="index.php"><i data-lucide="home" class="nav-icon"></i></a>
            <div class="nav-icon-plus">
                <i data-lucide="plus"></i>
            </div>
        <a href="profile.php"><i data-lucide="user" class="nav-icon"></i></a>
    </nav>
</div>

    <script>
        lucide.createIcons();
    </script>

    <script>
    const followBtn = document.getElementById('btn-follow-toggle');

    followBtn.addEventListener('click', function() {
        // Cek status saat ini
        const isFollowing = this.classList.contains('following');

        if (isFollowing) {
            this.classList.remove('following');
            this.textContent = 'Follow';
        } else {
            this.classList.add('following');
            this.textContent = 'Following';
        }
    });
</script>
</body>
</html>