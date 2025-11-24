@extends('layouts.dashboard')

@section('title', 'Edit Absensi Karyawan')

@php $activePage = 'Absensi'; @endphp

@section('content')
    @include('manajer.absensi.partials.form', [
        'mode' => 'edit',
    ])
@endsection
