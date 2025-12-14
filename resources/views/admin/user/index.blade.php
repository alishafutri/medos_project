@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <h5 class="mt-3">Data Pengguna (Author & Admin)</h5>
        <div class="d-flex justify-content-end mb-3 mt-4">
            <a href="{{ route('admin.users.create') }}" class="btn btn-success me-2">Tambah Data</a>
            <a href="{{ route('admin.users.trash') }}" class="btn btn-danger me-2">Data Sampah</a>
            <a href="{{ route('admin.users.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
        </div>
        <table class="table table-bordered" id="userTable">
            <tr>
                <th>#</th>
                <th>Nama Lengkap</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
            @foreach ($user as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->email }}</td>
                    <td>
                        @if ($item->role == 'admin')
                            <span class="badge badge-primary">{{ $item['role'] }}</span>
                        @else
                            <span class="badge badge-success">{{ $item['role'] }}</span>
                        @endif
                    </td>
                    <td class="d-flex justify-content-center">
                        <a href="{{ route('admin.users.edit', $item['id']) }}" class="btn btn-info mx-2">Edit</a>
                        <form action="{{ route('admin.users.delete', $item['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
