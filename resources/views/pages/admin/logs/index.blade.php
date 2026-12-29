@extends('adminlte::page')

@section('title', 'Logs')

@section('content_header')
    <div class="container-fluid">
        <h1 style="font-weight: bold; font-size: 3rem;">Application Logs</h1>
    </div>
@stop

@section('content')
    <div class="container-fluid">
        <div class="card mb-3">
            <div class="card-body">
                <form action="{{ route('admin.logs') }}" method="GET">
                    <div class="form-group">
                        <label for="log_file">Select Log File</label>
                        <select id="log_file" name="log_file" class="form-control" onchange="this.form.submit()">
                            @foreach ($presenter->logFiles() as $file)
                                <option value="{{ $file }}" {{ $file === $presenter->selectedLogFile() ? 'selected' : '' }}>
                                    {{ $file }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>
                <form action="{{ route('admin.logs.clear') }}" method="POST">
                    @csrf
                    <input type="hidden" name="log_file" value="{{ $presenter->selectedLogFile() }}">
                    <button type="submit" class="btn btn-danger">Clear Selected Log File</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5>Recent Logs ({{ $presenter->selectedLogFile() }})</h5>
                <ul class="list-group">
                    @forelse ($presenter->logs() as $log)
                        <li class="list-group-item list-group-item-{{ $log['type'] }}">
                            @if(!empty($log['time']))
                                <strong>[{{ $log['time'] }}]</strong>
                            @endif
                            <span class="log-message">
                                <span class="short-log">{{ $log['short_message'] }}</span>
                                <span class="full-log" style="display: none;">{{ $log['full_message'] }}</span>
                                @if(strlen($log['full_message']) > 150)
                                    <a href="#" class="expand-log">Show more</a>
                                @endif
                            </span>
                        </li>
                    @empty
                        <li class="list-group-item">No logs available.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@stop

@section('css')
    <link rel="stylesheet" href="/css/admin_custom.css">
    <style>
        .log-message { word-wrap: break-word; }
        .expand-log { color: #007bff; cursor: pointer; }
    </style>
@stop

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.expand-log').forEach(function(element) {
                element.addEventListener('click', function(e) {
                    e.preventDefault();

                    const shortLog = element.closest('.log-message').querySelector('.short-log');
                    const fullLog = element.closest('.log-message').querySelector('.full-log');

                    if (fullLog.style.display === 'none') {
                        shortLog.style.display = 'none';
                        fullLog.style.display = 'inline';
                        element.textContent = 'Show less';
                    } else {
                        shortLog.style.display = 'inline';
                        fullLog.style.display = 'none';
                        element.textContent = 'Show more';
                    }
                });
            });
        });
    </script>
@stop
