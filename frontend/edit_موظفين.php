**edit_موظفين.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get id from URL
$id = $_GET['id'];

// Fetch existing record details via GET
$url = '../backend/موظفين.php?id=' . $id;
$response = file_get_contents($url);
$data = json_decode($response, true);

// Check if data exists
if (empty($data)) {
    echo 'Error: Record not found';
    exit;
}

// Set page title and mod slug
$page_title = 'تعديل موظف';
$mod_slug = 'موظفين';

// Include header and navigation
include 'header.php';
include 'navigation.php';
?>

<div class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <h1 class="text-3xl font-bold mb-4"><?= $page_title ?></h1>

    <form id="edit-form" class="bg-white rounded shadow-md p-4">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">اسم الموظف</label>
                <input type="text" id="name" name="name" class="block w-full p-2 mt-1 text-sm text-gray-700 border border-gray-300 rounded-md" value="<?= $data['name'] ?>">
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">البريد الإلكتروني</label>
                <input type="email" id="email" name="email" class="block w-full p-2 mt-1 text-sm text-gray-700 border border-gray-300 rounded-md" value="<?= $data['email'] ?>">
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">تعديل</button>
        </div>
    </form>
</div>

<script>
    // Fetch existing record details via GET
    fetch('../backend/موظفين.php?id=<?= $id ?>')
        .then(response => response.json())
        .then(data => {
            document.getElementById('name').value = data.name;
            document.getElementById('email').value = data.email;
        })
        .catch(error => console.error(error));

    // Handle form submission
    document.getElementById('edit-form').addEventListener('submit', event => {
        event.preventDefault();

        // Get form data
        const formData = new FormData(event.target);

        // Send AJAX PUT request
        fetch('../backend/موظفين.php', {
            method: 'PUT',
            body: formData,
            headers: {
                'X-CSRF-Token': '<?= $_SESSION['csrf_token'] ?>'
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'list_<?= $mod_slug ?>.php';
                } else {
                    console.error(data.error);
                }
            })
            .catch(error => console.error(error));
    });
</script>

<?php
// Include footer
include 'footer.php';
?>


**backend/موظفين.php**

<?php
// Check if id exists
if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'Invalid id']);
    exit;
}

// Get id
$id = $_GET['id'];

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get record details
$query = "SELECT * FROM موظفين WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

// Check if record exists
if (empty($data)) {
    echo json_encode(['error' => 'Record not found']);
    exit;
}

// Return record details
echo json_encode($data);
?>


**header.php**

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body>
    <header class="bg-teal-500 text-white p-4">
        <nav class="container mx-auto flex justify-between items-center">
            <h1 class="text-3xl font-bold"><?= $page_title ?></h1>
            <ul class="flex items-center">
                <li><a href="list_<?= $mod_slug ?>.php" class="text-white hover:text-gray-200">قائمة <?= $mod_slug ?></a></li>
                <li><a href="logout.php" class="text-white hover:text-gray-200">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <?= $content ?>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.js"></script>
    <?= $script ?>
</body>
</html>


**footer.php**

<footer class="bg-gray-200 text-gray-700 p-4">
    <p>&copy; <?= date('Y') ?> <?= $page_title ?></p>
</footer>


**navigation.php**

<nav class="container mx-auto p-4 pt-6 md:p-6 lg:p-12 xl:p-12">
    <ul class="flex items-center">
        <li><a href="list_<?= $mod_slug ?>.php" class="text-gray-700 hover:text-gray-900">قائمة <?= $mod_slug ?></a></li>
        <li><a href="logout.php" class="text-gray-700 hover:text-gray-900">تسجيل الخروج</a></li>
    </ul>
</nav>