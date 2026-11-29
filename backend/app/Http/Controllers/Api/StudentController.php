<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with(['schoolClass', 'parents']);

        if ($request->has('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        if ($request->boolean('all')) {
            return response()->json(['success' => true, 'data' => $query->get()]);
        }

        $students = $query->paginate($request->get('per_page', 15));
        return response()->json(['success' => true, 'data' => $students]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|string|max:50|unique:students,nis',
            'nisn' => 'nullable|string|max:50|unique:students,nisn',
            'full_name' => 'required|string|max:150',
            'gender' => 'required|in:L,P',
            'birth_place' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string',
            'class_id' => 'nullable|exists:classes,id',
            'parent_ids' => 'nullable|array',
            'parent_ids.*' => 'exists:parents,id',
        ]);

        $student = Student::create($validated);

        if (!empty($validated['parent_ids'])) {
            $student->parents()->sync($validated['parent_ids']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data siswa berhasil ditambahkan.',
            'data' => $student->load(['schoolClass', 'parents'])
        ], 201);
    }

    public function show($id)
    {
        $student = Student::with(['schoolClass', 'parents', 'attendances', 'grades.subject', 'assignmentRecords.assignment'])->findOrFail($id);
        return response()->json(['success' => true, 'data' => $student]);
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'nis' => 'required|string|max:50|unique:students,nis,' . $student->id,
            'nisn' => 'nullable|string|max:50|unique:students,nisn,' . $student->id,
            'full_name' => 'required|string|max:150',
            'gender' => 'required|in:L,P',
            'birth_place' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string',
            'class_id' => 'nullable|exists:classes,id',
            'parent_ids' => 'nullable|array',
            'parent_ids.*' => 'exists:parents,id',
        ]);

        $student->update($validated);

        if (isset($validated['parent_ids'])) {
            $student->parents()->sync($validated['parent_ids']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data siswa berhasil diperbarui.',
            'data' => $student->fresh(['schoolClass', 'parents'])
        ]);
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->parents()->detach();
        $student->delete();
        return response()->json(['success' => true, 'message' => 'Data siswa berhasil dihapus.']);
    }
}
