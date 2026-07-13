<?php

require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(array('message' => 'Unauthorized'));
    exit;
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request
if ($method === 'GET') {
    // Validate and sanitize inputs
    $params = array();
    parse_str($_SERVER['QUERY_STRING'], $params);
    $limit = isset($params['limit']) ? (int)$params['limit'] : 10;
    $offset = isset($params['offset']) ? (int)$params['offset'] : 0;

    // SQL query to select all courses
    $sql = "SELECT * FROM دورات ORDER BY id DESC LIMIT :limit OFFSET :offset";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    // Fetch and return courses
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($courses);
} elseif ($method === 'POST') {
    // Read JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize inputs
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('message' => 'Invalid request'));
        exit;
    }

    // SQL query to insert new course
    $sql = "INSERT INTO دورات (name, description) VALUES (:name, :description)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $input['name'], PDO::PARAM_STR);
    $stmt->bindParam(':description', $input['description'], PDO::PARAM_STR);
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(array('message' => 'Course created successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('message' => 'Error creating course'));
    }
} elseif ($method === 'PUT') {
    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('message' => 'Forbidden'));
        exit;
    }

    // Read JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize inputs
    if (!isset($input['id']) || !isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('message' => 'Invalid request'));
        exit;
    }

    // SQL query to update course
    $sql = "UPDATE دورات SET name = :name, description = :description WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $input['id'], PDO::PARAM_INT);
    $stmt->bindParam(':name', $input['name'], PDO::PARAM_STR);
    $stmt->bindParam(':description', $input['description'], PDO::PARAM_STR);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(array('message' => 'Course updated successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('message' => 'Error updating course'));
    }
} elseif ($method === 'DELETE') {
    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(array('message' => 'Forbidden'));
        exit;
    }

    // Read JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize inputs
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(array('message' => 'Invalid request'));
        exit;
    }

    // SQL query to delete course
    $sql = "DELETE FROM دورات WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $input['id'], PDO::PARAM_INT);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(array('message' => 'Course deleted successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('message' => 'Error deleting course'));
    }
} else {
    http_response_code(405);
    echo json_encode(array('message' => 'Method not allowed'));
}