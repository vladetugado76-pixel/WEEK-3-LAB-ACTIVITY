<?php
require_once 'config.php';
$title = '';
$body = '';
$userId = 1;
$response = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $userId = (int)($_POST['userId'] ?? 0);
    if ($title === '' || $body === '' || $userId < 1 || $userId > 10) {
        $response = ['status' => 0, 'data' => null, 'error' => 'Please complete all fields and choose a user from 1 to 10.'];
    } else {
        $payload = ['title' => $title, 'body' => $body, 'userId' => $userId];
        $response = apiRequest(API_BASE . '/posts', 'POST', $payload);
    }
}
pageStart('Create Post');
?>
<a class="back-link" href="users.php">← Back to users</a>
<section class="form-panel"><p class="eyebrow">NEW CONTENT</p><h1>Create a Post</h1><p class="muted">Submit a new post to the JSONPlaceholder practice API.</p>
<?php if ($response !== null): ?>
  <?php if ($response['status'] === 201): ?>
    <div class="alert success"><h2>201 Created</h2><p>The API accepted your POST request. JSONPlaceholder simulates POST requests; the post is not permanently saved.</p></div>
    <h2 class="section-title">API Response</h2><pre><?= e(json_encode($response['data'], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)) ?></pre>
  <?php else: ?>
    <div class="alert error"><strong>Post could not be created.</strong><p>Status: <?= e($response['status']) ?></p><p><?= e($response['error']) ?></p></div>
  <?php endif; ?>
<?php endif; ?>
<form method="POST" action="newpost.php">
  <label for="title">Title</label><input id="title" name="title" type="text" maxlength="200" value="<?= e($title) ?>" required>
  <label for="body">Body</label><textarea id="body" name="body" rows="6" required><?= e($body) ?></textarea>
  <label for="userId">User</label><select id="userId" name="userId" required><?php for ($i=1; $i<=10; $i++): ?><option value="<?= $i ?>" <?= $userId === $i ? 'selected' : '' ?>>User <?= $i ?></option><?php endfor; ?></select>
  <button class="button" type="submit">Submit Post</button>
</form></section>
<?php pageEnd(); ?>
