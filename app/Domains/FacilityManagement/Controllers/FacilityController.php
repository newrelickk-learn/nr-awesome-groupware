<?php

namespace App\Domains\FacilityManagement\Controllers;

use App\Domains\FacilityManagement\Models\Facility;
use App\Domains\FacilityManagement\Models\FacilityReservation;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::orderBy('name')->get();
        return view('domains.facility.index', compact('facilities'));
    }

    public function create()
    {
        if (! Auth::user()->is_admin) {
            abort(403);
        }
        return view('domains.facility.create');
    }

    public function store(Request $request)
    {
        if (! Auth::user()->is_admin) {
            abort(403);
        }

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'location'    => 'nullable|string|max:255',
            'capacity'    => 'nullable|integer|min:1',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        Facility::create($validated);

        return redirect()->route('facilities.index')->with('success', '施設を追加しました。');
    }

    public function show(Request $request, $id)
    {
        $facility = Facility::findOrFail($id);

        $year  = (int) $request->input('year', now()->year);
        $month = (int) $request->input('month', now()->month);

        $startOfMonth = \Carbon\Carbon::create($year, $month, 1)->startOfMonth();
        $endOfMonth   = $startOfMonth->copy()->endOfMonth();

        $reservations = FacilityReservation::where('facility_id', $facility->id)
            ->where('status', 'confirmed')
            ->whereBetween('start_at', [$startOfMonth, $endOfMonth])
            ->with('user')
            ->orderBy('start_at')
            ->get();

        // カレンダー用: 日付 => 予約リスト
        $calendarData = [];
        foreach ($reservations as $reservation) {
            $day = $reservation->start_at->day;
            $calendarData[$day][] = $reservation;
        }

        $daysInMonth  = $startOfMonth->daysInMonth;
        $firstDayOfWeek = $startOfMonth->dayOfWeek; // 0=日, 6=土

        $prevYear  = $month === 1 ? $year - 1 : $year;
        $prevMonth = $month === 1 ? 12 : $month - 1;
        $nextYear  = $month === 12 ? $year + 1 : $year;
        $nextMonth = $month === 12 ? 1 : $month + 1;

        return view('domains.facility.show', compact(
            'facility', 'reservations', 'calendarData',
            'year', 'month', 'daysInMonth', 'firstDayOfWeek',
            'prevYear', 'prevMonth', 'nextYear', 'nextMonth'
        ));
    }

    public function edit($id)
    {
        if (! Auth::user()->is_admin) {
            abort(403);
        }
        $facility = Facility::findOrFail($id);
        return view('domains.facility.edit', compact('facility'));
    }

    public function update(Request $request, $id)
    {
        if (! Auth::user()->is_admin) {
            abort(403);
        }

        $facility  = Facility::findOrFail($id);
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'location'    => 'nullable|string|max:255',
            'capacity'    => 'nullable|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $facility->update($validated);

        return redirect()->route('facilities.show', $facility->id)->with('success', '施設情報を更新しました。');
    }

    public function destroy($id)
    {
        if (! Auth::user()->is_admin) {
            abort(403);
        }

        $facility = Facility::findOrFail($id);
        $facility->delete();

        return redirect()->route('facilities.index')->with('success', '施設を削除しました。');
    }
}
