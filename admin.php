
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/news/css/style.css">
    <title>Admin - THE TECH UPDATES</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h1>THE TECH UPDATES</h1>
    <h2>Admin Article List</h2>

    <a href="index.php">Home</a>

    <a href="add-edit.php" class="btn btn-dark mb-3">
        Add New Article
    </a>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Article Title</th>
                    <th>Category</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>1</td>
                    <td>Artificial Intelligence</td>
                    <td>Technology</td>
                    <td>
                        <a href="add-edit.php?id=1">Edit</a> |
                        <a href="#" onclick="return confirm('Demo only: no article was deleted.');">Delete</a>
                    </td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Cybersecurity</td>
                    <td>Security</td>
                    <td>
                        <a href="add-edit.php?id=2">Edit</a> |
                        <a href="#" onclick="return confirm('Demo only: no article was deleted.');">Delete</a>
                    </td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>New Gadgets</td>
                    <td>Gadgets</td>
                    <td>
                        <a href="add-edit.php?id=3">Edit</a> |
                        <a href="#" onclick="return confirm('Demo only: no article was deleted.');">Delete</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
