<?php
require_once '../src/config.php';
require_once '../src/notes.php';
require_once '../src/categories.php';

// Check if the user is logged in, otherwise redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$note_id = $_GET['id'] ?? null;

if (!$note_id) {
    header("Location: ../index.php");
    exit();
}

// Fetch the note
$note = getNoteById($note_id, $user_id);

if (!$note) {
    // Note not found or doesn't belong to the user
    header("Location: ../index.php");
    exit();
}

// Fetch user's categories
$categories = getCategoriesByUserId($user_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Note - NoteHive</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#note-content'
        });
    </script>
</head>
<body>
    <div class="container">
        <header>
            <h1>Edit Note</h1>
            <nav>
                <a href="../index.php">Home</a>
                <a href="categories.php">Manage Categories</a>
                <a href="shared_notes.php">Shared Notes</a>
                <a href="../src/users.php?action=logout">Logout</a>
            </nav>
        </header>

        <main>
            <div class="note-form">
                <form action="../src/notes.php" method="POST">
                    <input type="hidden" name="action" value="update_note">
                    <input type="hidden" name="note_id" value="<?php echo $note['id']; ?>">
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($note['title']); ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category_id">
                            <option value="">Select a category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" <?php echo ($note['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="note-content">Content</label>
                        <textarea id="note-content" name="content"><?php echo htmlspecialchars($note['content']); ?></textarea>
                    </div>
                    <button type="submit" class="btn">Update Note</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
