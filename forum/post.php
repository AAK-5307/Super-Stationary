<?php

require_once __DIR__ . '/includes/auth.php';

$page_title = 'Create a post | Super Stationery';
$page_heading = 'Join the conversation';
$page_subtitle = 'Start a discussion with the Super Stationery community.';
$error_message = $_SESSION['forum_error'] ?? '';
unset($_SESSION['forum_error']);

include __DIR__ . '/includes/site-header.php';
?>
    <main>
        <section class="content-card">
            <h2 class="section-heading">Create a post</h2>

            <?php if ($error_message !== ''): ?>
                <p class="forum-message forum-message-error" role="alert">
                    <?php echo htmlspecialchars($error_message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                </p>
            <?php endif; ?>

            <form class="form" action="post_action.php" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['forum_csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
                <label for="topic">
                    Topic
                    <input id="topic" name="topic" type="text" maxlength="60" required>
                </label>
                <label for="comments">
                    Comment
                    <textarea id="comments" name="comments" maxlength="5000" required></textarea>
                </label>
                <div class="forum-actions">
                    <button class="button" type="submit">Publish post</button>
                    <a href="forum.php">Cancel</a>
                </div>
            </form>
        </section>
    </main>
<?php include __DIR__ . '/includes/site-footer.php'; ?>
