<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Database\Seeder;

class PretestPosttestSeeder extends Seeder
{
    public function run(): void
    {
        $modulesQuestions = $this->getModulesQuestions();

        foreach ($modulesQuestions as $moduleName => $quizzes) {
            $kelas = Kelas::where('name', $moduleName)->first();
            if (!$kelas) continue;

            foreach ($quizzes as $quizData) {
                $quiz = Quiz::firstOrCreate(
                    [
                        'kelas_id' => $kelas->id,
                        'title' => $quizData['title'],
                    ],
                    [
                        'description' => $quizData['description'],
                        'passing_score' => 70,
                        'time_limit' => 30,
                        'is_pretest' => $quizData['is_pretest'],
                        'is_posttest' => $quizData['is_posttest'],
                        'randomize_questions' => true,
                        'randomize_answers' => true,
                        'max_attempts' => 3,
                        'show_score' => true,
                        'grading_method' => 'highest',
                    ]
                );

                if ($quiz->questions()->count() === 0) {
                    foreach ($quizData['questions'] as $i => $q) {
                        Question::create([
                            'quiz_id' => $quiz->id,
                            'type' => 'multiple_choice',
                            'question_text' => $q[0],
                            'options' => [$q[1], $q[2], $q[3], $q[4]],
                            'correct_answer' => (string) $q[5],
                            'points' => 10,
                            'order' => $i + 1,
                        ]);
                    }
                }
            }
        }
    }

    private function getModulesQuestions(): array
    {
        return array_merge(
            $this->module1(),
            $this->module2(),
            $this->module3(),
            $this->module4(),
            $this->module5(),
            $this->module6(),
        );
    }

    private function module1(): array
    {
        return [
            'Pendahuluan: Generasi Muda, Literasi Keuangan, dan Literasi Keuangan Berkelanjutan' => [
                [
                    'title' => 'Pretest Modul 1: Pendahuluan Literasi Keuangan',
                    'description' => 'Pretest untuk mengukur pemahaman awal tentang literasi keuangan berkelanjutan.',
                    'is_pretest' => true, 'is_posttest' => false,
                    'questions' => [
                        // Konsep Dasar (C1)
                        ['Literasi keuangan adalah kemampuan seseorang untuk …', 'meningkatkan konsumsi', 'memahami dan mengelola keuangan secara bijak', 'menghindari semua risiko', 'meningkatkan utang', 1],
                        ['Perkembangan teknologi finansial memungkinkan individu untuk …', 'melakukan transaksi secara digital', 'menghindari bank', 'mengurangi investasi', 'mengurangi transaksi', 0],
                        ['Pendekatan sistem keuangan yang mempertimbangkan aspek lingkungan dan sosial disebut …', 'financial inclusion', 'sustainable finance', 'speculative finance', 'conventional finance', 1],
                        ['Aspek Environmental dalam ESG berkaitan dengan …', 'tata kelola perusahaan', 'dampak aktivitas ekonomi terhadap lingkungan', 'hubungan sosial perusahaan', 'strategi pemasaran', 1],
                        ['Aspek Governance dalam ESG berkaitan dengan …', 'tata kelola perusahaan', 'kualitas lingkungan', 'hubungan sosial', 'konsumsi energi', 0],
                        // Pemahaman Konsep (C2)
                        ['Literasi keuangan membantu individu dalam …', 'memahami produk keuangan', 'meningkatkan konsumsi', 'meningkatkan utang', 'menghindari investasi', 0],
                        ['Keuangan berkelanjutan bertujuan untuk …', 'meningkatkan eksploitasi sumber daya', 'mendukung pembangunan berkelanjutan', 'meningkatkan konsumsi', 'meningkatkan produksi', 1],
                        ['Generasi muda perlu memahami literasi keuangan karena mereka akan menjadi …', 'konsumen saja', 'pelaku ekonomi masa depan', 'pekerja sementara', 'pengguna teknologi', 1],
                        ['Keputusan keuangan yang baik biasanya mempertimbangkan …', 'risiko', 'keuntungan', 'tujuan keuangan', 'semua jawaban benar', 3],
                        ['Mahasiswa yang memahami literasi keuangan cenderung …', 'lebih konsumtif', 'lebih bijak dalam keputusan finansial', 'tidak menabung', 'tidak berinvestasi', 1],
                        // Penerapan (C3)
                        ['Mahasiswa yang membuat anggaran bulanan menunjukkan …', 'konsumsi impulsif', 'perencanaan keuangan', 'pemborosan', 'spekulasi', 1],
                        ['Menggunakan aplikasi keuangan untuk mengelola pengeluaran merupakan contoh …', 'literasi digital', 'penerapan literasi keuangan', 'konsumsi impulsif', 'spekulasi', 1],
                        ['Memilih produk ramah lingkungan merupakan contoh …', 'konsumsi konvensional', 'konsumsi berkelanjutan', 'konsumsi impulsif', 'konsumsi spekulatif', 1],
                        // Analisis (C4)
                        ['Hubungan antara literasi keuangan dan perilaku finansial menunjukkan bahwa …', 'literasi tidak mempengaruhi keputusan', 'literasi membantu keputusan finansial lebih baik', 'literasi meningkatkan risiko', 'literasi tidak penting', 1],
                        ['Perilaku konsumsi berlebihan dapat disebabkan oleh …', 'tekanan sosial', 'promosi pemasaran', 'rendahnya literasi keuangan', 'semua jawaban benar', 3],
                        // Evaluasi (C5)
                        ['Jika seseorang harus memilih antara investasi menguntungkan tetapi merusak lingkungan dan investasi ramah lingkungan, keputusan paling berkelanjutan adalah …', 'investasi keuntungan tinggi', 'investasi ramah lingkungan', 'tidak berinvestasi', 'mengikuti tren', 1],
                        ['Keputusan finansial yang bertanggung jawab adalah keputusan yang …', 'mempertimbangkan keuntungan saja', 'mempertimbangkan dampak sosial dan lingkungan', 'mengikuti tren pasar', 'mengikuti rekomendasi teman', 1],
                        ['Pendekatan terbaik untuk meningkatkan kesadaran keuangan berkelanjutan adalah …', 'meningkatkan konsumsi', 'edukasi literasi keuangan', 'meningkatkan kredit konsumsi', 'promosi belanja', 1],
                        // Kreasi (C6)
                        ['Strategi terbaik untuk meningkatkan investasi berkelanjutan adalah …', 'promosi investasi spekulatif', 'edukasi ESG', 'meningkatkan konsumsi', 'meningkatkan kredit', 1],
                        ['Pendekatan terbaik untuk membangun budaya keuangan berkelanjutan adalah …', 'meningkatkan produksi', 'edukasi literasi keuangan dan kesadaran lingkungan', 'meningkatkan konsumsi', 'meningkatkan eksploitasi sumber daya', 1],
                        ['Seorang mahasiswa mencatat semua pengeluaran bulanannya untuk mengetahui pola pengeluarannya. Tindakan tersebut menunjukkan …', 'perilaku konsumtif', 'pengelolaan keuangan yang terencana', 'konsumsi impulsif', 'spekulasi keuangan', 1],
                        ['Perkembangan financial technology dapat meningkatkan risiko finansial bagi masyarakat jika …', 'masyarakat memiliki literasi keuangan tinggi', 'masyarakat memahami produk keuangan', 'masyarakat kurang memahami risiko produk keuangan digital', 'masyarakat menggunakan layanan bank', 2],
                        ['Hubungan antara literasi keuangan dan kesejahteraan finansial menunjukkan bahwa …', 'literasi keuangan tidak berpengaruh', 'literasi keuangan membantu individu mengelola keuangan lebih baik', 'literasi keuangan meningkatkan konsumsi', 'literasi keuangan meningkatkan risiko', 1],
                        ['Strategi yang paling efektif untuk meningkatkan literasi keuangan generasi muda adalah …', 'meningkatkan promosi produk konsumsi', 'memberikan edukasi keuangan sejak dini', 'meningkatkan kredit konsumsi', 'meningkatkan diskon belanja', 1],
                        ['Jika sebuah universitas ingin meningkatkan literasi keuangan mahasiswa, program yang paling tepat adalah …', 'promosi konsumsi produk', 'pelatihan literasi keuangan dan investasi berkelanjutan', 'peningkatan kredit mahasiswa', 'promosi belanja online', 1],
                    ],
                ],
                [
                    'title' => 'Posttest Modul 1: Pendahuluan Literasi Keuangan',
                    'description' => 'Posttest untuk mengukur pemahaman setelah mempelajari modul literasi keuangan berkelanjutan.',
                    'is_pretest' => false, 'is_posttest' => true,
                    'questions' => [
                        ['Tujuan utama literasi keuangan adalah …', 'meningkatkan konsumsi', 'meningkatkan kesejahteraan finansial', 'meningkatkan utang', 'mengurangi investasi', 1],
                        ['Salah satu risiko dari kemudahan akses produk keuangan digital adalah …', 'peningkatan tabungan', 'perilaku konsumtif', 'peningkatan investasi', 'peningkatan pendapatan', 1],
                        ['Konsep ESG terdiri dari …', 'Economic Social Growth', 'Environmental Social Governance', 'Economic Sustainable Global', 'Environmental Sustainable Growth', 1],
                        ['Aspek Social dalam ESG berkaitan dengan …', 'kualitas udara', 'hubungan perusahaan dengan masyarakat', 'sistem manajemen perusahaan', 'strategi investasi', 1],
                        ['Integrasi antara literasi keuangan dan keberlanjutan dikenal sebagai …', 'financial technology', 'sustainable financial literacy', 'digital finance', 'financial behavior', 1],
                        ['Salah satu manfaat literasi keuangan adalah …', 'meningkatkan konsumsi', 'meningkatkan utang', 'membantu pengambilan keputusan finansial', 'mengurangi investasi', 2],
                        ['Literasi keuangan berkelanjutan menekankan pentingnya …', 'keuntungan jangka pendek', 'keputusan finansial yang mempertimbangkan dampak lingkungan', 'konsumsi tinggi', 'utang tinggi', 1],
                        ['Salah satu dampak positif literasi keuangan bagi masyarakat adalah …', 'peningkatan utang', 'peningkatan kesejahteraan ekonomi', 'penurunan investasi', 'berkurangnya transaksi', 1],
                        ['Investasi yang mempertimbangkan dampak sosial dan lingkungan disebut …', 'investasi spekulatif', 'investasi berkelanjutan', 'investasi konvensional', 'investasi jangka pendek', 1],
                        ['Kesadaran terhadap dampak sosial dari keputusan ekonomi merupakan bagian dari …', 'literasi digital', 'literasi keuangan berkelanjutan', 'literasi budaya', 'literasi teknologi', 1],
                        ['Jika seseorang memilih investasi pada perusahaan ramah lingkungan, maka ia menerapkan …', 'investasi spekulatif', 'investasi berkelanjutan', 'investasi konvensional', 'investasi jangka pendek', 1],
                        ['Mahasiswa yang mempertimbangkan kebutuhan sebelum membeli barang menunjukkan …', 'konsumsi impulsif', 'konsumsi rasional', 'konsumsi spekulatif', 'konsumsi berlebihan', 1],
                        ['Kemudahan transaksi digital dapat meningkatkan konsumsi berlebihan karena …', 'harga produk meningkat', 'promosi dan kemudahan akses', 'produk terbatas', 'transaksi lambat', 1],
                        ['Jika seseorang berinvestasi tanpa memahami risiko investasi, maka kemungkinan yang terjadi adalah …', 'keuntungan pasti', 'kerugian finansial', 'peningkatan tabungan', 'peningkatan pendapatan', 1],
                        ['Hubungan antara aktivitas ekonomi dan lingkungan menunjukkan bahwa …', 'ekonomi tidak mempengaruhi lingkungan', 'aktivitas ekonomi dapat mempengaruhi lingkungan', 'lingkungan tidak dipengaruhi ekonomi', 'konsumsi tidak berhubungan dengan lingkungan', 1],
                        ['Strategi terbaik untuk meningkatkan literasi keuangan mahasiswa adalah …', 'promosi konsumsi', 'edukasi keuangan', 'peningkatan kredit', 'promosi belanja', 1],
                        ['Investor yang mempertimbangkan ESG dalam investasinya menunjukkan …', 'investasi spekulatif', 'investasi berkelanjutan', 'investasi impulsif', 'investasi konsumtif', 1],
                        ['Jika Anda diminta merancang program literasi keuangan di kampus, langkah pertama adalah …', 'meningkatkan konsumsi', 'meningkatkan kesadaran mahasiswa tentang literasi keuangan', 'meningkatkan kredit konsumsi', 'meningkatkan promosi produk', 1],
                        ['Mahasiswa yang ingin menerapkan literasi keuangan berkelanjutan dapat memulai dengan …', 'meningkatkan konsumsi', 'membuat perencanaan keuangan', 'membeli barang mahal', 'mengikuti tren', 1],
                        ['Strategi yang tepat untuk meningkatkan kesadaran finansial masyarakat adalah …', 'promosi konsumsi', 'edukasi literasi keuangan', 'peningkatan kredit konsumsi', 'promosi belanja', 1],
                        ['Jika seseorang memilih membeli produk yang lebih tahan lama meskipun harganya sedikit lebih mahal, maka ia menunjukkan perilaku …', 'konsumsi impulsif', 'konsumsi berkelanjutan', 'konsumsi spekulatif', 'konsumsi tradisional', 1],
                        ['Seorang mahasiswa sering membeli barang karena diskon di marketplace meskipun barang tersebut tidak dibutuhkan. Perilaku tersebut menunjukkan …', 'konsumsi rasional', 'konsumsi impulsif', 'konsumsi berkelanjutan', 'konsumsi efisien', 1],
                        ['Seorang investor memilih perusahaan yang memiliki praktik bisnis ramah lingkungan meskipun tingkat keuntungannya sedikit lebih rendah. Keputusan tersebut mencerminkan …', 'investasi spekulatif', 'investasi konvensional', 'investasi berkelanjutan', 'investasi impulsif', 2],
                        ['Jika seseorang harus memilih antara keuntungan tinggi tetapi merusak lingkungan dan keuntungan stabil dengan dampak lingkungan rendah, maka keputusan yang paling bertanggung jawab adalah …', 'memilih keuntungan tinggi', 'memilih keuntungan stabil dengan dampak lingkungan rendah', 'tidak berinvestasi', 'mengikuti tren pasar', 1],
                        ['Pendekatan terbaik untuk membangun budaya literasi keuangan berkelanjutan di masyarakat adalah …', 'meningkatkan konsumsi', 'edukasi keuangan yang terintegrasi dengan kesadaran lingkungan', 'meningkatkan produksi', 'meningkatkan eksploitasi sumber daya', 1],
                    ],
                ],
            ],
        ];
    }

