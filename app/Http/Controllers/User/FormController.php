<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\FormSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Carbon\Carbon;

class FormController extends Controller
{
    public function show(Form $form): View
    {
        $form->load('questions');
        return view('user.forms.show', compact('form'));
    }

    public function store(Request $request, Form $form)
    {
        $user = Auth::user();
        $rules = ['answers' => 'present|array'];
        $messages = [];

        // Bangun aturan validasi secara dinamis
        foreach ($form->questions as $question) {
            if ($question->is_required) {
                $rules['answers.' . $question->id] = 'required';
                $messages['answers.' . $question->id . '.required'] = 'Jawaban untuk pertanyaan "' . $question->question_text . '" wajib diisi.';
            }
        }

        $validated = $request->validate($rules, $messages);

        FormSubmission::updateOrCreate(
            [
                'form_id' => $form->id,
                'user_id' => $user->id,
            ],
            [
                'status' => 'Selesai',
                'jawaban' => $validated['answers'],
                'submitted_at' => Carbon::now(),
            ]
        );

        return redirect()->route('dashboard')->with('success', 'Terima kasih, jawaban Anda telah berhasil disimpan!');
    }
}
