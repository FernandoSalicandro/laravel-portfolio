@extends('Layouts.master')
@section('pagetitle', 'Show')

@section('content')
<div class="container page-container">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                {{$project->title}}
            </h3>
        </div>
        <div class="card-body">
            <div class="card-text d-flex flex-column">
                {{$project->description}}

                <small>URL : <a href="{{$project->url}}">{{$project->title}}</a>
                </small>
                <small class="text-muted">Type: {{$project->type->name}}</small>

                <small class="text-muted">Technologies:
                    @foreach($project->technologies as $technology)
                    @if(!empty($technology->name))
                    <span class="badge" style="background-color: {{$technology->color}}">{{$technology->name}}</span>
                    @else 
                    <span class="badge bg-primary">No technology</span>
                    @endif
                    @endforeach

                </small>

            </div>

        </div>
        <div class="card-footer d-flex gap-2">
            <div>
                <a href="{{route('projects.index')}}" class="btn btn-primary">Torna alla lista</a>
            </div>
            <div>
                <a href="{{route('projects.edit', $project->id)}}" class="btn btn-warning">Edit</a>
            </div>


            <form action="{{route('projects.destroy', $project->id)}}" method='POST'>
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>

        </div>
    </div>
</div>