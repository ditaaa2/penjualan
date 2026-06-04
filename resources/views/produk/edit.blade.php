@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="row justify-content-center">

        <div class="col-md-10">

            <div class="card shadow-sm">

                {{-- Header --}}
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Edit Data Produk</h5>
                </div>

                {{-- Body --}}
                <div class="card-body">

                    <form class="form-horizontal"
                          action="{{ route('produk.update', $produk->id) }}"
                          method="post">

                        {{ csrf_field() }}
                        <input type="hidden" name="_method" value="PUT">

                        {{-- Nama Produk --}}
                        <div class="row mb-3">

                            <label class="col-md-2 col-form-label fw-bold">
                                Nama Produk
                            </label>

                            <div class="col-md-10">
                                <input type="text"
                                       class="form-control"
                                       name="nama"
                                       value="{{ $produk->nama }}"
                                       placeholder="Masukkan nama produk">
                            </div>

                        </div>

                        {{-- Kategori --}}
                        <div class="row mb-3">

                            <label class="col-md-2 col-form-label fw-bold">
                                Kategori Produk
                            </label>

                            <div class="col-md-10">

                                <select class="form-control"
                                        name="kategori">

                                    <option value="">
                                        Pilih Kategori
                                    </option>

                                    @foreach ($kategori as $k)

                                        <option value="{{ $k->id }}"
                                            @if($produk->id_kategori == $k->id)
                                                selected
                                            @endif>

                                            {{ $k->nama }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                        </div>

                        {{-- Qty --}}
                        <div class="row mb-3">

                            <label class="col-md-2 col-form-label fw-bold">
                                Qty Awal
                            </label>

                            <div class="col-md-10">
                                <input type="text"
                                       class="form-control"
                                       name="qty"
                                       value="{{ $produk->qty }}"
                                       placeholder="Masukkan qty">
                            </div>

                        </div>

                        {{-- Harga Jual --}}
                        <div class="row mb-3">

                            <label class="col-md-2 col-form-label fw-bold">
                                Harga Jual
                            </label>

                            <div class="col-md-10">
                                <input type="text"
                                       class="form-control"
                                       name="jual"
                                       value="{{ $produk->harga_jual }}"
                                       placeholder="Masukkan harga jual">
                            </div>

                        </div>

                        {{-- Harga Beli --}}
                        <div class="row mb-4">

                            <label class="col-md-2 col-form-label fw-bold">
                                Harga Beli
                            </label>

                            <div class="col-md-10">
                                <input type="text"
                                       class="form-control"
                                       name="beli"
                                       value="{{ $produk->harga_beli }}"
                                       placeholder="Masukkan harga beli">
                            </div>

                        </div>

                        {{-- Tombol --}}
                        <div class="row">

                            <div class="col-md-10 offset-md-2">

                                <div class="d-flex gap-2">

                                    <button type="submit"
                                            class="btn btn-primary text-white px-3">
                                        Perbaharui
                                    </button>

                                    <a href="{{ route('produk.index') }}"
                                       class="btn btn-secondary px-4">
                                        Kembali
                                    </a>

                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection