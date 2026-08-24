@if($message)
<div class="alert-glass {{ $type === 'danger' ? 'alert-danger-glass' : '' }} mb-4">
    <i class="bi {{ $type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill' }}"></i>
    {{ $message }}
</div>
@endif
