<?php

namespace App\Http\Controllers\API;

use App\Models\User;
use App\Models\Event;
use Illuminate\Http\Request;
use App\Models\EventRegistration;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    public function index()
    {
        return Event::all();
    }


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'capacity' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $event = Event::create([
            'title' => $request->title,
            'capacity' => $request->capacity,
            'organizer_id' => Auth::user()->id,
            'description' => $request->description ?? 'Very good event',
            'location' => $request->location,
            'start_date' => date('Y-m-d H:i:s', strtotime($request->start_date)),
            'end_date' => date('Y-m-d H:i:s', strtotime($request->end_date))
        ]);

        return response()->json([
            'message' => 'Event created successfully',
            'event' => $event
        ]);
    }


    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'capacity' => 'required| capacity > 0',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $event = Event::findOrFail($request->id);
        $event->update([
            'title' => $request->title,
            'capacity' => $request->capacity,
            'description' => $request->description,
            'location' => $request->location,
            'start_date' => date('Y-m-d H:i:s', strtotime($request->start_date)),
            'end_date' => date('Y-m-d H:i:s', strtotime($request->end_date))
        ]);

        return response()->json($event, 200);
    }


    public function destroy(Request $request)
    {
        $event = Event::findOrFail($request->id);
        $event->delete();

        return response()->json(null, 204);
    }


    // only for attendees
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_id' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $event = Event::find($request->event_id);
        if (!$event) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        // Check if event has capacity left
        if ($event->capacity <= 0) {
            return response()->json(['message' => 'Event is full'], 400);
        }

        $userData = Auth::user();
        if ($userData->role != 'user') {
            return response()->json(['message' => 'Only users/attendence can register for events'], 403);
        }

        $eventRegistration = EventRegistration::where(['event_id' => $request->event_id, 'user_id' => $userData->id])->first();
        if ($eventRegistration) {
            return response()->json(['message' => 'User already registered for this event'], 409);
        }

        // DB::beginTransaction();

        // try {

        $eventRegistration = EventRegistration::create([
            'event_id' => $request->event_id,
            'user_id' => $userData->id,
            'status' => 'pending'
        ]);

        // Decrease event capacity
        $event->decrement('capacity');

        $data = [
            'event' => $event,
            'user' => $userData,
        ];

        event(new \App\Events\EventRegistered($data));

        return response()->json([
            'message' => 'Registered successfully',
            'registration' => $eventRegistration,
            'remaining_capacity' => $event->capacity
        ], 200);

        // DB::commit();

        //
        // } catch (\Exception $e) {
        //     DB::rollback();

        //     return response()->json(['message' => $e->getMessage()], 500);
        // }
    }
}
