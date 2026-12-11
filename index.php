
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/news/css/style.css">
    <title>Home - THE TECH UPDATES</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>


<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            THE TECH UPDATES
        </a>

        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php">Home</a>
            <a class="nav-link" href="category.php">Categories</a>
            <a class="nav-link" href="login.php">Login</a>
            <a class="nav-link" href="register.php">Register</a>
        </div>
    </div>
</nav>


<div class="container mt-4">
    <h2>Latest News</h2>

    <form action="search.php" method="get" class="d-flex mb-4">
        <input type="search" name="q" class="form-control me-2"
               placeholder="Search news..." required>
        <button class="btn btn-dark">Search</button>
    </form>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5>Artificial Intelligence</h5>
                    <p>Learn about the latest AI developments.</p>
                    <a href="article.php?id=1" class="btn btn-outline-dark">Read More</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5>Cybersecurity</h5>
                    <p>Discover online security news and updates.</p>
                    <a href="article.php?id=2" class="btn btn-outline-dark">Read More</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5>New Gadgets</h5>
                    <p>Explore new devices and technology.</p>
                    <a href="article.php?id=3" class="btn btn-outline-dark">Read More</a>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="text-center border-top mt-5 p-3">
    &copy; 2026 THE TECH UPDATES
</footer>

</body>
</html>
