<!DOCTYPE html>
<html lang='en'>

<head>
    <meta charset='utf-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    @vite([
        'resources/css/usuarios.css',
        'resources/js/pages/usuarios.js'
    ])
    <title>Page Title</title>
</head>

<body>
    <h2>Lista de usuarios</h2>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
            </tr>
        </thead>

        <tbody id="tablaUsuarios">
            
        </tbody>
    </table>

</body>

</html>