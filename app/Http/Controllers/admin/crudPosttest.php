<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ModelCRUDSoal;
use App\Models\Soal\soal;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Model;

class crudPosttest extends Controller
{
    //
    public function store(Request $request)
    {
        $request->validate([
            'question_text' => 'required|string',
            'choices.*.text' => 'required|string',
            'correct_choice' => 'required|integer|min:0|max:3',
            'image' => 'nullable',
        ]);


        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('questions', 'public')
            : null;


        $question = soal::create([
            'question_text' => $request->question_text,
            'image_path' => $imagePath,
            'tipe' => 'posttest',
        ]);

        // Simpan pilihan jawaban
        foreach ($request->choices as $i => $choice) {
            $question->choices()->create([
                'choice_text' => $choice['text'],
                'is_correct' => $request->correct_choice == $i,
            ]);
        }

        return redirect()->back()->with('success', 'Soal posttest berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'question_text' => 'required|string',
            'choices.*.text' => 'required|string',
            'correct_choice' => 'required|integer|min:0|max:3',
        ]);

        $question = soal::with('choices')->findOrFail($id);

        // Update gambar jika ada
        if ($request->hasFile('image')) {
            if ($question->image_path) {
                Storage::disk('public')->delete($question->image_path);
            }
            $question->image_path = $request->file('image')->store('questions', 'public');
        }

        // Update teks soal
        $question->question_text = $request->question_text;
        $question->save();

        // Hapus pilihan lama
        $question->choices()->delete();

        // Tambahkan pilihan baru
        foreach ($request->choices as $i => $choice) {
            $question->choices()->create([
                'choice_text' => $choice['text'],
                'is_correct' => $request->correct_choice == $i,
            ]);
        }

        return redirect()->back()->with('success', 'Soal posttest berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $question = soal::findOrFail($id);

        // Hapus relasi pilihan jika ada
        $question->choices()->delete();

        // Hapus gambar jika ada
        if ($question->image_path) {
            Storage::disk('public')->delete($question->image_path);
        }

        // Hapus soal
        $question->delete();

        return redirect()->back()->with('success', 'Soal berhasil dihapus.');
    }

    public function editJson($id)
    {
        $question = Soal::with('choices')->findOrFail($id);

        return response()->json([
            'question_text' => $question->question_text,
            'choices' => $question->choices->map(function ($choice) {
                return [
                    'choice_text' => $choice->choice_text,
                    'is_correct' => (bool) $choice->is_correct,
                ];
            }),
            'image_path' => $question->image_path,
        ]);
    }

}
