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
            'manager_status' => 'pending',
            'hrd_status' => 'pending',
        ]);

        return redirect('/karyawan/ajukan-cuti')->with('success', 'Pengajuan cuti berhasil.');
    }

    public function karyawanHistory()
    {
        $applications = LeaveApplication::where('user_id', Auth::id())->get();
        return view('karyawan.riwayat-cuti', compact('applications'));
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->role == 'manager') {
            // Manager sees applications from their team (first level approval)
            $pendingApplications = LeaveApplication::whereHas('user', function ($q) use ($user) {
                $q->where('manager_id', $user->id);
            })->where('manager_status', 'pending')->get();

            $approvedApplications = LeaveApplication::whereHas('user', function ($q) use ($user) {
                $q->where('manager_id', $user->id);
            })->where('manager_status', 'approved')->get();

            $rejectedApplications = LeaveApplication::whereHas('user', function ($q) use ($user) {
                $q->where('manager_id', $user->id);
            })->where('manager_status', 'rejected')->get();
        } elseif ($user->role == 'hrd') {
            // HRD sees applications approved by manager, needs final validation
            $pendingApplications = LeaveApplication::where('manager_status', 'approved')
                ->where('hrd_status', 'pending')->get();

            $approvedApplications = LeaveApplication::where('hrd_status', 'approved')->get();
            $rejectedApplications = LeaveApplication::where('hrd_status', 'rejected')->get();
        } else {
            // Fallback for other roles
            $pendingApplications = collect();
            $approvedApplications = collect();
            $rejectedApplications = collect();
        }

        return view('admin.daftar-pengajuan', compact('pendingApplications', 'approvedApplications', 'rejectedApplications'));
    }

    public function approve($id)
    {
        $application = LeaveApplication::findOrFail($id);
        $user = Auth::user();

        if ($user->role == 'manager') {
            // Manager first level approval - must be from their team
            if ($application->user->manager_id != $user->id) {
                return redirect('/manager/daftar-pengajuan')->with('error', 'Anda tidak berwenang menyetujui pengajuan ini.');
            }
            // Manager approves but not final yet (waiting HRD validation)
            $application->update([
                'manager_status' => 'approved',
                'manager_id' => $user->id
            ]);
            return redirect('/manager/daftar-pengajuan')->with('success', 'Pengajuan cuti telah disetujui. Menunggu validasi HRD.');
        } 
        elseif ($user->role == 'hrd') {
            // HRD final validation - only if manager already approved
            if ($application->manager_status != 'approved') {
                return redirect('/hrd/daftar-pengajuan')->with('error', 'Pengajuan ini belum disetujui manager.');
            }
            // HRD finalize approval
            $application->update([
                'hrd_status' => 'approved',
                'hrd_id' => $user->id,
                'status' => 'approved' // Final status
            ]);
            return redirect('/hrd/daftar-pengajuan')->with('success', 'Pengajuan cuti telah divalidasi dan disetujui.');
        }

        return redirect('/')->with('error', 'Anda tidak berwenang melakukan aksi ini.');
    }

    public function reject($id)
    {
        $application = LeaveApplication::findOrFail($id);
        $user = Auth::user();

        if ($user->role == 'manager') {
            // Manager rejects at first level - must be from their team
            if ($application->user->manager_id != $user->id) {
                return redirect('/manager/daftar-pengajuan')->with('error', 'Anda tidak berwenang menolak pengajuan ini.');
            }
            // Manager rejection = final rejection (application rejected)
            $application->update([
                'manager_status' => 'rejected',
                'manager_id' => $user->id,
                'status' => 'rejected' // Final rejection
            ]);
            return redirect('/manager/daftar-pengajuan')->with('success', 'Pengajuan cuti telah ditolak.');
        } 
        elseif ($user->role == 'hrd') {
            // HRD rejects final validation
            $application->update([
                'hrd_status' => 'rejected',
                'hrd_id' => $user->id,
                'status' => 'rejected' // Final status
            ]);
            return redirect('/hrd/daftar-pengajuan')->with('success', 'Pengajuan cuti telah ditolak.');
        }

        return redirect('/')->with('error', 'Anda tidak berwenang melakukan aksi ini.');
    }
}
