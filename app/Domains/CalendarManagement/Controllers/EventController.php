<?php

namespace App\Domains\CalendarManagement\Controllers;

use App\Domains\CalendarManagement\Models\Event;
use App\Domains\CalendarManagement\Models\EventAttendee;
use App\Domains\CalendarManagement\Requests\EventRequest;
use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $year  = (int) $request->query('year', now()->year);
        $month = (int) $request->query('month', now()->month);

        // 表示する月の情報
        $firstDay   = Carbon::create($year, $month, 1);
        $lastDay    = $firstDay->copy()->endOfMonth();

        // カレンダーグリッド用：月の最初の日の曜日（0=日曜）
        $startDayOfWeek = $firstDay->dayOfWeek; // 0=Sun, 6=Sat

        // この月のイベントを取得（参加者または作成者）
        $userId = Auth::id();
        $events = Event::where(function ($q) use ($userId) {
                $q->where('user_id', $userId)
                  ->orWhereHas('attendees', fn($q2) => $q2->where('user_id', $userId));
            })
            ->whereBetween('start_at', [$firstDay->startOfDay(), $lastDay->endOfDay()])
            ->orderBy('start_at')
            ->get();

        // 日付ごとにイベントをグループ化
        $eventsByDay = [];
        foreach ($events as $event) {
            $day = $event->start_at->day;
            $eventsByDay[$day][] = $event;
        }

        // 前月・次月
        $prevMonth = $firstDay->copy()->subMonth();
        $nextMonth = $firstDay->copy()->addMonth();

        // カレンダーグリッドを生成（6行 x 7列）
        $calendarGrid = [];
        $dayCount = $firstDay->daysInMonth;
        $currentDay = 1;
        $totalCells = 42; // 6週 x 7日

        for ($i = 0; $i < $totalCells; $i++) {
            if ($i < $startDayOfWeek || $currentDay > $dayCount) {
                $calendarGrid[] = null;
            } else {
                $calendarGrid[] = $currentDay;
                $currentDay++;
            }
        }

        return view('domains.calendar.index', compact(
            'year', 'month', 'firstDay', 'calendarGrid',
            'eventsByDay', 'prevMonth', 'nextMonth'
        ));
    }

    public function create()
    {
        $users = User::orderBy('name')->get();
        return view('domains.calendar.create', compact('users'));
    }

    public function store(EventRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $data['all_day'] = $request->boolean('all_day');

        $event = Event::create($data);

        // 作成者を参加者に追加（status=accepted）
        EventAttendee::create([
            'event_id' => $event->id,
            'user_id'  => Auth::id(),
            'status'   => 'accepted',
        ]);

        // 招待された参加者を追加
        $attendees = $request->input('attendees', []);
        foreach ($attendees as $userId) {
            if ($userId != Auth::id()) {
                EventAttendee::create([
                    'event_id' => $event->id,
                    'user_id'  => $userId,
                    'status'   => 'pending',
                ]);
            }
        }

        return redirect()->route('calendar.events.show', $event)
            ->with('success', '予定を作成しました。');
    }

    public function show(Event $event)
    {
        $event->load(['user', 'attendees.user']);
        $userId = Auth::id();
        $myAttendee = $event->attendees->firstWhere('user_id', $userId);
        return view('domains.calendar.show', compact('event', 'myAttendee'));
    }

    public function edit(Event $event)
    {
        $this->authorize('update', $event);
        $users = User::orderBy('name')->get();
        $currentAttendeeIds = $event->attendees->pluck('user_id')->toArray();
        return view('domains.calendar.edit', compact('event', 'users', 'currentAttendeeIds'));
    }

    public function update(EventRequest $request, Event $event)
    {
        $this->authorize('update', $event);

        $data = $request->validated();
        $data['all_day'] = $request->boolean('all_day');
        $event->update($data);

        // 参加者を更新（作成者は除く）
        $attendees = $request->input('attendees', []);
        $keepIds   = collect($attendees)->map(fn($id) => (int) $id)->toArray();

        // 作成者は必ず残す
        $keepIds[] = $event->user_id;

        // 既存の参加者のうち対象外を削除
        $event->attendees()
            ->whereNotIn('user_id', $keepIds)
            ->where('user_id', '!=', $event->user_id)
            ->delete();

        // 新規参加者を追加
        foreach ($attendees as $userId) {
            if ($userId != $event->user_id) {
                EventAttendee::firstOrCreate(
                    ['event_id' => $event->id, 'user_id' => $userId],
                    ['status' => 'pending']
                );
            }
        }

        return redirect()->route('calendar.events.show', $event)
            ->with('success', '予定を更新しました。');
    }

    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);
        $event->delete();

        return redirect()->route('calendar.index')
            ->with('success', '予定を削除しました。');
    }
}
