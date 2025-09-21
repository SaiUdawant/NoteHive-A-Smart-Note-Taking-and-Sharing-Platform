<?php
require_once '../src/config.php';
require_once '../src/categories.php';

// Check if the user is logged in, otherwise redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user's categories
$categories = getCategoriesByUserId($user_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - NoteHive</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Manage Categories</h1>
            <nav>
                <a href="../index.php">Home</a>
                <a href="shared_notes.php">Shared Notes</a>
                <a href="../src/users.php?action=logout">Logout</a>
            </nav>
        </header>

        <main>
            <div class="category-form">
                <h2>Create a New Category</h2>
                <form action="../src/categories.php" method="POST">
                    <input type="hidden" name="action" value="create_category">
                    <div class="form-group">
                        <label for="name">Category Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <button type="submit" class="btn">Save Category</button>
                </form>
            </div>

            <div class="categories-list">
                <h2>Your Categories</h2>
                <?php if (empty($categories)): ?>
                    <p>You don't have any categories yet. Create one above!</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($categories as $category): ?>
                            <li>
                                <span><?php echo htmlspecialchars($category['name']); ?></span>
                                <div class="category-actions">
                                    <a href="edit_category.php?id=<?php echo $category['id']; ?>">Edit</a>
                                    <a href="../src/categories.php?action=delete_category&id=<?php echo $category['id']; ?>" onclick="return confirm('Are you sure you want to delete this category?');">Delete</a>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
