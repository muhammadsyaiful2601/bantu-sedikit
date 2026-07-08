@extends('layouts.app')

@section('title', 'Data Member')
@section('page-title', 'Data Member')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Akun Member</h3>
            <div class="card-tools">
                <a href="{{ route('members.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Member
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Verifikasi</th>
                            <th>Terdaftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $key => $member)
                            <tr>
                                <td>{{ $members->firstItem() + $key }}</td>
                                <td>{{ $member->name }}</td>
                                <td>{{ $member->email }}</td>
                                <td>
                                    @if ($member->is_verified)
                                        <span class="badge badge-success">Terverifikasi</span>
                                    @else
                                        <span class="badge badge-warning">Belum Verifikasi</span>
                                    @endif
                                </td>
                                <td>{{ $member->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <div class="d-flex flex-nowrap gap-1 align-items-center">
                                        @if (!$member->is_verified)
                                            <form action="{{ route('members.send-verification', $member->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-info btn-sm"
                                                    title="Kirim link verifikasi ke email"
                                                    onclick="return confirm('Kirim link verifikasi ke email {{ $member->email }}?')">
                                                    <i class="fas fa-envelope"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('members.edit', $member->id) }}" class="btn btn-warning btn-sm"
                                            title="Edit member">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('members.destroy', $member->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus akun member"
                                                onclick="return confirm('Hapus akun member {{ $member->name }}? Semua data terkait akan dihapus.')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada data member.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $members->links() }}
        </div>
    </div>
@endsection
