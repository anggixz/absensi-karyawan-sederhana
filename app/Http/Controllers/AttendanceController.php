<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $employees = Employee::orderBy('employee_code')->get();
        $sites = Employee::select('site')->distinct()->orderBy('site')->pluck('site');

        $attendances = Attendance::with('employee')
            ->when($request->filled('date'), function ($query) use ($request) {
                $query->whereDate('attendance_date', $request->date);
            })
            ->when($request->filled('site'), function ($query) use ($request) {
                $query->whereHas('employee', function ($q) use ($request) {
                    $q->where('site', $request->site);
                });
            })
            ->orderByDesc('attendance_date')
            ->orderByDesc('clock_in')
            ->get();

        return view('attendance', compact('employees', 'sites', 'attendances'));
    }

    public function clockIn(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
        ], [
            'employee_id.required' => 'Silakan pilih karyawan terlebih dahulu.',
            'employee_id.exists' => 'Data karyawan tidak ditemukan.',
        ]);

        $today = now()->toDateString();

        $alreadyClockedIn = Attendance::where('employee_id', $validated['employee_id'])
            ->whereDate('attendance_date', $today)
            ->exists();

        if ($alreadyClockedIn) {
            return back()->withInput()->with('error', 'Karyawan sudah melakukan absen masuk hari ini.');
        }

        Attendance::create([
            'employee_id' => $validated['employee_id'],
            'attendance_date' => $today,
            'clock_in' => now()->format('H:i:s'),
        ]);

        return back()->with('success', 'Absen masuk berhasil dicatat pada ' . now()->format('H:i:s') . '.');
    }

    public function clockOut(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
        ], [
            'employee_id.required' => 'Silakan pilih karyawan terlebih dahulu.',
            'employee_id.exists' => 'Data karyawan tidak ditemukan.',
        ]);

        $today = now()->toDateString();

        $attendance = Attendance::where('employee_id', $validated['employee_id'])
            ->whereDate('attendance_date', $today)
            ->first();

        if (! $attendance) {
            return back()->withInput()->with('error', 'Tidak dapat absen pulang sebelum melakukan absen masuk hari ini.');
        }

        if ($attendance->clock_out) {
            return back()->withInput()->with('error', 'Karyawan sudah melakukan absen pulang hari ini.');
        }

        $attendance->update([
            'clock_out' => now()->format('H:i:s'),
        ]);

        return back()->with('success', 'Absen pulang berhasil dicatat pada ' . now()->format('H:i:s') . '.');
    }
}

// Made with <3 by Anggixz