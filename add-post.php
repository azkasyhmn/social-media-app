<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: auth.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $caption = $_POST['caption'];
    $email = $_SESSION['user']['email'];
    $db_posts = 'posts.json';

    if (isset($_FILES['post_image']) && $_FILES['post_image']['error'] == 0) {
        $target_dir = "uploads/posts/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        $file_ext = pathinfo($_FILES["post_image"]["name"], PATHINFO_EXTENSION);
        $filename = uniqid() . "." . $file_ext;
        $target_file = $target_dir . $filename;

        if (move_uploaded_file($_FILES["post_image"]["tmp_name"], $target_file)) {
            $posts = file_exists($db_posts) ? json_decode(file_get_contents($db_posts), true) : [];
            
            $new_post = [
                'id' => uniqid(),
                'email' => $email,
                'username' => $_SESSION['user']['username'],
                'profile_pic' => $_SESSION['user']['profile_pic'] ?? 'img/default.jpg',
                'image' => $target_file,
                'caption' => $caption,
                'created_at' => date('Y-m-d H:i:s')
            ];
            
            array_unshift($posts, $new_post);
            file_put_contents($db_posts, json_encode($posts, JSON_PRETTY_PRINT));
            
            header("Location: index.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Post</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-dark">
    <form action="" method="POST" enctype="multipart/form-data" class="mobile-container">
        <div class="post-header">
            <a href="index.php"><i data-lucide="x"></i></a>
            <span>New Post</span>
            <button type="submit" class="btn-share">Share</button>
        </div>

        <div class="upload-area">
            <input type="file" name="post_image" id="post_image" accept="image/*" required onchange="previewImage(event)">
            <div id="image-preview-container">
                <img id="output-image" src="#" style="display:none; width:100%;">
                <div id="placeholder-text">
                    <i data-lucide="image"></i>
                    <p>Tap to select photo</p>
                </div>
            </div>
        </div>

        <div class="caption-section">
            <img src="<?php echo $_SESSION['user']['profile_pic'] ?? 'img/default.jpg'; ?>" class="mini-avatar">
            <textarea name="caption" placeholder="Write a caption..." required></textarea>
        </div>
    </form>

    <script>
        lucide.createIcons();
        function previewImage(event) {
            var reader = new FileReader();
            reader.onload = function(){
                var output = document.getElementById('output-image');
                output.src = reader.result;
                output.style.display = 'block';
                document.getElementById('placeholder-text').style.display = 'none';
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</body>
</html>