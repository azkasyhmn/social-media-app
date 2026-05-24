<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Kamu harus login terlebih dahulu.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_id = $_POST['post_id'] ?? '';
    $comment_text = trim($_POST['comment'] ?? '');

    if (empty($post_id) || empty($comment_text)) {
        echo json_encode(['success' => false, 'message' => 'Komentar tidak boleh kosong.']);
        exit;
    }

    $db_comments = 'comments.json';
    $comments = file_exists($db_comments) ? json_decode(file_get_contents($db_comments), true) : [];

    $user_aktif = $_SESSION['user'];

    $new_comment = [
        "id" => uniqid(),
        "post_id" => $post_id,
        "username" => $user_aktif['username'],
        "profile_pic" => $user_aktif['profile_pic'] ?? 'img/userprofile.png',
        "comment" => htmlspecialchars($comment_text),
        "created_at" => date('Y-m-d H:i:s')
    ];

    array_unshift($comments, $new_comment);

    file_put_contents($db_comments, json_encode($comments, JSON_PRETTY_PRINT));

    echo json_encode([
        'success' => true,
        'comment' => $new_comment
    ]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Metode tidak valid.']);