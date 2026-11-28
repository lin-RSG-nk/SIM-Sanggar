@extends('layouts.admin')

@section('title', 'Detail Member - ' . $member->name)
@section('page-heading', 'Detail Member')
@section('page-description', 'Profil lengkap, riwayat membership, transaksi, dan absensi member')

@section('content')
    @include('members._show_content', [
        'routePrefix' => 'admin.members',
        'canToggleStatus' => true,
    ])
@endsection
