<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='utf-8'>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    
    @vite([
        'resources/css/login.css',
        'resources/js/login.js'
    ])
    <title>Page Title</title>
</head>
<body>
    <h1>Iniciar sesión</h1>

    <form id="formLogin">
        <label for="email">Email</label>
        <input type="email" id="email" required>
        <br>
        <label for="password">Password</label>
        <input type="password" id="password" required>
        <br>
        <button type="submit" id="btnLogin">Login</button>
        <p id="mensaje"></p>
    </form>
</body>
</html>