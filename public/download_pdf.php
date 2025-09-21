<?php
require_once '../src/config.php';
require_once '../src/notes.php';
require_once '../lib/fpdf.php';

// Check if the user is logged in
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
    // Check if it's a shared note
    $note = getSharedNoteById($note_id);
    if(!$note){
        header("Location: ../index.php");
        exit();
    }
}

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, $note['title'], 0, 1, 'C');
$pdf->Ln(10);
$pdf->SetFont('Arial', '', 12);
// The MultiCell is better for long text. 190 is the width, 10 is the height of each line.
$pdf->MultiCell(190, 10, strip_tags($note['content']));
$pdf->Output('D', 'note.pdf');

// Function to get a shared note by its ID
function getSharedNoteById($note_id) {
    global $conn;

    $stmt = $conn->prepare("SELECT * FROM notes WHERE id = ? AND is_shared = 1");
    $stmt->bind_param("i", $note_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        return $result->fetch_assoc();
    } else {
        return null;
    }
}
?>
