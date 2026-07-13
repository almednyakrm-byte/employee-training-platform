<?php
session_start();

// Check if user is authenticated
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
    <title>منصة إلكترونية لتدريب وتطوير الموظفين</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        .glassmorphism-card {
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 10px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="flex justify-between items-center p-4 bg-emerald-600 text-white">
        <h1 class="text-3xl font-bold">منصة إلكترونية لتدريب وتطوير الموظفين</h1>
        <button class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded" onclick="location.href='logout.php'">تسجيل خروج</button>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl font-bold mb-4">مرحباً بكم</h2>
            <p>منصة إلكترونية لتدريب وتطوير الموظفين</p>
        </div>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl font-bold mb-4">إحصائيات</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold mb-2">دورات</h3>
                    <p id="courses-count" class="text-3xl font-bold"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold mb-2">تقييمات</h3>
                    <p id="evaluations-count" class="text-3xl font-bold"></p>
                </div>
                <div class="bg-white rounded-lg shadow-md p-4">
                    <h3 class="text-lg font-bold mb-2">شهادات</h3>
                    <p id="certificates-count" class="text-3xl font-bold"></p>
                </div>
            </div>
        </div>
    </div>
    <div class="flex justify-center items-center p-4">
        <div class="glassmorphism-card w-1/2 p-4">
            <h2 class="text-2xl font-bold mb-4">روابط سريعة</h2>
            <ul class="list-none p-0">
                <li class="mb-2">
                    <a href="courses.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">دورات</a>
                </li>
                <li class="mb-2">
                    <a href="evaluations.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">تقييمات</a>
                </li>
                <li class="mb-2">
                    <a href="certificates.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">شهادات</a>
                </li>
                <li class="mb-2">
                    <a href="employees.php" class="bg-teal-500 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded">موظفين</a>
                </li>
            </ul>
        </div>
    </div>

    <script>
        fetch('/api/stats')
            .then(response => response.json())
            .then(data => {
                document.getElementById('courses-count').innerText = data.courses_count;
                document.getElementById('evaluations-count').innerText = data.evaluations_count;
                document.getElementById('certificates-count').innerText = data.certificates_count;
            })
            .catch(error => console.error(error));
    </script>
</body>
</html>


This code assumes you have a backend API that returns the stats data in JSON format. The API endpoint is assumed to be `/api/stats`. You'll need to replace this with your actual API endpoint.

The code uses Tailwind CSS for styling, and it includes a glassmorphism card layout with a premium feel. The dashboard layout includes a welcome message, logout button, overview stats grid, and quick links to manage modules.

The stats data is fetched dynamically via a JavaScript API call to the backend API. The data is then displayed on the page using the `innerText` property of the corresponding HTML elements.

Note that you'll need to create the backend API and the corresponding PHP files to handle the API requests and return the stats data in JSON format.