<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = Teacher::with('user');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->boolean('all')) {
            return response()->json(['success' => true, 'data' => $query->get()]);
        }

        $teachers = $query->paginate($request->get('per_page', 15));
        return response()->json(['success' => true, 'data' => $teachers]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150', // name for user account
            'email' => 'required|email|unique:users,email',
            'username' => 'nullable|string|unique:users,username',
            'password' => 'required|string|min:6',
            'nip' => 'nullable|string|max:50|unique:teachers,nip',
            'full_name' => 'required|string|max:150',
            'gender' => 'required|in:L,P',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:30',
        ]);

        return DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'username' => $validated['username'] ?? null,
                'password' => Hash::make($validated['password']),
                'role' => 'teacher',
            ]);

            $teacher = Teacher::create([
                'user_id' => $user->id,
                'nip' => $validated['nip'] ?? null,
                'full_name' => $validated['full_name'],
                'gender' => $validated['gender'],
                'address' => $validated['address'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'],
            ]);

            $teacher->load('user');
            return response()->json(['success' => true, 'message' => 'Data guru & akun berhasil dibuat.', 'data' => $teacher], 201);
        });
    }

    public function show($id)
    {
        $teacher = Teacher::with(['user', 'classSubjects.schoolClass', 'classSubjects.subject'])->findOrFail($id);
        return response()->json(['success' => true, 'data' => $teacher]);
    }

    public function update(Request $request, $id)
    {
        $teacher = Teacher::with('user')->findOrFail($id);

        $validated = $request->validate([
            'nip' => 'nullable|string|max:50|unique:teachers,nip,' . $teacher->id,
            'full_name' => 'required|string|max:150',
            'gender' => 'required|in:L,P',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:30',
            'email' => 'required|email|unique:users,email,' . $teacher->user_id,
            'password' => 'nullable|string|min:6',
        ]);

        return DB::transaction(function () use ($teacher, $validated) {
            $teacher->update([
                'nip' => $validated['nip'] ?? null,
                'full_name' => $validated['full_name'],
                'gender' => $validated['gender'],
                'address' => $validated['address'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'],
            ]);

            $userData = [
                'name' => $validated['full_name'],
                'email' => $validated['email'],
            ];

            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $teacher->user->update($userData);

            return response()->json(['success' => true, 'message' => 'Data guru berhasil diperbarui.', 'data' => $teacher->fresh('user')]);
        });
    }

    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $user = $teacher->user;

        DB::transaction(function () use ($teacher, $user) {
            $teacher->delete();
            if ($user) {
                $user->delete();
            }
        });

        return response()->json(['success' => true, 'message' => 'Data guru berhasil dihapus.']);
    }
}
