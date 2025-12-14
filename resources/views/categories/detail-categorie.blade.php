@extends('templates.app')

@section('content')
    <div class="container pt-5">

        {{-- WRAPPER BAGIAN ATAS --}}
        <div class="w-75 d-block m-auto">

            {{-- BAGIAN ATAS: FOTO & DETAIL --}}
            <div class="d-flex">
                <div style="width: 150px; height: 200px;">
                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}" class="w-100 h-100">
                </div>

                <div class="ms-5 mt-4">
                    <h5>{{ $book->title }}</h5>
                    <table>
                        <tr>
                            <td><b class="text-secondary">Author</b></td>
                            <td class="px-3"></td>
                            <td>{{ $book->author_name }}</td>
                        </tr>
                        <tr>
                            <td><b class="text-secondary">ISBN</b></td>
                            <td class="px-3"></td>
                            <td>{{ $book->isbn }}</td>
                        </tr>
                        <tr>
                            <td><b class="text-secondary">Harga</b></td>
                            <td class="px-3"></td>
                            <td>Rp {{ number_format($book->price, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- RATING & WANT TO READ --}}
            <div class="w-100 row mt-5">
                <div class="col-6 pe-5">
                    <div class="d-flex flex-column justify-content-end align-items-end">
                        <div class="d-flex align-items-center">
                            <h3 class="text-warning me-2">{{ $rating }}</h3>

                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= round($rating) ? 'text-warning' : 'text-secondary' }}"></i>
                            @endfor
                        </div>

                        <small>{{ $book->reviews->count() }} Reviews</small>
                    </div>

                    {{-- WANT TO READ BUTTON --}}
                    @auth
                        <form action="{{ route('book.wantread', $book->id) }}" method="POST" class="d-inline">
                            @csrf
                            @if (auth()->user()->wantToRead && auth()->user()->wantToRead->contains($book->id))
                                <button type="submit" class="btn btn-warning">Already in Want to Read</button>
                            @else
                                <button type="submit" class="btn btn-outline-warning">Want to Read</button>
                            @endif
                        </form>

                    @endauth

                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary">Login untuk menambahkan</a>
                    @endguest
                </div>
            </div> {{-- END BAGIAN RATING --}}

            {{-- TAB SECTION --}}
            <div class="mt-5 mx-auto" style="max-width: 900px;">

                {{-- TAB NAV --}}
                <ul class="nav nav-tabs mb-3" id="bookTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#sinopsis"
                            type="button">Sinopsis</button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#reviews"
                            type="button">Reviews</button>
                    </li>
                </ul>

                <div class="tab-content">

                    {{-- TAB SINOPSIS --}}
                    <div class="tab-pane fade show active p-3" id="sinopsis">
                        <h4>Deskripsi</h4>
                        <p>{{ $book->description }}</p>
                    </div>

                    {{-- TAB REVIEWS --}}
                    <div class="tab-pane fade p-3" id="reviews">

                        <h4 class="mb-3">Reviews</h4>

                        @forelse ($book->reviews as $review)
                            <div class="p-3 mb-3 border rounded bg-light">
                                <b>{{ $review->user->name }}</b>
                                <small class="text-secondary">{{ $review->created_at->diffForHumans() }}</small>

                                <div class="mt-2">{{ $review->content }}</div>

                                @if ($review->rating)
                                    <div class="mt-2">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i
                                                class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-secondary' }}"></i>
                                        @endfor
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="text-secondary">Belum ada review.</p>
                        @endforelse

                        {{-- FORM REVIEW --}}
                        <h4 class="mt-4 mb-3">Tulis Review Kamu</h4>

                        <form action="{{ route('reviews.store', $book->id) }}" method="POST"
                            class="p-3 border rounded bg-light">
                            @csrf
                            <input type="hidden" name="book_id" value="{{ $book->id }}">

                            <div class="mb-3">
                                <label class="form-label">Review</label>
                                <textarea name="content" rows="4" class="form-control" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label d-block">Rating</label>
                                <div class="rating">
                                    <input type="radio" name="rating" id="star5" value="5" required>
                                    <label for="star5">★</label>
                                    <input type="radio" name="rating" id="star4" value="4">
                                    <label for="star4">★</label>
                                    <input type="radio" name="rating" id="star3" value="3">
                                    <label for="star3">★</label>
                                    <input type="radio" name="rating" id="star2" value="2">
                                    <label for="star2">★</label>
                                    <input type="radio" name="rating" id="star1" value="1">
                                    <label for="star1">★</label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">Kirim Review</button>
                        </form>


                    </div>
                </div>

                <style>
                    .rating {
                        display: flex;
                        flex-direction: row-reverse;
                        gap: 5px;
                    }

                    .rating input {
                        display: none;
                    }

                    .rating label {
                        font-size: 32px;
                        color: #ccc;
                        cursor: pointer;
                        transition: 0.2s;
                    }

                    .rating label:hover,
                    .rating label:hover~label {
                        color: gold;
                    }

                    .rating input:checked~label {
                        color: gold;
                    }
                </style>

            </div>

        </div>

        <div class="w-100 fixed-bottom bg-light text-center py-2">
            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}">
                <input type="hidden" name="quantity" value="1">

                <button type="submit" class="btn btn-primary w-100">
                    BELI BUKU
                </button>
            </form>
        </div>
    @endsection
