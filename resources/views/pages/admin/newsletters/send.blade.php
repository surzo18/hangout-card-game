@extends('adminlte::page')

@section('title', 'Send Newsletter')

@section('content_header')
    <h1>Send Newsletter</h1>
@stop

@section('content')
    <div class="container">
        <p class="alert alert-info">
            Na tejto stránke môžete odoslať hromadný email všetkým odberateľom newslettera a zákazníkom, ktorí vykonali objednávku.
            Vyplňte predmet a obsah správy. Ak zaškrtnete možnosť "Send to all users", správa sa odošle aj zákazníkom, ktorí neodoberajú newsletter, ale máme ich e-mail z objednávky.
        </p>

        <form action="{{ route('admin.newsletters.send') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="subject" class="form-label">Predmet emailu</label>
                <input type="text" name="subject" id="subject" class="form-control" value="{{ old('subject') }}" required>
            </div>

            <div class="mb-3">
                <label for="message" class="form-label">Obsah správy</label>
                <textarea name="message" id="message" class="form-control" rows="5" required>{{ old('message') }}</textarea>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="send_to_all" id="send_to_all" class="form-check-input" value="1">
                <label class="form-check-label" for="send_to_all">Odoslať všetkým užívateľom (odberateľom + zákazníkom z objednávok)</label>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-paper-plane"></i> Odoslať Newsletter
            </button>
        </form>
    </div>
@stop
