
<?php
$articles = [
    ["title" => "Artificial Intelligence", "content" => "AI and machine learning news.", "id" => 1],
    ["title" => "Cybersecurity", "content" => "Online security and digital threats.", "id" => 2],
    ["title" => "New Gadgets", "content" => "Smartphones and modern devices.", "id" => 3],
    ["title" => "Science News", "content" => "Scientific discoveries and research.", "id" => 4],
    ["title" => "Technology Updates", "content" => "New technology developments.", "id" => 5]
];

$query = trim($_GET['q'] ?? '');

$results = [];

if ($query !== '') {
    foreach ($articles as $article) {
        if (
            stripos($article['title'], $query) !== false ||
            stripos($article['content'], $query) !== false
        ) {
            $results[] = $article;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search Results - THE TECH UPDATES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h1>THE TECH UPDATES</h1>
    <a href="index.php">Home</a>
    <hr>

    <h2>Search Results</h2>

    <form action="search.php" method="get" class="d-flex mb-4">
        <input type="search" name="q" class="form-control me-2"
               value="<?= htmlspecialchars($query) ?>"
               placeholder="Search news..." required>
        <button class="btn btn-dark">Search</button>
    </form>

    <?php if ($query === ''): ?>
        <p>Enter a search term.</p>
    <?php elseif (count($results) > 0): ?>
        <?php foreach ($results as $result): ?>
            <div class="border rounded p-3 mb-3">
                <h5><?= htmlspecialchars($result['title']) ?></h5>
                <p><?= htmlspecialchars($result['content']) ?></p>
                <a href="article.php?id=<?= $result['id'] ?>">Read More</a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No articles found.</p>
    <?php endif; ?>
</div>

</body>
</html>
