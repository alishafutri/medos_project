@extends('templates.app')

@section('content')
<div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success mt-3">{{ Session::get('success') }}</div>
        @endif
    <div class="d-flex justify-content-end">
        <a href="{{ route('author.books_author.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
    <h3 class="my-3">Data Film</h3>
    <table class="table table-bordered">
        <tr>
            <th>#</th>
            <th>Poster</th>
            <th>Judul Film</th>
            <th>Aksi</th>
        </tr>
        @foreach ($bookTrash as $key => $item)
            <tr>
                <td>{{ $key + 1 }}</td>
                {{-- ambil detail data relasi dari with() : $item['namarelasi'] ['data'] --}}
                <td>
                    <img src="{{ asset('storage/' . $item['cover_image']) }}" width="120">
                </td>
                <td>{{ $item['title'] }}</td>
                <td class="d-flex">
                    <form action="{{ route('author.books_author.restore', $item['id']) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success ms-2">Kembalikan</button>
                    </form>
                    <form action="{{ route('author.books_author.delete_permanent', $item['id']) }}" method="POST">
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
