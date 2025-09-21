<?php
require_once '../src/config.php';
require_once '../src/categories.php';

// Check if the user is logged in, otherwise redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$category_id = $_GET['id'] ?? null;

if (!$category_id) {
    header("Location: categories.php");
    exit();
}

// Fetch the category
$category = getCategoryById($category_id, $user_id);

if (!$category) {
    // Category not found or doesn't belong to the user
    header("Location: categories.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category - NoteHive</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Edit Category</h1>
            <nav>
                <a href="../index.php">Home</a>
                <a href="categories.php">Manage Categories</a>
                <a href="../src/users.php?action=logout">Logout</a>
            </nav>
        </header>

        <main>
            <div class="category-form">
                <form action="../src/categories.php" method="POST">
                    <input type="hidden" name="action" value="update_category">
                    <input type="hidden" name="category_id" value="<?php echo $category['id']; ?>">
                    <div class="form-group">
                        <label for="name">Category Name</label>
                        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
                    </div>
                    <button type="submit" class="btn">Update Category</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
