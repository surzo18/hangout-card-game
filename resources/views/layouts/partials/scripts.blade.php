{{-- Main compiled JS bundle via Laravel Mix --}}
<script src="{{ mix('js/app.js') }}" type="text/javascript" defer></script>

{{-- Page-specific scripts via @push('scripts') --}}
{{-- These will be injected via @stack('scripts') in the main layout --}}
