@extends('layouts.app')

@section('content')
    <h1>Rename category</h1>
    <form action="{{ route('categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        <label class="form-label">Name</label>
        <input name="name" class="form-control mb-2" value="{{ old('name', $category->name) }}">
        @error('name') <div class="text-danger mb-2">{{ $message }}</div> @enderror
        <button class="btn btn-success">Save</button>
    </form>
@endsection