<?php
session_start();
if (isset($_SESSION['userids'])) {
    header('Location: pages/properties.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Admin Login | Ridhi Sidhi Infra</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;500;600&display=swap">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 20px; font-family: Lexend, sans-serif; color: #5c5e61; background: linear-gradient(rgba(20, 22, 28, .6), rgba(20, 22, 28, .75)), url("../../frontend/assets/images/real28.jfif") center/cover fixed; }
        form { width: 420px; max-width: 100%; padding: 42px 36px; background: #fff; border-radius: 24px; box-shadow: 0 30px 80px rgba(0, 0, 0, .35); }
        small { color: #b85f10; font-weight: 600; letter-spacing: 1px; }
        h1 { margin: 6px 0 4px; color: #2c2e33; font-size: 27px; }
        p { margin: 0 0 24px; }
        label { display: block; margin-bottom: 18px; color: #2c2e33; font-weight: 500; font-size: 14px; }
        input { display: block; width: 100%; margin-top: 7px; padding: 14px 16px; border: 1px solid #d9d9d9; border-radius: 12px; font: inherit; }
        input:focus { border-color: #f1913d; outline: 2px solid #f1913d; }
        .show { display: flex; align-items: center; gap: 8px; font-weight: 400; }
        .show input { width: 18px; height: 18px; margin: 0; accent-color: #f1913d; }
        button { width: 100%; padding: 15px; border: 0; border-radius: 12px; background: #c4650f; color: #fff; font: inherit; font-weight: 600; cursor: pointer; }
        button:hover { background: #a3530b; }
        #error { margin: 0 0 18px; color: #b42318; font-weight: 500; }
        #error:empty { display: none; }
        a { display: block; margin-top: 20px; text-align: center; color: #5c5e61; }
    </style>
</head>
<body>
    <form id="loginForm" method="post">
        <small>RIDHI SIDHI INFRA</small>
        <h1>Admin Login</h1>
        <p>Manage your properties and website.</p>
        <div id="error" role="alert"></div>
        <label>Admin ID<input name="username" autocomplete="username" required autofocus></label>
        <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
        <label class="show"><input type="checkbox" id="show"> Show password</label>
        <button type="submit">Login</button>
        <a href="../../">Back to website</a>
    </form>
    <script>
        const form = document.getElementById('loginForm');
        document.getElementById('show').addEventListener('change', function () {
            form.elements.password.type = this.checked ? 'text' : 'password';
        });
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            const error = document.getElementById('error'), button = form.querySelector('button');
            error.textContent = '';
            button.disabled = true;
            try {
                const answer = await (await fetch('action/login.php', { method: 'POST', body: new FormData(form) })).text();
                if (answer.trim() === 'RU') return location.href = 'pages/properties.php';
                error.textContent = /^(WE|NF)$/.test(answer.trim()) ? 'Wrong ID or password.' : 'Login is not working right now. Please try again.';
            } catch (failure) {
                error.textContent = 'The server did not answer. Please check your connection.';
            }
            button.disabled = false;
        });
    </script>
</body>
</html>
