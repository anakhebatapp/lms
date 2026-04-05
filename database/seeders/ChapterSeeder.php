<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Material;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ChapterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $chapters = [
            [
                'title' => 'Pendahuluan: Generasi Muda, Literasi Keuangan, dan Literasi Keuangan Berkelanjutan',
                'description' => 'Memahami konsep literasi keuangan berkelanjutan, pentingnya green awareness untuk generasi muda, dan hubungan gaya hidup mahasiswa dengan isu lingkungan.',
                'icon' => '🌱',
                'order' => 1,
                'materials' => [
                    [
                        'type' => 'theory',
                        'title' => 'Konsep Literasi Keuangan Berkelanjutan',
                        'content' => 'Literasi keuangan berkelanjutan adalah pemahaman tentang cara mengelola keuangan pribadi dengan mempertimbangkan dampak terhadap lingkungan dan masyarakat. Ini melibatkan membuat keputusan keuangan yang tidak hanya menguntungkan diri sendiri, tetapi juga mendukung kesejahteraan planet dan generasi mendatang...',
                        'order' => 1,
                    ],
                    [
                        'type' => 'video',
                        'title' => 'Pentingnya Green Awareness untuk Generasi Muda',
                        'video_url' => 'https://www.youtube.com/embed/placeholder',
                        'content' => 'Video ini menjelaskan mengapa generasi muda perlu memiliki kesadaran lingkungan yang tinggi.',
                        'order' => 2,
                    ],
                    [
                        'type' => 'case_study',
                        'title' => 'Studi Kasus: Mahasiswa Peduli Lingkungan',
                        'content' => 'Kisah nyata mahasiswa yang berhasil mengurangi jejak karbon mereka melalui perubahan gaya hidup sederhana...',
                        'order' => 3,
                    ],
                    [
                        'type' => 'reflection',
                        'title' => 'Refleksi Diri: Apakah Gaya Hidupmu Ramah Lingkungan?',
                        'content' => '✓ Apakah saya menggunakan botol minum yang dapat digunakan kembali?\n✓ Apakah saya membawa tas belanja sendiri?\n✓ Apakah saya mengurangi penggunaan plastik sekali pakai?\n✓ Apakah saya memilih transportasi ramah lingkungan?',
                        'order' => 4,
                    ],
                ],
            ],
            [
                'title' => 'Pola Konsumsi Mahasiswa & Dampaknya pada Lingkungan',
                'description' => 'Menganalisis konsumsi harian mahasiswa dan bagaimana konsumsi berlebihan berdampak pada lingkungan. Memahami green consumerism.',
                'icon' => '🛒',
                'order' => 2,
                'materials' => [
                    [
                        'type' => 'theory',
                        'title' => 'Konsumsi Harian Mahasiswa',
                        'content' => 'Mahasiswa memiliki pola konsumsi yang unik, termasuk makanan cepat saji, transportasi, fashion, dan gadget. Mari kita pahami dampaknya...',
                        'order' => 1,
                    ],
                    [
                        'type' => 'theory',
                        'title' => 'Dampak Konsumsi Berlebihan pada Lingkungan',
                        'content' => 'Setiap produk yang kita beli memiliki jejak karbon. Fast fashion menghasilkan 10% dari emisi karbon global...',
                        'order' => 2,
                    ],
                    [
                        'type' => 'theory',
                        'title' => 'Green Consumerism: Pilihan Produk Ramah Lingkungan',
                        'content' => 'Green consumerism adalah praktik memilih produk yang ramah lingkungan, etis, dan berkelanjutan...',
                        'order' => 3,
                    ],
                ],
            ],
            [
                'title' => 'Perencanaan Keuangan Mahasiswa',
                'description' => 'Menyusun anggaran uang saku dengan prinsip ramah lingkungan, menghemat energi dan sumber daya.',
                'icon' => '💰',
                'order' => 3,
                'materials' => [
                    [
                        'type' => 'theory',
                        'title' => 'Menyusun Anggaran Uang Saku Berkelanjutan',
                        'content' => 'Anggaran berkelanjutan mempertimbangkan tidak hanya aspek finansial, tetapi juga dampak lingkungan dari pengeluaran kita...',
                        'order' => 1,
                    ],
                    [
                        'type' => 'theory',
                        'title' => 'Menghemat Energi dan Sumber Daya',
                        'content' => 'Tips praktis menghemat listrik, air, dan bahan bakar dalam kehidupan sehari-hari mahasiswa...',
                        'order' => 2,
                    ],
                    [
                        'type' => 'case_study',
                        'title' => 'Perbandingan: Mahasiswa Konsumtif vs Berkelanjutan',
                        'content' => 'Studi kasus perbandingan pengeluaran bulanan dua mahasiswa dengan pola konsumsi berbeda...',
                        'order' => 3,
                    ],
                ],
            ],
            [
                'title' => 'Tabungan dan Investasi untuk Generasi Muda',
                'description' => 'Mengenal instrumen investasi sederhana dan ramah lingkungan seperti reksadana ESG, green sukuk retail, dan impact investing.',
                'icon' => '📈',
                'order' => 4,
                'materials' => [
                    [
                        'type' => 'theory',
                        'title' => 'Pentingnya Menabung Sejak Dini',
                        'content' => 'Memulai kebiasaan menabung sejak mahasiswa akan memberikan fondasi keuangan yang kuat di masa depan...',
                        'order' => 1,
                    ],
                    [
                        'type' => 'theory',
                        'title' => 'Reksadana ESG dan Green Sukuk Retail',
                        'content' => 'ESG (Environmental, Social, Governance) adalah kriteria investasi yang mempertimbangkan faktor lingkungan...',
                        'order' => 2,
                    ],
                    [
                        'type' => 'theory',
                        'title' => 'Tren Impact Investing untuk Generasi Muda',
                        'content' => 'Impact investing adalah investasi yang bertujuan menghasilkan dampak sosial dan lingkungan positif...',
                        'order' => 3,
                    ],
                ],
            ],
            [
                'title' => 'Digitalisasi Keuangan bagi Mahasiswa',
                'description' => 'Peran e-wallet, mobile banking, aplikasi pelacak konsumsi, dan fintech hijau untuk mahasiswa.',
                'icon' => '📱',
                'order' => 5,
                'materials' => [
                    [
                        'type' => 'theory',
                        'title' => 'E-wallet dan Mobile Banking',
                        'content' => 'E-wallet dan mobile banking memudahkan mahasiswa mengelola keuangan secara digital dan efisien...',
                        'order' => 1,
                    ],
                    [
                        'type' => 'theory',
                        'title' => 'Aplikasi Pelacak Konsumsi dan Jejak Karbon',
                        'content' => 'Berbagai aplikasi dapat membantu mahasiswa melacak pengeluaran dan jejak karbon pribadi...',
                        'order' => 2,
                    ],
                    [
                        'type' => 'theory',
                        'title' => 'Fintech Hijau dan Crowdfunding Sosial',
                        'content' => 'Fintech hijau menawarkan solusi keuangan yang mendukung proyek berkelanjutan...',
                        'order' => 3,
                    ],
                ],
            ],
            [
                'title' => 'Tanggung Jawab Sosial Mahasiswa dalam Keuangan',
                'description' => 'Consumer Social Responsibility, gaya hidup minimalis, dan kontribusi mahasiswa dalam ekonomi berkelanjutan.',
                'icon' => '🤝',
                'order' => 6,
                'materials' => [
                    [
                        'type' => 'theory',
                        'title' => 'Consumer Social Responsibility di Level Mahasiswa',
                        'content' => 'Sebagai konsumen, mahasiswa memiliki tanggung jawab sosial untuk membuat pilihan yang bertanggung jawab...',
                        'order' => 1,
                    ],
                    [
                        'type' => 'theory',
                        'title' => 'Gaya Hidup Minimalis dan Etis',
                        'content' => 'Thrifting, carpooling, dan zero waste lifestyle adalah contoh gaya hidup yang dapat diadopsi mahasiswa...',
                        'order' => 2,
                    ],
                    [
                        'type' => 'theory',
                        'title' => 'Kontribusi Mahasiswa dalam Ekonomi Berkelanjutan',
                        'content' => 'Mahasiswa dapat berkontribusi melalui pilihan konsumsi, advokasi, dan partisipasi dalam gerakan sosial...',
                        'order' => 3,
                    ],
                ],
            ],
        ];

        foreach ($chapters as $chapterData) {
            $materials = $chapterData['materials'];
            unset($chapterData['materials']);

            $chapterData['slug'] = Str::slug($chapterData['title']);
            $chapter = Chapter::create($chapterData);

            foreach ($materials as $materialData) {
                $materialData['chapter_id'] = $chapter->id;
                Material::create($materialData);
            }
        }
    }
}
