<?php

namespace App\Http\Controllers\AdminDivisi;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard untuk Admin Divisi dengan statistik.
     */
    public function index(): View
    {
        $admin = Auth::user();
        $divisiId = $admin->divisi_id;

        // Ambil semua form yang dibuat oleh admin ini
        $forms = Form::where('created_by', $admin->id)
                     ->withCount(['submissions as completed_submissions' => function ($query) {
                         $query->where('status', 'Selesai');
                     }])
                     ->latest()
                     ->get();

        // Hitung total user (yang bukan admin) di divisi ini
        $totalUsersInDivision = User::where('divisi_id', $divisiId)
                                    ->where('role', 'user')
                                    ->count();
        
        // Siapkan data statistik untuk setiap form
        $formStats = $forms->map(function ($form) use ($totalUsersInDivision) {
            $completed = $form->completed_submissions;
            $notCompleted = $totalUsersInDivision - $completed;
            
            return [
                'form' => $form,
                'total_users' => $totalUsersInDivision,
                'completed' => $completed,
                'not_completed' => max(0, $notCompleted), // Pastikan tidak negatif
                'completion_rate' => $totalUsersInDivision > 0 ? round(($completed / $totalUsersInDivision) * 100) : 0,
            ];
        });

        // Kirim data yang sudah diolah ke view
        return view('admin.dashboard', compact('formStats'));
    }
}
