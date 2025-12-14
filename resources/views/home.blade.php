@extends('templates.app')

@section('content')
    @if (Session::get('success'))
        <div class="alert alert-success w-100">{{ Session::get('success') }} <b> Selamat Datang, {{ Auth::user()->name }}</b>
        </div>
    @endif
    @if (Session::get('logout'))
        <div class="alert alert-warning w-100">{{ Session::get('logout') }}</div>
    @endif
    <div id="carouselExampleIndicators" class="carousel slide" data-mdb-ride="carousel" data-mdb-carousel-init>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://s.gr-assets.com/assets/award/2025/signed-out-hp/bottom-placement-mobile-f633ce2277b115cb3cc06838feac9e17.png"
                    class="d-block w-100" style="height: 500px" alt="Wild Landscape" />
            </div>
        </div>
    </div>
    <div class="container my-3">
        <div class="d-flex justify-content-between align-items-center w-100">
            <div class="mt-3">
                <h5>
                    <i class="fas fa-solid fa-book"></i> BOOKS
                </h5>
            </div>
            <div>
                <a href="{{ route('home.books') }}" class="btn btn-warning rounded-pill"> Semua <i
                        class="fa-solid fa-angle-right"></i></a>
            </div>
        </div>
        <div class="d-flex justify-content-center gap-2 my-3">
            @foreach ($books as $book)
                <div class="card" style="width: 13rem">
                    <img src="{{ asset('storage/' . $book['cover_image']) }}" class="card-img-top"
                        alt="{{ $book['title'] }}" style="height: 300px; object-fit:cover;" />
                    <div class="card-body" style="padding: 0 !important">
                        <p class="card-text text-center bg-primary py-2 "><a
                                href="{{ route('categories.detail', $book->id) }}" class="text-light fw-bold">Lihat
                                Detail</a></p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    </div>
@endsection
