@extends('templates.app')

@section('content')
<div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success mt-3">{{ Session::get('success') }}</div>
        @endif
    <div class="d-flex justify-content-end">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
    <h3 class="my-3">Data Pengguna</h3>
    <table class="table table-bordered">
        <tr>
            <th>#</th>
            <th>Nama Lengkap</th>
            <th>Email</th>
            <th>Role</th>
            <th>Aksi</th>
        </tr>
        @foreach ($userTrash as $key => $item)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $item['name'] }}</td>
                <td>{{ $item['email'] }}</td>
                <td>{{ $item['role'] }}</td>
                <td class="d-flex">
                    <form action="{{ route('admin.users.restore', $item['id']) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success ms-2">Kembalikan</button>
                    </form>
                    <form action="{{ route('admin.users.delete_permanent', $item['id']) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger ms-2">Hapus Permanen</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
    </div>
@endsection
