@extends('templates.app')

@section('content')
<div class="container my-5 p-4 card" style="margin-bottom: 10% !important">
    <div class="card-body">
        <h5 class="mb-5">RINGKASAN PEMESANAN</h5>

        <div class="d-flex">
            <img src="{{ asset('storage/' . $transaction->book->cover_image) }}" width="120">
            <div class="ms-4">
                <b class="text-warning">{{ $transaction->book->title }}</b>
                <table>
                    <tr>
                        <td>Penulis</td>
                        <td style="width: 50px"></td>
                        <td><b>{{ $transaction->book->author_name }}</b></td>
                    </tr>
                    <tr>
                        <td>ISBN</td>
                        <td style="width: 50px"></td>
                        <td><b>{{ $transaction->book->isbn }}</b></td>
                    </tr>
                </table>
            </div>
        </div>

        <b class="text-secondary">NOMOR TRANSAKSI : {{ $transaction->id }}</b>

        <hr>

        <b>Detail Pembelian</b>
        <table>
            <tr>
                <td>Harga Buku</td>
                <td style="width: 50px"></td>
                <td>
                    Rp. <b>{{ number_format($transaction->book->price, 0, ',', '.') }}</b>
                    <b class="text-secondary">x {{ $transaction->quantity }}</b>
                </td>
            </tr>
            <tr>
                <td>Total Harga</td>
                <td style="width: 50px"></td>
                <td>
                    Rp. <b>{{ number_format($transaction->total_price, 0, ',', '.') }}</b>
                </td>
            </tr>
        </table>
    </div>
</div>

<input type="hidden" id="transaction_id" value="{{ $transaction->id }}">

<div class="fixed-bottom w-100 p-3 text-center"
     style="cursor:pointer; background:#112646; color:white"
     onclick="createPayment()">
    <b>BAYAR SEKARANG</b>
</div>
@endsection

@push('script')
<script>
    function createPayment() {
        $.ajax({
            url: "{{ route('transactions.payment') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                transaction_id: $("#transaction_id").val()
            },
            success: function (response) {
                const transactionId = response.data.transaction_id
                window.location.href = `/transactions/${transactionId}/payment`
            },
            error: function (xhr) {
                alert("Terjadi kesalahan")
                console.log(xhr.responseText)
            }
        })
    }
</script>
@endpush
