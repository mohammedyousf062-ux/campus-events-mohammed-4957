@extends('layouts.app')

@section('content')
    <h1>New event</h1>
    <form action="{{ route('events.store') }}" method="POST">
        @include('events._form')
    </form>
@endsection