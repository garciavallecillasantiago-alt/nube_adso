<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Proyecto</title>
    <style>
        body { font-family: Arial; padding: 30px; background: #f4f7f6; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 8px; }
        input, textarea { width: 100%; padding: 8px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #198754; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Registrar Proyecto</h1>
        <form action="{{ route('projects.store') }}" method="POST">
            @csrf
            <label>Nombre del Proyecto:</label>
            <input type="text" name="name" required>

            <label>Descripción:</label>
            <textarea name="description" rows="4" required></textarea>

            <label>Responsable:</label>
            <input type="text" name="owner" required>

            <button type="submit">Guardar Proyecto</button>
            <a href="{{ route('projects.index') }}">Cancelar</a>
        </form>
    </div>
</body>
</html>