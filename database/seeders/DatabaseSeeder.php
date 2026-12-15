<?php

namespace Database\Seeders;

use App\Models\Delay;
use App\Models\Grade;
use App\Models\Schedule;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\User;
use App\Models\UserSchool;
use App\Models\UserSubject;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- Schools ---
        $school1 = School::create(['name' => 'Riga Secondary School No. 1']);
        $school2 = School::create(['name' => 'Riga State Gymnasium No. 2']);
        $schools = [$school1, $school2];

        // --- Subjects ---
        $subjects = [
            'Mathematics', 'Physics', 'Chemistry',
            'Biology', 'History', 'English',
        ];
        $subjectModels = [];
        foreach ($subjects as $s) {
            $subjectModels[] = Subject::create(['subject' => $s]);
        }
        $admin1 = $this->makeUser('Anna', 'Ozola', 'A_Ozola@gmail.com', 'Admin', 'AnnaTheAdmin');
        $admin2 = $this->makeUser('Janis', 'Berzins', 'J_Berzins@gmail.com', 'Admin', 'JanisTheAdmin');
        $teachers1 = [
            $this->makeUser('Dave', 'Brown', 'D_Brown@gmail.com', 'Teacher', 'DaveTheTeacher'),
            $this->makeUser('Linda', 'Kalnina', 'L_Kalnina@gmail.com', 'Teacher', 'LindaTheTeacher'),
        ];
        $teachers2 = [
            $this->makeUser('Peteris', 'Ozols', 'P_Ozols@gmail.com', 'Teacher', 'PeterisTheTeacher'),
            $this->makeUser('Ilze', 'Liepa', 'I_Liepa@gmail.com', 'Teacher', 'IlzeTheTeacher'),
        ];
        $students1 = [
            $this->makeUser('Tommy', 'Grass', 'xxTommyx@gmail.com', 'Student', 'TommyTheGoat'),
            $this->makeUser('Laura', 'Egle', 'L_Egle@gmail.com', 'Student', 'LauraTheStudent'),
            $this->makeUser('Kristaps', 'Abols', 'K_Abols@gmail.com', 'Student', 'KristapsTheStudent'),
            $this->makeUser('Zane', 'Vitola', 'Z_Vitola@gmail.com', 'Student', 'ZaneTheStudent'),
        ];
        $students2 = [
            $this->makeUser('Martins', 'Krumins', 'M_Krumins@gmail.com', 'Student', 'MartinsTheStudent'),
            $this->makeUser('Elina', 'Zarina', 'E_Zarina@gmail.com', 'Student', 'ElinaTheStudent'),
            $this->makeUser('Arturs', 'Lacis', 'A_Lacis@gmail.com', 'Student', 'ArtursTheStudent'),
            $this->makeUser('Ieva', 'Jansone', 'I_Jansone@gmail.com', 'Student', 'IevaTheStudent'),
        ];
        $this->attachToSchool($admin1, $school1);
        $this->attachToSchool($admin2, $school2);

        foreach ($teachers1 as $t) {
            $this->attachToSchool($t, $school1);
        }
        foreach ($teachers2 as $t) {
            $this->attachToSchool($t, $school2);
        }
        foreach ($students1 as $s) {
            $this->attachToSchool($s, $school1);
        }
        foreach ($students2 as $s) {
            $this->attachToSchool($s, $school2);
        }
        $class1A = SchoolClass::create(['class' => '10A', 'school_id' => $school1->id]);
        $class1B = SchoolClass::create(['class' => '10B', 'school_id' => $school1->id]);
        $class2A = SchoolClass::create(['class' => '11A', 'school_id' => $school2->id]);
        $class2B = SchoolClass::create(['class' => '11B', 'school_id' => $school2->id]);

        DB::table('school_class_user')->insert([
            ['school_class_id' => $class1A->id, 'user_id' => $students1[0]->id],
            ['school_class_id' => $class1A->id, 'user_id' => $students1[1]->id],
            ['school_class_id' => $class1B->id, 'user_id' => $students1[2]->id],
            ['school_class_id' => $class1B->id, 'user_id' => $students1[3]->id],
            ['school_class_id' => $class2A->id, 'user_id' => $students2[0]->id],
            ['school_class_id' => $class2A->id, 'user_id' => $students2[1]->id],
            ['school_class_id' => $class2B->id, 'user_id' => $students2[2]->id],
            ['school_class_id' => $class2B->id, 'user_id' => $students2[3]->id],
        ]);
        $us1 = $this->assignTeacherSubject($teachers1[0], $subjectModels[0], $school1); // Math
        $us2 = $this->assignTeacherSubject($teachers1[0], $subjectModels[1], $school1); // Physics
        $us3 = $this->assignTeacherSubject($teachers1[1], $subjectModels[2], $school1); // Chemistry
        $us4 = $this->assignTeacherSubject($teachers1[1], $subjectModels[3], $school1); // Biology
        $us5 = $this->assignTeacherSubject($teachers2[0], $subjectModels[4], $school2); // History
        $us6 = $this->assignTeacherSubject($teachers2[0], $subjectModels[5], $school2); // English
        $us7 = $this->assignTeacherSubject($teachers2[1], $subjectModels[0], $school2); // Math
        $us8 = $this->assignTeacherSubject($teachers2[1], $subjectModels[1], $school2); // Physics

        $classSchedules = [
            [$class1A, [$us1, $us2, $us3, $us4]],
            [$class1B, [$us3, $us4]],
            [$class2A, [$us5, $us6]],
            [$class2B, [$us7, $us8]],
        ];
        foreach ($students1 as $student) {
            foreach ([$subjectModels[0], $subjectModels[1], $subjectModels[2], $subjectModels[3]] as $subj) {
                Grade::create([
                    'grade' => rand(4, 10),
                    'subject_id' => $subj->id,
                    'user_id' => $student->id,
                ]);
            }
        }
        foreach ($students2 as $student) {
            foreach ([$subjectModels[4], $subjectModels[5], $subjectModels[0], $subjectModels[1]] as $subj) {
                Grade::create([
                    'grade' => rand(4, 10),
                    'subject_id' => $subj->id,
                    'user_id' => $student->id,
                ]);
            }
        }

        // --- Schedules ---
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        foreach ($classSchedules as [$schoolClass, $userSubjects]) {
            foreach ($days as $day) {
                foreach ($userSubjects as $index => $userSubject) {
                    Schedule::create([
                        'day' => $day,
                        'lesson_number' => $index + 1,
                        'user_subject_id' => $userSubject->id,
                        'school_id' => $userSubject->school_id,
                        'school_class_id' => $schoolClass->id,
                    ]);
                }
            }
        }
        $delayed = [$students1[0], $students1[2], $students2[1]];
        foreach ($delayed as $student) {
            Delay::create([
                'user_id' => $student->id,
                'subject_id' => $subjectModels[array_rand($subjectModels)]->id,
            ]);
        }
    }

    private function makeUser(string $name, string $surname, string $email, string $role, string $password): User
    {
        return User::create(compact('name', 'surname', 'email', 'role', 'password'));
    }

    private function attachToSchool(User $user, School $school): void
    {
        UserSchool::create(['user_id' => $user->id, 'school_id' => $school->id]);
    }

    private function assignTeacherSubject(User $teacher, Subject $subject, School $school): UserSubject
    {
        return UserSubject::create([
            'user_id' => $teacher->id,
            'subject_id' => $subject->id,
            'school_id' => $school->id,
        ]);
    }
}
