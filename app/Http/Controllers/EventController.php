<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Category;
use App\Models\Event;

class EventController extends Controller
{
   public function index(Request $request)
{
    $events = Event::with('category')
        ->when($request->category_id, function ($query, $id) {
            $query->where('category_id', $id);
        })
        ->orderBy('event_date')
        ->get();

    $categories = Category::orderBy('name')->get();

    return view('events.index', compact('events', 'categories'));
}

    public function create()
    {
        $event = new Event;
        $categories = Category::orderBy('name')->get();

        return view('events.create', compact('event', 'categories'));
    }

    public function store(StoreEventRequest $request)
    {
        Event::create($request->validated());

        return redirect()->route('events.index')->with('success', 'Event added.');
    }

    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $categories = Category::orderBy('name')->get();

        return view('events.edit', compact('event', 'categories'));
    }

    public function update(UpdateEventRequest $request, Event $event)
    {
        $event->update($request->validated());

        return redirect()->route('events.index')->with('success', 'Event updated.');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted.');
    }
}