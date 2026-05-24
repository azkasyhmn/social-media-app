<?php
session_start();
$db_posts = 'posts.json';
$posts = json_decode(file_get_contents($db_posts), true);

if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    
    $posts = array_filter($posts, function($post) use ($id_to_delete) {
        return $post['id'] !== $id_to_delete || $post['email'] !== $_SESSION['user']['email'];
    });

    file_put_contents($db_posts, json_encode(array_values($posts), JSON_PRETTY_PRINT));
    header("Location: profile.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_post'])) {
    $id_to_edit = $_POST['id'];
    $new_caption = $_POST['caption'];

    foreach ($posts as &$post) {
        if ($post['id'] == $id_to_edit && $post['email'] == $_SESSION['user']['email']) {
            $post['caption'] = $new_caption;
            break;
        }
    }

    file_put_contents($db_posts, json_encode($posts, JSON_PRETTY_PRINT));
    header("Location: detail-post.php?id=" . $id_to_edit);
    exit;
}

$post_to_edit = null;
if (isset($_GET['id'])) {
    foreach ($posts as $p) {
        if ($p['id'] == $_GET['id']) {
            $post_to_edit = $p;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Post</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-dark">
    <div class="mobile-container">
        <div class="post-header">
            <a href="profile.php" style="color:white;">Cancel</a>
        </div>

        <?php if ($post_to_edit): ?>
        <form action="" method="POST">
            <input type="hidden" name="id" value="<?php echo $post_to_edit['id']; ?>">
            
            <div class="edit-preview">
                <img src="<?php echo $post_to_edit['image']; ?>" style="width: 100%;">
            </div>

            <div class="caption-section">
                <textarea name="caption" style="width: 100%; background: none; color: white; border: none; border-bottom: 1px solid #333; padding: 10px;"><?php echo $post_to_edit['caption']; ?></textarea>
            </div>

            <button type="submit" name="update_post" class="btn-save" style="width: 100%; padding: 15px; background: #0095f6; color: white; border: none; font-weight: bold;">Update Post</button>
            
            <hr style="border: 0.5px solid #333; margin: 20px 0;">
            
            <a href="?action=delete&id=<?php echo $post_to_edit['id']; ?>" 
               onclick="return confirm('Yakin ingin menghapus postingan ini?')" 
               style="color: #ff304f; display: block; text-align: center; text-decoration: none; font-weight: bold;">
               Delete Post
            </a>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>