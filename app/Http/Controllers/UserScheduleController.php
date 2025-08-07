<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdminSchedule;

class UserScheduleController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->query('date') ?? now()->toDateString();

        // Cerco il record esistente
        $schedule = AdminSchedule::where('date', $date)->first();

        // Se non esiste, creo un oggetto fittizio (ma NON salvo)
        if (!$schedule) {
            $schedule = new AdminSchedule([
                'date' => $date,
                'data' => [],
            ]);
        }

        return view('user.schedule', [
            'date' => $date,
            'schedule' => $schedule,
        ]);
    }
}