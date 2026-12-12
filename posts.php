<?php
require_once 'config.php';
$userId = (int)($_GET['userId'] ?? 0);
pageStart('User Posts');
?>
<a class="back-link" href="users.php">← Back to users</a>
<?php if ($userId <= 0): ?>
  <div class="alert"><h2>No user selected</h2><p>Please select a user from the directory.</p><a class="button" href="users.php">View users</a></div>
<?php else:
  // Bonus: request the selected user's name.
  $userResult = apiRequest(API_BASE . '/users/' . $userId);
  $postsResult = apiRequest(API_BASE . '/posts?userId=' . $userId);
  if ($userResult['status'] === 200 && is_array($userResult['data'])): ?>
    <p class="eyebrow">USER DIRECTORY</p><h1><?= e($userResult['data']['name'] ?? 'User') ?>'s Posts</h1>
  <?php else: ?><h1>Posts for User #<?= $userId ?></h1><?php endif; ?>
  <?php if ($postsResult['status'] !== 200): ?>
    <div class="alert error"><strong>Could not load posts.</strong><p>Request failed with status <?= e($postsResult['status']) ?>. <?= e($postsResult['error']) ?></p><?php if ($postsResult['status'] === 0): ?><p>Check your internet connection and make sure PHP cURL is enabled.</p><?php endif; ?></div>
  <?php elseif (!is_array($postsResult['data'])): ?>
    <div class="alert error">The API returned an unexpected response.</div>
  <?php elseif (empty($postsResult['data'])): ?>
    <div class="alert"><h2>This user has no posts.</h2><p>No posts were returned for user #<?= $userId ?>.</p></div>
  <?php else: ?>
    <p class="muted"><?= count($postsResult['data']) ?> posts found</p>
    <?php foreach ($postsResult['data'] as $post): ?><article class="post-card"><h2><?= e($post['title'] ?? '') ?></h2><p><?= nl2br(e($post['body'] ?? '')) ?></p></article><?php endforeach; ?>
  <?php endif; ?>
<?php endif; ?>
<?php pageEnd(); ?>
