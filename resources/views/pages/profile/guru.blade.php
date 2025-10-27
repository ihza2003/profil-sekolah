@extends('layouts.app')
@section('title', 'Guru')

@push('styles')
<link href="{{ asset('CSS/profil.css') }}" rel="stylesheet">
@endpush

@section('content')
<x-Hero-Header
    title="Guru"
    :breadcrumb="[
        ['label' => 'Beranda', 'url' => route('beranda')],
        ['label' => 'Guru', 'url' => route('profile.guru')]
    ]" />
<x-Search-ui route="{{ route('profile.guru.search') }}" />
<x-profile.Konten-guru :guru="$guru" />

@endsection