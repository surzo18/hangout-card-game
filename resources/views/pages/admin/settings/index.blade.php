@extends('adminlte::page')

@section('title', 'Admin Settings')

@section('content_header')
    <div class="container-fluid">
        <h1 style="font-weight: bold; font-size: 3rem;">Settings</h1>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" class="px-5">
        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">Save Settings</button>
        </div>
        @csrf

        <div class="row mb-3">
            <div class="col-12">
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Checkbox pre Allow Purchases --}}
                <div class="form-group">
                    <input type="hidden" name="allow_purchases" value="0">
                    <input type="checkbox" id="allow_purchases" name="allow_purchases"
                           value="1" {{ old('allow_purchases', $settings['allow_purchases'] ?? false) ? 'checked' : '' }}>
                    <label for="allow_purchases">Allow Purchases</label>
                </div>

                {{-- Checkbox pre Discounts --}}
                <div class="form-group">
                    <input type="hidden" name="discountsEnabled" value="0">
                    <input type="checkbox" id="discountsEnabled" name="discountsEnabled"
                           value="1" {{ old('discountsEnabled', $settings['discountsEnabled'] ?? false) ? 'checked' : '' }}>
                    <label for="discountsEnabled">Enable Discounts</label>
                </div>
            </div>
        </div>
    </form>
@stop
