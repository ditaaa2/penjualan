@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <div class="card shadow">

                {{-- Header --}}
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Tambah Data Produk</h5>
                </div>

                {{-- Body --}}
                <div class="card-body">

                    <form class="form-horizontal"
                          action="{{ route('produk.store') }}"
                          method="post">

                        {{ csrf_field() }}

                        {{-- Nama Produk --}}
                        <div class="row mb-3">
                            <label class="control-label col-md-2 fw-bold">
                                Nama Produk
                            </label>

                            <div class="col-md-10">
                                <input type="text"
                                       class="form-control @error('nama') is-invalid @enderror"
                                       name="nama"
                                       value="{{ old('nama') }}"
                                       placeholder="Masukkan nama produk">
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Kategori --}}
                        <div class="row mb-3">
                            <label class="control-label col-md-2 fw-bold">
                                Kategori Produk
                            </label>

                            <div class="col-md-10">
                                <select class="form-control @error('kategori') is-invalid @enderror"
                                        name="kategori">

                                    <option value=""> Pilih Kategori </option>

                                    @foreach ($kategori as $k)
                                        <option value="{{ $k->id }}" {{ old('kategori') == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama }}
                                        </option>
                                    @endforeach

                                </select>
                                @error('kategori')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Qty --}}
                        <div class="row mb-3">
                            <label class="control-label col-md-2 fw-bold">
                                Qty Awal
                            </label>

                            <div class="col-md-10">
                                <input type="number"
                                       class="form-control @error('qty') is-invalid @enderror"
                                       name="qty"
                                       value="{{ old('qty') }}"
                                       placeholder="Masukkan qty awal">
                                @error('qty')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Harga Jual --}}
                        <div class="row mb-3">
                            <label class="control-label col-md-2 fw-bold">
                                Harga Jual
                            </label>

                            <div class="col-md-10">
                                <input type="number"
                                       class="form-control @error('jual') is-invalid @enderror"
                                       name="jual"
                                       value="{{ old('jual') }}"
                                       placeholder="Masukkan harga jual">
                                @error('jual')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Harga Beli --}}
                        <div class="row mb-4">
                            <label class="control-label col-md-2 fw-bold">
                                Harga Beli
                            </label>

                            <div class="col-md-10">
                                <input type="number"
                                       class="form-control @error('beli') is-invalid @enderror"
                                       name="beli"
                                       value="{{ old('beli') }}"
                                       placeholder="Masukkan harga beli">
                                @error('beli')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Tombol --}}
                        <div class="row mt-4">
                            <div class="col-md-10 offset-md-2">

                                <div class="d-flex gap-2">

                                    <button type="submit"
                                            class="btn btn-primary px-3">
                                        Simpan
                                    </button>

                                    <a href="{{ route('produk.index') }}"
                                       class="btn btn-secondary px-3">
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