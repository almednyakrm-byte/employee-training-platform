**list_دورات.php**

<?php
// Session validation
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دورات</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            direction: rtl;
        }
        .bg-emerald-600 {
            background-color: #0d9488;
        }
        .text-teal-500 {
            color: #0097a7;
        }
    </style>
</head>
<body class="bg-emerald-600">
    <header class="p-4">
        <nav class="flex justify-between items-center">
            <a href="index.php" class="text-teal-500 hover:text-white">الرئيسية</a>
            <div class="flex items-center">
                <span class="text-teal-500 mr-2">مرحباً <?= $_SESSION['username'] ?></span>
                <a href="logout.php" class="text-teal-500 hover:text-white">تسجيل الخروج</a>
            </div>
        </nav>
    </header>
    <main class="max-w-7xl mx-auto p-4">
        <h1 class="text-3xl text-teal-500 mb-4">دورات</h1>
        <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='create_دورات.php'">إضافة جديد</button>
        <div class="flex justify-between items-center mb-4">
            <input type="search" id="search" class="w-full p-2 pl-10 text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 dark:border-gray-600" placeholder="بحث...">
            <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="searchRecords()">بحث</button>
        </div>
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th scope="col" class="px-6 py-3">العنوان</th>
                    <th scope="col" class="px-6 py-3">التاريخ</th>
                    <th scope="col" class="px-6 py-3">الإجراءات</th>
                </tr>
            </thead>
            <tbody id="records">
                <?php
                // Fetch records from backend
                $records = fetchRecords();
                foreach ($records as $record) {
                    ?>
                    <tr>
                        <td class="px-6 py-4"><?= $record['title'] ?></td>
                        <td class="px-6 py-4"><?= $record['date'] ?></td>
                        <td class="px-6 py-4">
                            <a href="edit_دورات.php?id=<?= $record['id'] ?>" class="text-teal-500 hover:text-white">تعديل</a>
                            <button class="text-red-500 hover:text-white" onclick="deleteRecord(<?= $record['id'] ?>)">حذف</button>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </main>
    <script>
        // Fetch records from backend
        async function fetchRecords() {
            const response = await fetch('../backend/دورات.php', { method: 'GET' });
            const data = await response.json();
            return data.records;
        }

        // Delete record
        async function deleteRecord(id) {
            const response = await fetch('../backend/دورات.php', { method: 'DELETE', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id }) });
            const data = await response.json();
            if (data.success) {
                location.reload();
            } else {
                alert(data.message);
            }
        }

        // Search records
        function searchRecords() {
            const search = document.getElementById('search').value;
            fetchRecords().then(records => {
                const tbody = document.getElementById('records');
                tbody.innerHTML = '';
                records.forEach(record => {
                    if (record.title.includes(search) || record.date.includes(search)) {
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td class="px-6 py-4">${record.title}</td>
                            <td class="px-6 py-4">${record.date}</td>
                            <td class="px-6 py-4">
                                <a href="edit_دورات.php?id=${record.id}" class="text-teal-500 hover:text-white">تعديل</a>
                                <button class="text-red-500 hover:text-white" onclick="deleteRecord(${record.id})">حذف</button>
                            </td>
                        `;
                        tbody.appendChild(tr);
                    }
                });
            });
        }
    </script>
</body>
</html>

<?php
// Function to fetch records from backend
function fetchRecords() {
    $url = '../backend/دورات.php';
    $options = array(
        'http' => array(
            'method'  => 'GET',
            'content' => '',
            'header'  => 'Content-Type: application/json'
        )
    );
    $context  = stream_context_create($options);
    $response = json_decode(file_get_contents($url, false, $context), true);
    return $response['records'];
}
?>


**backend/دورات.php**

<?php
// Database connection
$db = new PDO('sqlite:database.db');

// Fetch records
$records = $db->query('SELECT * FROM دورات')->fetchAll(PDO::FETCH_ASSOC);

// Output records
echo json_encode(array('records' => $records));

// Delete record
if (isset($_SERVER['REQUEST_METHOD']) && $_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $id = $_POST['id'];
    $db->exec("DELETE FROM دورات WHERE id = '$id'");
    echo json_encode(array('success' => true, 'message' => 'تم حذف الدورة بنجاح'));
} else {
    echo json_encode(array('success' => false, 'message' => 'خطأ في الطلب'));
}
?>


Note: This code assumes that you have a SQLite database named `database.db` in the `backend` directory, and a table named `دورات` with columns `id`, `title`, and `date`. You should replace the database connection and query with your own database setup.