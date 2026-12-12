<?php
$resultMessage = '';
$responseText = '';
$status = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $bodyText = trim($_POST['body'] ?? '');
    $userId = (int)($_POST['userId'] ?? 0);

    if ($title === '' || $bodyText === '' || $userId < 1 || $userId > 10) {
        $resultMessage = 'Please complete all fields and select a valid user.';
    } else {
        $postData = [
            'title' => $title,
            'body' => $bodyText,
            'userId' => $userId
        ];

        $ch = curl_init('https://jsonplaceholder.typicode.com/posts');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));

        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($response !== false && $status === 201) {
            $resultMessage = '201 Created';
            $responseText = json_encode(json_decode($response, true), JSON_PRETTY_PRINT);
        } else {
            $resultMessage = 'Could not create the post. Status: ' . $status;
            if ($status === 0 && $error) {
                $resultMessage .= ' (Check your internet connection.)';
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
    <title>Create a Post</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
    <h1>Create a New Post</h1>

    <form method="POST" action="newpost.php">
        <label for="title">Title</label>
        <input type="text" id="title" name="title" required>

        <label for="body">Body</label>
        <textarea id="body" name="body" rows="5" required></textarea>

        <label for="userId">User</label>
        <select id="userId" name="userId" required>
            <?php for ($i = 1; $i <= 10; $i++): ?>
                <option value="<?= $i ?>">User <?= $i ?></option>
            <?php endfor; ?>
        </select>

        <button type="submit">Submit Post</button>
    </form>

    <?php if ($resultMessage): ?>
        <section class="result">
            <h2><?= htmlspecialchars($resultMessage) ?></h2>
            <?php if ($responseText): ?>
                <pre><?= htmlspecialchars($responseText) ?></pre>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <p><a href="users.php">Back to users</a></p>
</main>
</body>
</html>
