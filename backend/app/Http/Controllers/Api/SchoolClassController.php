<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    public function index(Request $request)
    {
        $query = SchoolClass::withCount('students');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }

        if ($request->boolean('all')) {
            return response()->json(['success' => true, 'data' => $query->get()]);
        }

        $classes = $query->paginate($request->get('per_page', 15));
        return response()->json(['success' => true, 'data' => $classes]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'grade_level' => 'required|integer|min:1|max:6',
            'homeroom_teacher_name' => 'nullable|string|max:150',
        ]);

        $class = SchoolClass::create($validated);
        return response()->json(['success' => true, 'message' => 'Kelas berhasil ditambahkan.', 'data' => $class], 201);
    }

    public function show($id)
    {
        $class = SchoolClass::with(['students', 'classSubjects.teacher', 'classSubjects.subject'])->findOrFail($id);
        return response()->json(['success' => true, 'data' => $class]);
    }

    public function update(Request $request, $id)
    {
        $class = SchoolClass::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'grade_level' => 'required|integer|min:1|max:6',
            'homeroom_teacher_name' => 'nullable|string|max:150',
        ]);

        $class->update($validated);
        return response()->json(['success' => true, 'message' => 'Kelas berhasil diperbarui.', 'data' => $class]);
    }

    public function destroy($id)
    {
        $class = SchoolClass::findOrFail($id);
        $class->delete();
        return response()->json(['success' => true, 'message' => 'Kelas berhasil dihapus.']);
    }
}
