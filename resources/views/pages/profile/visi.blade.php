@extends('layouts.app')
@section('title', 'Visi Misi & Tujuan')

@push('styles')
<link href="{{ asset('CSS/profil.css') }}" rel="stylesheet">
@endpush

@section('content')

<x-Hero-Header
    title="Visi, Misi, & Tujuan"
    :breadcrumb="[
        ['label' => 'Beranda', 'url' => route('beranda')],
        ['label' => 'Visi Misi dan Tujuan', 'url' => route('profile.visi')]
    ]" />

<x-profile.konten-visi :visi="$visi" />
@endsection