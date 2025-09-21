<?php
require_once 'config.php';

// Function to create a new category
function createCategory($user_id, $name) {
    global $conn;

    // Validate input
    if (empty($name)) {
        return "Category name is required.";
    }

    $stmt = $conn->prepare("INSERT INTO categories (user_id, name) VALUES (?, ?)");
    $stmt->bind_param("is", $user_id, $name);

    if ($stmt->execute()) {
        return true;
    } else {
        return "Error: " . $stmt->error;
    }
}

// Function to get all categories by a user
function getCategoriesByUserId($user_id) {
    global $conn;
    $categories = [];

    $stmt = $conn->prepare("SELECT * FROM categories WHERE user_id = ? ORDER BY name ASC");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $categories[] = $row;
        }
    }

    return $categories;
}

// Function to get a single category by its ID
function getCategoryById($category_id, $user_id) {
    global $conn;

    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $category_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        return $result->fetch_assoc();
    } else {
        return null;
    }
}

// Function to update a category
function updateCategory($category_id, $user_id, $name) {
    global $conn;

    // Validate input
    if (empty($name)) {
        return "Category name is required.";
    }

    $stmt = $conn->prepare("UPDATE categories SET name = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("sii", $name, $category_id, $user_id);

    if ($stmt->execute()) {
        return true;
    } else {
        return "Error: " . $stmt->error;
    }
}

// Function to delete a category
function deleteCategory($category_id, $user_id) {
    global $conn;

    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $category_id, $user_id);

    if ($stmt->execute()) {
        return true;
    } else {
        return "Error: " . $stmt->error;
    }
}


// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create_category') {
        $user_id = $_SESSION['user_id'];
        $name = $_POST['name'];

        $message = createCategory($user_id, $name);

        if ($message === true) {
            header("Location: ../public/categories.php");
            exit();
        } else {
            header("Location: ../public/categories.php?error=" . urlencode($message));
            exit();
        }
    } elseif ($action === 'update_category') {
        $user_id = $_SESSION['user_id'];
        $category_id = $_POST['category_id'];
        $name = $_POST['name'];

        $message = updateCategory($category_id, $user_id, $name);

        if ($message === true) {
            header("Location: ../public/categories.php");
            exit();
        } else {
            header("Location: ../public/edit_category.php?id=" . $category_id . "&error=" . urlencode($message));
            exit();
        }
    }
}

// Handle delete action
if (isset($_GET['action']) && $_GET['action'] === 'delete_category') {
    $user_id = $_SESSION['user_id'];
    $category_id = $_GET['id'];

    $message = deleteCategory($category_id, $user_id);

    if ($message === true) {
        header("Location: ../public/categories.php");
        exit();
    } else {
        header("Location: ../public/categories.php?error=" . urlencode($message));
        exit();
    }
}
?>
