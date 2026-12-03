@extends('layouts.admins')

@section('content')
    <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">Audit Aktivitas Admin</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="{{ route('dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a class="text-muted text-decoration-none" href="{{ route('pengguna.view') }}">Pengguna</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Audit Aktivitas</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3">
                    <div class="text-center mb-n5">
                        <img src="{{ asset('admins/images/breadcrumb/ChatBc.png') }}" alt="audit-img" class="img-fluid mb-n4" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="datatables">
        <div class="card">
            <div class="card-body">
                <livewire:admin.audit-aktivitas.table />
            </div>
        </div>
    </div>
@endsection

@push('myscript')
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('open-audit-detail-modal', () => {
            const el = document.getElementById('auditDetailModal');
            if (el) {
                bootstrap.Modal.getOrCreateInstance(el).show();
            }
        });
    });
</script>
@endpush
