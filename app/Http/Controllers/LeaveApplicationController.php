<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeaveApplication;
use Illuminate\Support\Facades\Auth;

class LeaveApplicationController extends Controller
{
    public function create()
    {
        $userApplications = LeaveApplication::where('user_id', Auth::id())->get();

        return view('karyawan.ajukan-cuti', compact('userApplications'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'leave_type_id' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required',
        ]);

        LeaveApplication::create([
            'user_id' => Auth::id(),
            'leave_type_id' => $request->leave_type_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return redirect('/karyawan/ajukan-cuti')->with('success', 'Pengajuan cuti berhasil.');
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->role == 'manager') {
            $pendingApplications = LeaveApplication::whereHas('user', function ($q) use ($user) {
                $q->where('manager_id', $user->id);
            })->where('status', 'pending')->get();

            $approvedApplications = LeaveApplication::whereHas('user', function ($q) use ($user) {
                $q->where('manager_id', $user->id);
            })->where('status', 'approved')->get();

            $rejectedApplications = LeaveApplication::whereHas('user', function ($q) use ($user) {
                $q->where('manager_id', $user->id);
            })->where('status', 'rejected')->get();
        } else {
            // admin and hrd see all
            $pendingApplications = LeaveApplication::where('status', 'pending')->get();
            $approvedApplications = LeaveApplication::where('status', 'approved')->get();
            $rejectedApplications = LeaveApplication::where('status', 'rejected')->get();
        }

        return view('admin.daftar-pengajuan', compact('pendingApplications', 'approvedApplications', 'rejectedApplications'));
    }

    public function approve($id)
    {
        $application = LeaveApplication::findOrFail($id);
        $user = Auth::user();

        // Managers may only approve applications of their subordinates
        if ($user->role == 'manager' && $application->user->manager_id != $user->id) {
            return redirect("/{$user->role}/daftar-pengajuan")->with('error', 'Anda tidak berwenang menyetujui pengajuan ini.');
        }

        $application->update(['status' => 'approved']);

        $base = $user->role ?? 'admin';
        return redirect("/{$base}/daftar-pengajuan")->with('success', 'Pengajuan cuti disetujui.');
    }

    public function reject($id)
    {
        $application = LeaveApplication::findOrFail($id);
        $user = Auth::user();

        if ($user->role == 'manager' && $application->user->manager_id != $user->id) {
            return redirect("/{$user->role}/daftar-pengajuan")->with('error', 'Anda tidak berwenang menolak pengajuan ini.');
        }

        $application->update(['status' => 'rejected']);

        $base = $user->role ?? 'admin';
        return redirect("/{$base}/daftar-pengajuan")->with('success', 'Pengajuan cuti ditolak.');
    }
}
