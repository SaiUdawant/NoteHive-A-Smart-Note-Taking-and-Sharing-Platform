<?php
require_once '../src/config.php';
require_once '../src/notes.php';

// Check if the user is logged in, otherwise redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Fetch all shared notes
$shared_notes = getSharedNotes();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shared Notes - NoteHive</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Shared Notes</h1>
            <nav>
                <a href="../index.php">Home</a>
                <a href="categories.php">Manage Categories</a>
                <a href="../src/users.php?action=logout">Logout</a>
            </nav>
        </header>

        <main>
            <div class="notes-list">
                <?php if (empty($shared_notes)): ?>
                    <p>No notes have been shared yet.</p>
                <?php else: ?>
                    <ul>
                        <?php foreach ($shared_notes as $note): ?>
                            <li>
                                <h3><?php echo htmlspecialchars($note['title']); ?></h3>
                                <p><em>Shared by: <?php echo htmlspecialchars($note['author']); ?></em></p>
                                <?php if (!empty($note['category_name'])): ?>
                                    <p><em>Category: <?php echo htmlspecialchars($note['category_name']); ?></em></p>
                                <?php endif; ?>
                                <div><?php echo $note['content']; ?></div>
                                <div class="note-actions">
                                    <a href="download_pdf.php?id=<?php echo $note['id']; ?>" target="_blank">Download as PDF</a>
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
