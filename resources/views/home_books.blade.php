@extends('templates.app')

@section('content')
    <div class="container my-5">
        {{-- formulir searching gunakan http method "GET" karena formnya manggil data bukan nyimpen data, actionnya kosong untuk diarahkan ke proses yang sama(tetap disini) --}}
        <form action="" method="GET">
            @csrf
            <div class="row">
                <div class="col-10">
                    <input type="text" name="search_movie" placeholder="Cari Judul buku..." class="form-control">
                </div>
                <div class="col-2">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
            </div>
        </form>
        <div class="mt-3 d-flex justify-content-center conatiner gap-3">
            @foreach ($books as $book)
                <div class="card shadow-sm" style="width: 15rem;">
                    <img src="{{ asset('storage/' . $book->cover_image) }}" class="card-img-top" alt="{{ $book['title'] }}" />
                    {{-- !important : memprioritaskan, jika ada style padding dari bootstrap akan dibaca yang di style(diutamakan) --}}
                    <div class="card-body text-center p-2" style="padding: 0 !important">
                        <p class="card-text text-center bg-primary py-2"><a href="{{ route('categories.detail', $book['id']) }}"
                            class="btn btn-primary w-100 fw-bold text-light"><b>Beli Tiket</b></a></p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
