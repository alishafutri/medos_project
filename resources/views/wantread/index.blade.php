@extends('templates.app')

@section('content')
<div class="container pt-5">
    <h3 class="mb-4"><i class="fas fa-book"></i> Buku yang Ingin Dibaca</h3>

    <div class="row">
        @forelse ($books as $book)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    @if ($book->cover_image)
                        <img src="{{ asset('storage/' . $book->cover_image) }}" class="card-img-top" alt="{{ $book->title }}" style="height: 250px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/250x350?text=No+Image" class="card-img-top" alt="No Image">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $book->title }}</h5>
                        <p class="card-text text-muted mb-3">by {{ $book->author_name }}</p>

                        <a href="{{ route('categories.detail', $book->id) }}" class="btn btn-primary mt-auto">
                            Lihat Buku
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-secondary mt-3">Belum ada buku yang ingin dibaca.</p>
        @endforelse
    </div>
</div>
@endsection
