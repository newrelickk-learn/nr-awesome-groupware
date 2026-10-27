<?php

namespace App\Domains\FacilityManagement\Controllers;

use App\Domains\FacilityManagement\Models\Facility;
use App\Domains\FacilityManagement\Models\FacilityReservation;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function create($facilityId)
    {
        $facility = Facility::findOrFail($facilityId);
        return view('domains.facility.reservation-create', compact('facility'));
    }

    public function store(Request $request, $facilityId)
    {
        $facility = Facility::findOrFail($facilityId);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'start_at'    => 'required|date',
            'end_at'      => 'required|date|after:start_at',
            'description' => 'nullable|string',
        ]);

        $start = $validated['start_at'];
        $end   = $validated['end_at'];

        $conflict = FacilityReservation::where('facility_id', $facilityId)
            ->where('status', 'confirmed')
            ->where(function ($q) use ($start, $end) {
                $q->whereBetween('start_at', [$start, $end])
                  ->orWhereBetween('end_at', [$start, $end])
                  ->orWhere(function ($q2) use ($start, $end) {
                      $q2->where('start_at', '<=', $start)->where('end_at', '>=', $end);
                  });
            })->exists();

        if ($conflict) {
            return back()->withErrors(['start_at' => '指定の時間帯はすでに予約が入っています。'])->withInput();
        }

        FacilityReservation::create([
            ...$validated,
            'facility_id' => $facility->id,
            'user_id'     => Auth::id(),
            'status'      => 'confirmed',
        ]);

        return redirect()->route('facilities.show', $facility->id)->with('success', '予約しました。');
    }

    public function destroy($id)
    {
        $reservation = FacilityReservation::findOrFail($id);

        if ($reservation->user_id !== Auth::id() && ! Auth::user()->is_admin) {
            abort(403);
        }

        $facilityId = $reservation->facility_id;
        $reservation->update(['status' => 'cancelled']);

        return redirect()->route('facilities.show', $facilityId)->with('success', '予約をキャンセルしました。');
    }
}
