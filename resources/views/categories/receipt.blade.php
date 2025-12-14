@extends('templates.app')

@section('content')
    <div class="card w-50 d-block mx-auto my-5 p-4">
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('transactions.export_pdf', $transaction['id']) }}" class="btn btn-secondary">
                Unduh (.Pdf)
            </a>
        </div>

        <div class="card-body d-flex justify-content-center flex-wrap">
            <div class="me-3">
                <b>Invoice Pembelian Buku</b>
                <hr>

                <b>{{ $transaction['book']['title'] }}</b>

                <p>
                    Tanggal :
                    {{ \Carbon\Carbon::parse($transaction['paid_date'])->format('d F, Y') }}
                </p>

                <p>
                    Pembeli :
                    {{ $transaction['user']['name'] }}
                </p>

                <p>
                    Jumlah :
                    {{ $transaction['quantity'] }} Buku
                </p>

                <p>
                    Harga Satuan :
                    Rp. {{ number_format($transaction['book']['price'], 0, ',', '.') }}
                </p>

                <p>
                    Total Bayar :
                    <b>Rp. {{ number_format($transaction['total_price'], 0, ',', '.') }}</b>
                </p>

                <p>
                    Status :
                    <span class="badge bg-success">
                        {{ strtoupper($transaction['status']) }}
                    </span>
                </p>
            </div>
        </div>
    </div>
@endsection
