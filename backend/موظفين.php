<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if user is logged in
if (!$userRole || !$userID) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Validate and sanitize input
    if (!isset($inputData['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('SELECT * FROM موظفين WHERE id = :id');
    $stmt->bindParam(':id', $inputData['id']);
    $stmt->execute();

    // Fetch result
    $result = $stmt->fetch();

    // Check if result exists
    if ($result) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($result);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Not found']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate and sanitize input
    if (!isset($inputData['name']) || !isset($inputData['email']) || !isset($inputData['role'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('INSERT INTO موظفين (name, email, role) VALUES (:name, :email, :role)');
    $stmt->bindParam(':name', $inputData['name']);
    $stmt->bindParam(':email', $inputData['email']);
    $stmt->bindParam(':role', $inputData['role']);
    $stmt->execute();

    // Get last inserted ID
    $lastID = $pdo->lastInsertId();

    // Return result
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['id' => $lastID]);
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    // Validate and sanitize input
    if (!isset($inputData['id']) || !isset($inputData['name']) || !isset($inputData['email']) || !isset($inputData['role'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Check if user is admin
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('UPDATE موظفين SET name = :name, email = :email, role = :role WHERE id = :id');
    $stmt->bindParam(':id', $inputData['id']);
    $stmt->bindParam(':name', $inputData['name']);
    $stmt->bindParam(':email', $inputData['email']);
    $stmt->bindParam(':role', $inputData['role']);
    $stmt->execute();

    // Check if update was successful
    if ($stmt->rowCount() == 1) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Updated successfully']);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Not found']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Validate and sanitize input
    if (!isset($inputData['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request']);
        exit;
    }

    // Check if user is admin
    if ($userRole != 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Prepare SQL query
    $stmt = $pdo->prepare('DELETE FROM موظفين WHERE id = :id');
    $stmt->bindParam(':id', $inputData['id']);
    $stmt->execute();

    // Check if delete was successful
    if ($stmt->rowCount() == 1) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Deleted successfully']);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Not found']);
    }
}