<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AssignmentRecord;
use Illuminate\Http\Request;

class AssignmentRecordController extends Controller
{
    // Update status pengumpulan atau nilai siswa pada suatu tugas oleh guru
    public function update(Request $request, $id)
    {
        $user = $request->user();
        if (!$user->isTeacher() && !$user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Hanya guru yang dapat mencatat pengumpulan tugas.'], 403);
        }

        $record = AssignmentRecord::with('assignment')->findOrFail($id);

        if ($user->isTeacher() && $record->assignment->teacher_id !== $user->teacher->id) {
            return response()->json(['success' => false, 'message' => 'Anda tidak memiliki hak mengelola tugas ini.'], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:belum_mengumpulkan,sudah_mengumpulkan',
            'submission_date' => 'nullable|date',
            'score' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        if ($validated['status'] === 'sudah_mengumpulkan' && empty($validated['submission_date'])) {
            $validated['submission_date'] = now()->toDateString();
        } elseif ($validated['status'] === 'belum_mengumpulkan') {
            $validated['submission_date'] = null;
        }

        $record->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Status pengumpulan tugas siswa berhasil diperbarui.',
            'data' => $record->fresh('student')
        ]);
    }

    // Bulk update pengumpulan tugas
    public function batchUpdate(Request $request)
    {
        $user = $request->user();
        if (!$user->isTeacher() && !$user->isAdmin()) {
            return response()->json(['success' => false, 'message' => 'Hanya guru yang dapat mencatat pengumpulan tugas.'], 403);
        }

        $validated = $request->validate([
            'records' => 'required|array',
            'records.*.id' => 'required|exists:assignment_records,id',
            'records.*.status' => 'required|in:belum_mengumpulkan,sudah_mengumpulkan',
            'records.*.submission_date' => 'nullable|date',
            'records.*.score' => 'nullable|numeric|min:0|max:100',
            'records.*.notes' => 'nullable|string',
        ]);

        foreach ($validated['records'] as $item) {
            $rec = AssignmentRecord::with('assignment')->find($item['id']);
            if ($rec) {
                if ($user->isTeacher() && $rec->assignment->teacher_id !== $user->teacher->id) {
                    continue;
                }
                $rec->update([
                    'status' => $item['status'],
                    'submission_date' => $item['status'] === 'sudah_mengumpulkan' ? ($item['submission_date'] ?? now()->toDateString()) : null,
                    'score' => $item['score'] ?? null,
                    'notes' => $item['notes'] ?? null,
                ]);
            }
        }

        return response()->json(['success' => true, 'message' => 'Seluruh pencatatan tugas berhasil diperbarui.']);
    }
}
