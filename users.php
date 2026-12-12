<?php
$url = 'https://jsonplaceholder.typicode.com/users';
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$body = curl_exec($ch);
$status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

$users = [];
$message = '';

if ($body === false || $status !== 200) {
    $message = "Could not load users. Status: " . $status;
    if ($status === 0 && $error) {
        $message .= " (Check your internet connection.)";
    }
} else {
    $users = json_decode($body, true);
    if (!is_array($users)) {
        $message = "The API returned invalid data.";
        $users = [];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Directory</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
    <h1>Mini User Directory</h1>
    <p><a href="newpost.php">Create a new post</a></p>

    <?php if ($message): ?>
        <p class="error"><?= htmlspecialchars($message) ?></p>
    <?php else: ?>
        <p><?= count($users) ?> users</p>
        <div class="table-wrap">
        <table>
            <tr><th>Name</th><th>Email</th><th>City</th><th>Company</th></tr>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><a href="posts.php?userId=<?= (int)$u['id'] ?>"><?= htmlspecialchars($u['name']) ?></a></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['address']['city']) ?></td>
                <td><?= htmlspecialchars($u['company']['name']) ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
