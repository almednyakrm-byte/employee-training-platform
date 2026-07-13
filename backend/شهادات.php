<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Get input data from JSON or POST request
$inputData = json_decode(file_get_contents('php://input'), true) ?: $_POST;

// Validate and sanitize input data
if (!isset($inputData['id']) && !isset($inputData['name']) && !isset($inputData['description'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request data']);
    exit;
}

// Prepare database connection
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// GET all certificates
if (isset($inputData['action']) && $inputData['action'] == 'get_all') {
    $stmt = $db->prepare('SELECT * FROM certificates');
    $stmt->execute();
    $certificates = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($certificates);
    exit;
}

// GET single certificate
if (isset($inputData['action']) && $inputData['action'] == 'get_one') {
    if (!isset($inputData['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID is required']);
        exit;
    }
    $stmt = $db->prepare('SELECT * FROM certificates WHERE id = :id');
    $stmt->bindParam(':id', $inputData['id']);
    $stmt->execute();
    $certificate = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$certificate) {
        http_response_code(404);
        echo json_encode(['error' => 'Certificate not found']);
        exit;
    }
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($certificate);
    exit;
}

// POST create certificate
if (isset($inputData['action']) && $inputData['action'] == 'create') {
    if (!isset($inputData['name']) || !isset($inputData['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Name and description are required']);
        exit;
    }
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Only admins can create certificates']);
        exit;
    }
    $stmt = $db->prepare('INSERT INTO certificates (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $inputData['name']);
    $stmt->bindParam(':description', $inputData['description']);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Certificate created successfully']);
    exit;
}

// PUT update certificate
if (isset($inputData['action']) && $inputData['action'] == 'update') {
    if (!isset($inputData['id']) || !isset($inputData['name']) || !isset($inputData['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID, name, and description are required']);
        exit;
    }
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Only admins can update certificates']);
        exit;
    }
    $stmt = $db->prepare('UPDATE certificates SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $inputData['id']);
    $stmt->bindParam(':name', $inputData['name']);
    $stmt->bindParam(':description', $inputData['description']);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Certificate updated successfully']);
    exit;
}

// DELETE certificate
if (isset($inputData['action']) && $inputData['action'] == 'delete') {
    if (!isset($inputData['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID is required']);
        exit;
    }
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Only admins can delete certificates']);
        exit;
    }
    $stmt = $db->prepare('DELETE FROM certificates WHERE id = :id');
    $stmt->bindParam(':id', $inputData['id']);
    $stmt->execute();
    http_response_code(204);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Certificate deleted successfully']);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Invalid request']);
exit;