<?php
require_once 'src/config.php';
require_once 'src/users.php';
require_once 'src/notes.php';
require_once 'src/categories.php';

// Check if the user is logged in, otherwise redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: public/login.php");
    exit();
}

$username = $_SESSION['username'];
$user_id = $_SESSION['user_id'];

// Fetch user's categories
$categories = getCategoriesByUserId($user_id);

// Get search query
$search_query = $_GET['search'] ?? '';

// Get selected category filter
$category_filter = $_GET['category'] ?? 'all';

// Get selected date filter
$date_filter = $_GET['date'] ?? 'all';

// Fetch user's notes
if (!empty($search_query)) {
    $notes = searchNotes($user_id, $search_query);
} else {
    $notes = getNotesByUserId($user_id, $category_filter, $date_filter);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - NoteHive</title>
    <link rel="stylesheet" href="public/css/style.css">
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
            <h1>Welcome to NoteHive, <?php echo htmlspecialchars($username); ?>!</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="public/categories.php">Manage Categories</a>
                <a href="public/shared_notes.php">Shared Notes</a>
                <a href="src/users.php?action=logout">Logout</a>
            </nav>
        </header>

        <main>
            <div class="note-form">
                <h2>Create a New Note</h2>
                <form action="src/notes.php" method="POST">
                    <input type="hidden" name="action" value="create_note">
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" required>
                    </div>
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category_id">
                            <option value="">Select a category</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="note-content">Content</label>
                        <textarea id="note-content" name="content"></textarea>
                    </div>
                    <button type="submit" class="btn">Save Note</button>
                </form>
            </div>

            <div class="notes-list">
                <h2>Your Notes</h2>
                <div class="filter-bar">
                    <form action="index.php" method="GET" class="filter-form">
                        <div class="search-bar">
                            <input type="text" name="search" placeholder="Search notes..." value="<?php echo htmlspecialchars($search_query); ?>">
                            <button type="submit" class="btn">Search</button>
                        </div>
                        <div class="filter-options">
                            <label for="category-filter">Category:</label>
                            <select id="category-filter" name="category" onchange="this.form.submit()">
                                <option value="all">All Categories</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" <?php echo ($category_filter == $category['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <label for="date-filter">Date:</label>
                            <select id="date-filter" name="date" onchange="this.form.submit()">
                                <option value="all" <?php echo ($date_filter == 'all') ? 'selected' : ''; ?>>All Time</option>
                                <option value="7" <?php echo ($date_filter == '7') ? 'selected' : ''; ?>>Last 7 Days</option>
                                <option value="30" <?php echo ($date_filter == '30') ? 'selected' : ''; ?>>Last 30 Days</option>
                            </select>
                        </div>
                    </form>
                </div>
                <?php if (empty($notes)): ?>
                    <p>No notes found.</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($notes as $note): ?>
                            <li>
                                <h3><?php echo htmlspecialchars($note['title']); ?></h3>
                                <div><?php echo $note['content']; ?></div>
                                <div class="note-actions">
                                    <a href="public/edit_note.php?id=<?php echo $note['id']; ?>">Edit</a>
                                    <a href="src/notes.php?action=delete_note&id=<?php echo $note['id']; ?>" onclick="return confirm('Are you sure you want to delete this note?');">Delete</a>
                                    <?php if ($note['is_shared']): ?>
                                        <a href="src/notes.php?action=unshare_note&id=<?php echo $note['id']; ?>">Unshare</a>
                                    <?php else: ?>
                                        <a href="src/notes.php?action=share_note&id=<?php echo $note['id']; ?>">Share</a>
                                    <?php endif; ?>
                                    <a href="public/download_pdf.php?id=<?php echo $note['id']; ?>" target="_blank">Download as PDF</a>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </main>
    </div>
    <script src="public/js/script.js"></script>
</body>
</html>
