<?php

namespace Tests\Browser;

use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Chapter;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ScreenshotTest extends DuskTestCase
{
    /**
     * Capture screenshots for manual book.
     */
    public function testCaptureScreenshots(): void
    {
        // ==========================================
        // 0. DATA SETUP
        // ==========================================
        
        // Users
        $admin = User::firstOrCreate(
            ['email' => 'admin@lms.com'],
            ['name' => 'Admin LMS', 'password' => Hash::make('password'), 'role' => 'admin', 'institution' => 'UI']
        );
        
        $dosen = User::firstOrCreate(
            ['email' => 'dosen@lms.com'],
            ['name' => 'Dr. Dosen', 'password' => Hash::make('password'), 'role' => 'dosen', 'institution' => 'UI']
        );
        
        $mahasiswa = User::firstOrCreate(
            ['email' => 'mahasiswa@lms.com'],
            ['name' => 'Budi Mahasiswa', 'password' => Hash::make('password'), 'role' => 'mahasiswa', 'institution' => 'UI', 'nis' => '12345']
        );

        // Class
        $kelas = Kelas::firstOrCreate(
            ['code' => 'LKB-DEMO'],
            [
                'dosen_id' => $dosen->id,
                'name' => 'Literasi Keuangan Berkelanjutan',
                'academic_year' => '2024/2025',
                'semester' => 'Ganjil',
                'description' => 'Kelas demo untuk testing screenshot.',
                'thumbnail' => null, 
            ]
        );

        // Chapter
        $chapter = Chapter::firstOrCreate(
            ['kelas_id' => $kelas->id, 'title' => 'Pendahuluan LKB'],
            ['slug' => 'pendahuluan-lkb', 'order' => 1, 'is_published' => true, 'description' => 'Pengenalan dasar ekonomi hijau.']
        );

        // Materials (PDF & Video)
        $materialPdf = Material::firstOrCreate(
            ['chapter_id' => $chapter->id, 'title' => 'Materi Bacaan 1'],
            ['type' => 'theory', 'content' => 'Contoh konten PDF', 'file_path' => 'dummy.pdf', 'order' => 1]
        );

        $materialVideo = Material::firstOrCreate(
            ['chapter_id' => $chapter->id, 'title' => 'Video Pengantar'],
            ['type' => 'video', 'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'order' => 2]
        );

        // Quiz
        $quiz = Quiz::firstOrCreate(
            ['chapter_id' => $chapter->id, 'title' => 'Kuis Pendahuluan'],
            [
                'kelas_id' => $kelas->id,
                'description' => 'Kuis singkat untuk testing.',
                'passing_score' => 70,
                'time_limit' => 30,
                'is_final_exam' => false,
                'randomize_questions' => false,
                'max_attempts' => 3,
                'show_score' => true
            ]
        );

        // Questions
        if ($quiz->questions()->count() == 0) {
            Question::create([
                'quiz_id' => $quiz->id,
                'type' => 'multiple_choice',
                'question_text' => 'Apa warna langit?',
                'options' => json_encode(['Merah', 'Biru', 'Hijau', 'Kuning']),
                'correct_answer' => 'Biru',
                'points' => 10,
                'order' => 1
            ]);
        }

        // Enrollment
        $isEnrolled = DB::table('kelas_students')->where('kelas_id', $kelas->id)->where('student_id', $mahasiswa->id)->exists();
        if (!$isEnrolled) {
            DB::table('kelas_students')->insert([
                'kelas_id' => $kelas->id,
                'student_id' => $mahasiswa->id,
                'enrolled_at' => now(),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }


        // ==========================================
        // 1. BROWSER TESTS
        // ==========================================
        
        $this->browse(function (Browser $browser) use ($admin, $dosen, $mahasiswa, $kelas, $chapter, $materialPdf, $quiz) {
            $browser->resize(1366, 768);

            // --- PUBLIC LANDING ---
            $browser->visit('/')
                    ->pause(2000);
            
            try {
                $browser->assertSee('LMS');
            } catch (\Exception $e) {
                dump($browser->driver->getPageSource());
                throw $e;
            }

            $browser->screenshot('01_landing_page');

            // ==========================================
            // ADMIN WORKFLOW
            // ==========================================
            $browser->loginAs($admin)
                    ->visit('/dashboard')
                    ->assertSee('Dashboard')
                    ->pause(2000)
                    ->screenshot('admin_01_dashboard')
                    
                    ->visitRoute('admin.dosen.index')
                    ->assertSee('Dosen')
                    ->pause(2000)
                    ->screenshot('admin_02_dosen_management')
                    
                    ->visitRoute('admin.classes.index')
                    ->assertSee('Kelas')
                    ->pause(2000)
                    ->screenshot('admin_03_class_management')
                    
                    ->visitRoute('admin.students.index')
                    ->assertSee('Mahasiswa')
                    ->pause(2000)
                    ->screenshot('admin_04_student_management');
            
            $browser->driver->manage()->deleteAllCookies(); // Logout

            // ==========================================
            // DOSEN WORKFLOW
            // ==========================================
            $browser->loginAs($dosen)
                    ->visit('/dashboard')
                    ->pause(2000)
                    ->screenshot('dosen_01_dashboard')
                    
                    ->visitRoute('dosen.classes.create')
                    ->pause(1500)
                    ->screenshot('dosen_02_create_class')
                    
                    ->visitRoute('dosen.classes.materials', ['id' => $kelas->id])
                    ->pause(2000)
                    ->screenshot('dosen_03_class_materials')
                    
                    ->visitRoute('dosen.classes.students', ['id' => $kelas->id])
                    ->pause(2000)
                    ->screenshot('dosen_04_class_students')
                    
                    ->visitRoute('dosen.classes.grades', ['id' => $kelas->id])
                    ->pause(2000)
                    ->screenshot('dosen_05_class_grades');
            
            $browser->driver->manage()->deleteAllCookies(); // Logout

            // ==========================================
            // MAHASISWA WORKFLOW
            // ==========================================
            $browser->loginAs($mahasiswa)
                    ->visit('/dashboard')
                    ->pause(2000)
                    ->screenshot('mahasiswa_01_dashboard')
                    
                    ->visitRoute('public.classes.index')
                    ->pause(2000)
                    ->screenshot('mahasiswa_02_class_browse')
                    
                    ->visitRoute('mahasiswa.classes.show', ['id' => $kelas->id])
                    ->pause(2000)
                    ->screenshot('mahasiswa_03_class_inside')
                    
                    // Show Specific Material (simulate clicking chapter)
                    ->visitRoute('materials.show', ['chapterId' => $chapter->id, 'materialId' => $materialPdf->id])
                    ->pause(2000)
                    ->screenshot('mahasiswa_04_material_view')
                    
                    // Show Quiz Start
                    ->visitRoute('quizzes.take', ['id' => $quiz->id])
                    ->pause(2000)
                    ->screenshot('mahasiswa_05_quiz_start')
                    
                    ->visitRoute('certificates.index')
                    ->pause(2000)
                    ->screenshot('mahasiswa_06_certificates');
            
            $browser->driver->manage()->deleteAllCookies(); // Logout
        });
    }
}
