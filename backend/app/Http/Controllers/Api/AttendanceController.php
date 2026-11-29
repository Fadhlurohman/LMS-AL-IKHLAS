<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Attendance::with(['student', 'schoolClass', 'teacher']);

        if ($user->isParent()) {
            $parent = $user->parent;
            $studentIds = $parent->students()->pluck('students.id');
            $query->whereIn('student_id', $studentIds);
        }

        if ($request->has('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->has('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->has('date')) {
            $query->where('date', $request->date);
        }

        if ($request->has('month') && $request->has('year')) {
            $query->whereMonth('date', $request->month)->whereYear('date', $request->year);
        }

        $attendances = $query->latest('date')->paginate($request->get('per_page', 50));
        return response()->json(['success' => true, 'data' => $attendances]);
    }

    // Input atau batch update presensi per kelas dan tanggal
    public function batchSave(Request $request)
    {
        $user = $request->user();
        if (!$user->isTeacher() && !$user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Hanya guru atau admin yang dapat menginput presensi.'], 403);
        }

        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'date' => 'required|date',
            'session_name' => 'nullable|string|max:50',
            'attendances' => 'required|array',
            'attendances.*.student_id' => 'required|exists:students,id',
            'attendances.*.status' => 'required|in:hadir,sakit,izin,alpa',
            'attendances.*.notes' => 'nullable|string',
        ]);

        $teacherId = $user->isTeacher() ? $user->teacher->id : null;
        $session = $validated['session_name'] ?? 'Pagi';

        foreach ($validated['attendances'] as $item) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $item['student_id'],
                    'date' => $validated['date'],
                    'session_name' => $session,
                ],
                [
                    'class_id' => $validated['class_id'],
                    'teacher_id' => $teacherId,
                    'status' => $item['status'],
                    'notes' => $item['notes'] ?? null,
                ]
            );
        }

        return response()->json(['success' => true, 'message' => 'Presensi berhasil disimpan.']);
    }

    // Rekap presensi
    public function recap(Request $request)
    {
        $user = $request->user();
        $query = Attendance::query();

        if ($user->isParent()) {
            $studentIds = $user->parent->students()->pluck('students.id');
            $query->whereIn('student_id', $studentIds);
        }

        if ($request->has('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->has('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->has('month') && $request->has('year')) {
            $query->whereMonth('date', $request->month)->whereYear('date', $request->year);
        }

        $recap = [
            'hadir' => (clone $query)->where('status', 'hadir')->count(),
            'sakit' => (clone $query)->where('status', 'sakit')->count(),
            'izin' => (clone $query)->where('status', 'izin')->count(),
            'alpa' => (clone $query)->where('status', 'alpa')->count(),
        ];

        return response()->json(['success' => true, 'data' => $recap]);
    }
}
