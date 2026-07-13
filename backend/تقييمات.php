<?php

require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = [
    '/tqims' => [
        'GET' => 'getTqims',
        'POST' => 'createTqim',
    ],
    '/tqims/:id' => [
        'GET' => 'getTqim',
        'PUT' => 'updateTqim',
        'DELETE' => 'deleteTqim',
    ],
];

// Define routes functions
function getTqims() {
    global $db;
    $stmt = $db->prepare('SELECT * FROM tqims');
    $stmt->execute();
    $tqims = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($tqims);
}

function getTqim($id) {
    global $db;
    $stmt = $db->prepare('SELECT * FROM tqims WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $tqim = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$tqim) {
        http_response_code(404);
        echo json_encode(['error' => 'Tqim not found']);
        exit;
    }
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($tqim);
}

function createTqim() {
    global $db;
    // Validate input
    if (!isset($input['name']) || !isset($input['rating'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }
    // Sanitize input
    $name = htmlspecialchars($input['name']);
    $rating = htmlspecialchars($input['rating']);
    // Insert data
    $stmt = $db->prepare('INSERT INTO tqims (name, rating) VALUES (:name, :rating)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':rating', $rating);
    $stmt->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Tqim created successfully']);
}

function updateTqim($id) {
    global $db;
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    // Validate input
    if (!isset($input['name']) || !isset($input['rating'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }
    // Sanitize input
    $name = htmlspecialchars($input['name']);
    $rating = htmlspecialchars($input['rating']);
    // Update data
    $stmt = $db->prepare('UPDATE tqims SET name = :name, rating = :rating WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':rating', $rating);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Tqim updated successfully']);
}

function deleteTqim($id) {
    global $db;
    // Check if user is admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }
    // Delete data
    $stmt = $db->prepare('DELETE FROM tqims WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Tqim deleted successfully']);
}

// Get route
$match = null;
foreach ($routes as $route => $methods) {
    if (strpos($route, ':id') !== false && !empty($input['id'])) {
        $match = $route;
        break;
    } elseif (strpos($route, ':id') === false && empty($input['id'])) {
        $match = $route;
        break;
    }
}
if ($match) {
    $id = isset($input['id']) ? $input['id'] : null;
    $method = $_SERVER['REQUEST_METHOD'];
    if (isset($methods[$method])) {
        $func = $methods[$method];
        if (strpos($match, ':id') !== false) {
            $func($id);
        } else {
            $func();
        }
    } else {
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        exit;
    }
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Route not found']);
    exit;
}