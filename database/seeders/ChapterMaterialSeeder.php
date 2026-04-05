<?php

namespace Database\Seeders;

use App\Models\Chapter;
use App\Models\Kelas;
use App\Models\Material;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ChapterMaterialSeeder extends Seeder
{
    public function run(): void
    {
        $modules = $this->getData();

        foreach ($modules as $moduleName => $chapters) {
            $kelas = Kelas::where('name', $moduleName)->first();
            if (!$kelas) continue;

            foreach ($chapters as $chData) {
                $chapter = Chapter::firstOrCreate(
                    ['kelas_id' => $kelas->id, 'title' => $chData['title']],
                    [
                        'slug' => Str::slug($chData['title']) . '-' . $kelas->id,
                        'description' => $chData['desc'],
                        'order' => $chData['order'],
                        'icon' => $chData['icon'],
                        'is_published' => true,
                    ]
                );

                if ($chapter->materials()->count() === 0) {
                    foreach ($chData['materials'] as $mat) {
                        Material::create([
                            'chapter_id' => $chapter->id,
                            'type' => $mat['type'],
                            'title' => $mat['title'],
                            'content' => $mat['content'],
                            'video_url' => $mat['video_url'] ?? null,
                            'order' => $mat['order'],
                        ]);
                    }
                }
            }
        }
    }

    private function getData(): array
    {
        return array_merge(
            $this->mod1(), $this->mod2(), $this->mod3(),
            $this->mod4(), $this->mod5(), $this->mod6()
        );
    }

    private function mod1(): array { return require __DIR__ . '/data/mod1.php'; }
    private function mod2(): array { return require __DIR__ . '/data/mod2.php'; }
    private function mod3(): array { return require __DIR__ . '/data/mod3.php'; }
    private function mod4(): array { return require __DIR__ . '/data/mod4.php'; }
    private function mod5(): array { return require __DIR__ . '/data/mod5.php'; }
    private function mod6(): array { return require __DIR__ . '/data/mod6.php'; }
}
