<?php

namespace Tests\Feature;

use App\Exports\GradesExport;
use App\Models\Agenda;
use App\Models\Assignment;
use App\Models\ClassSchedule;
use App\Models\Material;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\SchoolClass;
use App\Models\Submission;
use App\Models\User;
use Database\Seeders\TeacherSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk()->assertSee('EngLearn');
    }

    public function test_student_can_register_and_login(): void
    {
        $this->post('/register', [
            'name' => 'Siswa Test',
            'email' => 'siswa@test.com',
            'nis_nip' => 'NIS-100',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect('/siswa/dashboard');

        $this->assertAuthenticated();
    }

    public function test_guests_are_redirected_to_login_for_dashboards(): void
    {
        $this->get('/guru/dashboard')->assertRedirect(route('login'));
        $this->get('/siswa/dashboard')->assertRedirect(route('login'));
    }

    public function test_dashboards_are_role_protected(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $teacher = User::factory()->create(['role' => 'teacher']);

        $this->actingAs($student)
            ->get('/guru/dashboard')
            ->assertRedirect(route('siswa.dashboard'))
            ->assertSessionHasErrors('akses');

        $this->actingAs($student)->get('/siswa/dashboard')->assertOk();

        $this->actingAs($teacher)
            ->get('/siswa/dashboard')
            ->assertRedirect(route('guru.dashboard'))
            ->assertSessionHasErrors('akses');

        $this->actingAs($teacher)->get('/guru/dashboard')->assertOk();
    }

    public function test_profile_photo_is_served_after_upload(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['role' => 'student']);

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => '0812345678',
            'photo' => UploadedFile::fake()->image('avatar.jpg', 20, 20),
        ])->assertRedirect();

        $user->refresh();
        $this->assertNotNull($user->photo);
        Storage::disk('public')->assertExists($user->photo);

        $this->actingAs($user)->get(route('profile.photo'))->assertOk();
    }

    public function test_teacher_can_create_assignment(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $class = SchoolClass::create(['name' => 'XI SMK 1', 'teacher_id' => $teacher->id]);

        $this->actingAs($teacher)->post('/guru/assignments', [
            'class_id' => $class->id,
            'title' => 'Writing Task',
            'skill' => 'Writing',
            'instruction' => 'Write a short paragraph.',
            'deadline' => now()->addDay()->format('Y-m-d H:i:s'),
            'weight' => 100,
            'max_attempt' => 1,
        ])->assertRedirect('/guru/assignments');

        $this->assertDatabaseHas('assignments', [
            'title' => 'Writing Task',
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $teacher->id,
            'activity' => 'Membuat tugas: Writing Task',
        ]);
    }

    public function test_quiz_score_is_calculated(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $class = SchoolClass::create(['name' => 'XI SMK 2', 'teacher_id' => $teacher->id]);
        $student = User::factory()->create(['role' => 'student', 'class_id' => $class->id]);
        $quiz = Quiz::create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'title' => 'Listening Quiz',
            'skill' => 'Listening',
            'difficulty' => 'Easy',
            'timer' => 10,
            'schedule_at' => now()->subMinute(),
            'status' => 'published',
        ]);
        $question = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Choose A',
            'option_a' => 'A',
            'option_b' => 'B',
            'option_c' => 'C',
            'option_d' => 'D',
            'answer_key' => 'A',
            'weight' => 1,
        ]);

        $startResponse = $this->actingAs($student)->post('/siswa/quizzes/'.$quiz->id.'/attempt');
        $attempt = QuizAttempt::firstOrFail();

        $startResponse->assertRedirect(route('quiz-attempts.create', [$quiz, $attempt]));
        $this->get(route('quiz-attempts.create', [$quiz, $attempt]))->assertOk();
        $this->post(route('quiz-attempts.store', [$quiz, $attempt]), [
            'answers' => [$question->id => 'A'],
        ])->assertRedirect(route('quiz-attempts.show', $attempt));

        $this->assertDatabaseHas('quiz_attempts', [
            'quiz_id' => $quiz->id,
            'student_id' => $student->id,
            'score' => 100,
            'correct_answers' => 1,
        ]);
    }

    public function test_student_cannot_retake_a_finished_quiz(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $class = SchoolClass::create(['name' => 'Class No Retake', 'teacher_id' => $teacher->id]);
        $student = User::factory()->create(['role' => 'student', 'class_id' => $class->id]);
        $quiz = Quiz::create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'title' => 'One Shot Quiz',
            'skill' => 'Listening',
            'difficulty' => 'Easy',
            'timer' => 10,
            'schedule_at' => now()->subMinute(),
            'status' => 'published',
        ]);
        $question = Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Choose A',
            'option_a' => 'A',
            'option_b' => 'B',
            'option_c' => 'C',
            'option_d' => 'D',
            'answer_key' => 'A',
            'weight' => 1,
        ]);

        $this->actingAs($student)->post(route('quiz-attempts.start', $quiz));
        $attempt = QuizAttempt::firstOrFail();
        $this->post(route('quiz-attempts.store', [$quiz, $attempt]), [
            'answers' => [$question->id => 'A'],
        ])->assertRedirect(route('quiz-attempts.show', $attempt));

        $this->from(route('siswa.quizzes'))
            ->post(route('quiz-attempts.start', $quiz))
            ->assertRedirect(route('siswa.quizzes'))
            ->assertSessionHasErrors('kuis');

        $this->assertSame(1, QuizAttempt::where('quiz_id', $quiz->id)->where('student_id', $student->id)->count());

        $this->actingAs($student)
            ->get(route('siswa.quizzes'))
            ->assertOk()
            ->assertSee('Selesai')
            ->assertDontSee('Mulai Kuis');
    }

    public function test_student_cannot_view_another_students_quiz_result(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $class = SchoolClass::create(['name' => 'Class A', 'teacher_id' => $teacher->id]);
        $student = User::factory()->create(['role' => 'student', 'class_id' => $class->id]);
        $otherStudent = User::factory()->create(['role' => 'student', 'class_id' => $class->id]);
        $quiz = Quiz::create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'title' => 'Quiz',
            'skill' => 'Writing',
            'difficulty' => 'Easy',
            'timer' => 5,
            'schedule_at' => now(),
            'status' => 'published',
        ]);
        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'student_id' => $otherStudent->id,
            'answers' => [],
            'score' => 50,
            'correct_answers' => 1,
            'total_questions' => 2,
            'started_at' => now(),
            'finished_at' => now(),
        ]);

        $this->actingAs($student)->get(route('quiz-attempts.show', $attempt))->assertNotFound();
    }

    public function test_student_can_submit_drive_link_once_and_cannot_submit_both_types(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $class = SchoolClass::create(['name' => 'Class B', 'teacher_id' => $teacher->id]);
        $student = User::factory()->create(['role' => 'student', 'class_id' => $class->id]);
        $assignment = Assignment::create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'title' => 'Essay',
            'instruction' => 'Write an essay.',
            'deadline' => now()->addDay(),
            'weight' => 100,
            'max_attempt' => 1,
        ]);

        $this->actingAs($student);
        $this->post(route('submissions.store', $assignment), [
            'drive_link' => 'https://drive.google.com/file/d/example',
            'file' => UploadedFile::fake()->create('answer.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors(['file', 'drive_link']);

        $this->post(route('submissions.store', $assignment), [
            'drive_link' => 'https://drive.google.com/file/d/example',
        ])->assertRedirect();
        $this->assertDatabaseHas('submissions', [
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
            'drive_link' => 'https://drive.google.com/file/d/example',
        ]);
    }

    public function test_assignment_is_done_after_submitting_and_requires_remedial_to_resubmit(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $class = SchoolClass::create(['name' => 'Class Remedial', 'teacher_id' => $teacher->id]);
        $student = User::factory()->create(['role' => 'student', 'class_id' => $class->id]);
        $assignment = Assignment::create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'title' => 'Remedial Essay',
            'skill' => 'Writing',
            'instruction' => 'Write an essay.',
            'deadline' => now()->addDay(),
            'weight' => 100,
            'max_attempt' => 1,
        ]);

        $this->actingAs($student)
            ->post(route('submissions.store', $assignment), ['drive_link' => 'https://drive.google.com/first'])
            ->assertRedirect(route('siswa.assignments'));

        $this->actingAs($student)
            ->get(route('siswa.assignments'))
            ->assertOk()
            ->assertSee('Selesai');

        $this->actingAs($student)
            ->post(route('submissions.store', $assignment), ['drive_link' => 'https://drive.google.com/second'])
            ->assertStatus(422);

        $submission = Submission::firstOrFail();

        $this->actingAs($teacher)
            ->post(route('submissions.remedial', $submission), ['remedial_note' => 'Perbaiki struktur paragraf.'])
            ->assertRedirect();

        $this->assertDatabaseHas('submissions', [
            'id' => $submission->id,
            'remedial_access' => true,
            'remedial_note' => 'Perbaiki struktur paragraf.',
        ]);

        $this->actingAs($student)
            ->get(route('siswa.assignments.show', $assignment))
            ->assertOk()
            ->assertSee('Kesempatan remedial dibuka')
            ->assertSee('Perbaiki struktur paragraf.');

        $this->actingAs($student)
            ->post(route('submissions.store', $assignment), ['drive_link' => 'https://drive.google.com/remedial'])
            ->assertRedirect(route('siswa.assignments'));

        $this->assertSame(2, Submission::where('assignment_id', $assignment->id)->count());
    }

    public function test_teacher_can_download_filtered_xlsx_grade_report(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $class = SchoolClass::create(['name' => 'Class C', 'teacher_id' => $teacher->id]);
        $student = User::factory()->create(['role' => 'student', 'class_id' => $class->id]);
        $assignment = Assignment::create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'title' => 'Speaking assessment',
            'skill' => 'Speaking',
            'instruction' => 'Complete the work.',
            'deadline' => now()->addDay(),
            'weight' => 100,
            'max_attempt' => 1,
        ]);
        Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
            'status' => 'graded',
            'score' => 88,
            'submitted_at' => now(),
        ]);
        Excel::fake();

        $this->actingAs($teacher)
            ->get(route('grades.export', ['class_id' => $class->id]))
            ->assertOk();

        Excel::assertDownloaded('rekap-tugas-Speaking.xlsx', function (GradesExport $export) use ($student) {
            $rows = $export->collection();

            return $rows->first() === [
                'Kategori',
                'Nama Tugas',
                'Nama Siswa',
                'NIS',
                'Kelas',
                'Tanggal Pengumpulan',
                'Nilai',
                'Umpan Balik',
                'Status',
            ]
                && $rows->count() === 2
                && $rows->get(1)[2] === $student->name
                && (float) $rows->get(1)[6] === 88.0;
        });
    }

    public function test_teacher_cannot_export_another_teachers_class(): void
    {
        $owner = User::factory()->create(['role' => 'teacher']);
        $otherTeacher = User::factory()->create(['role' => 'teacher']);
        $class = SchoolClass::create(['name' => 'Private class', 'teacher_id' => $owner->id]);

        $this->actingAs($otherTeacher)
            ->get(route('grades.export', ['class_id' => $class->id]))
            ->assertNotFound();
    }

    public function test_private_material_files_are_only_available_to_authorized_class(): void
    {
        Storage::fake('local');
        $teacher = User::factory()->create(['role' => 'teacher']);
        $class = SchoolClass::create(['name' => 'Authorized class', 'teacher_id' => $teacher->id]);
        $student = User::factory()->create(['role' => 'student', 'class_id' => $class->id]);
        $otherStudent = User::factory()->create(['role' => 'student']);
        $material = Material::create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'title' => 'Module',
            'description' => 'Module description.',
            'category' => 'Reading',
            'pdf_file' => 'materials/module.pdf',
            'status' => 'published',
        ]);
        Storage::disk('local')->put('materials/module.pdf', '%PDF-1.4 test');

        $this->actingAs($student)->get(route('materials.file', [$material, 'pdf']))->assertOk();
        $this->actingAs($otherStudent)->get(route('materials.file', [$material, 'pdf']))->assertNotFound();
    }

    public function test_teacher_can_login_from_teacher_seeder(): void
    {
        $this->seed(TeacherSeeder::class);

        $this->post('/login', [
            'email' => 'guru@gmail.com',
            'password' => 'guru12345',
            'role' => 'guru',
        ])->assertRedirect('/guru/dashboard');

        $this->assertAuthenticated();
    }

    public function test_failed_teacher_login_shows_error_and_preserves_selected_role(): void
    {
        $this->followingRedirects()
            ->from(route('login'))
            ->post(route('login.process'), [
                'email' => 'guru@gmail.com',
                'password' => 'wrong-password',
                'role' => 'guru',
            ])
            ->assertOk()
            ->assertSee('Email, password, atau peran tidak sesuai.')
            ->assertSee('value="guru"', false);
    }

    public function test_teacher_seeder_does_not_duplicate_account(): void
    {
        $this->seed(TeacherSeeder::class);
        $this->seed(TeacherSeeder::class);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_student_assignment_page_lists_each_skill_for_client_side_filtering(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $class = SchoolClass::create(['name' => 'Class Skill', 'teacher_id' => $teacher->id]);
        $student = User::factory()->create(['role' => 'student', 'class_id' => $class->id]);

        foreach (['Listening', 'Writing', 'Speaking'] as $skill) {
            Assignment::create([
                'teacher_id' => $teacher->id,
                'class_id' => $class->id,
                'title' => $skill.' Task',
                'skill' => $skill,
                'instruction' => 'Do the '.$skill.' task.',
                'deadline' => now()->addDay(),
                'weight' => 100,
                'max_attempt' => 1,
            ]);
        }

        $this->actingAs($student)
            ->get(route('siswa.assignments'))
            ->assertOk()
            ->assertSee('data-task-filter="Listening"', false)
            ->assertSee('data-task-skill="Writing"', false)
            ->assertSee('Speaking Task');
    }

    public function test_teacher_can_mark_quiz_done_and_publish_it(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $class = SchoolClass::create(['name' => 'Class Done', 'teacher_id' => $teacher->id]);
        $quiz = Quiz::create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'title' => 'Draft Quiz',
            'skill' => 'Writing',
            'difficulty' => 'Medium',
            'timer' => 20,
            'schedule_at' => now()->addDay(),
            'status' => 'draft',
        ]);
        Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Pick A',
            'option_a' => 'A',
            'option_b' => 'B',
            'option_c' => 'C',
            'option_d' => 'D',
            'answer_key' => 'A',
            'weight' => 1,
        ]);

        $this->actingAs($teacher)->put(route('quizzes.update', $quiz), [
            'title' => 'Draft Quiz',
            'description' => 'Read carefully.',
            'class_id' => $class->id,
            'skill' => 'Writing',
            'difficulty' => 'Medium',
            'timer' => 20,
            'schedule_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'status' => 'draft',
            'action' => 'done',
        ])->assertRedirect(route('quizzes.index'));

        $this->assertDatabaseHas('quizzes', [
            'id' => $quiz->id,
            'status' => 'published',
            'description' => 'Read carefully.',
        ]);
    }

    public function test_question_weight_is_limited_to_one_hundred(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $class = SchoolClass::create(['name' => 'Class Weight', 'teacher_id' => $teacher->id]);
        $quiz = Quiz::create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'title' => 'Weight Quiz',
            'skill' => 'Writing',
            'difficulty' => 'Easy',
            'timer' => 10,
            'schedule_at' => now()->addDay(),
            'status' => 'draft',
        ]);

        $this->actingAs($teacher)->post(route('quizzes.questions.store', $quiz), [
            'question_text' => 'Too heavy',
            'option_a' => 'A',
            'option_b' => 'B',
            'option_c' => 'C',
            'option_d' => 'D',
            'answer_key' => 'A',
            'weight' => 101,
        ])->assertSessionHasErrors('weight');

        $this->assertDatabaseCount('questions', 0);
    }

    public function test_saving_quiz_changes_redirects_to_the_quiz_table(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $class = SchoolClass::create(['name' => 'Class Save', 'teacher_id' => $teacher->id]);
        $quiz = Quiz::create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'title' => 'Old Title',
            'skill' => 'Writing',
            'difficulty' => 'Easy',
            'timer' => 10,
            'schedule_at' => now()->addDay(),
            'status' => 'draft',
        ]);

        $this->actingAs($teacher)->put(route('quizzes.update', $quiz), [
            'title' => 'New Title',
            'description' => 'Updated header.',
            'class_id' => $class->id,
            'skill' => 'Writing',
            'difficulty' => 'Easy',
            'timer' => 10,
            'schedule_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'status' => 'draft',
        ])->assertRedirect(route('quizzes.index'));

        $this->assertDatabaseHas('quizzes', [
            'id' => $quiz->id,
            'title' => 'New Title',
        ]);
    }

    public function test_teacher_can_publish_quiz_directly_from_draft_with_questions(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $class = SchoolClass::create(['name' => 'Class Publish', 'teacher_id' => $teacher->id]);
        $quiz = Quiz::create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'title' => 'Ready Quiz',
            'skill' => 'Listening',
            'difficulty' => 'Easy',
            'timer' => 10,
            'schedule_at' => now()->addDay(),
            'status' => 'draft',
        ]);
        Question::create([
            'quiz_id' => $quiz->id,
            'question_text' => 'Pick A',
            'option_a' => 'A',
            'option_b' => 'B',
            'option_c' => 'C',
            'option_d' => 'D',
            'answer_key' => 'A',
            'weight' => 100,
        ]);

        $this->actingAs($teacher)
            ->post(route('quizzes.publish', $quiz))
            ->assertRedirect();

        $this->assertDatabaseHas('quizzes', [
            'id' => $quiz->id,
            'status' => 'published',
        ]);
    }

    public function test_teacher_schedule_is_saved_and_only_shown_to_its_class(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $otherTeacher = User::factory()->create(['role' => 'teacher']);
        $class = SchoolClass::create(['name' => 'Class Schedule A', 'teacher_id' => $teacher->id]);
        $otherClass = SchoolClass::create(['name' => 'Class Schedule B', 'teacher_id' => $otherTeacher->id]);
        $student = User::factory()->create(['role' => 'student', 'class_id' => $class->id]);
        $otherSchedule = ClassSchedule::create([
            'class_id' => $otherClass->id,
            'title' => 'Other class private schedule',
            'starts_at' => now()->addDay(),
            'ends_at' => now()->addDay()->addHour(),
        ]);

        $this->actingAs($teacher)
            ->post(route('schedules.store'), [
                'class_id' => $class->id,
                'title' => 'Speaking practice',
                'starts_at' => now()->addDay()->format('Y-m-d\TH:i'),
                'ends_at' => now()->addDay()->addHour()->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('schedules.index'));

        $this->assertDatabaseHas('class_schedules', [
            'class_id' => $class->id,
            'title' => 'Speaking practice',
        ]);

        $this->actingAs($student)
            ->get(route('siswa.schedules'))
            ->assertOk()
            ->assertSee('Speaking practice')
            ->assertDontSee($otherSchedule->title);
    }

    public function test_grade_export_filters_actual_submissions_by_semester(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $class = SchoolClass::create(['name' => 'Class Grades', 'teacher_id' => $teacher->id]);
        $student = User::factory()->create(['role' => 'student', 'class_id' => $class->id]);
        $assignment = Assignment::create([
            'teacher_id' => $teacher->id,
            'class_id' => $class->id,
            'title' => 'Semester assessment',
            'skill' => 'Speaking',
            'instruction' => 'Complete the work.',
            'deadline' => now()->addDay(),
            'weight' => 100,
            'max_attempt' => 1,
        ]);
        Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
            'status' => 'graded',
            'score' => 80,
            'submitted_at' => '2025-03-15 10:00:00',
        ]);
        Submission::create([
            'assignment_id' => $assignment->id,
            'student_id' => $student->id,
            'status' => 'graded',
            'score' => 20,
            'submitted_at' => '2025-09-15 10:00:00',
        ]);
        Excel::fake();

        $this->actingAs($teacher)
            ->get(route('grades.export', [
                'class_id' => $class->id,
                'year' => 2025,
                'semester' => 1,
            ]))
            ->assertOk();

        Excel::assertDownloaded('rekap-tugas-Speaking.xlsx', function (GradesExport $export) {
            $rows = $export->collection();

            return $rows->count() === 2
                && (float) $rows->get(1)[6] === 80.0;
        });
    }

    public function test_student_only_sees_agendas_from_their_class_teacher(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $otherTeacher = User::factory()->create(['role' => 'teacher']);
        $class = SchoolClass::create(['name' => 'Agenda class', 'teacher_id' => $teacher->id]);
        $student = User::factory()->create(['role' => 'student', 'class_id' => $class->id]);
        Agenda::create([
            'teacher_id' => $teacher->id,
            'title' => 'My class agenda',
            'date' => now()->addDay()->toDateString(),
            'type' => 'activity',
        ]);
        Agenda::create([
            'teacher_id' => $otherTeacher->id,
            'title' => 'Other class agenda',
            'date' => now()->addDay()->toDateString(),
            'type' => 'activity',
        ]);

        $this->actingAs($student)
            ->get(route('siswa.agendas'))
            ->assertOk()
            ->assertSee('My class agenda')
            ->assertDontSee('Other class agenda');
    }

}
