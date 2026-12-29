@extends('adminlte::page')

@section('title', 'Admin Newsletters')

@section('content_header')
    <div class="container-fluid">
        <h1 style="font-weight: bold; font-size: 3rem;">Newsletters</h1>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
@stop

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <form method="GET" action="{{ route('admin.newsletters') }}" class="col-12 d-flex align-items-end">
                <div class="form-group mr-2">
                    <label for="email">Email</label>
                    <input type="text" class="form-control" id="email" name="email" value="{{ request('email') }}" placeholder="Search by email">
                </div>
                <div class="form-group mr-2">
                    <label for="is_active">Active</label>
                    <select class="form-control" id="is_active" name="is_active">
                        <option value="">All</option>
                        <option value="1" {{ request('is_active') == '1' ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ request('is_active') == '0' ? 'selected' : '' }}>No</option>
                    </select>
                </div>
                <div class="form-group mr-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
                <div class="form-group">
                    <button type="submit" name="sort" value="{{ request('sort') == 'asc' ? 'desc' : 'asc' }}" class="btn btn-secondary">
                        Sort {{ request('sort') == 'asc' ? 'Newest First' : 'Oldest First' }}
                    </button>
                </div>
            </form>
        </div>

        <div class="row mb-3">
            <div class="col-12 text-end">
                <a href="{{ route('admin.newsletters.send') }}" class="btn btn-lg btn-success">
                    <i class="fas fa-envelope"></i> Odoslať Newsletter
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered text-center">
                <thead>
                <tr>
                    <th>Email</th>
                    <th>Active</th>
                    <th>Subscribed from Order</th>
                    <th>Created At</th>
                </tr>
                </thead>
                <tbody>
                @foreach($presenter->newsletters() as $newsletter)
                    <tr>
                        <td>{{ $newsletter->email }}</td>
                        <td>{{ $newsletter->is_active }}</td>
                        <td>{{ $newsletter->from_order }}</td>
                        <td>{{ $newsletter->created_at }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center">
            {{ $presenter->paginator()->links() }}
        </div>
    </div>
@stop
