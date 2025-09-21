<?php
require_once 'config.php';

// Function to create a new note
function createNote($user_id, $title, $content, $category_id = null) {
    global $conn;

    // Validate input
    if (empty($title) || empty($content)) {
        return "Title and content are required.";
    }

    // Ensure category_id is null if it's an empty string
    if ($category_id === '') {
        $category_id = null;
    }

    $stmt = $conn->prepare("INSERT INTO notes (user_id, category_id, title, content) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $user_id, $category_id, $title, $content);

    if ($stmt->execute()) {
        return true;
    } else {
        return "Error: " . $stmt->error;
    }
}

// Function to get notes with filters
function getNotesByUserId($user_id, $category_filter = 'all', $date_filter = 'all') {
    global $conn;
    $notes = [];

    $sql = "SELECT n.*, c.name as category_name FROM notes n LEFT JOIN categories c ON n.category_id = c.id WHERE n.user_id = ?";
    $params = [$user_id];
    $types = 'i';

    if ($category_filter !== 'all') {
        $sql .= " AND n.category_id = ?";
        $params[] = $category_filter;
        $types .= 'i';
    }

    if ($date_filter !== 'all') {
        $sql .= " AND n.created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)";
        $params[] = (int)$date_filter;
        $types .= 'i';
    }

    $sql .= " ORDER BY n.created_at DESC";

    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $notes[] = $row;
            }
        }
    }

    return $notes;
}


// Function to search notes
function searchNotes($user_id, $search_query) {
    global $conn;
    $notes = [];

    $sql = "SELECT n.*, c.name as category_name FROM notes n LEFT JOIN categories c ON n.category_id = c.id WHERE n.user_id = ? AND (n.title LIKE ? OR n.content LIKE ?)";
    $search_param = "%" . $search_query . "%";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iss", $user_id, $search_param, $search_param);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $notes[] = $row;
        }
    }

    return $notes;
}


// Function to get a single note by its ID
function getNoteById($note_id, $user_id) {
    global $conn;

    $stmt = $conn->prepare("SELECT * FROM notes WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $note_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        return $result->fetch_assoc();
    } else {
        return null;
    }
}

// Function to update a note
function updateNote($note_id, $user_id, $title, $content, $category_id = null) {
    global $conn;

    // Validate input
    if (empty($title) || empty($content)) {
        return "Title and content are required.";
    }

    // Ensure category_id is null if it's an empty string
    if ($category_id === '') {
        $category_id = null;
    }

    $stmt = $conn->prepare("UPDATE notes SET title = ?, content = ?, category_id = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ssiii", $title, $content, $category_id, $note_id, $user_id);

    if ($stmt->execute()) {
        return true;
    } else {
        return "Error: " . $stmt->error;
    }
}

// Function to delete a note
function deleteNote($note_id, $user_id) {
    global $conn;

    $stmt = $conn->prepare("DELETE FROM notes WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $note_id, $user_id);

    if ($stmt->execute()) {
        return true;
    } else {
        return "Error: " . $stmt->error;
    }
}

// Function to share a note
function shareNote($note_id, $user_id) {
    global $conn;

    $stmt = $conn->prepare("UPDATE notes SET is_shared = 1 WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $note_id, $user_id);

    if ($stmt->execute()) {
        return true;
    } else {
        return "Error: " . $stmt->error;
    }
}

// Function to unshare a note
function unshareNote($note_id, $user_id) {
    global $conn;

    $stmt = $conn->prepare("UPDATE notes SET is_shared = 0 WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $note_id, $user_id);

    if ($stmt->execute()) {
        return true;
    } else {
        return "Error: " . $stmt->error;
    }
}

// Function to get all shared notes
function getSharedNotes() {
    global $conn;
    $notes = [];

    $sql = "SELECT n.*, u.username as author, c.name as category_name FROM notes n JOIN users u ON n.user_id = u.id LEFT JOIN categories c ON n.category_id = c.id WHERE n.is_shared = 1 ORDER BY n.created_at DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $notes[] = $row;
        }
    }

    return $notes;
}


// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'create_note') {
        $user_id = $_SESSION['user_id'];
        $title = $_POST['title'];
        $content = $_POST['content'];
        $category_id = $_POST['category_id'];

        $message = createNote($user_id, $title, $content, $category_id);

        if ($message === true) {
            header("Location: ../index.php");
            exit();
        } else {
            header("Location: ../index.php?error=" . urlencode($message));
            exit();
        }
    } elseif ($action === 'update_note') {
        $user_id = $_SESSION['user_id'];
        $note_id = $_POST['note_id'];
        $title = $_POST['title'];
        $content = $_POST['content'];
        $category_id = $_POST['category_id'];

        $message = updateNote($note_id, $user_id, $title, $content, $category_id);

        if ($message === true) {
            header("Location: ../index.php");
            exit();
        } else {
            header("Location: ../public/edit_note.php?id=" . $note_id . "&error=" . urlencode($message));
            exit();
        }
    }
}

// Handle GET actions
if (isset($_GET['action'])) {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    $user_id = $_SESSION['user_id'] ?? null;
    $note_id = $_GET['id'] ?? null;

    if (!$user_id || !$note_id) {
        header("Location: ../index.php");
        exit();
    }

    $action = $_GET['action'];

    if ($action === 'delete_note') {
        $message = deleteNote($note_id, $user_id);
    } elseif ($action === 'share_note') {
        $message = shareNote($note_id, $user_id);
    } elseif ($action === 'unshare_note') {
        $message = unshareNote($note_id, $user_id);
    }

    if (isset($message) && $message === true) {
        header("Location: ../index.php");
        exit();
    } elseif (isset($message)) {
        header("Location: ../index.php?error=" . urlencode($message));
        exit();
    }
}
?>
