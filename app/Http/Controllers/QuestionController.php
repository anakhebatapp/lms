<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Quiz;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class QuestionController extends Controller
{
    public function manage($quizId)
    {
        $quiz = Quiz::with('questions')->findOrFail($quizId);

        // Get kelas from the quiz's own module relationship
        $kelas = Kelas::find($quiz->kelas_id);

        return view('dosen.questions.manage', compact('quiz', 'kelas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
            'type' => 'required|in:multiple_choice,true_false,essay',
            'question_text' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'options' => 'nullable|array',
            'options.*' => 'nullable|string',
            'correct_answer_mc' => 'nullable', // Can be string index
            'correct_answer_tf' => 'nullable',
            'points' => 'required|integer|min:1',
            'order' => 'required|integer|min:1',
        ]);

        // Handl image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $imagePath = $file->storeAs('questions', $filename, 'public');
        }

        $questionData = [
            'quiz_id' => $validated['quiz_id'],
            'type' => $validated['type'],
            'question_text' => $validated['question_text'],
            'points' => $validated['points'],
            'order' => $validated['order'],
        ];

        if ($imagePath) {
            $questionData['image_path'] = $imagePath;
        }

        if ($validated['type'] === 'multiple_choice') {
            // Filter out empty options but keep keys consistent with frontend index if needed, 
            // but normally we just save the array values. 
            // Frontend sends index as correct_answer value.
            // Example: Options [A, B, C], Correct = 1 (B).
            $questionData['options'] = $validated['options']; // Save full array including potential empties if user left them? Better filter.
            // Filter and re-index? No, if we re-index, the correct_answer index might break if it relied on original position.
            // But frontend "Remove Option" splices the array, so the array sent here is already compact.
            // So we can just save it.
            $questionData['options'] = array_values(array_filter($validated['options'] ?? [], fn($opt) => !is_null($opt) && $opt !== ''));
            $questionData['correct_answer'] = $validated['correct_answer_mc'] ?? '0';
        } elseif ($validated['type'] === 'true_false') {
            $questionData['options'] = ['Benar', 'Salah'];
            $questionData['correct_answer'] = $validated['correct_answer_tf'] ?? '1';
        } else {
            $questionData['correct_answer'] = 'essay';
        }

        Question::create($questionData);

        return back()->with('success', 'Soal berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $question = Question::findOrFail($id);

        $validated = $request->validate([
            'type' => 'required|in:multiple_choice,true_false,essay',
            'question_text' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'options' => 'nullable|array',
            'correct_answer_mc' => 'nullable',
            'correct_answer_tf' => 'nullable',
            'points' => 'required|integer|min:1',
            'order' => 'required|integer|min:1',
        ]);

        $questionData = [
            'type' => $validated['type'],
            'question_text' => $validated['question_text'],
            'points' => $validated['points'],
            'order' => $validated['order'],
        ];

        if ($request->hasFile('image')) {
            // Delete old image
            if ($question->image_path && \Storage::disk('public')->exists($question->image_path)) {
                \Storage::disk('public')->delete($question->image_path);
            }
            $file = $request->file('image');
            $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $questionData['image_path'] = $file->storeAs('questions', $filename, 'public');
        }

        if ($validated['type'] === 'multiple_choice') {
            $questionData['options'] = array_values(array_filter($validated['options'] ?? [], fn($opt) => !is_null($opt) && $opt !== ''));
            $questionData['correct_answer'] = $validated['correct_answer_mc'] ?? '0';
        } elseif ($validated['type'] === 'true_false') {
            $questionData['options'] = ['Benar', 'Salah'];
            $questionData['correct_answer'] = $validated['correct_answer_tf'] ?? '1';
        } else {
            $questionData['correct_answer'] = 'essay';
            $questionData['options'] = null;
        }

        $question->update($questionData);

        return back()->with('success', 'Soal berhasil diupdate!');
    }

    public function destroy($id)
    {
        $question = Question::findOrFail($id);

        // Delete image if exists
        if ($question->image_path && \Storage::disk('public')->exists($question->image_path)) {
            \Storage::disk('public')->delete($question->image_path);
        }

        $question->delete();

        return back()->with('success', 'Soal berhasil dihapus!');
    }
}
