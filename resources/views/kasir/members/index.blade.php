@extends('layouts.kasir')

@section('title', 'Data Member')
@section('page-heading', 'Data Member')
@section('page-description', 'Pencarian dan pendaftaran member Taka Studio')

@section('content')
    @include('members._index_content', ['routePrefix' => 'kasir.members'])
@endsection
