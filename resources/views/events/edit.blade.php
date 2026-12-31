@extends('layouts.app')

@section('content')
    <h1>Edit event</h1>
    <form action="{{ route('events.update', $event) }}" method="POST">
        @method('PUT')
        @include('events._form')
    </form>
@endsection