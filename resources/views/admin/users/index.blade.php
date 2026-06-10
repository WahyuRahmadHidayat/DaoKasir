@extends('layouts.app')
@section('title', 'Kelola Kasir')
@section('page-title', 'Kelola Akun')

@section('content')
<div class="card-custom"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5><i class="fas fa-users text-primary me-2"></i>Daftar Akun</h5>
        <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-user-plus me-1"></i>Buat Kasir</button>
    </div>
    <div class="table-responsive">
        <table class="table-custom">
            <thead><tr><th>#</th><th>Nama</th><th>Email</th><th>Password</th><th>Role</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($users as $i => $u)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td><strong>{{ $u->name }}</strong></td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->password}}</td>
                    <td><span class="badge-role badge-{{ $u->role }}">{{ ucfirst($u->role) }}</span></td>
                    <td>
                        @if($u->id !== auth()->id())
                        <button class="btn btn-sm btn-outline-warning me-1" onclick='editUser(@json($u))' title="Edit Akun">
                            <i class="fas fa-edit"></i>
                        </button>
                        <form action="{{ route('users.destroy', $u) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus akun ini?')">
                            @csrf 
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Hapus Akun">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @else 
                        <span class="badge bg-light text-muted">Anda</span> 
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div></div>

<div class="modal fade" id="addModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:16px;">
    <form action="{{ route('users.store') }}" method="POST">@csrf
        <div class="modal-header border-0"><h5 class="modal-title">Buat Akun Kasir</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
            <div class="mb-3"><label class="form-label">Nama *</label><input type="text" class="form-control" name="name" required></div>
            <div class="mb-3"><label class="form-label">Email *</label><input type="email" class="form-control" name="email" required></div>
            <div class="mb-3"><label class="form-label">Password *</label><input type="password" class="form-control" name="password" minlength="6" required></div>
            <div class="mb-3"><label class="form-label">Konfirmasi Password *</label><input type="password" class="form-control" name="password_confirmation" minlength="6" required></div>
        </div>
        <div class="modal-footer border-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary-custom">Buat Akun</button></div>
    </form>
</div></div></div>

<div class="modal fade" id="editModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content" style="border-radius:16px;">
    <form id="editForm" method="POST">@csrf @method('PUT')
        <div class="modal-header border-0"><h5 class="modal-title">Edit Akun Kasir</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <div class="mb-3"><label class="form-label">Nama *</label><input type="text" class="form-control" id="editName" name="name" required></div>
            <div class="mb-3"><label class="form-label">Email *</label><input type="email" class="form-control" id="editEmail" name="email" required></div>
            <hr>
            <p class="text-muted small mb-2"><i class="fas fa-info-circle me-1"></i> Kosongkan kolom password jika tidak ingin mengubahnya.</p>
            <div class="mb-3"><label class="form-label">Password Baru</label><input type="password" class="form-control" id="editPassword" name="password" minlength="6"></div>
            <div class="mb-3"><label class="form-label">Konfirmasi Password Baru</label><input type="password" class="form-control" id="editPasswordConfirm" name="password_confirmation" minlength="6"></div>
        </div>
        <div class="modal-footer border-0"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-warning text-white">Update Akun</button></div>
    </form>
</div></div></div>
@endsection

@push('scripts')
<script>
    function editUser(user) {
        document.getElementById('editForm').action = '/users/' + user.id;
        document.getElementById('editName').value = user.name;
        document.getElementById('editEmail').value = user.email;
        document.getElementById('editPassword').value = '';
        document.getElementById('editPasswordConfirm').value = '';
        new bootstrap.Modal(document.getElementById('editModal')).show();
    }
</script>
@endpush


function Salam(props) {
  return (
    <div>
      <h1>Halo, Selamat Datang {props.nama}!</h1>
    </div>
  );
}

export default Salam;