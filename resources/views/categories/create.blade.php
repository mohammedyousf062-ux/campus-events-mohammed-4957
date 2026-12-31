@extends('layouts.app')

@section('content')
    <h1>New category</h1>
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf
        <label class="form-label">Name</label>
        <input name="name" class="form-control mb-2" value="{{ old('name') }}">
        @error('name') <div class="text-danger mb-2">{{ $message }}</div> @enderror
        <button class="btn btn-success">Save</button>
    </form>
@endsection