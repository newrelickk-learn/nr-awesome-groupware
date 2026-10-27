<?php

namespace App\Domains\CalendarManagement\Controllers;

use App\Domains\CalendarManagement\Models\Event;
use App\Domains\CalendarManagement\Models\EventAttendee;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendeeController extends Controller
{
    public function respond(Request $request, int $eventId)
    {
        $request->validate([
            'status' => ['required', 'in:accepted,declined'],
        ]);

        $event = Event::findOrFail($eventId);

        $attendee = EventAttendee::where('event_id', $event->id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $attendee->update(['status' => $request->input('status')]);

        $message = $request->input('status') === 'accepted' ? '参加を承諾しました。' : '参加を辞退しました。';

        return redirect()->route('calendar.events.show', $event)
            ->with('success', $message);
    }
}
