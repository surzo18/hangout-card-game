<template id="toast-template">
    <div class="toast show">
        <div class="toast-body"></div>
        <button class="close" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        <div class="progress-bar"></div>
    </div>
</template>

<div id="session-toasts" class="d-none">
    <?php
    $toasts = Session::get(\App\Support\Utils\Toast::TOAST_SESSION_KEY);
    ?>
    @if (!empty($toasts))
        <script>
            window.sessionToasts = {!! json_encode($toasts, 512) !!};
        </script>
    @endif
</div>
