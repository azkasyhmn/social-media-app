<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: auth.php");
    exit;
}

$user = $_SESSION['user'];
$username = $user['username'];
$email = $user['email'];

$db_posts = 'posts.json';
$posts = file_exists($db_posts) ? json_decode(file_get_contents($db_posts), true) : [];

$my_posts = array_filter($posts, function($post) use ($email) {
    return $post['email'] === $email;
});

$post_count = count($my_posts);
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
        <div class="top-bar-right">
        <a href="logout.php" class="logout-link" onclick="return confirmLogout(event)">
            <i data-lucide="log-out"></i>
        </a>

        <script>
            function confirmLogout(event) {
                event.preventDefault();
                
                if (confirm("Apakah Anda yakin ingin logout?")) {
                    window.location.href = "logout.php";
                }
            }
        </script>
    </div>
    </div>

    <section class="profile-header">
    <div class="profile-pic" style="background-image: url('<?php echo $_SESSION['user']['profile_pic'] ?? 'img/userprofile.png'; ?>');"></div>
    <div class="name-container">
        <h2 class="profile-name"><?php echo $user['display_name']; ?></h2>
        <a href="edit-profile.php"><i data-lucide="pencil-line" class="edit-inline-icon"></i></a>
    </div>
    <span class="profile-handle">@<?php echo strtolower(htmlspecialchars($username)); ?></span>
</section>

    <section class="profile-stats">
        <div class="stat-item"><strong>0</strong> Following</div>
        <div class="stat-divider"></div>
        <div class="stat-item"><strong>0</strong> Followers</div>
        <div class="stat-divider"></div>
        <div class="stat-item"><strong><?php echo $post_count; ?></strong> Post</div>
    </section>

    <div class="profile-bio">
        <p>
        <?php 
            echo isset($_SESSION['user']['bio']) && !empty($_SESSION['user']['bio']) 
            ? htmlspecialchars($_SESSION['user']['bio']) : "Belum ada bio."; 
        ?>
    </p>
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
                <?php if (empty($my_posts)): ?>
                    <div class="empty-state" style="grid-column: span 3; text-align: center; padding: 40px; color: #888;">
                        <i data-lucide="camera" style="width: 48px; height: 48px; margin-bottom: 10px;"></i>
                        <p>Belum ada postingan</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($my_posts as $p): ?>
                        <div class="grid-item">
                            <a href="detail-post.php?id=<?php echo $p['id']; ?>">
                                <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="Post">
                            </a>
                        </div>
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
                <a href="add-post.php" style="color:white;"><i data-lucide="plus"></i></a>
            </div>
        <a href="profile.php"><i data-lucide="user" class="nav-icon"></i></a>
    </nav>
</div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>