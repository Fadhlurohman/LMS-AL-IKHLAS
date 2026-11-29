<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\ParentModel;
use App\Models\Subject;
use App\Models\Assignment;
use App\Models\Material;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'total_students' => Student::count(),
                    'total_teachers' => Teacher::count(),
                    'total_classes' => SchoolClass::count(),
                    'total_parents' => ParentModel::count(),
                    'total_subjects' => Subject::count(),
                ],
            ]);
        }

        if ($user->isTeacher()) {
            $teacher = $user->teacher;
            if (!$teacher) {
                return response()->json(['success' => false, 'message' => 'Profil guru belum dihubungkan.'], 404);
            }

            $classSubjectIds = $teacher->classSubjects()->pluck('class_id')->unique();
            $myClasses = SchoolClass::whereIn('id', $classSubjectIds)->get();
            $totalStudents = Student::whereIn('class_id', $classSubjectIds)->count();
            $totalAssignments = Assignment::where('teacher_id', $teacher->id)->count();
            $totalMaterials = Material::where('teacher_id', $teacher->id)->count();

            return response()->json([
                'success' => true,
                'data' => [
                    'teacher' => $teacher,
                    'classes_count' => $myClasses->count(),
                    'classes' => $myClasses,
                    'total_students' => $totalStudents,
                    'total_assignments' => $totalAssignments,
                    'total_materials' => $totalMaterials,
                ],
            ]);
        }

        if ($user->isParent()) {
            $parent = $user->parent;
            if (!$parent) {
                return response()->json(['success' => false, 'message' => 'Profil orang tua belum dihubungkan.'], 404);
            }

            $students = $parent->students()->with('schoolClass')->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'parent' => $parent,
                    'students' => $students,
                ],
            ]);
        }

        return response()->json(['success' => false, 'message' => 'Role tidak dikenal.'], 400);
    }
}
