@props(['status'])

@php

$class = match($status){
    'pending' => 'bg-label-warning',
    'approved' => 'bg-label-success',
    'rejected' => 'bg-label-danger',
    'processed' => 'bg-label-info',
    default => 'bg-label-secondary'
};

@endphp

<span class="badge {{ $class }}">
    {{ ucfirst($status) }}
</span>