@extends('templates.app')

@section('content')
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    <div class="container mt-5">
        @if (Session::get('error'))
            <div class="alert alert-danger my-3">{{Session::get('error')}}</div>
        @endif
        <div class="d-flex justify-content-end mb-3 mt-4">
            <a href="{{ route('author.books_author.create') }}" class="btn btn-success me-2">Tambah Data</a>
            <a href="{{ route('author.books_author.trash') }}" class="btn btn-danger me-2">Data Sampah</a>
            <a href="{{ route('author.books_author.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
        </div>
        <h5>Data Buku</h5>
        <table class="table my-3 table-bordered">
            <tr>
                <th></th>
                <th>Cover Buku</th>
                <th>Judul Buku</th>
                <th>Penulis Buku</th>
                <th>ISBN</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
            @foreach ($books as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>
                        <img src="{{ asset('storage/' . $item['cover_image']) }}" width="120">
                    </td>
                    <td>{{ $item['title'] }}</td>
                    <td>{{ $item['author_name'] }}</td>
                    <td>{{ $item['isbn'] }}</td>
                    <td>{{ $item['price'] }}</td>
                    <td class="d-flex justify-content-center">
                        {{-- onclick() = menjalankan fungsi javascript ketika komponen di klik --}}
                        <button class="btn btn-secondary me-2" onclick="showModal({{ $item }})">Detail</button>
                        <a href="{{ route('author.books_author.edit', $item['id']) }}" class="btn btn-primary me-2">Edit</a>
                        <form action="{{ route('author.books_author.delete', $item['id']) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger me-2">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
        <!-- Modal -->
        <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Buku</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modalDetailBody">
                        ...
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        function showModal(item) {
            // console.log(item);
            //menghubungkan fungsi php asset, digabungkan dengan data yang diambil js (item)
            let image = "{{ asset('storage/') }}" + "/" + item.cover_image;
            //backtip(``) : membuat string yang bisa di enter
            let content = `
                <div class="d-block mx-auto my-2">
                    <img src="${image}" width="120">
                </div>
                <ol>
                    <li>Judul : ${item.title}</li>
                    <li>Nama Penulis : ${item.author_name}</li>
                    <li>ISBN : ${item.isbn}</li>
                    <li>Harga : ${item.price}</li>
                    <li>Sinopsis : ${item.description}</li>
                </ol>
            `;
            //memanggil variable pada tanda `` pake ${}
            //memanggil element HTML yang akan disimpan konten diatas -> document.querySelector
            //innerHTML -> mengisi konten HTML
            document.querySelector("#modalDetailBody").innerHTML = content;
            //memunculkan modal
            new bootstrap.Modal(document.querySelector("#modalDetail")).show();
        }
    </script>
@endpush
