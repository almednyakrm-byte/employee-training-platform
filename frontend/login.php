<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
    <style>
        body {
            background-image: linear-gradient(to bottom, #f7f7f7, #e5e5e5);
            background-size: 100% 300px;
            background-position: 0% 100%;
            transition: background-position 1s linear;
        }

        .glassmorphic {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.1));
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .gradient {
            background: linear-gradient(to bottom, #2ecc71, #1abc9c);
            padding: 10px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="h-screen flex justify-center items-center bg-gray-100">
        <div class="glassmorphic w-96 p-10 bg-white rounded-lg shadow-lg">
            <h2 class="text-3xl font-bold text-emerald-600 mb-4">Login</h2>
            <form id="login-form">
                <div class="mb-4">
                    <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                    <input type="text" id="username" name="username" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Username" pattern="[A-Za-z\u0600-\u06FF0-9\s]+">
                    <p id="username-error" class="text-red-500 hidden"></p>
                </div>
                <div class="mb-4">
                    <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" id="password" name="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" placeholder="Password">
                    <p id="password-error" class="text-red-500 hidden"></p>
                </div>
                <button type="submit" class="gradient w-full py-2 px-4 text-white rounded-lg">Login</button>
                <p class="text-gray-500 text-sm mt-2">Don't have an account? <a href="register.php" class="text-emerald-600">Register</a></p>
            </form>
        </div>
    </div>

    <script>
        const form = document.getElementById('login-form');
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const response = await fetch('../backend/auth.php?action=login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ username, password })
            });
            const data = await response.json();
            if (data.success) {
                window.location.href = 'dashboard.php';
            } else {
                document.getElementById('username-error').textContent = data.username_error;
                document.getElementById('username-error').classList.remove('hidden');
                document.getElementById('password-error').textContent = data.password_error;
                document.getElementById('password-error').classList.remove('hidden');
            }
        });
    </script>
</body>
</html>


This code uses Tailwind CSS to create a premium-looking login page with a glassmorphic layout, gradients, and a form for username and password input. The form uses standard HTML input pattern validator to support Arabic and Latin characters. The AJAX JavaScript code uses the Fetch API to submit the credentials to the backend PHP script and handle the response or error alerts dynamically. The code also includes a direct link to the register.php page.