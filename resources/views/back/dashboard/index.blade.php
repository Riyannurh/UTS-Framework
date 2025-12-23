@extends('back.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row g-6">
  
    <div class="col-md-12 col-xxl-8">
        <div class="card">
            <div class="d-flex align-items-end row">
                <div class="col-md-6 order-2 order-md-1">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Selamat Datang <span class="fw-bold">Admin!</span> 🎉</h4>
                        <p class="mb-0">Dashboard admin panel telah siap digunakan.</p>
                        <p>Kelola sistem dengan mudah dan efisien.</p>
                        <a href="javascript:;" class="btn btn-primary">Lihat Profile</a>
                    </div>
                </div>
                <div class="col-md-6 text-center text-md-end order-1 order-md-2">
                    <div class="card-body pb-0 px-0 pt-2">
                        <img
                            src="{{ asset('assets/img/illustrations/illustration-john-light.png') }}"
                            height="186"
                            class="scaleX-n1-rtl"
                            alt="View Profile"
                            data-app-light-img="illustrations/illustration-john-light.png"
                            data-app-dark-img="illustrations/illustration-john-dark.png" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-2 col-sm-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <div class="avatar">
                        <div class="avatar-initial bg-label-primary rounded-3">
                            <i class="ri-user-line ri-24px"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <p class="mb-0 text-success me-1">+15%</p>
                        <i class="ri-arrow-up-s-line text-success"></i>
                    </div>
                </div>
                <div class="card-info mt-5">
                    <h5 class="mb-1">{{ \App\Models\User::count() }}</h5>
                    <p>Total Users</p>
                    <div class="badge bg-label-secondary rounded-pill">Real Time</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xxl-2 col-sm-6">
        <div class="card h-100">
            <div class="card-header pb-0">
                <div class="d-flex align-items-center mb-1 flex-wrap">
                    <h5 class="mb-0 me-1">{{ \App\Models\Buku::sum('jumlah_buku') }}</h5>
                    <p class="mb-0 text-success">+12%</p>
                </div>
                <span class="d-block card-subtitle">Total Buku</span>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-center" style="height: 60px;">
                    <i class="ri-book-line ri-48px text-primary"></i>
                </div>
            </div>
        </div>
    </div>
  
    <div class="col-12 col-xxl-8">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="d-flex flex-column align-items-center text-center p-4 border rounded">
                            <div class="avatar avatar-lg mb-3">
                                <div class="avatar-initial bg-label-primary rounded-3">
                                    <i class="ri-user-add-line ri-24px"></i>
                                </div>
                            </div>
                            <h6 class="mb-2">Tambah User</h6>
                            <p class="mb-3 text-muted">Buat akun user baru</p>
                            <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">Tambah</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex flex-column align-items-center text-center p-4 border rounded">
                            <div class="avatar avatar-lg mb-3">
                                <div class="avatar-initial bg-label-success rounded-3">
                                    <i class="ri-book-line ri-24px"></i>
                                </div>
                            </div>
                            <h6 class="mb-2">Data Buku</h6>
                            <p class="mb-3 text-muted">Kelola data buku perpustakaan</p>
                            <a href="{{ route('buku.index') }}" class="btn btn-success btn-sm">Kelola</a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex flex-column align-items-center text-center p-4 border rounded">
                            <div class="avatar avatar-lg mb-3">
                                <div class="avatar-initial bg-label-info rounded-3">
                                    <i class="ri-add-circle-line ri-24px"></i>
                                </div>
                            </div>
                            <h6 class="mb-2">Tambah Buku</h6>
                            <p class="mb-3 text-muted">Tambah buku baru ke perpustakaan</p>
                            <a href="{{ route('buku.create') }}" class="btn btn-info btn-sm">Tambah</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xxl-4 col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-1">Aktivitas Terbaru</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="d-flex align-items-center mb-4">
                        <div class="avatar avatar-sm me-3">
                            <div class="avatar-initial bg-label-primary rounded-circle">
                                <i class="ri-user-line ri-16px"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1">User baru terdaftar</h6>
                            <small class="text-muted">2 menit yang lalu kayaknya</small>
                        </div>
                    </li>
                    <li class="d-flex align-items-center mb-4">
                        <div class="avatar avatar-sm me-3">
                            <div class="avatar-initial bg-label-success rounded-circle">
                                <i class="ri-book-line ri-16px"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1">Buku baru ditambahkan</h6>
                            <small class="text-muted">15 menit yang lalu mungkin</small>
                        </div>
                    </li>
                    <li class="d-flex align-items-center">
                        <div class="avatar avatar-sm me-3">
                            <div class="avatar-initial bg-label-warning rounded-circle">
                                <i class="ri-database-line ri-16px"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1">Database diperbarui</h6>
                            <small class="text-muted">1 jam yang lalu </small>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection