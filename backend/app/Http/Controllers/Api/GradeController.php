<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Grade::with(['student', 'schoolClass', 'subject', 'teacher']);

        if ($user->isTeacher()) {
            $teacher = $user->teacher;
            $query->where('teacher_id', $teacher->id);
        } elseif ($user->isParent()) {
            $parent = $user->parent;
            $studentIds = $parent->students()->pluck('students.id');
            $query->whereIn('student_id', $studentIds);
        }

        if ($request->has('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->has('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->has('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        $grades = $query->latest()->paginate($request->get('per_page', 30));
        return response()->json(['success' => true, 'data' => $grades]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user->isTeacher() && !$user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Hanya guru yang dapat menginput nilai.'], 403);
        }

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'category' => 'required|in:tugas,ujian,lainnya',
            'assessment_name' => 'nullable|string|max:150',
            'score' => 'required|numeric|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        $teacherId = $user->isTeacher() ? $user->teacher->id : null;

        $grade = Grade::create([
            'student_id' => $validated['student_id'],
            'class_id' => $validated['class_id'],
            'subject_id' => $validated['subject_id'],
            'teacher_id' => $teacherId,
            'category' => $validated['category'],
            'assessment_name' => $validated['assessment_name'] ?? null,
            'score' => $validated['score'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json(['success' => true, 'message' => 'Nilai berhasil disimpan.', 'data' => $grade->load(['student', 'subject'])], 201);
    }

    public function update(Request $request, $id)
    {
        $user = $request->user();
        $grade = Grade::findOrFail($id);

        if ($user->isTeacher() && $grade->teacher_id !== $user->teacher->id) {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki hak mengubah nilai ini.'], 403);
        }

        $validated = $request->validate([
            'category' => 'required|in:tugas,ujian,lainnya',
            'assessment_name' => 'nullable|string|max:150',
            'score' => 'required|numeric|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        $grade->update($validated);

        return response()->json(['success' => true, 'message' => 'Nilai berhasil diperbarui.', 'data' => $grade->fresh(['student', 'subject'])]);
    }

    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $grade = Grade::findOrFail($id);

        if ($user->isTeacher() && $grade->teacher_id !== $user->teacher->id) {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki hak menghapus nilai ini.'], 403);
        }

        $grade->delete();
        return response()->json(['success' => true, 'message' => 'Nilai berhasil dihapus.']);
    }
}
