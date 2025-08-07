<?php

namespace App\Http\Controllers\User;

    use App\Http\Controllers\Controller;
    use App\Models\Form;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\View\View;
    use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(): View
        {
            $user = Auth::user();
            $divisiId = $user->divisi_id;
            $now = Carbon::now();

            // Ambil semua form yang ditargetkan untuk divisi user,
            // dan yang sedang dalam periode aktif (jika jadwal diatur).
            $forms = Form::where('target_divisi_id', $divisiId)
                         ->where(function ($query) use ($now) {
                             // Kondisi 1: Form yang tidak memiliki jadwal (selalu aktif)
                             $query->whereNull('start_date')
                                   // Kondisi 2: Form yang sudah dimulai dan belum berakhir
                                   ->orWhere(function ($q) use ($now) {
                                       $q->where('start_date', '<=', $now)
                                         ->where('end_date', '>=', $now);
                                   });
                         })
                         ->with(['submissions' => function ($query) use ($user) {
                             // Eager load data submission HANYA untuk user yang sedang login
                             $query->where('user_id', $user->id);
                         }])
                         ->latest('created_at')
                         ->get();

            return view('user.dashboard', compact('forms'));
        }
    }
