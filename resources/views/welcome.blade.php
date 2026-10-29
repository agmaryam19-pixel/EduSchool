@extends('layouts.public')

@section('content')
    @include('home.sections.header')

    <main>
        @include('home.sections.hero')
        @include('home.sections.pillars')
        @include('home.sections.welcome')
        @include('home.sections.services')
        @include('home.sections.why')
        @include('home.sections.stats')
        @include('home.sections.contact')
    </main>

    @include('home.sections.footer')
@endsection
