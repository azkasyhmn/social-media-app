<?php
header('Content-Type: application/json');

$post_id = $_GET['post_id'] ?? '';

if (empty($post_id)) {
    echo json_encode([]);
    exit;
}

$db_comments = 'comments.json';
$all_comments = file_exists($db_comments) ? json_decode(file_get_contents($db_comments), true) : [];

$filtered_comments = array_filter($all_comments, function($comment) use ($post_id) {
    return isset($comment['post_id']) && $comment['post_id'] === $post_id;
});

$filtered_comments = array_values($filtered_comments);

echo json_encode($filtered_comments);