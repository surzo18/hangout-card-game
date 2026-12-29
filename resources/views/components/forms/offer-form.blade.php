<form id="offer-form" action="{{ route('newsletter.subscribe') }}" method="POST" class="input-container">

    <div class="flex-column flex-md-row flex-grow-1 d-flex justify-content-center">
        @csrf
        <label for="offer-email" class="visually-hidden">Email</label>
        <input id="offer-email" type="email" name="email" class="off-offer-input flex-grow-1" required>
        <button
            class="off-offer-submit btn btn-danger">
            {{!$presenter->setting(\App\Support\Enums\SettingsEnum::DISCOUNTS_ENABLED->value) ? __('offerModal.STAY INFORMED') : __('offerModal.GET DISCOUNT')}}
        </button>
    </div>

    @if ($errors->any())
        <div>
            <ul class="ps-0 mb-0">
                @foreach ($errors->all() as $error)
                    <li class="text-danger">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <a href="#" id="dontShowAgain" class="dont-show-again" title="@lang('offerModal.Hide permanently')"
       aria-label="@lang('offerModal.Hide permanently')">@lang('offerModal.Don´t show this again')</a>
</form>
