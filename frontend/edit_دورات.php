**edit_دورات.php**

<?php
// Session validation
if (!isset($_SESSION['mod_slug']) || !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get ID from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/دورات.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if data exists
if (empty($data)) {
    echo 'Error: Record not found.';
    exit;
}

// Assign data to variables
$title = $data['title'];
$description = $data['description'];
$price = $data['price'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto p-4 bg-white rounded-md shadow-md">
        <h2 class="text-lg font-bold text-emerald-600 mb-4">Edit Course</h2>
        <form id="edit-course-form">
            <div class="mb-4">
                <label for="title" class="block text-sm font-bold text-gray-700">Title:</label>
                <input type="text" id="title" name="title" class="w-full p-2 border border-gray-300 rounded-md" value="<?= $title ?>">
            </div>
            <div class="mb-4">
                <label for="description" class="block text-sm font-bold text-gray-700">Description:</label>
                <textarea id="description" name="description" class="w-full p-2 border border-gray-300 rounded-md"><?= $description ?></textarea>
            </div>
            <div class="mb-4">
                <label for="price" class="block text-sm font-bold text-gray-700">Price:</label>
                <input type="number" id="price" name="price" class="w-full p-2 border border-gray-300 rounded-md" value="<?= $price ?>">
            </div>
            <button type="submit" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">Update Course</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#edit-course-form').submit(function(e) {
                e.preventDefault();
                var formData = $(this).serialize();
                $.ajax({
                    type: 'PUT',
                    url: '../backend/دورات.php',
                    data: formData,
                    success: function(response) {
                        if (response === 'success') {
                            window.location.href = 'list_<?= $_SESSION['mod_slug'] ?>.php';
                        } else {
                            alert('Error updating course.');
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>


**backend/دورات.php**

<?php
// Check if ID is set
if (!isset($_GET['id'])) {
    echo 'Error: ID not set.';
    exit;
}

// Get ID
$id = $_GET['id'];

// Check if ID exists in database
// Replace with your database query
if (!$id) {
    echo 'Error: Record not found.';
    exit;
}

// Update record
// Replace with your database query
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'PUT') {
    parse_str(file_get_contents('php://input'), $data);
    // Update record logic here
    echo 'success';
} else {
    // Fetch existing record details
    $data = [
        'title' => 'Course Title',
        'description' => 'Course Description',
        'price' => 99.99
    ];
    echo json_encode($data);
}