    private function module2(): array
    {
        return [
            'Pola Konsumsi Mahasiswa & Dampaknya pada Lingkungan' => [
                [
                    'title' => 'Pretest Modul 2: Pola Konsumsi & Lingkungan',
                    'description' => 'Pretest untuk mengukur pemahaman awal tentang pola perilaku konsumsi berkelanjutan.',
                    'is_pretest' => true, 'is_posttest' => false,
                    'questions' => [
                        // C1
                        ['Perilaku konsumsi berkelanjutan adalah …', 'konsumsi tanpa batas', 'konsumsi yang mempertimbangkan dampak lingkungan dan sosial', 'konsumsi untuk keuntungan ekonomi saja', 'konsumsi berdasarkan tren', 1],
                        ['Salah satu tujuan konsumsi berkelanjutan adalah …', 'meningkatkan limbah', 'menjaga kelestarian lingkungan', 'meningkatkan eksploitasi sumber daya', 'meningkatkan produksi', 1],
                        ['Salah satu dampak konsumsi berlebihan adalah …', 'peningkatan limbah', 'peningkatan keberlanjutan', 'pengurangan sumber daya', 'pengurangan produksi', 0],
                        ['Perilaku konsumsi seseorang dapat dipengaruhi oleh …', 'budaya', 'nilai sosial', 'lingkungan', 'semua jawaban benar', 3],
                        // C2
                        ['Konsumsi berkelanjutan penting karena dapat …', 'meningkatkan eksploitasi sumber daya', 'menjaga keseimbangan lingkungan', 'meningkatkan limbah', 'meningkatkan konsumsi', 1],
                        ['Media sosial dapat mempengaruhi konsumsi karena …', 'menciptakan tren', 'mempengaruhi preferensi konsumen', 'memberikan informasi produk', 'semua jawaban benar', 3],
                        ['Salah satu karakteristik konsumsi berkelanjutan adalah …', 'mempertimbangkan dampak lingkungan', 'mengikuti tren pasar', 'membeli barang mahal', 'membeli barang diskon', 0],
                        ['Perilaku membeli barang karena diskon besar merupakan contoh …', 'konsumsi rasional', 'konsumsi impulsif', 'konsumsi berkelanjutan', 'konsumsi efisien', 1],
                        ['Konsumsi berkelanjutan berkaitan dengan …', 'keseimbangan ekonomi', 'keseimbangan lingkungan', 'keseimbangan sosial', 'semua jawaban benar', 3],
                        // C3
                        ['Seorang mahasiswa membawa botol minum sendiri untuk mengurangi sampah plastik. Tindakan tersebut menunjukkan …', 'konsumsi impulsif', 'konsumsi berkelanjutan', 'konsumsi spekulatif', 'konsumsi tradisional', 1],
                        ['Membuat daftar belanja sebelum berbelanja menunjukkan …', 'konsumsi impulsif', 'konsumsi rasional', 'konsumsi spekulatif', 'konsumsi berlebihan', 1],
                        ['Menggunakan tas belanja sendiri dapat membantu …', 'meningkatkan limbah', 'mengurangi penggunaan plastik', 'meningkatkan konsumsi', 'meningkatkan produksi', 1],
                        ['Membeli produk tahan lama meskipun lebih mahal merupakan contoh …', 'konsumsi impulsif', 'konsumsi berkelanjutan', 'konsumsi spekulatif', 'konsumsi tradisional', 1],
                        // C4
                        ['Kemudahan belanja online dapat meningkatkan konsumsi berlebihan karena …', 'promosi dan kemudahan transaksi', 'harga produk mahal', 'produk terbatas', 'transaksi lambat', 0],
                        ['Peningkatan limbah plastik sebagian besar disebabkan oleh …', 'konsumsi berkelanjutan', 'penggunaan produk sekali pakai', 'pengelolaan limbah yang baik', 'penggunaan energi terbarukan', 1],
                        ['Overconsumption dapat terjadi karena …', 'promosi pemasaran', 'tekanan sosial', 'kemudahan akses belanja', 'semua jawaban benar', 3],
                        ['Hubungan antara literasi keuangan dan konsumsi berkelanjutan menunjukkan bahwa …', 'literasi keuangan tidak penting', 'literasi keuangan membantu keputusan konsumsi lebih bijak', 'literasi meningkatkan konsumsi', 'literasi meningkatkan limbah', 1],
                        ['Konsumsi berlebihan dapat menyebabkan …', 'peningkatan limbah', 'kerusakan lingkungan', 'eksploitasi sumber daya', 'semua jawaban benar', 3],
                        // C5
                        ['Jika seseorang memilih produk murah yang merusak lingkungan dibanding produk ramah lingkungan, keputusan tersebut menunjukkan …', 'konsumsi berkelanjutan', 'konsumsi tidak bertanggung jawab', 'konsumsi rasional', 'konsumsi efisien', 1],
                        ['Keputusan konsumsi yang paling bertanggung jawab adalah keputusan yang …', 'mengikuti tren', 'mempertimbangkan dampak lingkungan', 'membeli produk mahal', 'membeli produk diskon', 1],
                        ['Jika seseorang membeli barang hanya karena tren media sosial, maka keputusan tersebut menunjukkan …', 'konsumsi rasional', 'konsumsi impulsif', 'konsumsi berkelanjutan', 'konsumsi efisien', 1],
                        // C6
                        ['Jika Anda diminta merancang kampanye konsumsi berkelanjutan di kampus, langkah pertama adalah …', 'meningkatkan promosi produk', 'meningkatkan kesadaran mahasiswa tentang konsumsi berkelanjutan', 'meningkatkan konsumsi', 'meningkatkan produksi', 1],
                        ['Strategi untuk mengurangi penggunaan plastik sekali pakai adalah …', 'meningkatkan konsumsi', 'menyediakan alternatif produk ramah lingkungan', 'meningkatkan produksi plastik', 'meningkatkan promosi', 1],
                        ['Strategi terbaik untuk mengurangi konsumsi impulsif mahasiswa adalah …', 'promosi diskon', 'edukasi literasi keuangan', 'peningkatan kredit', 'promosi belanja', 1],
                        ['Strategi terbaik untuk meningkatkan kesadaran lingkungan konsumen adalah …', 'promosi produk', 'edukasi keberlanjutan', 'peningkatan konsumsi', 'peningkatan produksi', 1],
                    ],
                ],
                [
                    'title' => 'Posttest Modul 2: Pola Konsumsi & Lingkungan',
                    'description' => 'Posttest untuk mengukur pemahaman setelah mempelajari modul pola perilaku konsumsi berkelanjutan.',
                    'is_pretest' => false, 'is_posttest' => true,
                    'questions' => [
                        // C1
                        ['Perilaku membeli barang tanpa perencanaan disebut …', 'konsumsi rasional', 'konsumsi impulsif', 'konsumsi berkelanjutan', 'konsumsi efisien', 1],
                        ['Perilaku memilih produk ramah lingkungan disebut …', 'impulsive consumption', 'green consumption', 'luxury consumption', 'speculative consumption', 1],
                        ['Konsumsi yang mempertimbangkan kebutuhan disebut …', 'konsumsi rasional', 'konsumsi impulsif', 'konsumsi spekulatif', 'konsumsi berlebihan', 0],
                        ['Produk yang dapat digunakan kembali membantu …', 'meningkatkan limbah', 'mengurangi dampak lingkungan', 'meningkatkan konsumsi', 'meningkatkan produksi', 1],
                        // C2
                        ['Salah satu faktor psikologis yang mempengaruhi perilaku konsumsi adalah …', 'motivasi', 'persepsi', 'sikap', 'semua jawaban benar', 3],
                        ['Konsumsi berkelanjutan membantu mengurangi …', 'limbah', 'konsumsi energi', 'eksploitasi sumber daya', 'semua jawaban benar', 3],
                        ['Perilaku konsumsi generasi muda sering dipengaruhi oleh …', 'tren digital', 'media sosial', 'lingkungan sosial', 'semua jawaban benar', 3],
                        ['Perencanaan pembelian dapat membantu …', 'mengurangi konsumsi impulsif', 'meningkatkan konsumsi', 'meningkatkan limbah', 'meningkatkan produksi', 0],
                        ['Salah satu cara mengurangi limbah adalah …', 'menggunakan produk sekali pakai', 'menggunakan produk yang dapat digunakan kembali', 'membeli barang mahal', 'membeli barang diskon', 1],
                        // C3
                        ['Memilih produk lokal untuk mengurangi jejak karbon transportasi merupakan contoh …', 'konsumsi impulsif', 'konsumsi berkelanjutan', 'konsumsi konvensional', 'konsumsi spekulatif', 1],
                        ['Memilih produk dengan label ramah lingkungan menunjukkan …', 'konsumsi impulsif', 'konsumsi berkelanjutan', 'konsumsi tradisional', 'konsumsi spekulatif', 1],
                        ['Mahasiswa yang menunda pembelian barang karena tidak dibutuhkan menunjukkan …', 'konsumsi impulsif', 'konsumsi rasional', 'konsumsi spekulatif', 'konsumsi berlebihan', 1],
                        ['Mengurangi penggunaan produk sekali pakai dapat membantu …', 'meningkatkan limbah', 'mengurangi dampak lingkungan', 'meningkatkan konsumsi', 'meningkatkan produksi', 1],
                        // C4
                        ['Hubungan antara konsumsi dan lingkungan menunjukkan bahwa …', 'konsumsi tidak mempengaruhi lingkungan', 'konsumsi mempengaruhi penggunaan sumber daya', 'lingkungan tidak dipengaruhi aktivitas ekonomi', 'konsumsi tidak berhubungan dengan lingkungan', 1],
                        ['Perilaku konsumsi generasi muda sering dipengaruhi oleh …', 'tren digital', 'media sosial', 'norma sosial', 'semua jawaban benar', 3],
                        ['Perilaku konsumsi impulsif biasanya terjadi ketika …', 'konsumen membuat perencanaan', 'konsumen membeli tanpa mempertimbangkan kebutuhan', 'konsumen membuat anggaran', 'konsumen mempertimbangkan dampak lingkungan', 1],
                        ['Konsumsi berkelanjutan membantu menjaga …', 'keseimbangan ekosistem', 'keseimbangan ekonomi', 'keseimbangan sosial', 'semua jawaban benar', 3],
                        ['Hubungan antara teknologi digital dan konsumsi menunjukkan bahwa …', 'teknologi tidak mempengaruhi konsumsi', 'teknologi dapat meningkatkan konsumsi impulsif', 'teknologi mengurangi konsumsi', 'teknologi mengurangi transaksi', 1],
                        // C5
                        ['Strategi paling efektif untuk mengurangi konsumsi impulsif adalah …', 'meningkatkan diskon', 'meningkatkan literasi keuangan', 'meningkatkan konsumsi', 'meningkatkan promosi', 1],
                        ['Kebijakan pemerintah yang paling efektif untuk mendorong konsumsi berkelanjutan adalah …', 'meningkatkan iklan produk', 'edukasi konsumen', 'meningkatkan konsumsi', 'menurunkan harga semua produk', 1],
                        ['Dalam perspektif keberlanjutan, keputusan konsumsi terbaik adalah …', 'membeli produk murah', 'membeli produk ramah lingkungan', 'membeli produk populer', 'membeli produk diskon', 1],
                        // C6
                        ['Program kampus yang dapat mengurangi limbah plastik adalah …', 'penggunaan plastik sekali pakai', 'program pengurangan sampah', 'peningkatan konsumsi', 'promosi produk impor', 1],
                        ['Mahasiswa yang ingin menerapkan konsumsi berkelanjutan dapat memulai dengan …', 'membeli produk murah', 'merencanakan pembelian', 'meningkatkan konsumsi', 'mengikuti tren', 1],
                        ['Pendekatan terbaik untuk membangun budaya konsumsi berkelanjutan adalah …', 'meningkatkan produksi', 'edukasi dan perubahan perilaku konsumen', 'meningkatkan konsumsi', 'meningkatkan eksploitasi sumber daya', 1],
                        ['Jika masyarakat memiliki literasi konsumsi berkelanjutan yang baik, maka kemungkinan yang terjadi adalah …', 'peningkatan limbah', 'penggunaan sumber daya lebih bijak', 'peningkatan konsumsi impulsif', 'peningkatan eksploitasi sumber daya', 1],
                    ],
                ],
            ],
        ];
    }

