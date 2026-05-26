@extends('layouts.app')

@section('content')
    <div class="page-heading">
        <h3>Daftar Pengajuan Cuti</h3>
    </div>

    <div class="page-content">
        <section class="row">
            <div class="col-12 col-lg-12">
                <div class="card">
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">
                                <strong>Berhasil!</strong> {{ session('success') }}
                            </div>
                        @endif

                        <h5>Pengajuan Cuti Menunggu Persetujuan</h5>
                        <div class="table-responsive">
                            <table class="table table-lg" id="dataTable">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Tipe Cuti</th>
                                        <th>Tanggal Mulai</th>
                                        <th>Tanggal Selesai</th>
                                        <th>Alasan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pendingApplications as $application)
                                        <tr>
                                            <td>{{ $application->user->name }}</td>
                                            <td>{{ $application->leaveType->name }}</td>
                                            <td>{{ $application->start_date }}</td>
                                            <td>{{ $application->end_date }}</td>
                                            <td>{{ $application->reason }}</td>
                                            <td>
                                                <form method="POST" action="/{{ Auth::user()->role }}/pengajuan/{{ $application->id }}/approve" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success">Setujui</button>
                                                </form>
                                                <form method="POST" action="/{{ Auth::user()->role }}/pengajuan/{{ $application->id }}/reject" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger">Tolak</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card mt-5">
                    <div class="card-body">
                        <h5>Pengajuan Cuti Disetujui</h5>
                        <div class="table-responsive">
                            <table class="table table-lg" id="dataTable1">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Tipe Cuti</th>
                                        <th>Tanggal Mulai</th>
                                        <th>Tanggal Selesai</th>
                                        <th>Alasan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($approvedApplications as $application)
                                        <tr>
                                            <td>{{ $application->user->name }}</td>
                                            <td>{{ $application->leaveType->name }}</td>
                                            <td>{{ $application->start_date }}</td>
                                            <td>{{ $application->end_date }}</td>
                                            <td>{{ $application->reason }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card mt-5">
                    <div class="card-body">
                        <h5>Pengajuan Cuti Ditolak</h5>
                        <div class="table-responsive">
                            <table class="table table-lg" id="dataTable2">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Tipe Cuti</th>
                                        <th>Tanggal Mulai</th>
                                        <th>Tanggal Selesai</th>
                                        <th>Alasan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rejectedApplications as $application)
                                        <tr>
                                            <td>{{ $application->user->name }}</td>
                                            <td>{{ $application->leaveType->name }}</td>
                                            <td>{{ $application->start_date }}</td>
                                            <td>{{ $application->end_date }}</td>
                                            <td>{{ $application->reason }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
