@extends('layouts.app')


@section('content')
    <h1 class="text-3xl font-bold">Beranda {{ ucfirst(auth()->user()->role) }}</h1>
@endsection