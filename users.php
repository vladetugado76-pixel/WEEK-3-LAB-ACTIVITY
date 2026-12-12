
<?php
$ch = curl_init('https://jsonplaceholder.typicode.com/userz');

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$body = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

$users = ($status === 200) ? json_decode($body, true) : [];

$error = '';

if (!$users) {
    $error = "Could not load users (status $status)";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>User Directory</title>
</head>
<body>

    <h1>User Directory</h1>

    <p><a href="newpost.php">Write a new post</a></p>

    <?php if ($error): ?>

        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>

    <?php else: ?>

        <p><?= count($users) ?> users</p>

        <table border="1" cellpadding="6">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>City</th>
                <th>Company</th>
            </tr>

            <?php foreach ($users as $u): ?>
            <tr>
                <td>
                    <a href="posts.php?userId=<?= (int)$u['id'] ?>">
                        <?= htmlspecialchars($u['name']) ?>
                    </a>
                </td>

                <td><?= htmlspecialchars($u['email']) ?></td>

                <td><?= htmlspecialchars($u['address']['city']) ?></td>

                <td><?= htmlspecialchars($u['company']['name']) ?></td>
            </tr>
            <?php endforeach; ?>

        </table>

    <?php endif; ?>

</body>
</html>
