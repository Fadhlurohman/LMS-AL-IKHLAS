<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClassSubject;
use Illuminate\Http\Request;

class ClassSubjectController extends Controller
{
    public function index(Request $request)
    {
        $query = ClassSubject::with(['schoolClass', 'subject', 'teacher']);

        if ($request->has('teacher_id')) {
            $query->where('teacher_id', $request->teacher_id);
        }

        if ($request->has('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        return response()->json(['success' => true, 'data' => $query->get()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
        ]);

        $exists = ClassSubject::where($validated)->first();
        if ($exists) {
            return response()->json(['success' => false, 'message' => 'Penugasan guru ini sudah ada di kelas dan mata pelajaran tersebut.'], 422);
        }

        $classSubject = ClassSubject::create($validated);
        return response()->json([
            'success' => true,
            'message' => 'Penugasan guru berhasil ditambahkan.',
            'data' => $classSubject->load(['schoolClass', 'subject', 'teacher'])
        ], 201);
    }

    public function destroy($id)
    {
        $classSubject = ClassSubject::findOrFail($id);
        $classSubject->delete();
        return response()->json(['success' => true, 'message' => 'Penugasan berhasil dihapus.']);
    }
}
