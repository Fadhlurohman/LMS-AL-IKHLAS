<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ParentModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ParentController extends Controller
{
    public function index(Request $request)
    {
        $query = ParentModel::with(['user', 'students.schoolClass']);

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->boolean('all')) {
            return response()->json(['success' => true, 'data' => $query->get()]);
        }

        $parents = $query->paginate($request->get('per_page', 15));
        return response()->json(['success' => true, 'data' => $parents]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:users,email',
            'username' => 'nullable|string|unique:users,username',
            'password' => 'required|string|min:6',
            'full_name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
            'student_ids' => 'nullable|array',
            'student_ids.*' => 'exists:students,id',
        ]);

        return DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['full_name'],
                'email' => $validated['email'],
                'username' => $validated['username'] ?? null,
                'password' => Hash::make($validated['password']),
                'role' => 'parent',
            ]);

            $parent = ParentModel::create([
                'user_id' => $user->id,
                'full_name' => $validated['full_name'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
            ]);

            if (!empty($validated['student_ids'])) {
                $parent->students()->sync($validated['student_ids']);
            }

            return response()->json(['success' => true, 'message' => 'Data orang tua berhasil disimpan.', 'data' => $parent->load(['user', 'students'])], 201);
        });
    }

    public function show($id)
    {
        $parent = ParentModel::with(['user', 'students.schoolClass'])->findOrFail($id);
        return response()->json(['success' => true, 'data' => $parent]);
    }

    public function update(Request $request, $id)
    {
        $parent = ParentModel::with('user')->findOrFail($id);

        $validated = $request->validate([
            'email' => 'required|email|unique:users,email,' . $parent->user_id,
            'password' => 'nullable|string|min:6',
            'full_name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string',
            'student_ids' => 'nullable|array',
            'student_ids.*' => 'exists:students,id',
        ]);

        return DB::transaction(function () use ($parent, $validated) {
            $parent->update([
                'full_name' => $validated['full_name'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
            ]);

            $userData = [
                'name' => $validated['full_name'],
                'email' => $validated['email'],
            ];

            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $parent->user->update($userData);

            if (isset($validated['student_ids'])) {
                $parent->students()->sync($validated['student_ids']);
            }

            return response()->json(['success' => true, 'message' => 'Data orang tua berhasil diperbarui.', 'data' => $parent->fresh(['user', 'students'])]);
        });
    }

    public function destroy($id)
    {
        $parent = ParentModel::findOrFail($id);
        $user = $parent->user;

        DB::transaction(function () use ($parent, $user) {
            $parent->students()->detach();
            $parent->delete();
            if ($user) {
                $user->delete();
            }
        });

        return response()->json(['success' => true, 'message' => 'Data orang tua berhasil dihapus.']);
    }
}
