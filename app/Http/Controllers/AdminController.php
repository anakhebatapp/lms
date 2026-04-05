<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    /**
     * Display a listing of Dosen.
     */
    public function indexDosen()
    {
        $dosens = User::where('role', 'dosen')->get();
        return view('admin.dosen.index', compact('dosens'));
    }

    /**
     * Show the form for creating a new Dosen.
     */
    public function createDosen()
    {
        return view('admin.dosen.create');
    }

    /**
     * Store a newly created Dosen in storage.
     */
    public function storeDosen(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'institution' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'institution' => $request->institution,
            'password' => Hash::make($request->password),
            'role' => 'dosen',
        ]);

        return redirect()->route('admin.dosen.index')->with('success', 'Dosen berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified Dosen.
     */
    public function editDosen($id)
    {
        $dosen = User::where('id', $id)->where('role', 'dosen')->firstOrFail();
        return view('admin.dosen.edit', compact('dosen'));
    }

    /**
     * Update the specified Dosen in storage.
     */
    public function updateDosen(Request $request, $id)
    {
        $dosen = User::where('id', $id)->where('role', 'dosen')->firstOrFail();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($dosen->id)],
            'institution' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $dosen->name = $request->name;
        $dosen->email = $request->email;
        $dosen->institution = $request->institution;
        
        if ($request->filled('password')) {
            $dosen->password = Hash::make($request->password);
        }

        $dosen->save();

        return redirect()->route('admin.dosen.index')->with('success', 'Data Dosen berhasil diperbarui!');
    }

    /**
     * Remove the specified Dosen from storage.
     */
    public function destroyDosen($id)
    {
        $dosen = User::where('id', $id)->where('role', 'dosen')->firstOrFail();
        $dosen->delete();

        return redirect()->route('admin.dosen.index')->with('success', 'Dosen berhasil dihapus!');
    }

    // ============= CLASS MANAGEMENT =============

    /**
     * Display a listing of all classes.
     */
    public function indexClasses()
    {
        $classes = \App\Models\Kelas::with(['dosen', 'students'])->get();
        return view('admin.classes.index', compact('classes'));
    }

    /**
     * Show the form for editing a class.
     */
    public function editClass($id)
    {
        $class = \App\Models\Kelas::findOrFail($id);
        $dosens = User::where('role', 'dosen')->get();
        return view('admin.classes.edit', compact('class', 'dosens'));
    }

    /**
     * Update a class.
     */
    public function updateClass(Request $request, $id)
    {
        $class = \App\Models\Kelas::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'dosen_id' => ['required', 'exists:users,id'],
        ]);

        $class->update([
            'name' => $request->name,
            'description' => $request->description,
            'dosen_id' => $request->dosen_id,
        ]);

        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil diperbarui!');
    }

    /**
     * Delete a class.
     */
    public function destroyClass($id)
    {
        $class = \App\Models\Kelas::findOrFail($id);
        $class->delete();

        return redirect()->route('admin.classes.index')->with('success', 'Kelas berhasil dihapus!');
    }

    // ============= STUDENT MANAGEMENT =============

    /**
     * Display a listing of all students.
     */
    public function indexStudents()
    {
        $students = User::where('role', 'mahasiswa')->withCount('enrolledClasses')->get();
        return view('admin.students.index', compact('students'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function createStudent()
    {
        return view('admin.students.create');
    }

    /**
     * Store a newly created student.
     */
    public function storeStudent(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'nis' => ['nullable', 'string', 'max:50'],
            'institution' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nis' => $request->nis,
            'institution' => $request->institution,
            'password' => Hash::make($request->password),
            'role' => 'mahasiswa',
        ]);

        return redirect()->route('admin.students.index')->with('success', 'Mahasiswa berhasil ditambahkan!');
    }

    /**
     * Show the form for editing a student.
     */
    public function editStudent($id)
    {
        $student = User::where('id', $id)->where('role', 'mahasiswa')->firstOrFail();
        return view('admin.students.edit', compact('student'));
    }

    /**
     * Update a student.
     */
    public function updateStudent(Request $request, $id)
    {
        $student = User::where('id', $id)->where('role', 'mahasiswa')->firstOrFail();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($student->id)],
            'nis' => ['nullable', 'string', 'max:50'],
            'institution' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $student->name = $request->name;
        $student->email = $request->email;
        $student->nis = $request->nis;
        $student->institution = $request->institution;
        
        if ($request->filled('password')) {
            $student->password = Hash::make($request->password);
        }

        $student->save();

        return redirect()->route('admin.students.index')->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    /**
     * Delete a student.
     */
    public function destroyStudent($id)
    {
        $student = User::where('id', $id)->where('role', 'mahasiswa')->firstOrFail();
        $student->delete();

        return redirect()->route('admin.students.index')->with('success', 'Mahasiswa berhasil dihapus!');
    }

    /**
     * Import Students from Excel
     */
    public function importStudents(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120'
        ]);

        try {
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\StudentsImport, $request->file('file'));
            return redirect()->route('admin.students.index')->with('success', 'Data Mahasiswa berhasil diimport secara massal!');
        } catch (\Exception $e) {
            return redirect()->route('admin.students.index')->with('error', 'Terjadi kesalahan saat import: ' . $e->getMessage());
        }
    }

    /**
     * Download Student Excel/CSV Template
     */
    public function downloadStudentTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="template_import_mahasiswa.csv"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            // Headers
            fputcsv($file, ['name', 'email', 'nis', 'phone', 'institution', 'password']);
            // Sample Row
            fputcsv($file, ['Contoh Mhs', 'contoh@kampus.ac.id', '12345678', '081234567890', 'Universitas Indonesia', 'mahasiswa123']);
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Show student detail.
     */
    public function detailStudent($id)
    {
        $student = User::where('id', $id)->where('role', 'mahasiswa')
            ->with(['enrolledClasses', 'progress', 'certificates'])
            ->firstOrFail();
        return view('admin.students.detail', compact('student'));
    }

    // ============= ARTICLE MANAGEMENT (Berita & Pengumuman) =============

    public function indexArticles(Request $request)
    {
        $query = \App\Models\Article::with('author')->latest();
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        $articles = $query->get();
        return view('admin.articles.index', compact('articles'));
    }

    public function createArticle()
    {
        return view('admin.articles.form');
    }

    public function storeArticle(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:berita,pengumuman',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'is_published' => 'boolean',
        ]);

        $data = $request->only('title', 'category', 'content');
        $data['slug'] = \Illuminate\Support\Str::slug($request->title) . '-' . time();
        $data['author_id'] = auth()->id();
        $data['is_published'] = $request->boolean('is_published', false);
        if ($data['is_published']) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('articles', 'public');
        }

        \App\Models\Article::create($data);
        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil ditambahkan!');
    }

    public function editArticle($id)
    {
        $article = \App\Models\Article::findOrFail($id);
        return view('admin.articles.form', compact('article'));
    }

    public function updateArticle(Request $request, $id)
    {
        $article = \App\Models\Article::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:berita,pengumuman',
            'content' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'is_published' => 'boolean',
        ]);

        $data = $request->only('title', 'category', 'content');
        $data['is_published'] = $request->boolean('is_published', false);
        if ($data['is_published'] && !$article->published_at) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('image')) {
            if ($article->image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($article->image);
            }
            $data['image'] = $request->file('image')->store('articles', 'public');
        }

        $article->update($data);
        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui!');
    }

    public function destroyArticle($id)
    {
        $article = \App\Models\Article::findOrFail($id);
        if ($article->image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($article->image);
        }
        $article->delete();
        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus!');
    }

    // ============= DOCUMENTATION MANAGEMENT (Galeri) =============

    public function indexDocumentations()
    {
        $docs = \App\Models\Documentation::with('author')->latest()->get();
        return view('admin.documentations.index', compact('docs'));
    }

    public function storeDocumentation(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'image' => 'required|image|max:3072',
        ]);

        $path = $request->file('image')->store('documentations', 'public');

        \App\Models\Documentation::create([
            'title' => $request->title,
            'description' => $request->description,
            'image_path' => $path,
            'author_id' => auth()->id(),
            'is_published' => true,
        ]);

        return redirect()->route('admin.documentations.index')->with('success', 'Dokumentasi berhasil ditambahkan!');
    }

    public function destroyDocumentation($id)
    {
        $doc = \App\Models\Documentation::findOrFail($id);
        \Illuminate\Support\Facades\Storage::disk('public')->delete($doc->image_path);
        $doc->delete();
        return redirect()->route('admin.documentations.index')->with('success', 'Dokumentasi berhasil dihapus!');
    }
}
