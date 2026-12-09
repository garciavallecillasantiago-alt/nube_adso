@extends('projects.layout')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h1 class="h2 fw-bold mb-1">Proyectos formativos</h1>
        <p class="text-secondary mb-0">{{ $projects->count() }} proyectos registrados</p>
    </div>
    <a href="{{ route('projects.create') }}" class="btn btn-primary px-4 py-2">
        + Registrar proyecto
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Responsable</th>
                        <th>Estado</th>
                        <th class="pe-4 text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                    <tr>
                        <td class="ps-4 text-secondary">#{{ $project->id }}</td>
                        <td class="fw-semibold">{{ $project->name }}</td>
                        <td style="min-width: 240px;">{{ $project->description }}</td>
                        <td>{{ $project->owner }}</td>
                        <td>
                            @php
                                $badge = match ($project->status) {
                                    'Terminado' => 'success',
                                    'En revisión' => 'warning',
                                    default => 'primary',
                                };
                            @endphp
                            <span class="badge text-bg-{{ $badge }}">{{ $project->status }}</span>
                        </td>
                        <td class="pe-4 text-end text-nowrap">
                            <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-primary me-1">
                                Editar
                            </a>
                            <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('¿Eliminar este proyecto?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-secondary py-5">
                            No hay proyectos registrados.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection