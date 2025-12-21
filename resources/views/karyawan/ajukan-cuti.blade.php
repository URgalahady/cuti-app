@extends('layouts.app')

@section('content')
    <div class="page-heading">
        <h3>Ajukan Cuti</h3>
    </div>

    <div class="page-content">
        <section class="row">
            <div class="col-12 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Form Ajukan Cuti</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">

                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <form class="form form-vertical" action="/karyawan/ajukan-cuti" method="POST">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="leave_type_id">Tipe Cuti</label>
                                                <select class="form-control @error('leave_type_id') is-invalid @enderror"
                                                    name="leave_type_id" required>
                                                    <option selected>Pilih Tipe Cuti</option>
                                                    <option value="1"
                                                        {{ old('leave_type_id') == 1 ? 'selected' : '' }}>Cuti Tahunan
                                                    </option>
                                                    <option value="2"
                                                        {{ old('leave_type_id') == 2 ? 'selected' : '' }}>Cuti Sakit
                                                    </option>
                                                </select>
                                                @error('leave_type_id')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="start_date">Tanggal Mulai</label>
                                                <div class="position-relative">
                                                    <input type="date"
                                                        class="form-control @error('start_date') is-invalid @enderror"
                                                        name="start_date" value="{{ old('start_date') }}" required>
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-calendar"></i>
                                                    </div>
                                                    @error('start_date')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="end_date">Tanggal Selesai</label>
                                                <div class="position-relative">
                                                    <input type="date"
                                                        class="form-control @error('end_date') is-invalid @enderror"
                                                        name="end_date" value="{{ old('end_date') }}" required>
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-calendar"></i>
                                                    </div>
                                                    @error('end_date')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="reason">Alasan</label>
                                                <div class="position-relative">
                                                    <textarea class="form-control @error('reason') is-invalid @enderror" name="reason" required>{{ old('reason') }}</textarea>
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-pencil"></i>
                                                    </div>
                                                    @error('reason')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary me-1 mb-1">Ajukan</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        <h4 class="card-title">Data Pengajuan Cuti Anda</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-lg" id="dataTable">
                                    <thead>
                                        <tr>
                                            <th>Tipe Cuti</th>
                                            <th>Tanggal Mulai</th>
                                            <th>Tanggal Selesai</th>
                                            <th>Alasan</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($userApplications as $application)
                                            <tr>
                                                <td>{{ $application->leaveType->name }}</td>
                                                <td>{{ $application->start_date }}</td>
                                                <td>{{ $application->end_date }}</td>
                                                <td>{{ $application->reason }}</td>
                                                <td>
                                                    @if ($application->status == 'approved')
                                                        <span class="bg-success"
                                                            style="color: white; padding: 5px 10px; border-radius: 5px;">Disetujui</span>
                                                    @elseif ($application->status == 'rejected')
                                                        <span
                                                            style="background-color: #dc3545; color: white; padding: 5px 10px; border-radius: 5px;">Ditolak</span>
                                                    @else
                                                        <span
                                                            style="background-color: #ffc107; color: black; padding: 5px 10px; border-radius: 5px;">Menunggu</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
