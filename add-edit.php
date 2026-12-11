
<?php
session_start();
require_once "db.php";

if (!isset($_SESSION["user_id"]) ||
    $_SESSION["role"] != "admin") {
    header("Location: login.php");
    exit;
}

$message = "";
$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

$title = "";
$category_id = "";
$author = $_SESSION["fullname"];
$content = "";
$image = "";

// Get categories
$stmt = $pdo->query("SELECT * FROM categories ORDER BY name");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get existing article for editing
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = ?");
    $stmt->execute([$id]);
    $article = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$article) {
        exit("Article not found.");
    }

    $title = $article["title"];
    $category_id = $article["category_id"];
    $author = $article["author"];
    $content = $article["content"];
    $image = $article["image"];
}

// Save article
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"] ?? "");
    $category_id = (int)($_POST["category_id"] ?? 0);
    $author = trim($_POST["author"] ?? "");
    $content = trim($_POST["content"] ?? "");

    $image = $_POST["old_image"] ?? "";

    if ($title == "" || $category_id <= 0 ||
        $author == "" || $content == "") {

        $message = "Please fill in all required fields.";

    } else {

        // Check category exists
        $check = $pdo->prepare(
            "SELECT id FROM categories WHERE id = ?"
        );
        $check->execute([$category_id]);

        if (!$check->fetch()) {
            $message = "Please select a valid category.";
        }

        // Handle image upload
        if ($message == "" &&
            isset($_FILES["image"]) &&
            $_FILES["image"]["error"] != UPLOAD_ERR_NO_FILE) {

            if ($_FILES["image"]["error"] !== UPLOAD_ERR_OK) {
                $message = "Image upload failed.";
            } else {
                $allowed = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];

                $mime = mime_content_type($_FILES["image"]["tmp_name"]);

                if (!isset($allowed[$mime])) {
                    $message = "Only JPG, PNG and WEBP images are allowed.";
                } elseif ($_FILES["image"]["size"] > 2 * 1024 * 1024) {
                    $message = "Image must be smaller than 2 MB.";
                } else {
                    $filename = bin2hex(random_bytes(16))
                              . "." . $allowed[$mime];

                    if (!is_dir("uploads")) {
                        mkdir("uploads", 0755, true);
                    }

                    if (move_uploaded_file(
                        $_FILES["image"]["tmp_name"],
                        "uploads/" . $filename
                    )) {
                        $image = "uploads/" . $filename;
                    } else {
                        $message = "Could not save uploaded image.";
                    }
                }
            }
        }

        if ($message == "") {
            if ($id > 0) {
                $sql = "UPDATE articles
                        SET title = ?, category_id = ?,
                            author = ?, image = ?, content = ?
                        WHERE id = ?";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $title, $category_id, $author,
                    $image, $content, $id
                ]);

            } else {
                $sql = "INSERT INTO articles
                        (title, category_id, author, image, content)
                        VALUES (?, ?, ?, ?, ?)";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $title, $category_id, $author,
                    $image, $content
                ]);
            }

            header("Location: admin.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/news/css/style.css">
    <title>Add/Edit Article</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>
<div class="container mt-4">

    <h1>THE TECH UPDATES</h1>
    <h2><?= $id > 0 ? "Edit Article" : "Add Article" ?></h2>

    <?php if ($message != ""): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label class="form-label">Article Title</label>
            <input type="text" name="title"
                   class="form-control"
                   value="<?= htmlspecialchars($title) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">Select Category</option>

                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int)$cat["id"] ?>"
                        <?= $category_id == $cat["id"] ? "selected" : "" ?>>
                        <?= htmlspecialchars($cat["name"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Author</label>
            <input type="text" name="author"
                   class="form-control"
                   value="<?= htmlspecialchars($author) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Article Image</label>
            <input type="file" name="image"
                   class="form-control" accept="image/jpeg,image/png,image/webp">
        </div>

        <?php if ($image != ""): ?>
            <p>Current image: <?= htmlspecialchars($image) ?></p>
            <input type="hidden" name="old_image"
                   value="<?= htmlspecialchars($image) ?>">
        <?php else: ?>
            <input type="hidden" name="old_image" value="">
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Article Content</label>
            <textarea name="content" class="form-control"
                      rows="8" required><?= htmlspecialchars($content) ?></textarea>
        </div>

        <button type="submit" class="btn btn-dark">
            Save Article
        </button>

        <a href="admin.php" class="btn btn-secondary">
            Cancel
        </a>

    </form>
</div>
</body>
</html>
