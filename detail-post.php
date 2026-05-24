<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: auth.php");
    exit;
}

$id = $_GET['id'] ?? '';
$db_posts = 'posts.json';
$posts = file_exists($db_posts) ? json_decode(file_get_contents($db_posts), true) : [];

$post = null;
foreach ($posts as $p) {
    if ($p['id'] === $id) {
        $post = $p;
        break;
    }
}

if (!$post) {
    header("Location: profile.php");
    exit;
}

$is_mine = ($post['email'] === $_SESSION['user']['email']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Detail</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-dark">
    <div class="mobile-container">
        <div class="post-header" style="border-bottom: 1px solid #333; padding: 15px;">
            <a href="profile.php" style="color:white;"><i data-lucide="arrow-left"></i></a>
            <span style="font-weight: bold; margin-left: 20px;">Postingan</span>
            <?php if ($is_mine): ?>
                <a href="edit-post.php?id=<?php echo $post['id']; ?>" style="margin-left: auto; color: #0095f6; text-decoration: none; font-weight: bold;">Edit</a>
            <?php endif; ?>
        </div>

        <article class="post">
            <div class="post-header-home">
                <div class="user-avatar" style="background-image: url('<?php echo htmlspecialchars($post['profile_pic']); ?>');"></div>
                <div class="user-meta">
                    <span class="username"><?php echo htmlspecialchars($post['username']); ?></span>
                    <span class="music">♫ Avid - Sawano Hiroyuki</span>
                </div>
            </div>

            <div class="post-image-container">
                <img src="<?php echo htmlspecialchars($post['image']); ?>" class="post-image">
            </div>

            <div class="post-interactions">
                <i data-lucide="heart" class="icon"></i>
                <i data-lucide="message-circle" class="icon"></i>
            </div>

            <div class="post-caption">
                <strong><?php echo htmlspecialchars($post['username']); ?></strong> 
                <?php echo htmlspecialchars($post['caption']); ?>
                <small style="color: #666; font-size: 10px;">
                            <?php echo date('d M Y', strtotime($post['created_at'])); ?>
                </small>
            </div>
        </article>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>