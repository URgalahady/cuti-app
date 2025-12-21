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
        $pendingApplications = LeaveApplication::where('status', 'pending')->get();
        $approvedApplications = LeaveApplication::where('status', 'approved')->get();
        $rejectedApplications = LeaveApplication::where('status', 'rejected')->get();

        return view('admin.daftar-pengajuan', compact('pendingApplications', 'approvedApplications', 'rejectedApplications'));
    }

    public function approve($id)
    {
        $application = LeaveApplication::findOrFail($id);
        $application->update(['status' => 'approved']);

        return redirect('/admin/daftar-pengajuan')->with('success', 'Pengajuan cuti disetujui.');
    }

    public function reject($id)
    {
        $application = LeaveApplication::findOrFail($id);
        $application->update(['status' => 'rejected']);

        return redirect('/admin/daftar-pengajuan')->with('success', 'Pengajuan cuti ditolak.');
    }
}
