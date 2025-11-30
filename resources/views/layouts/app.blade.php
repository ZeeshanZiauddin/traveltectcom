@extends('layouts.base')
@section('body')
    @livewire('topbar')
    @livewire('navbar')
    <main class="main">

        @yield('content')
    </main>
    <x-footer />

    @isset($slot)
        {{ $slot }}
    @endisset

@endsection