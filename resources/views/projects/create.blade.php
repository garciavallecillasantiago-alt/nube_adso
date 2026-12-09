@extends('projects.layout')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4 p-md-5">
        <h1 class="h3 fw-bold mb-4">Registrar proyecto</h1>
        <form action="{{ route('projects.store') }}" method="POST">
            @csrf
            @include('projects.form')
        </form>
    </div>
</div>
@endsection