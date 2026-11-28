@extends('layouts.admin')

@section('title', 'Data Member')
@section('page-heading', 'Data Member')
@section('page-description', 'Kelola profil member, status keanggotaan, dan riwayat aktivitas')

@section('content')
    @include('members._index_content', ['routePrefix' => 'admin.members'])
@endsection
