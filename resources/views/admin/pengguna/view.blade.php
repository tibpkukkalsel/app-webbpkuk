@extends('layouts.admins')

@section('content')

          @php
            $sukses = Session::get('success');
            $gagal = Session::get('warning');
          @endphp
          @if (Session::get('success'))
          <div class="alert customize-alert alert-dismissible alert-light-success bg-success-subtle text-success fade show remove-close-icon" role="alert">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              <div class="d-flex align-items-center  me-3 me-md-0">
                <i class="ti ti-alert-circle fs-5 me-2 text-success"></i>
                    Sukses ! {{ $sukses}}
              </div>
          </div>
          @endif
          @if (Session::get('warning'))
          <div class="alert customize-alert alert-dismissible alert-light-danger bg-danger-subtle text-danger fade show remove-close-icon" role="alert">
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              <div class="d-flex align-items-center  me-3 me-md-0">
                <i class="ti ti-alert-circle fs-5 me-2 text-danger"></i>
                    Gagal ! {{ $gagal }}
              </div>
          </div>
          @endif
          <div class="card bg-info-subtle shadow-none position-relative overflow-hidden mb-4">
            <div class="card-body px-4 py-3">
              <div class="row align-items-center">
                <div class="col-9">
                  <h4 class="fw-semibold mb-8">Pengguna</h4>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a class="text-muted text-decoration-none" href="{{ Route('dashboard')}}">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item" aria-current="page">Pengguna</li>
                    </ol>
                  </nav>
                </div>
                <div class="col-3">
                  <div class="text-center mb-n5">
                    <img src="{{asset ('admins/images/breadcrumb/ChatBc.png')}}" alt="modernize-img" class="img-fluid mb-n4" />
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="datatables">
            <!-- start Zero Configuration -->
            <div class="card">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                  <h4 class="card-title mb-0">Data</h4>
                  <a type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambah-modal" data-bs-whatever="@getbootstrap">+ Tambah Data</a>
                  {{-- Modal Tambah --}}
                  <div class="modal fade" id="tambah-modal" tabindex="-1" aria-labelledby="exampleModalLabel1">
                    <div class="modal-dialog" role="document">
                      <div class="modal-content">
                        <div class="modal-header d-flex align-items-center">
                          <h4 class="modal-title" id="exampleModalLabel1">
                            Tambah Data
                          </h4>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ Route('pengguna.store')}}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                              <label for="recipient-name" class="">Nama :</label>
                              <input type="text" name="name" class="form-control" id="recipient-name1" required/>
                            </div>
                            <div class="mb-3">
                              <label for="recipient-name" class="">Email :</label>
                              <input type="text" name="email" class="form-control" id="recipient-name1" required/>
                            </div>
                            <div class="mb-3">
                              <label for="recipient-name" class="">Password :</label>
                              <input type="text" name="password" class="form-control" id="recipient-name1" required/>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Role</label>

                                <select name="role" class="form-select" required>
                                    <option value="">- Pilih Role -</option>

                                    @foreach($roles as $role)
                                        <option value="{{ $role->name }}">
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tautkan Data Pegawai (NIP)</label>
                                <select name="id_pegawai" class="form-select">
                                    <option value="">-- Tanpa Tautan Pegawai --</option>
                                    @foreach($pegawai as $p)
                                        <option value="{{ $p->id_pegawai }}">
                                            {{ $p->nama }} {{ $p->nip ? '(NIP. '.$p->nip.')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted fs-2">*Menghubungkan akun ke NIP Pegawai untuk cetak lembar persetujuan</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                          <button type="submit" class="btn bg-primary-subtle text-primary">
                            Simpan
                          </button>
                          <button type="button" class="btn bg-danger-subtle text-danger" data-bs-dismiss="modal">
                            Batal
                          </button>
                        </div>
                        </form>
                      </div>
                    </div>
                  </div>
                  {{-- End Modal Tambah --}}
                </div>
                <div class="table-responsive">
                  <table id="zero_config" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                      <!-- start row -->
                      <tr>
                        <th class="text-center" style="width: 50px;">No.</th>
                        <th class="text-center">Nama</th>
                        <th class="text-center">Email</th>
                        <th class="text-center">Tautan Pegawai / NIP</th>
                        <th class="text-center">Role</th>
                        <th class="text-center">Login Terakhir</th>
                        <th class="text-center" style="width: 100px;">Aksi</th>
                      </tr>
                      <!-- end row -->
                    </thead>
                    <tbody>
                       @foreach ($users as $d)
                      <!-- start row -->
                      <tr>
                        <td style="text-align:center;">{{ $loop->iteration }}</td>
                        <td>{{ $d->name }}</td>
                        <td>{{ $d->email }}</td>
                        <td class="fs-2">
                            @if($d->pegawai)
                                <span class="fw-semibold text-dark">{{ $d->pegawai->nama }}</span><br>
                                <span class="text-primary">NIP. {{ $d->pegawai->nip ?: '-' }}</span>
                            @else
                                <span class="text-muted fs-2">(Belum Ditautkan)</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge bg-primary-subtle text-primary fw-semibold px-2 py-1 fs-2">
                                {{ $d->getRoleNames()->first() ?? 'Administrator' }}
                            </span>
                        </td>
                        <td class="text-center fs-2" style="white-space: nowrap;">
                            <span class="fw-semibold">IP:</span> {{ $d->last_ip ?: '-' }}<br>
                            <span class="text-muted">{{ \Carbon\Carbon::parse($d->last_login)->locale('id')->translatedFormat('d M Y H:i') }}</span>
                        </td>
                        <td style="text-align:center; white-space: nowrap;">
                          <a title="Edit" data-id="{{ Crypt::encrypt($d->id) }}" class="edit btn bg-primary-subtle text-primary btn-sm d-inline-flex align-items-center justify-content-center me-1" style="width: 35px; height: 35px; min-width: 35px; padding: 0; border-radius: 50% !important;" data-bs-toggle="modal" data-bs-target="#editdata" data-bs-whatever="@getbootstrap">
                              <i class="fs-4 ti ti-pencil"></i>
                          </a>
                          <a title="Hapus" data-id="{{ Crypt::encrypt($d->id) }}" class="hapus btn bg-danger-subtle text-danger btn-sm d-inline-flex align-items-center justify-content-center" style="width: 35px; height: 35px; min-width: 35px; padding: 0; border-radius: 50% !important;">
                              <i class="fs-4 ti ti-trash"></i>
                          </a>
                        </td>
                      </tr>
                      <!-- end row -->
                      @endforeach
                    </tbody>
                    <tfoot>
                      <!-- start row -->
                      <tr>
                        <th class="text-center">No.</th>
                        <th class="text-center">Nama</th>
                        <th class="text-center">Email</th>
                        <th class="text-center">Role</th>
                        <th class="text-center">Login Terakhir</th>
                        <th class="text-center">Aksi</th>
                      </tr>
                      <!-- end row -->
                    </tfoot>
                  </table>
                </div>

                {{-- Modal Edit --}}
                <div class="modal fade" id="editdata" tabindex="-1" aria-labelledby="exampleModalLabel1">
                  <div class="modal-dialog" role="document">
                    <div class="modal-content">
                      <div class="modal-header d-flex align-items-center">
                        <h4 class="modal-title" id="exampleModalLabel1">
                          Edit Data
                        </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <form action="{{ Route('pengguna.update') }}" method="POST" id="formStore">
                      @csrf
                      <div class="modal-body" id="loadedit">

                        {{-- Isi Data Edit --}}

                      </div>
                      <div class="modal-footer">
                        <button type="submit" class="btn bg-primary-subtle text-primary">
                          Simpan
                        </button>
                        <button type="button" class="btn bg-danger-subtle text-danger" data-bs-dismiss="modal">
                          Batal
                        </button>
                      </div>
                      </form>
                    </div>
                  </div>
                </div>
                {{-- Form Delete POST dengan CSRF Token --}}
                <form id="formDeletePengguna" action="{{ route('pengguna.delete') }}" method="POST" style="display: none;">
                  @csrf
                  <input type="hidden" name="id" id="deletePenggunaId">
                </form>
                {{-- End Edit --}}
              </div>
            </div>
          </div>     

@endsection

@push('myscript')

<script src="{{asset ('admins/libs/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{asset ('admins/js/datatable/datatable-basic.init.js') }}"></script>

<!-- Button Edit & Hapus -->
<script>
$('#zero_config').DataTable({
  destroy: true,
  // konfigurasi DataTables
  initComplete: function() {
    $('#zero_config tbody').on('click', '.edit', function(){
      var id = $(this).attr('data-id');
      $.ajax({
        type: 'POST',
        url: '/cp-x14/pengguna/edit',
        cache: false,
        data: {
          _token: "{{ csrf_token() }}",
          id: id
        },
        success: function(respond) {
          $("#loadedit").html(respond);
        }
      });
      $("#editdata").modal("show");
    });

    $('#zero_config tbody').on('click', '.status', function(){
      var id = $(this).attr('data-id');
      Swal.fire({
        title: "Apakah Anda Yakin Ingin Mengubah Status Data Ini ?",
        text: "Jika Ya Maka Status Data Akan Diubah",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Ya, Ubah Status!"
      }).then((result) => {
        if (result.isConfirmed) {
          window.location = "/11475-adm/penulis/status/"+id
        }
      });
    });

    $('#zero_config tbody').on('click', '.hapus', function(){
      var id = $(this).attr('data-id');
      Swal.fire({
        title: "Apakah Anda Yakin Data Ini Ingin Di Hapus ?",
        text: "Jika Ya Maka Data Akan Terhapus Permanen",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Ya, Hapus Saja!"
      }).then((result) => {
        if (result.isConfirmed) {
          $('#deletePenggunaId').val(id);
          $('#formDeletePengguna').submit();
        }
      });
    });
  }
});
</script>
<!-- END Button Hapus -->
  
@endpush