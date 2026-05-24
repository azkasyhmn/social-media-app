<?php
session_start();

$user_photo = $_SESSION['user']['profile_pic'] ?? 'img/default.jpg';

$db_posts = 'posts.json';
$users = json_decode(file_get_contents('users.json'), true);
$posts = file_exists($db_posts) ? json_decode(file_get_contents($db_posts), true) : [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

    <div class="mobile-container">
        
        <header class="header">
            <h1>Home</h1>
        </header>

        <section class="stories">
            <div class="story-item">
                <div class="story-card your-story" style="background-image: url('<?php echo $user_photo; ?>');">
                    <div class="add-icon">+</div>
                </div>
                <span>Your Story</span>
            </div>

            <div class="story-item">
                <div class="story-card" style="background-image: url('img/download\ \(1\).jpg');"></div>
            </div>
            <div class="story-item">
                <div class="story-card" style="background-image: url('img/images\ \(3\).jpg');"></div>
            </div>
            <div class="story-item">
                <div class="story-card" style="background-image: url('img/images\ \(4\).jpg');"></div>
            </div>
            <div class="story-item">
                <div class="story-card" style="background-image: url('img/images\ \(5\).jpg');"></div>
            </div>
        </section>

        <main class="feed">
                <?php if (empty($posts)): ?>
            <div style="text-align: center; color: #888; margin-top: 50px;">
                <p>Belum ada postingan.</p>
            </div>
        <?php else: ?>
            <?php foreach ($posts as $post): 
                
                $post_owner_email = $post['email'];
                $owner_data = $users[$post_owner_email] ?? null;
                
                $profile_pic = ($owner_data && isset($owner_data['profile_pic'])) ? $owner_data['profile_pic'] 
                : 'img/userprofile.png';

                ?>
                <article class="post">
                    <div class="post-header-home">
                        <div class="user-avatar" style="background-image: url('<?php echo $profile_pic; ?>');"></div>
                        <div class="user-meta">
                            <?php 
                                $is_logged_in = isset($_SESSION['user']['email']);
                        
                                $is_my_post = $is_logged_in && ($post['email'] === $_SESSION['user']['email']);

                                if ($is_my_post) {
                                    $profile_link = "profile.php";
                                } else {
                                    $profile_link = "profile-user.php?email=" . urlencode($post['email'] ?? '');
                                }
                            ?>
                            <a href="<?php echo $profile_link; ?>" class="profile-user">
                                <span class="username"><?php echo htmlspecialchars($post['username']); ?></span>
                            </a>
                        </div>
                    </div>
                    
                    <div class="post-image-container">
                        <img src="<?php echo htmlspecialchars($post['image']); ?>" alt="Post Content" class="post-image">
                    </div>

                    <div class="post-interactions">
                        <div class="like-container">
                            <button type="button" class="btn-like" data-liked="false">
                                <i data-lucide="heart" class="like-icon"></i>
                            </button>
                            <span class="like-count">0</span>
                        </div>
                        <button type="button" class="btn-comment-trigger" data-post-id="<?php echo $post['id']; ?>" style="background:none; border:none; padding:0;">
                            <i data-lucide="message-circle" class="icon"></i>
                        </button>
                    </div>

                    <div class="post-caption">
                        <strong><?php echo htmlspecialchars($post['username']); ?></strong> 
                        <?php echo htmlspecialchars($post['caption']); ?>
                        <p class="hashtags"></p>
                        <small style="color: #666; font-size: 10px;">
                            <?php echo date('d M Y', strtotime($post['created_at'])); ?>
                        </small>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>

        <nav class="bottom-nav">
            <a href="index.php"><i data-lucide="home" class="nav-icon"></i></a>
            <div class="nav-icon-plus">
                <a href="add-post.php" style="color:white;"><i data-lucide="plus"></i></a>  
            </div>
            <a href="profile.php"><i data-lucide="user" class="nav-icon"></i></a>
        </nav>

    </div>

    <div id="comment-sheet" class="comment-bottom-sheet">
    <div class="sheet-overlay" id="sheet-overlay"></div>
    
    <div class="sheet-content">
        <div class="sheet-header">
            <div class="drag-handle"></div>
            <h3>Comments</h3>
            <button type="button" class="btn-close-sheet" id="btn-close-sheet">&times;</button>
        </div>
        
        <div class="sheet-body" id="sheet-comments-container">
            
        </div>
        
        <form id="comment-form" class="sheet-footer">
            <input type="hidden" id="submit-post-id" name="post_id" value="">
            
            <input type="text" id="submit-comment-text" name="comment" placeholder="Add a comment..." class="input-comment" required>
            <button type="submit" class="btn-post-comment">Post</button>
        </form>
    </div>
</div>

    <script>
        lucide.createIcons();
    </script>

    <script>
        const likeButtons = document.querySelectorAll('.btn-like');

        likeButtons.forEach(button => {
            button.addEventListener('click', function() {
                const isLiked = this.classList.contains('liked');
                const countElement = this.parentElement.querySelector('.like-count');
                let currentCount = parseInt(countElement.textContent);

                if (isLiked) {
                    this.classList.remove('liked');
                    countElement.textContent = currentCount - 1;
                } else {
                    this.classList.add('liked');
                    countElement.textContent = currentCount + 1;
                }
            });
        });

        lucide.createIcons();
    </script>

    <?php if (isset($_SESSION['login_success_alert'])): ?>
        <script>
            const displayName = "<?php echo $_SESSION['user']['display_name'] ?? $_SESSION['user']['username']; ?>";
            
            alert("Selamat datang, " + displayName + "!");
            
            <?php unset($_SESSION['login_success_alert']); ?>
        </script>
    <?php endif; ?>

    <script>
        const commentSheet = document.getElementById('comment-sheet');
        const closeSheetBtn = document.getElementById('btn-close-sheet');
        const sheetOverlay = document.getElementById('sheet-overlay');
        const commentTriggers = document.querySelectorAll('.btn-comment-trigger');
        
        const commentForm = document.getElementById('comment-form');
        const submitPostId = document.getElementById('submit-post-id');
        const submitCommentText = document.getElementById('submit-comment-text');
        const sheetBody = document.querySelector('.sheet-body');

        commentTriggers.forEach(trigger => {
            trigger.addEventListener('click', function() {
                const postId = this.getAttribute('data-post-id');
                submitPostId.value = postId;
                
                sheetBody.innerHTML = '<p style="text-align:center; color:#666; padding:10px;">Loading comments...</p>';

                fetch(`get-comments.php?post_id=${postId}`)
                    .then(response => response.json())
                    .then(comments => {
                        sheetBody.innerHTML = '';

                        if (comments.length === 0) {
                            sheetBody.innerHTML = '<p style="text-align:center; color:#666; padding:20px; font-size:14px;">No comments yet. Be the first to comment!</p>';
                        } else {
                            comments.forEach(comment => {
                                const commentHtml = `
                                    <div class="comment-item">
                                        <div class="comment-avatar" style="background-image: url('${comment.profile_pic || 'img/userprofile.png'}');"></div>
                                        <div class="comment-text-box">
                                            <p><strong>${comment.username}</strong> ${comment.comment}</p>
                                            <small>Just now</small>
                                        </div>
                                    </div>
                                `;
                                sheetBody.insertAdjacentHTML('beforeend', commentHtml);
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching comments:', error);
                        sheetBody.innerHTML = '<p style="text-align:center; color:red; padding:10px;">Failed to load comments.</p>';
                    });


                commentSheet.classList.add('show');
            });
        });

        closeSheetBtn.addEventListener('click', () => commentSheet.classList.remove('show'));
        sheetOverlay.addEventListener('click', () => commentSheet.classList.remove('show'));

        commentForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch('add-comment.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const hasNoComments = !sheetBody.querySelector('.comment-item');
                    if (hasNoComments) {
                        sheetBody.innerHTML = '';
                    }

                    const newCommentHtml = `
                        <div class="comment-item">
                            <div class="comment-avatar" style="background-image: url('${data.comment.profile_pic}');"></div>
                            <div class="comment-text-box">
                                <p><strong>${data.comment.username}</strong> ${data.comment.comment}</p>
                                <small>Just now</small>
                            </div>
                        </div>
                    `;

                    sheetBody.insertAdjacentHTML('afterbegin', newCommentHtml);
                    submitCommentText.value = '';
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengirim komentar.');
            });
        });
</script>
</body>
</html>