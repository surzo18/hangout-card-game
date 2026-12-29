@extends('adminlte::page')

@section('css')
    @yield('extra-css')
@stop

@section('js')
    <script src="{{ mix('js/app-admin.js') }}" defer></script>
    @yield('extra-js')
@stop

@section('content_header')
    <div class="container-fluid">
        <h1 class="font-weight-bold display-4">@yield('page-title')</h1>
    </div>
@stop

@section('content')
    <div class="container-fluid">
        @yield('admin-content')
    </div>
@stop
