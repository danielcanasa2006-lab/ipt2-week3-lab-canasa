<?php
$userId = isset($_GET['userId']) ? (int)$_GET['userId'] : 0;
$posts = [];
$message = '';
$userName = '';

if ($userId <= 0) {
    $message = 'No user selected.';
} else {
    // Get the selected user's posts.
    $url = 'https://jsonplaceholder.typicode.com/posts?userId=' . $userId;
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $body = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($body === false || $status !== 200) {
        $message = "Could not load posts. Status: " . $status;
        if ($status === 0 && $error) {
            $message .= " (Check your internet connection.)";
        }
    } else {
        $posts = json_decode($body, true);
        if (!is_array($posts)) {
            $message = 'The API returned invalid data.';
            $posts = [];
        } elseif (count($posts) === 0) {
            $message = 'This user has no posts.';
        }
    }

    // Bonus: get the user's name.
    if ($status === 200 && $body !== false) {
        $userUrl = 'https://jsonplaceholder.typicode.com/users/' . $userId;
        $userCh = curl_init($userUrl);
        curl_setopt($userCh, CURLOPT_RETURNTRANSFER, true);
        $userBody = curl_exec($userCh);
        $userStatus = curl_getinfo($userCh, CURLINFO_HTTP_CODE);
        curl_close($userCh);

        if ($userBody !== false && $userStatus === 200) {
            $userData = json_decode($userBody, true);
            if (is_array($userData) && isset($userData['name'])) {
                $userName = $userData['name'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Posts</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
    <h1><?= $userName ? 'Posts by ' . htmlspecialchars($userName) : 'User Posts' ?></h1>
    <?php if ($message): ?>
        <p class="<?= $userId > 0 && count($posts) === 0 && $message === 'This user has no posts.' ? 'notice' : 'error' ?>">
            <?= htmlspecialchars($message) ?>
        </p>
    <?php endif; ?>

    <?php foreach ($posts as $post): ?>
        <article class="post">
            <h2><?= htmlspecialchars($post['title']) ?></h2>
            <p><?= nl2br(htmlspecialchars($post['body'])) ?></p>
        </article>
    <?php endforeach; ?>

    <p><a href="users.php">Back to users</a></p>
</main>
</body>
</html>
