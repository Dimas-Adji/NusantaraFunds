@extends('layouts.dashboard')

@section('title', 'Test Stok Harian')

@php($activePage = 'Stok Bahan')

@section('header_icon', 'fas fa-clipboard-list')
@section('header_title', 'Test Stok Harian')
@section('header_subtitle', 'Test page untuk debugging')

@section('content')
    <div class="container-fluid">
        <div class="alert alert-info">
            <h5>Debug Information:</h5>
            <ul>
                <li>Total Bahan: {{ $totalBahan }}</li>
                <li>Tanggal: {{ $tanggal }}</li>
                <li>Bahan List Count: {{ $bahanList->count() }}</li>
            </ul>
        </div>
        
        @if($bahanList->isEmpty())
            <div class="alert alert-warning">
                <strong>Warning:</strong> Tidak ada data bahan!
            </div>
        @else
            <div class="alert alert-success">
                <strong>Success:</strong> Data ditemukan!
            </div>
            
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Satuan</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bahanList as $bahan)
                        <tr>
                            <td>{{ $bahan->id_bahan }}</td>
                            <td>{{ $bahan->nama_bahan }}</td>
                            <td>{{ $bahan->satuan }}</td>
                            <td>{{ $bahan->stok }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
