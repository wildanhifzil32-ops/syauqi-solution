@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <h3 class="fw-bold mb-4">
        <i class="bi bi-cart3"></i>
        Keranjang Belanja
    </h3>

    @if(count($cart) > 0)

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($cart as $id => $quantity)

                        @if(isset($products[$id]))

                        @php
                        $product = $products[$id];
                        $subtotal = $product->price * $quantity;
                        @endphp

                        <tr>
                            <td>{{ $product->name }}</td>

                            <td>
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>

                            <td>{{ $quantity }}</td>

                            <td>
                                Rp {{ number_format($subtotal, 0, ',', '.') }}
                            </td>

                            <td>
                                <form action="{{ route('guest.cart.destroy', $id) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>
                            </td>
                        </tr>

                        @endif

                        @endforeach

                    </tbody>

                </table>
            </div>

            <div class="text-end mt-4">

                <h5>
                    Total:
                    <strong class="text-primary">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </strong>
                </h5>

                <a href="{{ route('login') }}?checkout=1"
                    class="btn btn-primary mt-3">

                    <i class="bi bi-lock"></i>
                    Login untuk Checkout

                </a>

            </div>

        </div>
    </div>

    @else

    <div class="alert alert-info">
        Keranjang belanja masih kosong.
    </div>

    <a href="{{ route('home') }}" class="btn btn-primary">
        Mulai Belanja
    </a>

    @endif

</div>

@endsection