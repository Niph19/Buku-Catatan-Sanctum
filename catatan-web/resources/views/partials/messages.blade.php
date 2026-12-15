@if (session('status'))
    <p class="notice notice-success" role="status">{{ session('status') }}</p>
@endif
@if (session('error'))
    <p class="notice notice-error" role="alert">{{ session('error') }}</p>
@endif
