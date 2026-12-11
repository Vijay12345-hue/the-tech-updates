
<?php
$articles = [
    1 => [
        "title" => "Artificial Intelligence",
        "category" => "Technology",
        "content" => "Artificial Intelligence allows computers to perform tasks such as learning, recognizing patterns and solving problems."
    ],
    2 => [
        "title" => "Cybersecurity",
        "category" => "Security",
        "content" => "Cybersecurity protects computers, networks and personal information from digital threats."
    ],
    3 => [
        "title" => "New Gadgets",
        "category" => "Gadgets",
        "content" => "Modern gadgets such as smartphones and smartwatches provide useful communication and productivity features."
    ],
    4 => [
        "title" => "Science News",
        "category" => "Science",
        "content" => "Scientific research helps us understand the world and develop new technologies."
    ],
    5 => [
        "title" => "Technology Updates",
        "category" => "Technology",
        "content" => "Technology continues to change how people learn, communicate and work."
    ]
];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$article = ($id !== false && $id !== null) ? ($articles[$id] ?? null) : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="/news/css/style.css">
    <title>Article - THE TECH UPDATES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h1>THE TECH UPDATES</h1>
    <a href="index.php">Home</a> |
    <a href="category.php">Categories</a>

    <hr>

    <?php if ($article): ?>
        <h2><?= htmlspecialchars($article['title']) ?></h2>
        <p><strong>Category:</strong>
            <?= htmlspecialchars($article['category']) ?>
        </p>
        <p><?= htmlspecialchars($article['content']) ?></p>
    <?php else: ?>
        <h2>Article Not Found</h2>
        <p>Please select an available article from the home page.</p>
    <?php endif; ?>

    <a href="index.php" class="btn btn-dark">Back to Home</a>
</div>

</body>
</html>
