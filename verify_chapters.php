<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Chapter;
use App\Models\Material;
use App\Models\Kelas;

echo "=== CHAPTERS & MATERIALS PER MODULE ===\n\n";
$modules = Kelas::orderBy('order')->get();
foreach ($modules as $mod) {
    $chapters = Chapter::where('kelas_id', $mod->id)->orderBy('order')->get();
    echo "MODULE {$mod->order}: {$mod->name}\n";
    echo "  Chapters: {$chapters->count()}\n";
    foreach ($chapters as $ch) {
        $mats = $ch->materials()->count();
        $video = $ch->materials()->where('type', 'video')->count();
        $theory = $ch->materials()->where('type', 'theory')->count();
        $case = $ch->materials()->where('type', 'case_study')->count();
        echo "    [{$ch->order}] {$ch->title} ({$mats} materials: {$video}V {$theory}T {$case}C)\n";
    }
    echo "\n";
}
$totalCh = Chapter::whereNotNull('kelas_id')->count();
$totalMat = Material::count();
echo "--- TOTAL: {$totalCh} chapters, {$totalMat} materials ---\n";
