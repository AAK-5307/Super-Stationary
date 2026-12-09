<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config.php';

mysqli_report(MYSQLI_REPORT_OFF);

$posts = [];
$posts_error = false;
$result = mysqli_query(
    $link,
    'SELECT topic, comments, post_date FROM forumsingle ORDER BY post_date DESC, post_id DESC'
);

if ($result === false) {
    error_log('Forum posts could not be loaded: ' . mysqli_error($link));
    http_response_code(500);
    $posts_error = true;
} else {
    while ($row = mysqli_fetch_assoc($result)) {
        $posts[] = $row;
    }
    mysqli_free_result($result);
}

mysqli_close($link);

$page_title = 'Forum | Super Stationery';
$page_heading = 'Super Stationery Forum';
$page_subtitle = 'Share ideas, ask questions, and connect with other stationery fans.';
include __DIR__ . '/includes/site-header.php';
?>
    <main>
        <section class="content-card">
            <div class="forum-heading">
                <div>
                    <h2 class="section-heading">Community posts</h2>
                    <p class="muted">Posts are visible to signed-in members.</p>
                </div>
                <a class="button" href="post.php">Create a post</a>
            </div>

            <?php if ($posts_error): ?>
                <p class="forum-message forum-message-error" role="alert">
                    Forum posts could not be loaded. Please try again later.
                </p>
            <?php elseif (count($posts) === 0): ?>
                <p class="muted">There are no posts yet. Start the conversation.</p>
            <?php else: ?>
                <div class="forum-posts">
                    <?php foreach ($posts as $post): ?>
                        <article class="forum-post">
                            <h3><?php echo htmlspecialchars($post['topic'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h3>
                            <p class="forum-post-meta">
                                Posted on
                                <time datetime="<?php echo htmlspecialchars($post['post_date'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php echo htmlspecialchars($post['post_date'], ENT_QUOTES, 'UTF-8'); ?>
                                </time>
                            </p>
                            <p class="forum-post-content"><?php echo nl2br(htmlspecialchars($post['comments'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
<?php include __DIR__ . '/includes/site-footer.php'; ?>
