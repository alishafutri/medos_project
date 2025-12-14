@extends('templates.app')

@section('content')
<div class="card w-50 d-block mx-auto my-5 p-4">
    <div class="card-body">
        <h5>Selesaikan Pembayaran</h5>

        <img src="{{ asset('storage/' . $transaction->payment->barcode) }}" class="d-block mx-auto mb-4">

        <div class="d-flex justify-content-between">
            <p>Jumlah Buku</p>
            <p><b>{{ $transaction->quantity }}</b></p>
        </div>

        <div class="d-flex justify-content-between">
            <p>Harga Buku</p>
            <p>
                Rp. {{ number_format($transaction->book->price, 0, ',', '.') }}
                <span class="text-secondary">x{{ $transaction->quantity }}</span>
            </p>
        </div>

        <hr>

        <div class="d-flex justify-content-between">
            <p><b>Total Pembayaran</b></p>
            <p><b>Rp. {{ number_format($transaction->total_price, 0, ',', '.') }}</b></p>
        </div>

        <form action="{{ route('transactions.proof', $transaction->id) }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-primary btn-lg w-100 mt-3">
                Sudah Dibayar
            </button>
        </form>
    </div>
</div>
@endsection
