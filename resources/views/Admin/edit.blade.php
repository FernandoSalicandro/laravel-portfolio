@extends('Layouts.master')
@section('pagetitle', 'Create')

@section('content')
<div class="container">
    <form action="{{route('projects.update', $project->id)}}" method='POST' class="border rounded p-3">
        @csrf
        @method('PUT')
        <div class="form-group mb-3">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" placeholder="Write title" value='{{$project->title}}'>
        </div>
        <div class="form-group mb-3">
            <label for="description">Description</label>
            <input type="text" name="description" id="description" class="form-control" placeholder="Write description" value='{{$project->description}}'>
        </div>
        <div class="form-group mb-3">
            <label for="url">Url</label>
            <input type="text" name="url" id="url" class="form-control" placeholder="Write url" value='{{$project->url}}'>
        </div>
        <div class="form-group mb-3">
            <label for="type">Type</label>
            <select name="type" id="type" class='form-control'>
                @foreach($types as $type)
                    <option value="{{$type->id}}" {{ $project->type_id == $type->id ? 'selected' : ''}}>{{$type->name}}</option>
                @endforeach
            </select>
        </div>

         <div class="form-group mb-3">
            @foreach($technologies as $technology)
                <div class="form-check">
                    <input 
                        class="form-check-input" 
                        type="checkbox" 
                        name="technologies[]" 
                        value="{{ $technology->id }}"
                        {{$project->technologies->contains($technology->id) ? 'checked' : ''}}
                    >
                    <label class="form-check-label">
                        {{ $technology->name }}
                    </label>
                </div>
            @endforeach
        </div>
        <button type="submit" class="btn btn-outline-warning my-3">Save</button>
    </form>
</div>
@endsection