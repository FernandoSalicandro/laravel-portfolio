@extends('Layouts.master')
@section('pagetitle', 'Index')

@section('content')
    <div class="container page-container">
        <h2 class="mb-4">Progetti</h2>
        <table class="table table-hover table-bordered shadow-sm rounded">
            <thead class="table-dark">
                <tr>
                    <th>Nome</th>
                    <th>Descrizione</th>
                    <th>Azioni</th>
                </tr>
            </thead>
            <tbody>
                @foreach($projects as $project)
                    <tr>
                        <td class="align-middle">{{ $project->title }}</td>
                        <td class="align-middle">{{ $project->description }}</td>
                        <td class="align-middle">
                            <div class="d-flex justify-content">
                                <a href="{{ route('projects.show', $project->id) }}" class="btn btn-info btn-sm me-1">Details</a>
                            <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-warning btn-sm me-1">Edit</a>
                            <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>  
                            </div>
                          
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection