<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $admin = \App\Models\User::firstOrCreate(
        ['email' => 'admin@lms.com'],
        [
            'name' => 'Admin LMS',
            'role' => 'admin',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'institution' => 'LMS Center',
            'phone' => '081234567890'
        ]
    );
    echo "Admin created.\n";

    $dosen = \App\Models\User::firstOrCreate(
        ['email' => 'dosen@lms.com'],
        [
            'name' => 'Dosen Demo',
            'role' => 'dosen',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'nis' => '123456',
            'institution' => 'Universitas Indonesia',
            'phone' => '081298765432'
        ]
    );
    echo "Dosen created.\n";

    $kelas = \App\Models\Kelas::firstOrCreate(
        ['code' => 'LKB-DEMO'],
        [
            'dosen_id' => $dosen->id,
            'name' => 'Literasi Keuangan Basic',
            'semester' => 'Ganjil',
            'description' => 'Kelas demo.',
            'thumbnail' => null
        ]
    );
    echo "Kelas created.\n";

    $chapter = \App\Models\Chapter::firstOrCreate(
        ['kelas_id' => $kelas->id, 'title' => 'Pendahuluan LKB'],
        ['slug' => 'pendahuluan-lkb', 'order' => 1, 'is_published' => true, 'description' => 'Desc']
    );
    echo "Chapter created.\n";

    $quiz = \App\Models\Quiz::firstOrCreate(
        ['chapter_id' => $chapter->id, 'title' => 'Kuis Pendahuluan'],
        [
            'kelas_id' => $kelas->id,
            'description' => 'Kuis singkat.',
            'passing_score' => 70,
            'time_limit' => 30,
            'is_final_exam' => false, // Added matches test
            'grading_method' => 'highest',
            'show_score' => true,
            'randomize_questions' => true,
            'max_attempts' => 3
        ]
    );
    echo "Quiz created.\n";

    $q = \App\Models\Question::create([
        'quiz_id' => $quiz->id,
        'type' => 'multiple_choice',
        'question_text' => 'Apa warna langit?',
        'options' => json_encode(['Merah', 'Biru', 'Hijau', 'Kuning']),
        'correct_answer' => 'Biru',
        'points' => 10,
        'order' => 1
    ]);
    echo "Question created.\n";

    // Material PDF (using theory type as pdf is not an enum option)
    $materialPdf = \App\Models\Material::firstOrCreate(
        ['chapter_id' => $chapter->id, 'title' => 'Materi Bacaan 1'],
        ['type' => 'theory', 'content' => 'Contoh konten PDF', 'file_path' => 'dummy.pdf', 'order' => 1]
    );
    echo "Material PDF (Theory) created.\n";

    // Material Video
    $materialVideo = \App\Models\Material::firstOrCreate(
        ['chapter_id' => $chapter->id, 'title' => 'Video Pengantar'],
        ['type' => 'video', 'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'order' => 2]
    );
    echo "Material Video created.\n";

    // Mahasiswa
    $mahasiswa = \App\Models\User::firstOrCreate(
        ['email' => 'mahasiswa@lms.com'],
        [
            'name' => 'Mahasiswa Demo',
            'role' => 'mahasiswa',
            'password' => bcrypt('password'),
            'email_verified_at' => now(),
            'nis' => '1234567890',
            'institution' => 'UI',
            'phone' => '081234567890'
        ]
    );
    echo "Mahasiswa created.\n";

    // Enrollment
    $isEnrolled = \Illuminate\Support\Facades\DB::table('kelas_students')
        ->where('kelas_id', $kelas->id)
        ->where('student_id', $mahasiswa->id)
        ->exists();
    
    if (!$isEnrolled) {
        \Illuminate\Support\Facades\DB::table('kelas_students')->insert([
            'kelas_id' => $kelas->id,
            'student_id' => $mahasiswa->id,
            'enrolled_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);
        echo "Enrollment created.\n";
    } else {
        echo "Already enrolled.\n";
    }

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}
