@extends('layouts.master')

@section('content')
<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Profile Saya</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ route('dashboard.index') }}">Home</a></li>
            <li class="breadcrumb-item active">User Profile</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row d-flex justify-content-center">

        <div class="col-md-6 col-lg-5">

          <div class="card card-primary card-outline shadow">

            <div class="card-body text-center py-4">
              <!-- Foto Profil -->
              <img class="profile-user-img img-fluid img-circle shadow-sm mb-3"
                   src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRBmO3WS8FOsxpgj5oi1tullgWnoIfMd7ulAECCsNarfg&s"
                   alt="User profile picture"
                   style="width: 120px; height: 120px; object-fit: cover;">

              <div class="alert alert-light border my-3 py-3 px-3">
                <i class="fas fa-info-circle text-primary mb-2 d-block" style="font-size: 24px;"></i>
                <h6 class="font-weight-bold text-dark mb-1">Detail Profil Belum Tersedia</h6>
                <p class="text-muted small mb-0">
                  Halaman informasi akun dan pengaturan profil sedang dalam tahap pengembangan.
                </p>
              </div>
            </div>

          </div>

        </div>

      </div>
    </div>
  </section>
</div>
@endsection
