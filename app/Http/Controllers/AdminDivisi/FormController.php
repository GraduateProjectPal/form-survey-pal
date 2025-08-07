<?php

namespace App\Http\Controllers\AdminDivisi;

use App\Http\Controllers\Controller;
use App\Models\Form;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FormController extends Controller
{

    public function show(Form $form)
{
    if ($form->created_by !== Auth::id()) {
        abort(403, 'ANDA TIDAK MEMILIKI AKSES');
    }

    $form->load('questions');
    return view('admin.forms.show', compact('form'));
}

    public function index()
    {
        // Menambahkan withCount untuk menampilkan jumlah pertanyaan di halaman index
        $forms = Form::where('created_by', Auth::id())->withCount('questions')->latest()->paginate(10);
        return view('admin.forms.index', compact('forms'));
    }

    public function create()
    {
        // Langsung buat form kosong dan redirect ke halaman edit
        $form = Form::create([
            'judul' => 'Formulir Tanpa Judul',
            'deskripsi' => '',
            'created_by' => Auth::id(),
            'target_divisi_id' => Auth::user()->divisi_id,
        ]);

        // Tambahkan satu pertanyaan default agar tidak kosong
        $form->questions()->create([
            'question_text' => 'Pertanyaan Tanpa Judul',
            'question_type' => 'text',
        ]);

        return redirect()->route('admin.forms.edit', $form)->with('info', 'Mulai sesuaikan form baru Anda.');
    }
    
    // Method store tidak lagi digunakan
    public function store(Request $request) {
        return redirect()->route('admin.forms.index');
    }

    public function edit(Form $form)
    {
        if ($form->created_by !== Auth::id()) {
            abort(403, 'ANDA TIDAK MEMILIKI AKSES');
        }
        $form->load('questions');
        return view('admin.forms.edit', compact('form'));
    }

    public function update(Request $request, Form $form)
    {
        if ($form->created_by !== Auth::id()) {
            abort(403, 'ANDA TIDAK MEMILIKI AKSES');
        }

        // Validasi data utama form dan data pertanyaan
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'questions' => 'present|array', // Pastikan 'questions' ada, meskipun kosong
            'questions.*.id' => 'nullable|integer|exists:questions,id',
            'questions.*.question_text' => 'required|string|max:255',
            'questions.*.question_type' => ['required', Rule::in(['text', 'paragraph', 'multiple_choice'])],
            'questions.*.is_required' => 'nullable', // Diterima sebagai on/null
            'questions.*.options' => 'nullable|array',
            // Opsi wajib diisi jika tipe pertanyaan adalah pilihan ganda
            'questions.*.options.*.text' => 'required_if:questions.*.question_type,multiple_choice|nullable|string|max:255',
        ]);

        try {
            DB::transaction(function () use ($form, $validated, $request) {
                // 1. Update judul dan deskripsi form
                $form->update([
                    'judul' => $validated['judul'],
                    'deskripsi' => $validated['deskripsi'],
                    'start_date' => $validated['start_date'] ?? null,
                    'end_date' => $validated['end_date'] ?? null,
                ]);

                $incomingQuestionIds = [];

                // 2. Loop dan proses setiap pertanyaan yang masuk
                foreach ($validated['questions'] ?? [] as $index => $questionData) {
                    // Konversi 'is_required' dari 'on' atau tidak ada menjadi boolean
                    $is_required = $request->has("questions.{$index}.is_required");

                    $question = $form->questions()->updateOrCreate(
                        ['id' => $questionData['id'] ?? null], // Kondisi untuk mencari
                        [ // Data untuk diupdate atau dibuat baru
                            'question_text' => $questionData['question_text'],
                            'question_type' => $questionData['question_type'],
                            'is_required' => $is_required,
                            'options' => ($questionData['question_type'] === 'multiple_choice') 
                                         ? array_values($questionData['options'] ?? []) 
                                         : null,
                        ]
                    );
                    $incomingQuestionIds[] = $question->id;
                }

                // 3. Hapus pertanyaan yang tidak lagi ada di form
                $form->questions()->whereNotIn('id', $incomingQuestionIds)->delete();
            });
        } catch (\Exception $e) {
            // Jika terjadi error, kembali dengan pesan error
            return back()->withErrors(['db_error' => 'Terjadi kesalahan saat menyimpan form: ' . $e->getMessage()]);
        }

        // PERBAIKAN: Arahkan ke halaman index (Manajemen Form) setelah berhasil
        return redirect()->route('admin.forms.index')->with('success', 'Form berhasil disimpan!');
    }

    public function destroy(Form $form)
    {
        if ($form->created_by !== Auth::id()) {
            abort(403, 'ANDA TIDAK MEMILIKI AKSES');
        }
        $form->delete();
        return redirect()->route('admin.forms.index')->with('success', 'Form berhasil dihapus!');
    }

     public function answers(Form $form): View
        {
            // Keamanan: Pastikan hanya pembuat form yang bisa melihat jawaban
            if ($form->created_by !== Auth::id()) {
                abort(403, 'ANDA TIDAK MEMILIKI AKSES');
            }

            // Ambil data form beserta pertanyaan dan semua submission-nya.
            // Untuk setiap submission, ambil juga data user yang mengirim.
            $form->load(['questions', 'submissions.user']);

            // Hitung total user di divisi target untuk statistik
            $totalUsersInDivision = User::where('divisi_id', $form->target_divisi_id)
                                        ->where('role', 'user')
                                        ->count();

            return view('admin.forms.answers', compact('form', 'totalUsersInDivision'));
        }
}
