@extends('templates.app')

@section('content')
    <div class="w-75 mx-auto my-5">
        @if (Session::get('error'))
            <div class="alert alert-danger my-3">{{ Session::get('error') }}</div>
        @endif
        <form action="{{ route('author.books_author.update', $book->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <div class="col-6">
                    <label for="title" class="form-label">Judul Buku</label>
                    <input type="text" name="title" id="title"
                        class="form-control @error('title') is-invalid @enderror" value="{{ $book['title'] }}">
                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="author_name" class="form-label">Nama Penulis</label>
                    <input type="text" name="author_name" id="author_name" placeholder="Tere Liye"
                        class="form-control @error('author_name') is-invalid @enderror" value="{{ $book['author_name'] }}">
                    @error('author_name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>
            <div class="row mb-3">
                <div class="col-6">
                    <label for="isbn" class="form-label">ISBN</label>
                    <input type="number" name="isbn" id="isbn"
                        class="form-control @error('isbn') is-invalid @enderror" value="{{ $book['isbn'] }}">
                    @error('isbn')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="price" class="form-label">Harga</label>
                    <input type="number" name="price" id="price"
                        class="form-control @error('price') is-invalid @enderror" value="{{ $book['price'] }}">
                    @error('price')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="row mb-3">
                    <div class="col-12">
                        <label for="cover_image" class="form-label">Cover Buku</label>
                        <input type="file" name="cover_image" id="cover_image"
                            class="form-control @error('cover_image') is-invalid @enderror">
                        @error('cover_image')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-12">
                        <label for="description" class="form-label">Sinopsis</label>
                        <textarea name="description" id="description" rows="10"
                            class="form-control @error('description') is-invalid @enderror"></textarea>
                        @error('description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Kirim</button>
        </form>
    </div>
@endsection
