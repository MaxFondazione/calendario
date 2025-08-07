<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdminSchedule;

class AdminScheduleController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->query('date') ?? now()->toDateString();

        $schedule = AdminSchedule::where('date', $date)->first();

        if (!$schedule) {
            $schedule = AdminSchedule::create([
                'date' => $date,
                'data' => [], // <-- array, NON json_encode
            ]);
        }

        // Laravel effettua il cast automatico se presente nel model
        return view('admin.schedule', [
            'date' => $date,
            'schedule' => $schedule,
        ]);
    }

    public function save(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'data' => 'required|array',
        ]);

        $schedule = AdminSchedule::firstOrNew(['date' => $request->date]);
        $schedule->data = $request->data; // <-- salva come array
        $schedule->save();

        return response()->json(['message' => 'Dati salvati con successo!']);
    }
}