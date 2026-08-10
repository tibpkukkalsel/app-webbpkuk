@extends('layouts.admins')

@section('content')
<div class="container-fluid">
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Profil Saya</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Lihat / Edit Profil</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3 text-center">
                    <i class="ti ti-user-circle fs-10 text-primary"></i>
                </div>
            </div>
        </div>
    </div>

    @if (session('swal_success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: 'Berhasil!',
                    text: "{{ session('swal_success') }}",
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
            });
        </script>
    @endif

    @if ($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: 'Gagal!',
                    text: "{{ $errors->first() }}",
                    icon: 'error',
                    confirmButtonText: 'Tutup'
                });
            });
        </script>
    @endif

    <form method="POST" action="{{ route('admin.profil.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Hidden File Input for Avatar Click (Instant Auto-Upload) -->
        <input type="file" id="foto-input-hidden" name="foto" class="d-none" accept="image/*" onchange="uploadAvatarInstantly(this)">

        <div class="row">
            <!-- LEFT COLUMN: USER PROFILE SUMMARY CARD WITH CLICKABLE AVATAR -->
            <div class="col-lg-4">
                <div class="card overflow-hidden">
                    <div class="card-body p-4 text-center">
                        @php
                            $userPegawai = $user->pegawai;
                            $userFoto = ($userPegawai && $userPegawai->foto && file_exists(public_path('storage/pegawai/' . $userPegawai->foto)))
                                ? asset('storage/pegawai/' . $userPegawai->foto)
                                : (($user->foto && file_exists(public_path('storage/user/' . $user->foto)))
                                    ? asset('storage/user/' . $user->foto)
                                    : asset('admins/images/profile/user-1.jpg'));
                            $userName = $userPegawai?->nama ?? $user->name;
                            $userRole = $user->getRoleNames()->first() ?? 'Administrator';
                        @endphp

                        <!-- CLICKABLE AVATAR WITH CAMERA OVERLAY -->
                        <div class="position-relative d-inline-block mb-3 cursor-pointer group" 
                             onclick="document.getElementById('foto-input-hidden').click();" 
                             title="Klik untuk mengganti foto profil"
                             style="cursor: pointer;">
                            <img id="avatar-preview-img" 
                                 src="{{ $userFoto }}" 
                                 alt="Avatar" 
                                 class="rounded-circle img-thumbnail object-fit-cover shadow-sm transition-all" 
                                 style="width: 130px; height: 130px;">
                            
                            <!-- Camera Icon Badge -->
                            <div class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-2 shadow d-flex align-items-center justify-content-center"
                                 style="width: 38px; height: 38px; border: 2px solid #fff;">
                                <i class="ti ti-camera fs-5"></i>
                            </div>
                        </div>

                        <div id="new-photo-badge" class="d-none mb-2">
                            <span class="badge bg-success-subtle text-success fs-2 px-2 py-1">
                                <i class="ti ti-check me-1"></i> Foto Baru Dipilih
                            </span>
                        </div>

                        <p class="text-muted fs-2 mb-2">
                            <i class="ti ti-info-circle me-1"></i> Klik foto di atas untuk mengganti foto profil
                        </p>

                        <h4 class="mb-1 fw-semibold">{{ $userName }}</h4>

                        @if($userPegawai && $userPegawai->nip)
                            <p class="text-muted fw-medium mb-2 fs-3">NIP. {{ $userPegawai->nip }}</p>
                        @endif

                        <span class="badge bg-primary-subtle text-primary fw-semibold fs-2 px-3 py-1 mb-3">{{ $userRole }}</span>

                        <div class="border-top pt-3 mt-3 text-start">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="ti ti-mail text-primary fs-5"></i>
                                <span class="text-muted fs-3">Email: <strong>{{ $user->email }}</strong></span>
                            </div>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="ti ti-user-check text-success fs-5"></i>
                                <span class="text-muted fs-3">Akun User: <strong>{{ $user->name }}</strong></span>
                            </div>
                            @if($userPegawai)
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <i class="ti ti-id-badge-2 text-info fs-5"></i>
                                    <span class="text-muted fs-3">Tautan Pegawai: <strong>{{ $userPegawai->nama }}</strong></span>
                                </div>
                            @else
                                <div class="alert alert-warning py-2 px-3 fs-2 mb-0 mt-2">
                                    <i class="ti ti-info-circle me-1"></i> Akun Anda belum ditautkan ke data Pegawai NIP.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: EDIT PROFILE INFORMATION FORM -->
            <div class="col-lg-8">
                <!-- EDIT PROFILE INFORMATION CARD -->
                <div class="card mb-4">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="card-title mb-0 fw-semibold">
                            <i class="ti ti-edit text-primary me-2 fs-5"></i> Edit Informasi Akun
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama Akun <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="ti ti-device-floppy me-1"></i> Simpan Perubahan Profil
                            </button>
                        </div>
                    </div>
                </div>
    </form>

                <!-- CHANGE PASSWORD CARD (SEPARATE FORM) -->
                <div class="card">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="card-title mb-0 fw-semibold">
                            <i class="ti ti-lock text-warning me-2 fs-5"></i> Ubah Password / Kata Sandi
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.profil.password') }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="current_password" class="form-label fw-semibold">Password Saat Ini <span class="text-danger">*</span></label>
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" required autocomplete="current-password">
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label fw-semibold">Password Baru <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="new-password">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-warning px-4 text-white">
                                    <i class="ti ti-key me-1"></i> Ubah Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
</div>

<script>
    function uploadAvatarInstantly(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            
            // Show Loading SweetAlert
            Swal.fire({
                title: 'Mengunggah Foto...',
                text: 'Mohon tunggu sebentar...',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const formData = new FormData();
            formData.append('foto', file);
            formData.append('_token', '{{ csrf_token() }}');

            fetch("{{ route('admin.profil.foto') }}", {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update avatar image preview on page instantly
                    const avatarImg = document.getElementById('avatar-preview-img');
                    if (avatarImg) {
                        avatarImg.src = data.new_url;
                    }

                    // Update all header avatar images on page in real-time
                    const headerAvatars = document.querySelectorAll('.user-profile-img img');
                    headerAvatars.forEach(img => img.src = data.new_url);

                    Swal.fire({
                        title: 'Berhasil!',
                        text: data.message,
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        title: 'Gagal!',
                        text: data.message || 'Terjadi kesalahan saat mengunggah foto.',
                        icon: 'error',
                        confirmButtonText: 'Tutup'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    title: 'Gagal!',
                    text: 'Gagal mengunggah foto. Pastikan ukuran file maksimal 2MB.',
                    icon: 'error',
                    confirmButtonText: 'Tutup'
                });
            });
        }
    }
</script>
@endsection
