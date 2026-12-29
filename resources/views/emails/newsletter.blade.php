@extends('emails_layout')

@section('title', $subject)

@section('content')
    <h1>{{ $subject }}</h1>
    <p class="message">{!! nl2br(e($message)) !!}</p>
@endsection
