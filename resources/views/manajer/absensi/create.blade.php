@extends('layouts.dashboard')

@section('title', 'Tambah Absensi Karyawan')

@php $activePage = 'Absensi'; @endphp

@section('content')
    @include('manajer.absensi.partials.form', [
        'mode' => 'create',
    ])
@endsection
