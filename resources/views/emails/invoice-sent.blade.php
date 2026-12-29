@extends('emails._layout')

@section('title', 'Faktúra za objednávku')

@section('content')
    <h1>Faktúra za objednávku</h1>
    <div class="message">
        <p>Dobrý deň, {{ $order->name }},</p>
        <p>Vaša objednávka s číslom <strong>{{ $order->id }}</strong> bola doručená.</p>
        <p>V prílohe nájdete faktúru za vašu objednávku.</p>
        <p>Ďakujeme, že ste si vybrali náš obchod!</p>
    </div>
@endsection
