<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>NUBE-ADSO - Proyectos</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; background: #f4f7f6; }
        .container { max-width: 900px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #0d6efd; color: white; }
        .btn { padding: 10px 15px; background: #0d6efd; color: white; text-decoration: none; border-radius: 5px; display: inline-block; }
        .btn-danger { background: #dc3545; border: none; cursor: pointer; color: white; padding: 5px 10px; border-radius: 3px; }
        .btn-warning { background: #ffc107; color: black; padding: 5px 10px; text-decoration: none; border-radius: 3px;}
    </style>
</head>
<body>
    <div class="container">
        <h1>NUBE-ADSO: Gestión de Proyectos</h1>
        
        @if(session('success'))
            <p style="color: green; font-weight: bold;">{{ session('success') }}</p>
        @endif

        <a href="{{ route('projects.create') }}" class="btn">Registrar Nuevo Proyecto</a>

        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Responsable</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
            @foreach($projects as $project)
            <tr>
                <td>{{ $project->id }}</td>
                <td>{{ $project->name }}</td>
                <td>{{ $project->description }}</td>
                <td>{{ $project->owner }}</td>
                <td>{{ $project->status }}</td>
                <td>
                    <a href="{{ route('projects.edit', $project) }}" class="btn-warning">Editar</a>
                    <form action="{{ route('projects.destroy', $project) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger" onclick="return confirm('¿Seguro de eliminar?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
</body>
</html>