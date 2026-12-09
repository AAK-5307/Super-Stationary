<?php

require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: forum.php');
    exit;
}

$submitted_token = $_POST['csrf_token'] ?? '';
if (
    !is_string($submitted_token)
    || !hash_equals($_SESSION['forum_csrf_token'], $submitted_token)
) {
    $_SESSION['forum_error'] = 'Your form session expired. Please try again.';
    header('Location: post.php');
    exit;
}

$topic = isset($_POST['topic']) && is_string($_POST['topic']) ? trim($_POST['topic']) : '';
$comments = isset($_POST['comments']) && is_string($_POST['comments']) ? trim($_POST['comments']) : '';
$topic_length = preg_match_all('/./us', $topic);
$comments_length = preg_match_all('/./us', $comments);

if (
    $topic === ''
    || $topic_length === false
    || $topic_length > 60
    || $comments === ''
    || $comments_length === false
    || $comments_length > 5000
) {
    $_SESSION['forum_error'] = 'Enter a topic of up to 60 characters and a comment.';
    header('Location: post.php');
    exit;
}

require_once __DIR__ . '/../config.php';

mysqli_report(MYSQLI_REPORT_OFF);

$statement = mysqli_prepare(
    $link,
    'INSERT INTO forumsingle (topic, comments, post_date) VALUES (?, ?, NOW())'
);

if ($statement === false) {
    error_log('Forum post statement could not be prepared: ' . mysqli_error($link));
    mysqli_close($link);
    $_SESSION['forum_error'] = 'Your post could not be saved. Please try again later.';
    header('Location: post.php');
    exit;
}

mysqli_stmt_bind_param($statement, 'ss', $topic, $comments);

if (!mysqli_stmt_execute($statement)) {
    error_log('Forum post could not be saved: ' . mysqli_stmt_error($statement));
    mysqli_stmt_close($statement);
    mysqli_close($link);
    $_SESSION['forum_error'] = 'Your post could not be saved. Please try again later.';
    header('Location: post.php');
    exit;
}

mysqli_stmt_close($statement);
mysqli_close($link);
header('Location: forum.php', true, 303);
exit;
