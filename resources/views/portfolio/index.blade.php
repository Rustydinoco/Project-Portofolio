@extends('layouts.app')

@section('title', ($profile['name'] ?? 'Portfolio') . ' | Internship Portfolio')

@section('content')
    @include('portfolio.partials.hero')
    @include('portfolio.partials.projects')
    @include('portfolio.partials.mini-lab')
    @include('portfolio.partials.tech-radar')
@endsection
