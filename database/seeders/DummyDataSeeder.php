<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AcademicYear;
use App\Models\Subject;
use App\Models\SchoolClass;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Schedule;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Academic Year
        $academicYear = AcademicYear::firstOrCreate(
            ['name' => '2026/2027', 'semester' => 'Ganjil'],
            ['is_active' => true]
        );

        // 2. Subjects
        $math = Subject::firstOrCreate(['name' => 'Matematika', 'code' => 'MTK']);
        $ipa = Subject::firstOrCreate(['name' => 'Ilmu Pengetahuan Alam', 'code' => 'IPA']);
        $bi = Subject::firstOrCreate(['name' => 'Bahasa Indonesia', 'code' => 'BIN']);

        // 3. Classes
        $classA = SchoolClass::firstOrCreate(
            ['name' => '7A', 'academic_year_id' => $academicYear->id]
        );
        $classB = SchoolClass::firstOrCreate(
            ['name' => '7B', 'academic_year_id' => $academicYear->id]
        );

        // 4. Students
        for ($i = 1; $i <= 5; $i++) {
            $user = User::firstOrCreate(
                ['email' => "siswa{$i}a@simsat.sch.id"],
                ['name' => "Siswa 7A - {$i}", 'password' => Hash::make('password123')]
            );
            $user->assignRole('Siswa');
            
            Student::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nis' => "1000{$i}",
                    'nisn' => "001000{$i}",
                    'gender' => 'L',
                    'school_class_id' => $classA->id,
                ]
            );
        }

        for ($i = 1; $i <= 5; $i++) {
            $user = User::firstOrCreate(
                ['email' => "siswa{$i}b@simsat.sch.id"],
                ['name' => "Siswa 7B - {$i}", 'password' => Hash::make('password123')]
            );
            $user->assignRole('Siswa');
            
            Student::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nis' => "2000{$i}",
                    'nisn' => "002000{$i}",
                    'gender' => 'P',
                    'school_class_id' => $classB->id,
                ]
            );
        }

        // 5. Schedules for Guru
        $teacher = Teacher::first(); // The one we created
        if ($teacher) {
            // Monday Schedule
            Schedule::firstOrCreate([
                'teacher_id' => $teacher->id,
                'school_class_id' => $classA->id,
                'subject_id' => $math->id,
                'day' => 'Senin',
                'start_time' => '07:30:00',
                'end_time' => '09:00:00',
            ]);
            
            Schedule::firstOrCreate([
                'teacher_id' => $teacher->id,
                'school_class_id' => $classB->id,
                'subject_id' => $math->id,
                'day' => 'Senin',
                'start_time' => '09:30:00',
                'end_time' => '11:00:00',
            ]);

            // Wednesday Schedule
            Schedule::firstOrCreate([
                'teacher_id' => $teacher->id,
                'school_class_id' => $classA->id,
                'subject_id' => $ipa->id,
                'day' => 'Rabu',
                'start_time' => '07:30:00',
                'end_time' => '09:00:00',
            ]);
        }
    }
}
