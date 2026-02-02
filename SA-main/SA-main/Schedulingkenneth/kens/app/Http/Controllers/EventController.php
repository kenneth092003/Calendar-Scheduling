<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::all();

        // Return event exactly as in database
        return $events->map(function($e) {
            return [
                'id'     => $e->id,
                'title'  => $e->title,
                'start'  => $e->start,
                'end'    => $e->end,
                'allDay' => (bool)$e->allDay,
            ];
        });
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'  => 'required|string',
            'start'  => 'required|date',
            'end'    => 'nullable|date',
            'allDay' => 'boolean'
        ]);

        $event = Event::create($validated);

        return response()->json([
            'id'     => $event->id,
            'title'  => $event->title,
            'start'  => $event->start,
            'end'    => $event->end,
            'allDay' => (bool)$event->allDay
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $event = Event::find($id);
        if (!$event) return response()->json(['success'=>false], 404);

        $event->start = $request->start;
        $event->end   = $request->end;
        $event->save();

        return response()->json([
            'id'     => $event->id,
            'title'  => $event->title,
            'start'  => $event->start,
            'end'    => $event->end,
            'allDay' => (bool)$event->allDay
        ]);
    }

    public function destroy($id)
    {
        $event = Event::find($id);
        if (!$event) return response()->json(['success'=>false], 404);

        $event->delete();
        return response()->json(['success'=>true]);
    }
}
