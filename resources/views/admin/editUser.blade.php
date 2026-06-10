@extends('layouts.app')

@section('content')

    <div class="page-heading">
        <h3>Edit User</h3>
    </div>

    <div class="page-content">
        <section class="row">
            <div class="col-12 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Form Edit User</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form form-vertical" action="{{ route('users.update', $user->id) }}" method="POST">
                                @csrf
                                @method('PUT')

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

                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="name-icon">Nama</label>
                                                <div class="position-relative">
                                                    <input type="text"
                                                        class="form-control @error('name') is-invalid @enderror"
                                                        name="name" value="{{ old('name', $user->name) }}"
                                                        placeholder="Nama" id="name-icon">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-person"></i>
                                                    </div>
                                                    @error('name')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="email-icon">Email</label>
                                                <div class="position-relative">
                                                    <input type="email"
                                                        class="form-control @error('email') is-invalid @enderror"
                                                        name="email" value="{{ old('email', $user->email) }}"
                                                        placeholder="Email" id="email-icon">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-envelope"></i>
                                                    </div>
                                                    @error('email')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="password-icon">Password (Opsional)</label>
                                                <div class="position-relative">
                                                    <input type="password"
                                                        class="form-control @error('password') is-invalid @enderror"
                                                        name="password" placeholder="Password" id="password-icon">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-lock"></i>
                                                    </div>
                                                    @error('password')
                                                        <div class="invalid-feedback">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group has-icon-left">
                                                <label for="password_confirmation-icon">Konfirmasi Password
                                                    (Opsional)</label>
                                                <div class="position-relative">
                                                    <input type="password" class="form-control" name="password_confirmation"
                                                        placeholder="Konfirmasi Password" id="password_confirmation-icon">
                                                    <div class="form-control-icon">
                                                        <i class="bi bi-lock"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <div class="form-group">
                                                <label for="role">Role</label>
                                                <select class="form-control @error('role') is-invalid @enderror"
                                                    name="role" required>
                                                    <option value="admin"
                                                        {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin
                                                    </option>
                                                    <option value="karyawan"
                                                        {{ old('role', $user->role) == 'karyawan' ? 'selected' : '' }}>
                                                        Karyawan</option>
                                                    <option value="manager"
                                                        {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>
                                                        Manager</option>
                                                    <option value="hrd"
                                                        {{ old('role', $user->role) == 'hrd' ? 'selected' : '' }}>
                                                        HRD</option>
                                                </select>
                                                @error('role')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-12 d-flex justify-content-end">
                                            <button type="submit" class="btn btn-primary me-1 mb-1">Update</button>
                                            <a href="/admin/users" class="btn btn-light-secondary me-1 mb-1">Kembali</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

@endsection
