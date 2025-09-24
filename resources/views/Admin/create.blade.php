@extends('Layouts.master')
@section('pagetitle', 'Create')

@section('content')
<div class="container page-container">
    <form action="{{route('projects.store')}}" method='POST' class="border rounded p-3">
        @csrf
        <div class="form-group mb-3">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" placeholder="Write title">
        </div>
        <div class="form-group mb-3">
            <label for="description">Description</label>
            <input type="text" name="description" id="description" class="form-control" placeholder="Write description">
        </div>
        <div class="form-group mb-3">
            <label for="url">Url</label>
            <input type="text" name="url" id="url" class="form-control" placeholder="Write url">
        </div>
        <div class="form-group mb-3">
            <label for="type">Type</label>
            <select name="type" id="type" class='form-control'>
                @foreach($types as $type)
                    <option value="{{$type->id}}">{{$type->name}}</option>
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
                        
                    >
                    <label class="form-check-label">
                        {{ $technology->name }}
                    </label>
                </div>
            @endforeach
        </div>
        <button type="submit" class="btn btn-outline-success my-3">Create Project</button>
    </form>
</div>
@endsection