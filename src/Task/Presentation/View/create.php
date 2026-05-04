<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Nueva Tarea</title>
</head>
<body>
    <h1>Crear Nueva Tarea</h1>
    <form action="/public/index.php?route=tasks.store" method="POST">
        <div>
            <label for="title">Título de la tarea:</label><br>
            <input type="text" id="title" name="title" required>
        </div>
        <br>
        <div>
            <label for="description">Descripción:</label><br>
            <textarea id="description" name="description" required></textarea>
        </div>
        <br>
        <button type="submit">Guardar Tarea</button>
    </form>
</body>
</html>