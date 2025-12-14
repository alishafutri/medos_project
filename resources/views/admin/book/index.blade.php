@extends('templates.app')

@section('content')
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    <div class="container mt-5">
        @if (Session::get('error'))
            <div class="alert alert-danger my-3">{{ Session::get('error') }}</div>
        @endif
        <h5>Data Buku</h5>
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.books.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
        </div>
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
        $(function() {
            $('#booksTable').DataTable({
                processing: true,
                //data untuk datatable diproses secara serverside (controller)
                serverSide: true,
                //routing menuju fungsi yang memproses data untuk datatable
                ajax: "{{ route('admin.books.datatables') }}",
                //urutan column (td), pastikan urutan sesuai th
                // data: 'nama' -> nama diambil dari rawColumn jika addColumns, atau field dari model fillable
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'poster_img',
                        name: 'poster_img',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ]
            });
        });
    </script>
@endpush