    private function module3(): array
    {
        return [
            'Perencanaan Keuangan Mahasiswa' => [
                [
                    'title' => 'Pretest Modul 3: Perencanaan Keuangan',
                    'description' => 'Pretest untuk mengukur pemahaman awal tentang keputusan keuangan dan investasi berkelanjutan.',
                    'is_pretest' => true, 'is_posttest' => false,
                    'questions' => [
                        // C1
                        ['Keputusan keuangan adalah proses …', 'meningkatkan konsumsi', 'menentukan penggunaan sumber daya keuangan', 'meningkatkan produksi', 'meningkatkan pendapatan', 1],
                        ['Salah satu tujuan investasi adalah …', 'meningkatkan konsumsi', 'memperoleh keuntungan jangka panjang', 'meningkatkan pengeluaran', 'mengurangi pendapatan', 1],
                        ['Investasi yang mempertimbangkan dampak lingkungan disebut …', 'investasi konvensional', 'investasi spekulatif', 'investasi berkelanjutan', 'investasi jangka pendek', 2],
                        ['Diversifikasi investasi berarti …', 'menaruh semua dana pada satu investasi', 'membagi investasi pada beberapa instrumen', 'menghindari investasi', 'meningkatkan konsumsi', 1],
                        // C2
                        ['Perencanaan keuangan membantu individu untuk …', 'meningkatkan konsumsi', 'mencapai tujuan finansial', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                        ['Investasi berkelanjutan bertujuan untuk …', 'memperoleh keuntungan jangka pendek', 'memperoleh keuntungan tanpa mempertimbangkan dampak', 'memperoleh keuntungan dengan mempertimbangkan keberlanjutan', 'meningkatkan konsumsi', 2],
                        ['Literasi keuangan membantu individu dalam …', 'memahami produk investasi', 'meningkatkan konsumsi', 'meningkatkan utang', 'menghindari tabungan', 0],
                        ['Risiko investasi dapat dikurangi dengan …', 'meningkatkan konsumsi', 'diversifikasi investasi', 'menghindari investasi', 'meningkatkan pengeluaran', 1],
                        ['Mahasiswa perlu memahami investasi karena …', 'menjadi investor masa depan', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan pengeluaran', 0],
                        // C3
                        ['Seorang mahasiswa menyisihkan sebagian uangnya untuk membeli reksa dana setiap bulan. Tindakan ini menunjukkan …', 'konsumsi impulsif', 'perilaku investasi', 'pemborosan', 'spekulasi', 1],
                        ['Memilih investasi pada perusahaan energi terbarukan merupakan contoh …', 'investasi spekulatif', 'investasi berkelanjutan', 'investasi tradisional', 'investasi konsumtif', 1],
                        ['Mahasiswa yang mempelajari risiko sebelum berinvestasi menunjukkan …', 'keputusan investasi rasional', 'konsumsi impulsif', 'pemborosan', 'spekulasi', 0],
                        ['Memilih investasi dengan mempertimbangkan dampak sosial menunjukkan …', 'investasi konvensional', 'investasi berkelanjutan', 'investasi spekulatif', 'investasi impulsif', 1],
                        // C4
                        ['Diversifikasi investasi dapat mengurangi risiko karena …', 'meningkatkan keuntungan', 'menyebarkan dana pada berbagai investasi', 'meningkatkan konsumsi', 'meningkatkan utang', 1],
                        ['Hubungan antara literasi keuangan dan keputusan investasi menunjukkan bahwa …', 'literasi tidak penting', 'literasi membantu membuat keputusan investasi lebih baik', 'literasi meningkatkan konsumsi', 'literasi meningkatkan risiko', 1],
                        ['Investor yang tidak melakukan diversifikasi berpotensi mengalami …', 'risiko lebih besar', 'keuntungan lebih tinggi', 'risiko lebih kecil', 'keuntungan stabil', 0],
                        ['Mahasiswa yang memahami ESG cenderung memilih investasi yang …', 'merusak lingkungan', 'berkelanjutan', 'spekulatif', 'impulsif', 1],
                        ['Perilaku investasi rasional biasanya didasarkan pada …', 'tren pasar', 'analisis risiko dan keuntungan', 'rekomendasi teman', 'promosi investasi', 1],
                        // C5
                        ['Jika seorang investor memilih perusahaan ramah lingkungan meskipun keuntungannya sedikit lebih rendah, keputusan tersebut mencerminkan …', 'investasi spekulatif', 'investasi berkelanjutan', 'investasi impulsif', 'investasi konsumtif', 1],
                        ['Strategi terbaik untuk meningkatkan literasi investasi mahasiswa adalah …', 'promosi konsumsi', 'edukasi investasi dan literasi keuangan', 'peningkatan kredit', 'promosi belanja', 1],
                        ['Keputusan investasi yang paling bertanggung jawab adalah keputusan yang …', 'hanya mempertimbangkan keuntungan', 'mempertimbangkan dampak sosial dan lingkungan', 'mengikuti tren pasar', 'mengikuti rekomendasi teman', 1],
                        // C6
                        ['Jika Anda diminta merancang strategi investasi bagi mahasiswa, langkah pertama adalah …', 'meningkatkan konsumsi', 'menentukan tujuan keuangan', 'meningkatkan utang', 'membeli produk mahal', 1],
                        ['Strategi yang tepat untuk membangun portofolio investasi adalah …', 'menaruh semua dana pada satu investasi', 'melakukan diversifikasi investasi', 'menghindari investasi', 'meningkatkan konsumsi', 1],
                        ['Pendekatan terbaik untuk membangun budaya investasi berkelanjutan adalah …', 'meningkatkan konsumsi', 'edukasi literasi keuangan dan keberlanjutan', 'meningkatkan produksi', 'meningkatkan eksploitasi sumber daya', 1],
                        ['Jika masyarakat memiliki literasi investasi yang baik maka …', 'risiko investasi meningkat', 'keputusan investasi menjadi lebih rasional', 'konsumsi meningkat', 'utang meningkat', 1],
                    ],
                ],
                [
                    'title' => 'Posttest Modul 3: Perencanaan Keuangan',
                    'description' => 'Posttest untuk mengukur pemahaman setelah mempelajari modul keputusan keuangan dan investasi berkelanjutan.',
                    'is_pretest' => false, 'is_posttest' => true,
                    'questions' => [
                        // C1
                        ['Investasi merupakan kegiatan …', 'menggunakan uang untuk konsumsi', 'menanamkan dana untuk memperoleh keuntungan di masa depan', 'menghabiskan pendapatan', 'membeli barang kebutuhan', 1],
                        ['Contoh instrumen investasi adalah …', 'saham', 'makanan', 'pakaian', 'transportasi', 0],
                        ['Hubungan antara risiko dan keuntungan investasi adalah …', 'semakin tinggi risiko semakin tinggi potensi keuntungan', 'risiko tidak mempengaruhi keuntungan', 'semakin tinggi risiko semakin rendah keuntungan', 'tidak ada hubungan', 0],
                        ['Salah satu faktor yang mempengaruhi keputusan investasi adalah …', 'tingkat pendapatan', 'pengetahuan keuangan', 'tujuan investasi', 'semua jawaban benar', 3],
                        // C2
                        ['Diversifikasi investasi penting karena …', 'meningkatkan konsumsi', 'mengurangi risiko', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                        ['Konsep ESG dalam investasi berkaitan dengan …', 'lingkungan, sosial, dan tata kelola', 'ekonomi dan perdagangan', 'produksi dan distribusi', 'konsumsi dan produksi', 0],
                        ['Salah satu manfaat investasi adalah …', 'meningkatkan pengeluaran', 'meningkatkan nilai aset', 'meningkatkan konsumsi', 'meningkatkan utang', 1],
                        ['Investor yang mempertimbangkan ESG biasanya memperhatikan …', 'dampak sosial perusahaan', 'dampak lingkungan perusahaan', 'tata kelola perusahaan', 'semua jawaban benar', 3],
                        ['Tujuan utama literasi investasi adalah …', 'meningkatkan konsumsi', 'membantu pengambilan keputusan investasi', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                        // C3
                        ['Jika seseorang menempatkan dana pada saham, obligasi, dan reksa dana sekaligus, maka ia menerapkan …', 'spekulasi', 'diversifikasi investasi', 'konsumsi', 'pemborosan', 1],
                        ['Seseorang yang membuat rencana keuangan untuk tabungan dan investasi menunjukkan …', 'perilaku konsumtif', 'perencanaan keuangan', 'pemborosan', 'spekulasi', 1],
                        ['Jika seseorang menabung untuk investasi masa depan, maka ia menerapkan …', 'perencanaan keuangan', 'konsumsi impulsif', 'spekulasi', 'pemborosan', 0],
                        ['Seseorang yang menyusun portofolio investasi menunjukkan …', 'perencanaan investasi', 'konsumsi impulsif', 'pemborosan', 'spekulasi', 0],
                        // C4
                        ['Jika seseorang berinvestasi tanpa memahami risiko investasi, maka kemungkinan yang terjadi adalah …', 'keuntungan pasti', 'kerugian finansial', 'peningkatan tabungan', 'peningkatan pendapatan', 1],
                        ['Perencanaan keuangan yang buruk biasanya menyebabkan …', 'stabilitas finansial', 'masalah keuangan', 'peningkatan investasi', 'peningkatan tabungan', 1],
                        ['Investasi berkelanjutan berbeda dari investasi konvensional karena …', 'hanya fokus pada keuntungan', 'mempertimbangkan dampak lingkungan dan sosial', 'tidak menghasilkan keuntungan', 'tidak mempertimbangkan risiko', 1],
                        ['Hubungan antara investasi dan pembangunan berkelanjutan menunjukkan bahwa …', 'investasi tidak mempengaruhi lingkungan', 'investasi dapat mendukung pembangunan berkelanjutan', 'investasi hanya meningkatkan keuntungan', 'investasi tidak berhubungan dengan ekonomi', 1],
                        ['Perencanaan investasi membantu individu untuk …', 'meningkatkan konsumsi', 'mencapai tujuan finansial jangka panjang', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                        // C5
                        ['Keputusan investasi yang baik seharusnya mempertimbangkan …', 'tren pasar', 'analisis risiko dan keuntungan', 'rekomendasi teman', 'promosi investasi', 1],
                        ['Investor yang mempertimbangkan ESG dalam investasinya menunjukkan …', 'investasi spekulatif', 'investasi berkelanjutan', 'investasi impulsif', 'investasi konsumtif', 1],
                        ['Jika seorang investor ingin mengurangi risiko portofolio, strategi terbaik adalah …', 'menaruh semua dana pada satu investasi', 'melakukan diversifikasi investasi', 'menghindari investasi', 'meningkatkan konsumsi', 1],
                        // C6
                        ['Program kampus yang paling efektif untuk meningkatkan literasi investasi adalah …', 'promosi konsumsi', 'pelatihan investasi dan literasi keuangan', 'peningkatan kredit konsumsi', 'promosi belanja', 1],
                        ['Mahasiswa yang ingin mulai berinvestasi sebaiknya terlebih dahulu …', 'mengikuti tren pasar', 'memahami risiko investasi', 'membeli saham mahal', 'meningkatkan konsumsi', 1],
                        ['Strategi terbaik untuk meningkatkan investasi berkelanjutan adalah …', 'promosi investasi spekulatif', 'edukasi ESG', 'meningkatkan konsumsi', 'meningkatkan kredit', 1],
                        ['Jika pemerintah ingin meningkatkan investasi berkelanjutan maka langkah terbaik adalah …', 'meningkatkan konsumsi', 'memberikan edukasi dan regulasi ESG', 'meningkatkan produksi', 'meningkatkan eksploitasi sumber daya', 1],
                    ],
                ],
            ],
        ];
    }

    private function module4(): array
    {
        return [
            'Tabungan dan Investasi untuk Generasi Muda' => [
                [
                    'title' => 'Pretest Modul 4: Tabungan & Investasi',
                    'description' => 'Pretest untuk mengukur pemahaman awal tentang pengelolaan keuangan pribadi.',
                    'is_pretest' => true, 'is_posttest' => false,
                    'questions' => [
                        // C1
                        ['Pengelolaan keuangan pribadi adalah proses …', 'meningkatkan konsumsi', 'mengatur pendapatan dan pengeluaran', 'meningkatkan produksi', 'meningkatkan utang', 1],
                        ['Perencanaan keuangan adalah proses …', 'menentukan tujuan keuangan dan strategi mencapainya', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan produksi', 0],
                        ['Dana darurat digunakan untuk …', 'membeli barang mewah', 'menghadapi kebutuhan tidak terduga', 'meningkatkan konsumsi', 'meningkatkan produksi', 1],
                        ['Investasi dalam perencanaan keuangan bertujuan untuk …', 'meningkatkan konsumsi', 'meningkatkan nilai aset', 'meningkatkan pengeluaran', 'meningkatkan utang', 1],
                        // C2
                        ['Perencanaan keuangan penting karena membantu individu …', 'meningkatkan konsumsi', 'mencapai tujuan finansial', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                        ['Dana darurat penting karena …', 'meningkatkan konsumsi', 'menghadapi kondisi tidak terduga', 'meningkatkan produksi', 'meningkatkan utang', 1],
                        ['Perencanaan investasi mempertimbangkan …', 'tujuan keuangan', 'risiko investasi', 'jangka waktu investasi', 'semua jawaban benar', 3],
                        ['Salah satu tujuan investasi adalah …', 'meningkatkan konsumsi', 'mencapai tujuan keuangan jangka panjang', 'meningkatkan pengeluaran', 'meningkatkan utang', 1],
                        ['Anggaran membantu individu untuk …', 'meningkatkan konsumsi', 'mengontrol pengeluaran', 'meningkatkan utang', 'meningkatkan produksi', 1],
                        // C3
                        ['Mahasiswa yang membuat anggaran bulanan menunjukkan …', 'konsumsi impulsif', 'perencanaan keuangan', 'pemborosan', 'spekulasi', 1],
                        ['Jika seseorang mengalokasikan dana untuk investasi masa depan maka ia menerapkan …', 'perencanaan keuangan', 'konsumsi impulsif', 'spekulasi', 'pemborosan', 0],
                        ['Menyusun tujuan keuangan sebelum membuat anggaran menunjukkan …', 'perencanaan keuangan', 'konsumsi impulsif', 'spekulasi', 'pemborosan', 0],
                        ['Jika seseorang menghindari utang konsumtif maka ia menunjukkan …', 'pengelolaan keuangan yang baik', 'konsumsi impulsif', 'pemborosan', 'spekulasi', 0],
                        // C4
                        ['Tidak memiliki dana darurat dapat menyebabkan …', 'stabilitas finansial', 'kesulitan menghadapi kondisi darurat', 'peningkatan investasi', 'peningkatan tabungan', 1],
                        ['Hubungan antara literasi keuangan dan pengelolaan keuangan menunjukkan bahwa …', 'literasi keuangan tidak penting', 'literasi keuangan membantu pengambilan keputusan finansial', 'literasi meningkatkan konsumsi', 'literasi meningkatkan utang', 1],
                        ['Pengelolaan keuangan pribadi yang baik membantu individu …', 'mencapai stabilitas finansial', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan pengeluaran', 0],
                        ['Perencanaan keuangan berkelanjutan membantu individu …', 'meningkatkan konsumsi', 'membuat keputusan finansial yang bertanggung jawab', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                        ['Investasi tanpa perencanaan dapat menyebabkan …', 'stabilitas finansial', 'risiko kerugian', 'peningkatan tabungan', 'peningkatan pendapatan', 1],
                        // C5
                        ['Jika seseorang harus memilih antara konsumsi jangka pendek dan tabungan jangka panjang, keputusan yang paling bijak adalah …', 'meningkatkan konsumsi', 'menabung untuk masa depan', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                        ['Keputusan finansial yang bertanggung jawab adalah keputusan yang …', 'mempertimbangkan dampak ekonomi', 'mempertimbangkan dampak sosial', 'mempertimbangkan dampak lingkungan', 'semua jawaban benar', 3],
                        ['Jika seseorang tidak membuat anggaran keuangan maka kemungkinan yang terjadi adalah …', 'stabilitas finansial', 'pengeluaran tidak terkontrol', 'peningkatan investasi', 'peningkatan tabungan', 1],
                        // C6
                        ['Jika Anda diminta merancang program literasi keuangan di kampus maka langkah pertama adalah …', 'meningkatkan konsumsi', 'meningkatkan kesadaran mahasiswa tentang pengelolaan keuangan', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                        ['Mahasiswa yang ingin meningkatkan stabilitas finansial dapat memulai dengan …', 'meningkatkan konsumsi', 'membuat perencanaan keuangan', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                        ['Jika seseorang ingin mempersiapkan masa depan finansial maka ia harus …', 'meningkatkan konsumsi', 'menabung dan berinvestasi', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                        ['Strategi terbaik untuk menghadapi kondisi darurat adalah …', 'meningkatkan konsumsi', 'memiliki dana darurat', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                    ],
                ],
                [
                    'title' => 'Posttest Modul 4: Tabungan & Investasi',
                    'description' => 'Posttest untuk mengukur pemahaman setelah mempelajari modul pengelolaan keuangan pribadi.',
                    'is_pretest' => false, 'is_posttest' => true,
                    'questions' => [
                        // C1
                        ['Salah satu tujuan pengelolaan keuangan adalah …', 'meningkatkan konsumsi', 'mencapai stabilitas finansial', 'meningkatkan pengeluaran', 'meningkatkan utang', 1],
                        ['Anggaran keuangan digunakan untuk …', 'meningkatkan konsumsi', 'mengontrol pengeluaran', 'meningkatkan utang', 'meningkatkan produksi', 1],
                        ['Salah satu komponen pengelolaan keuangan adalah …', 'tabungan', 'investasi', 'pengeluaran', 'semua jawaban benar', 3],
                        ['Utang konsumtif adalah utang yang digunakan untuk …', 'kegiatan produktif', 'membeli barang konsumsi', 'investasi', 'tabungan', 1],
                        // C2
                        ['Metode penganggaran 50-30-20 berarti …', '50% kebutuhan, 30% keinginan, 20% tabungan', '50% investasi, 30% konsumsi, 20% utang', '50% tabungan, 30% kebutuhan, 20% konsumsi', '50% konsumsi, 30% investasi, 20% utang', 0],
                        ['Salah satu manfaat tabungan adalah …', 'meningkatkan konsumsi', 'memenuhi kebutuhan masa depan', 'meningkatkan pengeluaran', 'meningkatkan utang', 1],
                        ['Pengelolaan utang yang baik berarti …', 'menggunakan utang secara produktif', 'menggunakan utang tanpa perhitungan', 'meningkatkan utang konsumtif', 'mengabaikan kemampuan membayar', 0],
                        ['Perencanaan keuangan berkelanjutan mempertimbangkan …', 'dampak ekonomi', 'dampak sosial', 'dampak lingkungan', 'semua jawaban benar', 3],
                        ['Literasi keuangan membantu individu untuk …', 'memahami pengelolaan keuangan', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan pengeluaran', 0],
                        // C3
                        ['Seseorang yang menyisihkan sebagian pendapatan untuk tabungan menunjukkan …', 'pengelolaan keuangan yang baik', 'konsumsi impulsif', 'pemborosan', 'spekulasi', 0],
                        ['Mengurangi pengeluaran yang tidak penting merupakan contoh …', 'konsumsi impulsif', 'pengendalian pengeluaran', 'pemborosan', 'spekulasi', 1],
                        ['Mahasiswa yang memiliki dana darurat menunjukkan …', 'kesiapan finansial', 'konsumsi impulsif', 'pemborosan', 'spekulasi', 0],
                        // C4
                        ['Perencanaan keuangan yang buruk biasanya menyebabkan …', 'stabilitas finansial', 'masalah keuangan', 'peningkatan investasi', 'peningkatan tabungan', 1],
                        ['Utang yang tidak dikelola dengan baik dapat menyebabkan …', 'stabilitas finansial', 'masalah keuangan', 'peningkatan investasi', 'peningkatan tabungan', 1],
                        ['Anggaran membantu individu menghindari …', 'tabungan', 'pemborosan', 'investasi', 'pendapatan', 1],
                        ['Hubungan antara tabungan dan investasi menunjukkan bahwa …', 'tabungan membantu mempersiapkan investasi', 'tabungan tidak berhubungan dengan investasi', 'investasi tidak membutuhkan tabungan', 'investasi meningkatkan konsumsi', 0],
                        ['Pengelolaan keuangan yang baik biasanya melibatkan …', 'perencanaan', 'pengendalian pengeluaran', 'evaluasi keuangan', 'semua jawaban benar', 3],
                        ['Perencanaan keuangan membantu individu menghadapi …', 'kebutuhan masa depan', 'konsumsi impulsif', 'pemborosan', 'spekulasi', 0],
                        // C5
                        ['Strategi terbaik untuk mengelola utang adalah …', 'menggunakan utang secara produktif', 'menggunakan utang tanpa perhitungan', 'meningkatkan utang konsumtif', 'mengabaikan kemampuan membayar', 0],
                        ['Strategi terbaik untuk meningkatkan stabilitas finansial adalah …', 'meningkatkan konsumsi', 'perencanaan keuangan yang baik', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                        ['Perencanaan keuangan berkelanjutan membantu individu membuat keputusan yang …', 'konsumtif', 'bertanggung jawab', 'spekulatif', 'impulsif', 1],
                        // C6
                        ['Strategi terbaik untuk meningkatkan tabungan mahasiswa adalah …', 'meningkatkan konsumsi', 'membuat anggaran keuangan', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                        ['Strategi terbaik untuk membangun budaya pengelolaan keuangan yang baik adalah …', 'meningkatkan konsumsi', 'edukasi literasi keuangan', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                        ['Perencanaan keuangan yang baik membantu individu …', 'mencapai tujuan finansial', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan pengeluaran', 0],
                        ['Pendekatan terbaik untuk membangun kesejahteraan finansial jangka panjang adalah …', 'meningkatkan konsumsi', 'pengelolaan keuangan yang bijak', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                    ],
                ],
            ],
        ];
    }

    private function module5(): array
    {
        return [
            'Digitalisasi Keuangan bagi Mahasiswa' => [
                [
                    'title' => 'Pretest Modul 5: Digitalisasi Keuangan',
                    'description' => 'Pretest untuk mengukur pemahaman awal tentang perencanaan keuangan berkelanjutan.',
                    'is_pretest' => true, 'is_posttest' => false,
                    'questions' => [
                        // C1 – C2 (Mudah)
                        ['Perencanaan keuangan merupakan proses untuk …', 'meningkatkan konsumsi', 'mengelola sumber daya keuangan untuk mencapai tujuan finansial', 'meningkatkan utang', 'meningkatkan gaya hidup', 1],
                        ['Tujuan utama perencanaan keuangan pribadi adalah …', 'meningkatkan pengeluaran', 'mengalokasikan sumber daya keuangan secara optimal', 'meningkatkan konsumsi barang', 'menghindari tabungan', 1],
                        ['Tahap pertama dalam perencanaan keuangan adalah …', 'evaluasi', 'analisis kondisi keuangan', 'implementasi', 'investasi', 1],
                        ['Dana darurat berfungsi untuk …', 'investasi jangka panjang', 'kebutuhan rekreasi', 'menghadapi kondisi tak terduga', 'membeli barang mewah', 2],
                        ['Green financial planning merupakan perencanaan keuangan yang …', 'hanya fokus pada keuntungan', 'mempertimbangkan aspek lingkungan dan sosial', 'meningkatkan konsumsi', 'mengurangi tabungan', 1],
                        ['Green budgeting adalah …', 'penganggaran untuk meningkatkan konsumsi', 'penganggaran yang mempertimbangkan dampak lingkungan', 'penganggaran untuk investasi jangka pendek', 'penganggaran tanpa perencanaan', 1],
                        // C3 (Sedang)
                        ['Mahasiswa yang mencatat pemasukan dan pengeluaran bulanan sedang melakukan tahap …', 'implementasi', 'analisis kondisi keuangan', 'evaluasi', 'investasi', 1],
                        ['Menyisihkan sebagian uang saku untuk tabungan merupakan contoh …', 'konsumsi impulsif', 'implementasi rencana keuangan', 'evaluasi keuangan', 'investasi jangka panjang', 1],
                        ['Menggunakan botol minum isi ulang merupakan contoh …', 'konsumsi berlebihan', 'konsumsi berkelanjutan', 'konsumsi impulsif', 'konsumsi massal', 1],
                        ['Memilih transportasi umum dibanding kendaraan pribadi bertujuan untuk …', 'meningkatkan konsumsi energi', 'mengurangi emisi karbon', 'meningkatkan pengeluaran', 'meningkatkan konsumsi bahan bakar', 1],
                        // C4 (Sedang)
                        ['Kurangnya perencanaan keuangan dapat menyebabkan …', 'peningkatan tabungan', 'pengeluaran tidak terkontrol', 'peningkatan investasi', 'stabilitas finansial', 1],
                        ['Konsumsi impulsif dapat berdampak pada …', 'peningkatan tabungan', 'peningkatan investasi', 'berkurangnya kemampuan menabung', 'peningkatan pendapatan', 2],
                        ['Green budgeting membantu individu …', 'meningkatkan konsumsi', 'mengidentifikasi pengeluaran tidak penting', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                        ['Sustainable saving bertujuan untuk …', 'meningkatkan konsumsi', 'menabung tanpa tujuan', 'meningkatkan stabilitas finansial dan keberlanjutan', 'meningkatkan pengeluaran', 2],
                        // C5 – C6 (Sulit)
                        ['Investasi berbasis ESG mempertimbangkan faktor …', 'harga saham', 'keuntungan jangka pendek', 'lingkungan, sosial, dan tata kelola', 'konsumsi pasar', 2],
                        ['Reksa dana ESG adalah …', 'investasi berbasis spekulasi', 'investasi pada perusahaan berkelanjutan', 'investasi jangka pendek', 'investasi konsumtif', 1],
                        ['Diversifikasi investasi dilakukan untuk …', 'meningkatkan risiko', 'mengurangi risiko', 'meningkatkan konsumsi', 'meningkatkan utang', 1],
                        ['Mahasiswa yang mengurangi pembelian barang tidak perlu sedang menerapkan …', 'konsumsi impulsif', 'sustainable consumption', 'konsumsi berlebihan', 'konsumsi spekulatif', 1],
                        ['Investasi pada green bonds dapat mendukung …', 'proyek ramah lingkungan', 'konsumsi individu', 'investasi spekulatif', 'peningkatan utang', 0],
                        ['Literasi keuangan berkelanjutan membantu individu …', 'meningkatkan konsumsi', 'membuat keputusan finansial yang bertanggung jawab', 'meningkatkan utang', 'mengurangi investasi', 1],
                        ['Jika seseorang mengalokasikan tabungan pada instrumen ESG maka ia …', 'hanya mengejar keuntungan', 'mempertimbangkan dampak sosial dan lingkungan', 'menghindari investasi', 'meningkatkan konsumsi', 1],
                        ['Perencanaan keuangan yang baik dapat membantu individu …', 'menghindari semua risiko', 'menghadapi ketidakpastian ekonomi', 'meningkatkan konsumsi', 'meningkatkan utang', 1],
                        ['Sustainable personal finance mengintegrasikan …', 'konsumsi dan investasi', 'ESG dalam keputusan finansial', 'tabungan dan konsumsi', 'investasi jangka pendek', 1],
                        ['Mahasiswa sebagai agen perubahan dapat mempengaruhi …', 'perilaku konsumsi masyarakat', 'produksi perusahaan', 'kebijakan pemerintah', 'sistem pasar', 0],
                        ['Integrasi keberlanjutan dalam keuangan pribadi bertujuan untuk …', 'meningkatkan konsumsi', 'mendukung pembangunan berkelanjutan', 'meningkatkan utang', 'meningkatkan spekulasi', 1],
                    ],
                ],
                [
                    'title' => 'Posttest Modul 5: Digitalisasi Keuangan',
                    'description' => 'Posttest untuk mengukur pemahaman setelah mempelajari modul perencanaan keuangan berkelanjutan.',
                    'is_pretest' => false, 'is_posttest' => true,
                    'questions' => [
                        ['Pengelolaan keuangan pribadi meliputi aktivitas seperti …', 'pengeluaran tanpa perencanaan', 'pengelolaan pendapatan, tabungan, dan investasi', 'peningkatan konsumsi', 'penghindaran investasi', 1],
                        ['Tujuan jangka panjang dalam perencanaan keuangan adalah …', 'membeli makanan', 'dana pensiun', 'transportasi harian', 'kebutuhan mingguan', 1],
                        ['Penyusunan strategi keuangan meliputi …', 'investasi, tabungan, dan anggaran', 'konsumsi impulsif', 'peningkatan utang', 'pengeluaran tidak terkontrol', 0],
                        ['Evaluasi keuangan dilakukan untuk …', 'meningkatkan konsumsi', 'menilai keberhasilan rencana keuangan', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                        ['Sustainable finance merupakan konsep keuangan yang …', 'hanya fokus keuntungan', 'mempertimbangkan aspek ekonomi, sosial, dan lingkungan', 'hanya fokus investasi', 'hanya fokus konsumsi', 1],
                        ['Penggunaan tas belanja reusable merupakan contoh …', 'konsumsi berkelanjutan', 'konsumsi massal', 'konsumsi impulsif', 'konsumsi berlebihan', 0],
                        ['Mahasiswa yang mengurangi penggunaan plastik sedang menerapkan …', 'green consumption', 'konsumsi massal', 'konsumsi impulsif', 'konsumsi spekulatif', 0],
                        ['Salah satu instrumen investasi ESG adalah …', 'obligasi hijau', 'pinjaman konsumtif', 'kartu kredit', 'kredit konsumsi', 0],
                        ['Profil risiko investor digunakan untuk …', 'menentukan jenis investasi yang sesuai', 'meningkatkan konsumsi', 'meningkatkan utang', 'mengurangi tabungan', 0],
                        ['Diversifikasi portofolio bertujuan …', 'meningkatkan konsumsi', 'mengurangi risiko investasi', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                        ['Konsumsi sadar (conscious consumption) berarti …', 'membeli semua barang', 'membeli barang tanpa pertimbangan', 'mempertimbangkan kebutuhan dan dampak lingkungan', 'membeli barang mahal', 2],
                        ['Green budgeting dapat mendorong individu …', 'mengurangi konsumsi impulsif', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan pengeluaran', 0],
                        ['Sustainable saving mendorong individu untuk …', 'menabung dan berinvestasi secara bertanggung jawab', 'meningkatkan konsumsi', 'menghindari investasi', 'meningkatkan utang', 0],
                        ['Financial technology dapat membantu individu …', 'meningkatkan konsumsi', 'memantau pengeluaran dan tabungan', 'meningkatkan utang', 'meningkatkan risiko', 1],
                        ['Reksa dana ESG mengalokasikan dana pada …', 'perusahaan dengan praktik keberlanjutan baik', 'perusahaan dengan keuntungan tinggi', 'perusahaan spekulatif', 'perusahaan konsumtif', 0],
                        ['Keputusan investasi yang mempertimbangkan ESG dapat …', 'mengurangi risiko jangka panjang', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan spekulasi', 0],
                        ['Sustainable consumption bertujuan …', 'meningkatkan produksi', 'memenuhi kebutuhan tanpa merusak lingkungan', 'meningkatkan konsumsi', 'meningkatkan utang', 1],
                        ['Mahasiswa yang menggunakan sepeda ke kampus sedang …', 'meningkatkan konsumsi', 'mengurangi emisi karbon', 'meningkatkan biaya', 'meningkatkan konsumsi energi', 1],
                        ['Green bonds digunakan untuk …', 'proyek lingkungan', 'konsumsi rumah tangga', 'investasi spekulatif', 'kredit konsumsi', 0],
                        ['Literasi keuangan berkelanjutan penting karena …', 'meningkatkan konsumsi', 'meningkatkan kesadaran finansial dan lingkungan', 'meningkatkan utang', 'meningkatkan spekulasi', 1],
                        ['Keputusan konsumsi dapat mempengaruhi …', 'lingkungan dan ekonomi', 'pendapatan negara', 'harga saham', 'produksi perusahaan', 0],
                        ['Sustainable personal finance menekankan …', 'keuntungan maksimal', 'keseimbangan antara finansial dan keberlanjutan', 'konsumsi tinggi', 'investasi spekulatif', 1],
                        ['Investor muda cenderung memilih investasi ESG karena …', 'hanya mengejar keuntungan', 'mempertimbangkan dampak sosial dan lingkungan', 'menghindari investasi', 'meningkatkan konsumsi', 1],
                        ['Green budgeting dapat membantu individu …', 'mengelola pengeluaran secara lebih bertanggung jawab', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan pengeluaran', 0],
                        ['Integrasi prinsip ESG dalam investasi bertujuan …', 'meningkatkan spekulasi', 'memperoleh keuntungan dan dampak sosial positif', 'meningkatkan konsumsi', 'meningkatkan utang', 1],
                    ],
                ],
            ],
        ];
    }

    private function module6(): array
    {
        return [
            'Tanggung Jawab Sosial Mahasiswa dalam Keuangan' => [
                [
                    'title' => 'Pretest Modul 6: Tanggung Jawab Sosial Keuangan',
                    'description' => 'Pretest untuk mengukur pemahaman awal tentang layanan keuangan digital dan fintech.',
                    'is_pretest' => true, 'is_posttest' => false,
                    'questions' => [
                        // C1 – C2 (Mudah)
                        ['Financial technology (fintech) adalah konsep yang merujuk pada …', 'sistem perdagangan digital', 'penggunaan teknologi digital dalam layanan keuangan', 'produksi barang berbasis teknologi', 'sistem pembayaran tunai', 1],
                        ['Tujuan utama perkembangan fintech adalah …', 'meningkatkan konsumsi masyarakat', 'meningkatkan efisiensi layanan keuangan', 'meningkatkan biaya transaksi', 'mengurangi akses keuangan', 1],
                        ['Salah satu contoh layanan fintech adalah …', 'e-wallet', 'toko ritel', 'supermarket', 'perusahaan manufaktur', 0],
                        ['Peer-to-peer lending merupakan …', 'sistem pembayaran digital', 'platform pinjaman yang menghubungkan peminjam dan pemberi dana', 'sistem investasi saham', 'layanan asuransi digital', 1],
                        ['Insurtech merupakan inovasi teknologi pada sektor …', 'investasi', 'perbankan', 'asuransi', 'perdagangan', 2],
                        ['Inklusi keuangan adalah kondisi ketika …', 'seluruh masyarakat memiliki akses layanan keuangan', 'masyarakat memiliki tabungan tinggi', 'masyarakat memiliki utang rendah', 'masyarakat memiliki investasi tinggi', 0],
                        // C3 (Sedang)
                        ['Menggunakan e-wallet untuk membayar makanan merupakan contoh …', 'digital payment', 'crowdfunding', 'insurtech', 'investasi digital', 0],
                        ['UMKM yang memperoleh pinjaman melalui aplikasi digital menggunakan layanan …', 'P2P lending', 'crowdfunding', 'digital banking', 'insurtech', 0],
                        ['Membeli reksa dana melalui aplikasi investasi digital merupakan contoh …', 'pembayaran digital', 'investasi digital', 'crowdfunding', 'pinjaman', 1],
                        ['Menggunakan mobile banking untuk transfer uang termasuk layanan …', 'digital banking', 'crowdfunding', 'insurtech', 'investasi', 0],
                        ['Aplikasi pengelolaan keuangan pribadi dapat membantu pengguna …', 'meningkatkan konsumsi', 'memantau pengeluaran', 'meningkatkan utang', 'meningkatkan pengeluaran', 1],
                        ['Digital finance merujuk pada layanan keuangan yang …', 'berbasis uang tunai', 'berbasis teknologi digital', 'berbasis perdagangan', 'berbasis barter', 1],
                        // C4 (Sedang)
                        ['Fintech dapat meningkatkan inklusi keuangan karena …', 'biaya layanan lebih mahal', 'layanan dapat diakses melalui teknologi digital', 'membutuhkan kantor cabang bank', 'meningkatkan biaya transaksi', 1],
                        ['Crowdfunding menjadi alternatif pembiayaan karena …', 'mengandalkan satu investor', 'menghimpun dana dari banyak individu', 'membutuhkan bank', 'membutuhkan jaminan', 1],
                        ['Reward-based crowdfunding memberikan …', 'bunga pinjaman', 'saham perusahaan', 'imbalan non-finansial', 'donasi', 2],
                        ['Lending-based crowdfunding memiliki karakteristik …', 'pemberian pinjaman dengan pengembalian dana', 'donasi tanpa imbalan', 'pemberian saham', 'pemberian hadiah', 0],
                        ['Digital finance meningkatkan transparansi karena …', 'transaksi dicatat secara elektronik', 'transaksi tidak tercatat', 'transaksi dilakukan secara tunai', 'transaksi dilakukan tanpa sistem', 0],
                        // C5 – C6 (Sulit)
                        ['Platform investasi digital dapat meningkatkan partisipasi investor karena …', 'modal investasi relatif kecil', 'biaya investasi tinggi', 'akses terbatas', 'risiko sangat besar', 0],
                        ['Fintech yang mendukung proyek energi terbarukan merupakan contoh …', 'investasi spekulatif', 'pembiayaan berdampak sosial', 'konsumsi digital', 'perdagangan digital', 1],
                        ['Crowdfunding sosial dapat digunakan untuk …', 'mendukung proyek lingkungan', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan spekulasi', 0],
                        ['Penggunaan fintech secara bijak dapat membantu individu …', 'mengelola keuangan lebih efektif', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan spekulasi', 0],
                        ['Fintech dapat membantu UMKM berkembang karena …', 'menyediakan akses pembiayaan', 'meningkatkan biaya operasional', 'meningkatkan konsumsi', 'meningkatkan risiko', 0],
                        ['Teknologi digital memungkinkan layanan keuangan menjadi …', 'lebih lambat', 'lebih mahal', 'lebih inklusif', 'lebih terbatas', 2],
                        ['Crowdfunding memungkinkan masyarakat …', 'berpartisipasi dalam pendanaan proyek', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan spekulasi', 0],
                        ['Integrasi fintech dengan keberlanjutan bertujuan untuk …', 'meningkatkan konsumsi', 'mendukung pembangunan berkelanjutan', 'meningkatkan utang', 'meningkatkan spekulasi', 1],
                    ],
                ],
                [
                    'title' => 'Posttest Modul 6: Tanggung Jawab Sosial Keuangan',
                    'description' => 'Posttest untuk mengukur pemahaman setelah mempelajari modul layanan keuangan digital dan fintech.',
                    'is_pretest' => false, 'is_posttest' => true,
                    'questions' => [
                        // C1 – C2
                        ['Fintech merupakan inovasi yang mengintegrasikan …', 'perdagangan dan teknologi', 'teknologi digital dengan layanan keuangan', 'produksi barang dengan teknologi', 'internet dengan perdagangan', 1],
                        ['Sistem pembayaran digital memungkinkan pengguna …', 'melakukan transaksi tanpa uang tunai', 'melakukan transaksi tunai saja', 'meningkatkan konsumsi', 'meningkatkan utang', 0],
                        ['Contoh sistem pembayaran digital adalah …', 'QR code payment', 'supermarket', 'pasar tradisional', 'toko ritel', 0],
                        ['Platform investasi digital memungkinkan investor …', 'berinvestasi melalui aplikasi', 'menghindari investasi', 'meningkatkan konsumsi', 'meningkatkan utang', 0],
                        ['Insurtech bertujuan untuk …', 'meningkatkan efisiensi layanan asuransi', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan investasi', 0],
                        ['Inklusi keuangan bertujuan untuk …', 'memperluas akses layanan keuangan', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan spekulasi', 0],
                        // C3
                        ['Menggunakan aplikasi mobile banking untuk membayar tagihan merupakan contoh …', 'digital banking', 'crowdfunding', 'investasi digital', 'insurtech', 0],
                        ['Platform P2P lending membantu …', 'mempertemukan peminjam dan investor', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan spekulasi', 0],
                        ['Platform crowdfunding memungkinkan …', 'pengumpulan dana dari banyak orang', 'peningkatan konsumsi', 'peningkatan utang', 'peningkatan spekulasi', 0],
                        ['Aplikasi pengelolaan keuangan membantu pengguna …', 'merencanakan anggaran', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan spekulasi', 0],
                        ['Platform investasi digital menyediakan …', 'akses investasi online', 'peningkatan konsumsi', 'peningkatan utang', 'peningkatan spekulasi', 0],
                        ['Penggunaan fintech dapat meningkatkan literasi keuangan karena …', 'menyediakan informasi finansial', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan spekulasi', 0],
                        // C4
                        ['Fintech dapat memperluas inklusi keuangan karena …', 'memerlukan kantor bank', 'memanfaatkan teknologi digital', 'meningkatkan biaya layanan', 'meningkatkan konsumsi', 1],
                        ['Crowdfunding menjadi penting bagi startup karena …', 'menyediakan akses pendanaan alternatif', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan spekulasi', 0],
                        ['Donation-based crowdfunding digunakan untuk …', 'proyek sosial', 'investasi saham', 'pinjaman bisnis', 'perdagangan', 0],
                        ['Equity crowdfunding memberikan investor …', 'saham perusahaan', 'bunga pinjaman', 'hadiah', 'donasi', 0],
                        ['Digital finance memungkinkan masyarakat …', 'mengakses layanan keuangan secara online', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan spekulasi', 0],
                        // C5 – C6
                        ['Fintech dapat meningkatkan efisiensi sistem keuangan karena …', 'transaksi lebih cepat', 'biaya lebih mahal', 'layanan lebih terbatas', 'akses lebih sulit', 0],
                        ['Platform crowdfunding sosial dapat membantu …', 'pendanaan proyek sosial', 'peningkatan konsumsi', 'peningkatan utang', 'peningkatan spekulasi', 0],
                        ['Fintech yang menyediakan pinjaman digital bagi UMKM dapat …', 'meningkatkan inklusi ekonomi', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan spekulasi', 0],
                        ['Integrasi fintech dengan investasi ESG dapat …', 'mendukung investasi berkelanjutan', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan spekulasi', 0],
                        ['Teknologi digital memungkinkan sistem keuangan menjadi …', 'lebih inklusif dan efisien', 'lebih mahal', 'lebih lambat', 'lebih terbatas', 0],
                        ['Crowdfunding memungkinkan masyarakat …', 'berpartisipasi dalam pembiayaan proyek', 'meningkatkan konsumsi', 'meningkatkan utang', 'meningkatkan spekulasi', 0],
                        ['Fintech dapat meningkatkan literasi keuangan melalui …', 'edukasi digital', 'peningkatan konsumsi', 'peningkatan utang', 'peningkatan spekulasi', 0],
                        ['Perkembangan fintech menunjukkan bahwa teknologi dapat …', 'mendukung transformasi sistem keuangan modern', 'mengurangi layanan keuangan', 'meningkatkan konsumsi', 'meningkatkan utang', 0],
                    ],
                ],
            ],
        ];
    }
}
