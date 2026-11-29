<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Material::with(['schoolClass', 'subject', 'teacher']);

        if ($user->isTeacher()) {
            $teacher = $user->teacher;
            if (!$teacher) {
                return response()->json(['success' => false, 'message' => 'Guru tidak ditemukan.'], 404);
            }
            $query->where('teacher_id', $teacher->id);
        } elseif ($user->isParent()) {
            $parent = $user->parent;
            $classIds = $parent->students()->pluck('class_id')->unique();
            $query->whereIn('class_id', $classIds);
        }

        if ($request->has('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        if ($request->has('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $materials = $query->latest()->paginate($request->get('per_page', 15));
        return response()->json(['success' => true, 'data' => $materials]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user->isTeacher() && !$user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Hanya guru atau admin yang dapat membuat materi.'], 403);
        }

        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,mp4|max:51200', // max 50MB
            'published_at' => 'nullable|date',
        ]);

        $teacherId = $user->isTeacher() ? $user->teacher->id : ($validated['teacher_id'] ?? null);

        $filePath = null;
        $fileName = null;
        $fileType = null;
        $fileSize = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $fileType = $file->getClientOriginalExtension();
            $fileSize = $file->getSize();
            $filePath = $file->store('materials', 'public');
        }

        $material = Material::create([
            'class_id' => $validated['class_id'],
            'subject_id' => $validated['subject_id'],
            'teacher_id' => $teacherId,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_type' => $fileType,
            'file_size' => $fileSize,
            'published_at' => $validated['published_at'] ?? now()->toDateString(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Materi berhasil dibuat.',
            'data' => $material->load(['schoolClass', 'subject', 'teacher'])
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $material = Material::with(['schoolClass', 'subject', 'teacher'])->findOrFail($id);
        return response()->json(['success' => true, 'data' => $material]);
    }

    public function update(Request $request, $id)
    {
        $user = $request->user();
        $material = Material::findOrFail($id);

        if ($user->isTeacher() && $material->teacher_id !== $user->teacher->id) {
            return response()->json(['success' => false, 'message' => 'Anda tidak berhak mengubah materi ini.'], 403);
        }

        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,mp4|max:51200',
            'published_at' => 'nullable|date',
        ]);

        if ($request->hasFile('file')) {
            if ($material->file_path && Storage::disk('public')->exists($material->file_path)) {
                Storage::disk('public')->delete($material->file_path);
            }

            $file = $request->file('file');
            $material->file_name = $file->getClientOriginalName();
            $material->file_type = $file->getClientOriginalExtension();
            $material->file_size = $file->getSize();
            $material->file_path = $file->store('materials', 'public');
        }

        $material->class_id = $validated['class_id'];
        $material->subject_id = $validated['subject_id'];
        $material->title = $validated['title'];
        $material->description = $validated['description'] ?? null;
        if (isset($validated['published_at'])) {
            $material->published_at = $validated['published_at'];
        }
        $material->save();

        return response()->json([
            'success' => true,
            'message' => 'Materi berhasil diperbarui.',
            'data' => $material->fresh(['schoolClass', 'subject', 'teacher'])
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $material = Material::findOrFail($id);

        if ($user->isTeacher() && $material->teacher_id !== $user->teacher->id) {
            return response()->json(['success' => false, 'message' => 'Anda tidak berhak menghapus materi ini.'], 403);
        }

        if ($material->file_path && Storage::disk('public')->exists($material->file_path)) {
            Storage::disk('public')->delete($material->file_path);
        }

        $material->delete();
        return response()->json(['success' => true, 'message' => 'Materi berhasil dihapus.']);
    }
}
