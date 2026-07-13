<?php
// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, send a JSON response with their details
    $user_id = $_SESSION['user_id'];
    $username = $_SESSION['username'];
    $response = array(
        'status' => 'logged_in',
        'user_id' => $user_id,
        'username' => $username
    );
    echo json_encode($response);
    exit;
}

// Check if the user is trying to register or login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if the action is register or login
    if (isset($_POST['action']) && $_POST['action'] === 'register') {
        // Check if all required fields are present
        if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
            // Sanitize and validate user input
            $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

            // Check if the username and email are unique
            $query = "SELECT * FROM users WHERE username = ? OR email = ?";
            $stmt = $db->prepare($query);
            $stmt->bind_param("ss", $username, $email);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                // If the username or email is already taken, send an error response
                $response = array(
                    'status' => 'error',
                    'message' => 'Username or email already taken'
                );
                echo json_encode($response);
                exit;
            }

            // Hash the password using password_hash()
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert the new user into the database
            $query = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
            $stmt = $db->prepare($query);
            $stmt->bind_param("sss", $username, $email, $hashed_password);
            $stmt->execute();

            // Send a JSON response with the user's details
            $user_id = $db->insert_id;
            $response = array(
                'status' => 'registered',
                'user_id' => $user_id,
                'username' => $username
            );
            echo json_encode($response);
            exit;
        } else {
            // If any required field is missing, send an error response
            $response = array(
                'status' => 'error',
                'message' => 'Missing required fields'
            );
            echo json_encode($response);
            exit;
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'login') {
        // Check if all required fields are present
        if (isset($_POST['username']) && isset($_POST['password'])) {
            // Sanitize and validate user input
            $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
            $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

            // Check if the username and password are valid
            $query = "SELECT * FROM users WHERE username = ?";
            $stmt = $db->prepare($query);
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                if (password_verify($password, $user['password'])) {
                    // If the password is correct, log the user in
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $username;
                    $response = array(
                        'status' => 'logged_in',
                        'user_id' => $user['id'],
                        'username' => $username
                    );
                    echo json_encode($response);
                    exit;
                } else {
                    // If the password is incorrect, send an error response
                    $response = array(
                        'status' => 'error',
                        'message' => 'Invalid password'
                    );
                    echo json_encode($response);
                    exit;
                }
            } else {
                // If the username is not found, send an error response
                $response = array(
                    'status' => 'error',
                    'message' => 'Invalid username'
                );
                echo json_encode($response);
                exit;
            }
        } else {
            // If any required field is missing, send an error response
            $response = array(
                'status' => 'error',
                'message' => 'Missing required fields'
            );
            echo json_encode($response);
            exit;
        }
    }
}

// Check if the user is trying to logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    // Destroy the session to log the user out
    session_destroy();
    $response = array(
        'status' => 'logged_out'
    );
    echo json_encode($response);
    exit;
}


This code handles user registration, login, logout, and checks the current session user status. It uses prepared statements to prevent SQL injection and password_hash() to securely store passwords. It also uses JSON responses for AJAX calls and includes descriptive comments to explain the security checks and session handling.