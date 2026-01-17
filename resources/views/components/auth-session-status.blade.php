@props(['status'])

@if ($status)
<div class="font-medium text-sm text-green-600">
    {{ $status }}
</div>
@endif

