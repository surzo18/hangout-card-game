<form id="subscribe-form" action="{{ route('newsletter.subscribe') }}" method="POST" class="mx-auto">
    @csrf
    <div class="d-sm-flex align-items-sm-end mx-sm-auto">
        <div class="d-flex flex-column mr-2">
            <label for="subscribe-email" class="subscribe-label text-white">@lang('home.insert your email:')</label>
            <input id="subscribe-email" type="email" name="email" class="subscribe-input" placeholder="you@example.com" required>
        </div>

        <div class="d-flex justify-content-center mt-2 mt-sm-0">
            <button class="btn btn-warning subscribe-submit-btn d-flex justify-content-center align-items-center mb-1">
                @include('components.icons.email')
                @lang('home.SUBSCRIBE')
            </button>
        </div>
    </div>

    @if ($errors->any())
        <div>
            <ul class="ps-0 pt-2">
                @foreach ($errors->all() as $error)
                    <li class="text-warning text-center">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</form>
