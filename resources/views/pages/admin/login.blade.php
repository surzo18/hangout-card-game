@extends('layouts.default')

@section('title')
    @lang('Hangout Login')
@endsection

@section('content')
    <div class="container py-5 d-flex justify-content-center align-items-center w-100" style="min-height: calc(100vh - (190px + 437px));">
        <div class="row justify-content-center w-100">
            <div class="col-md-6 col-lg-3">
                <div class="card bg-transparent">
                    <div class="card-body p-0">
                        <form method="POST" action="{{ route('admin.login-post') }}">
                            @csrf
                            <div class="form-group mb-2">
                                <label class="text-white fw-bold" for="email">@lang('E-Mail Address')</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email') }}" required
                                       autocomplete="email" autofocus>
                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="text-white fw-bold" for="password">@lang('Password')</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                       id="password" name="password" required autocomplete="current-password">
                                @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            <div class="form-group text-center mt-3">
                                <button type="submit" class="btn btn-warning w-100">
                                    @lang('Login')
                                </button>
                            </div>
                            @if ($errors->has('session_expired'))
                                <div class="alert alert-warning" role="alert">
                                    {{ $errors->first('session_expired') }}
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
