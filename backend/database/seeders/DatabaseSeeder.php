<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\ParentModel;
use App\Models\Student;
use App\Models\ClassSubject;
use App\Models\Material;
use App\Models\Assignment;
use App\Models\AssignmentRecord;
use App\Models\Attendance;
use App\Models\Grade;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin Account
        $admin = User::create([
            'name' => 'Administrator MI',
            'username' => 'admin',
            'email' => 'admin@alikhlas.sch.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // 2. Kelas 1 - 6
        $classes = [];
        for ($i = 1; $i <= 6; $i++) {
            $classes[$i] = SchoolClass::create([
                'name' => "Kelas {$i}A",
                'grade_level' => $i,
                'homeroom_teacher_name' => "Wali Kelas {$i}A",
            ]);
        }

        // 3. Mata Pelajaran
        $mapelList = [
            ['name' => 'Al-Qur\'an Hadits', 'code' => 'QH'],
            ['name' => 'Aqidah Akhlak', 'code' => 'AA'],
            ['name' => 'Fikih', 'code' => 'FIQ'],
            ['name' => 'Sejarah Kebudayaan Islam', 'code' => 'SKI'],
            ['name' => 'Bahasa Arab', 'code' => 'BAR'],
            ['name' => 'Bahasa Indonesia', 'code' => 'BIN'],
            ['name' => 'Matematika', 'code' => 'MTK'],
            ['name' => 'Ilmu Pengetahuan Alam', 'code' => 'IPA'],
        ];

        $subjects = [];
        foreach ($mapelList as $m) {
            $subjects[] = Subject::create([
                'name' => $m['name'],
                'code' => $m['code'],
                'description' => "Mata pelajaran kurikulum madrasah {$m['name']}",
            ]);
        }

        // 4. Guru
        $userGuru1 = User::create([
            'name' => 'Ustadz Ahmad Fauzi, S.Pd.I',
            'username' => 'guru_ahmad',
            'email' => 'guru1@alikhlas.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'teacher',
        ]);

        $teacher1 = Teacher::create([
            'user_id' => $userGuru1->id,
            'nip' => '198501102010011001',
            'full_name' => 'Ustadz Ahmad Fauzi, S.Pd.I',
            'gender' => 'L',
            'address' => 'Jl. Pesantren No. 12, Bandung',
            'phone' => '081234567891',
            'email' => 'guru1@alikhlas.sch.id',
        ]);

        $userGuru2 = User::create([
            'name' => 'Ustadzah Siti Maryam, S.Pd',
            'username' => 'guru_siti',
            'email' => 'guru2@alikhlas.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'teacher',
        ]);

        $teacher2 = Teacher::create([
            'user_id' => $userGuru2->id,
            'nip' => '198802202011022002',
            'full_name' => 'Ustadzah Siti Maryam, S.Pd',
            'gender' => 'P',
            'address' => 'Jl. Madrasah Indah No. 5, Bandung',
            'phone' => '081234567892',
            'email' => 'guru2@alikhlas.sch.id',
        ]);

        // Penugasan Guru ke Kelas
        // Guru 1 mengajar Fikih di Kelas 1A & 2A
        ClassSubject::create(['class_id' => $classes[1]->id, 'subject_id' => $subjects[2]->id, 'teacher_id' => $teacher1->id]);
        ClassSubject::create(['class_id' => $classes[2]->id, 'subject_id' => $subjects[2]->id, 'teacher_id' => $teacher1->id]);

        // Guru 2 mengajar Matematika di Kelas 1A
        ClassSubject::create(['class_id' => $classes[1]->id, 'subject_id' => $subjects[6]->id, 'teacher_id' => $teacher2->id]);

        // 5. Orang Tua & Siswa
        $userParent1 = User::create([
            'name' => 'Bapak Hendra Wijaya',
            'username' => 'ortu_hendra',
            'email' => 'ortu1@alikhlas.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'parent',
        ]);

        $parent1 = ParentModel::create([
            'user_id' => $userParent1->id,
            'full_name' => 'Bapak Hendra Wijaya',
            'phone' => '081398765432',
            'address' => 'Komp. Al-Ikhlas No. 44',
        ]);

        $userParent2 = User::create([
            'name' => 'Ibu Nurhayati',
            'username' => 'ortu_nur',
            'email' => 'ortu2@alikhlas.sch.id',
            'password' => Hash::make('password123'),
            'role' => 'parent',
        ]);

        $parent2 = ParentModel::create([
            'user_id' => $userParent2->id,
            'full_name' => 'Ibu Nurhayati',
            'phone' => '081377889900',
            'address' => 'Komp. Graha Indah No. 10',
        ]);

        // Siswa Kelas 1A
        $student1 = Student::create([
            'nis' => '202601001',
            'nisn' => '0012345678',
            'full_name' => 'Muhammad Bilal Wijaya',
            'gender' => 'L',
            'birth_place' => 'Bandung',
            'birth_date' => '2019-05-10',
            'address' => 'Komp. Al-Ikhlas No. 44',
            'class_id' => $classes[1]->id,
        ]);

        $student2 = Student::create([
            'nis' => '202601002',
            'nisn' => '0012345679',
            'full_name' => 'Aisyah Putri Wijaya',
            'gender' => 'P',
            'birth_place' => 'Bandung',
            'birth_date' => '2020-08-15',
            'address' => 'Komp. Al-Ikhlas No. 44',
            'class_id' => $classes[1]->id,
        ]);

        // Siswa untuk Ortu 2
        $student3 = Student::create([
            'nis' => '202601003',
            'nisn' => '0012345680',
            'full_name' => 'Farhan Pratama',
            'gender' => 'L',
            'birth_place' => 'Bandung',
            'birth_date' => '2019-03-22',
            'address' => 'Komp. Graha Indah No. 10',
            'class_id' => $classes[1]->id,
        ]);

        // Hubungkan Ortu dan Siswa
        $parent1->students()->attach([$student1->id, $student2->id], ['relationship_type' => 'Orang Tua']);
        $parent2->students()->attach([$student3->id], ['relationship_type' => 'Ibu']);

        // 6. Contoh Materi
        Material::create([
            'class_id' => $classes[1]->id,
            'subject_id' => $subjects[2]->id, // Fikih
            'teacher_id' => $teacher1->id,
            'title' => 'Pengenalan Thaharah dan Tata Cara Berwudhu',
            'description' => 'Materi rukun wudhu, syarat sah wudhu, dan doa sesudah wudhu untuk siswa kelas 1.',
            'published_at' => now()->toDateString(),
        ]);

        Material::create([
            'class_id' => $classes[1]->id,
            'subject_id' => $subjects[6]->id, // Matematika
            'teacher_id' => $teacher2->id,
            'title' => 'Mengenal Bilangan 1 sampai 20',
            'description' => 'Materi penjumlahan dasar dan pengenalan urutan bilangan.',
            'published_at' => now()->toDateString(),
        ]);

        // 7. Contoh Tugas
        $assignment = Assignment::create([
            'class_id' => $classes[1]->id,
            'subject_id' => $subjects[2]->id,
            'teacher_id' => $teacher1->id,
            'title' => 'Hafalan Doa Sebelum dan Sesudah Wudhu',
            'description' => 'Siswa menyetorkan hafalan doa wudhu langsung kepada Ustadz di depan kelas pada jam pelajaran.',
            'given_date' => now()->subDays(2)->toDateString(),
            'due_date' => now()->addDays(5)->toDateString(),
        ]);

        // Record tugas
        AssignmentRecord::create([
            'assignment_id' => $assignment->id,
            'student_id' => $student1->id,
            'status' => 'sudah_mengumpulkan',
            'submission_date' => now()->toDateString(),
            'score' => 95.00,
            'notes' => 'Bacaan fasih dan lancar.',
        ]);

        AssignmentRecord::create([
            'assignment_id' => $assignment->id,
            'student_id' => $student2->id,
            'status' => 'belum_mengumpulkan',
        ]);

        AssignmentRecord::create([
            'assignment_id' => $assignment->id,
            'student_id' => $student3->id,
            'status' => 'sudah_mengumpulkan',
            'submission_date' => now()->toDateString(),
            'score' => 90.00,
            'notes' => 'Sangat baik.',
        ]);

        // 8. Contoh Presensi
        Attendance::create([
            'student_id' => $student1->id,
            'class_id' => $classes[1]->id,
            'teacher_id' => $teacher1->id,
            'date' => now()->toDateString(),
            'status' => 'hadir',
            'session_name' => 'Pagi',
            'notes' => 'Hadir tepat waktu',
        ]);

        Attendance::create([
            'student_id' => $student2->id,
            'class_id' => $classes[1]->id,
            'teacher_id' => $teacher1->id,
            'date' => now()->toDateString(),
            'status' => 'hadir',
            'session_name' => 'Pagi',
            'notes' => 'Hadir tepat waktu',
        ]);

        Attendance::create([
            'student_id' => $student3->id,
            'class_id' => $classes[1]->id,
            'teacher_id' => $teacher1->id,
            'date' => now()->toDateString(),
            'status' => 'izin',
            'session_name' => 'Pagi',
            'notes' => 'Izin keperluan keluarga',
        ]);

        // 9. Contoh Nilai
        Grade::create([
            'student_id' => $student1->id,
            'class_id' => $classes[1]->id,
            'subject_id' => $subjects[2]->id,
            'teacher_id' => $teacher1->id,
            'category' => 'tugas',
            'assessment_name' => 'Hafalan Doa Wudhu',
            'score' => 95.00,
            'notes' => 'Fasih dan tertib',
        ]);

        Grade::create([
            'student_id' => $student1->id,
            'class_id' => $classes[1]->id,
            'subject_id' => $subjects[2]->id,
            'teacher_id' => $teacher1->id,
            'category' => 'ujian',
            'assessment_name' => 'PTS Fikih Semester 1',
            'score' => 92.50,
            'notes' => 'Luar biasa',
        ]);
    }
}
