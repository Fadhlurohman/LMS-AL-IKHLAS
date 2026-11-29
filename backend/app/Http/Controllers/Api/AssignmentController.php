<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentRecord;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Assignment::with(['schoolClass', 'subject', 'teacher'])
                            ->withCount([
                                'records as total_students',
                                'records as submitted_count' => function ($q) {
                                    $q->where('status', 'sudah_mengumpulkan');
                                }
                            ]);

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

        $assignments = $query->latest('given_date')->paginate($request->get('per_page', 15));
        return response()->json(['success' => true, 'data' => $assignments]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user->isTeacher() && !$user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Hanya guru atau admin yang dapat membuat tugas.'], 403);
        }

        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'given_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:given_date',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:20480',
        ]);

        $teacherId = $user->isTeacher() ? $user->teacher->id : ($validated['teacher_id'] ?? null);

        $attachmentPath = null;
        $attachmentName = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentName = $file->getClientOriginalName();
            $attachmentPath = $file->store('assignments', 'public');
        }

        return DB::transaction(function () use ($validated, $teacherId, $attachmentPath, $attachmentName) {
            $assignment = Assignment::create([
                'class_id' => $validated['class_id'],
                'subject_id' => $validated['subject_id'],
                'teacher_id' => $teacherId,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'given_date' => $validated['given_date'],
                'due_date' => $validated['due_date'],
                'attachment_path' => $attachmentPath,
                'attachment_name' => $attachmentName,
            ]);

            // Inisialisasi record tugas untuk seluruh siswa di kelas tersebut
            $students = Student::where('class_id', $validated['class_id'])->get();
            foreach ($students as $student) {
                AssignmentRecord::create([
                    'assignment_id' => $assignment->id,
                    'student_id' => $student->id,
                    'status' => 'belum_mengumpulkan',
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Tugas berhasil dibuat dan dibagikan ke siswa kelas.',
                'data' => $assignment->load(['schoolClass', 'subject', 'teacher'])
            ], 201);
        });
    }

    public function show(Request $request, $id)
    {
        $user = $request->user();
        $assignment = Assignment::with(['schoolClass', 'subject', 'teacher', 'records.student'])->findOrFail($id);

        if ($user->isParent()) {
            $parent = $user->parent;
            $studentIds = $parent->students()->pluck('students.id')->toArray();
            $assignment->setRelation('records', $assignment->records->whereIn('student_id', $studentIds));
        }

        return response()->json(['success' => true, 'data' => $assignment]);
    }

    public function update(Request $request, $id)
    {
        $user = $request->user();
        $assignment = Assignment::findOrFail($id);

        if ($user->isTeacher() && $assignment->teacher_id !== $user->teacher->id) {
            return response()->json(['success' => false, 'message' => 'Anda tidak berhak mengubah tugas ini.'], 403);
        }

        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'given_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:given_date',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:20480',
        ]);

        if ($request->hasFile('attachment')) {
            if ($assignment->attachment_path && Storage::disk('public')->exists($assignment->attachment_path)) {
                Storage::disk('public')->delete($assignment->attachment_path);
            }
            $file = $request->file('attachment');
            $assignment->attachment_name = $file->getClientOriginalName();
            $assignment->attachment_path = $file->store('assignments', 'public');
        }

        $assignment->class_id = $validated['class_id'];
        $assignment->subject_id = $validated['subject_id'];
        $assignment->title = $validated['title'];
        $assignment->description = $validated['description'] ?? null;
        $assignment->given_date = $validated['given_date'];
        $assignment->due_date = $validated['due_date'];
        $assignment->save();

        return response()->json([
            'success' => true,
            'message' => 'Tugas berhasil diperbarui.',
            'data' => $assignment->fresh(['schoolClass', 'subject', 'teacher'])
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $assignment = Assignment::findOrFail($id);

        if ($user->isTeacher() && $assignment->teacher_id !== $user->teacher->id) {
            return response()->json(['success' => false, 'message' => 'Anda tidak berhak menghapus tugas ini.'], 403);
        }

        if ($assignment->attachment_path && Storage::disk('public')->exists($assignment->attachment_path)) {
            Storage::disk('public')->delete($assignment->attachment_path);
        }

        $assignment->delete();
        return response()->json(['success' => true, 'message' => 'Tugas berhasil dihapus.']);
    }
}
