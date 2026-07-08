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
                                    @if (!$member->is_verified)
                                        <form action="{{ route('members.send-verification', $member->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-info btn-sm"
                                                onclick="return confirm('Kirim OTP verifikasi ke email {{ $member->email }}?')">
                                                <i class="fas fa-envelope"></i> Kirim Verifikasi
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-success"><i class="fas fa-check-circle"></i> Sudah
                                            diverifikasi</span>
                                    @endif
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
