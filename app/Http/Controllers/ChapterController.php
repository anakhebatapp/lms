<?php

namespace App\Http\Controllers;

use App\Models\Chapter;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChapterController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|string|max:10',
            'order' => 'required|integer|min:1',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . time(); // Append timestamp to ensure uniqueness per class
        $validated['is_published'] = true;

        Chapter::create($validated);

        return back()->with('success', 'Bab baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $chapter = Chapter::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|string|max:10',
            'order' => 'required|integer|min:1',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        $chapter->update($validated);

        return back()->with('success', 'Bab berhasil diupdate!');
    }

    public function destroy($id)
    {
        $chapter = Chapter::findOrFail($id);

        // Check if chapter has materials
        if ($chapter->materials()->count() > 0) {
            return back()->with('error', 'Tidak bisa menghapus bab yang masih memiliki materi. Hapus semua materi terlebih dahulu.');
        }

        $chapter->delete();

        return back()->with('success', 'Bab berhasil dihapus!');
    }
}
