<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Proyecto</title>
    <style>
        body { font-family: Arial; padding: 30px; background: #f4f7f6; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 8px; }
        input, textarea, select { width: 100%; padding: 8px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { background: #0d6efd; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Editar Proyecto</h1>
        <form action="{{ route('projects.update', $project) }}" method="POST">
            @csrf
            @method('PUT')
            
            <label>Nombre del Proyecto:</label>
            <input type="text" name="name" value="{{ $project->name }}" required>

            <label>Descripción:</label>
            <textarea name="description" rows="4" required>{{ $project->description }}</textarea>

            <label>Responsable:</label>
            <input type="text" name="owner" value="{{ $project->owner }}" required>

            <label>Estado:</label>
            <select name="status" required>
                <option value="En desarrollo" {{ $project->status == 'En desarrollo' ? 'selected' : '' }}>En desarrollo</option>
                <option value="Finalizado" {{ $project->status == 'Finalizado' ? 'selected' : '' }}>Finalizado</option>
                <option value="Pendiente" {{ $project->status == 'Pendiente' ? 'selected' : '' }}>Pendiente</option>
            </select>

            <button type="submit">Actualizar Proyecto</button>
            <a href="{{ route('projects.index') }}">Cancelar</a>
        </form>
    </div>
</body>
</html>