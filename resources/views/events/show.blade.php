@extends('layouts.app')

@section('content')
    <h1>{{ $event->title }}</h1>
    <p>Category: {{ $event->category->name }}</p>
    <p>Date: {{ $event->event_date->format('Y-m-d') }}</p>
    <p>Location: {{ $event->location }}</p>
    <p>Seats: {{ $event->seats }}</p>
    <p>Description: {{ $event->description }}</p>
    <a href="{{ route('events.index') }}">Back</a>
@endsection