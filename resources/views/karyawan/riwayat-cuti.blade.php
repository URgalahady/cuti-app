@extends('layouts.app')

@section('content')
    <div class="page-heading">
        <h3>Riwayat Pengajuan Cuti</h3>
    </div>

    <div class="page-content">
        <section class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Daftar Pengajuan Cuti Saya</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif

                            @if ($applications->isEmpty())
                                <p class="text-muted">Anda belum memiliki pengajuan cuti.</p>
                            @else
                                <div class="table-responsive">
                                    <table class="table table-hover table-lg">
                                        <thead>
                                            <tr>
                                                <th>Tipe Cuti</th>
                                                <th>Tanggal Mulai</th>
                                                <th>Tanggal Selesai</th>
                                                <th>Alasan</th>
                                                <th>Status Manager</th>
                                                <th>Status HRD</th>
                                                <th>Status Final</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($applications as $app)
                                                <tr>
                                                    <td class="col-3">
                                                        <div class="d-flex align-items-center">
                                                            <p class="font-bold ms-3 mb-0">{{ $app->leaveType->name }}</p>
                                                        </div>
                                                    </td>
                                                    <td class="col-3">
                                                        {{ $app->start_date }}
                                                    </td>
                                                    <td class="col-3">
                                                        {{ $app->end_date }}
                                                    </td>
                                                    <td class="col-3">
                                                        {{ Str::limit($app->reason, 30) }}
                                                    </td>
                                                    <td class="col-auto">
                                                        @if ($app->manager_status == 'pending')
                                                            <span class="badge bg-warning">Pending</span>
                                                        @elseif ($app->manager_status == 'approved')
                                                            <span class="badge bg-success">Disetujui</span>
                                                        @else
                                                            <span class="badge bg-danger">Ditolak</span>
                                                        @endif
                                                    </td>
                                                    <td class="col-auto">
                                                        @if ($app->hrd_status == 'pending')
                                                            <span class="badge bg-warning">Pending</span>
                                                        @elseif ($app->hrd_status == 'approved')
                                                            <span class="badge bg-success">Disetujui</span>
                                                        @else
                                                            <span class="badge bg-danger">Ditolak</span>
                                                        @endif
                                                    </td>
                                                    <td class="col-auto">
                                                        @if ($app->status == 'pending')
                                                            <span class="badge bg-warning">Menunggu</span>
                                                        @elseif ($app->status == 'approved')
                                                            <span class="badge bg-success">Disetujui</span>
                                                        @else
                                                            <span class="badge bg-danger">Ditolak</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
