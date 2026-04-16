@extends('layouts.app')

@section('title', 'Link invalid')

@section('content')
<div class="card text-center">
    <div style="font-size:48px; margin-bottom: 0.5rem;">⚠️</div>
    <p class="page-title">Link not available</p>
    <p class="page-subtitle">
        @if($reason === 'expired')
            This link has expired or was removed. The secret is no longer available.
        @else
            This link is invalid or the secret was already viewed.
        @endif
    </p>

    <a href="/" class="btn btn-ghost" style="max-width: 260px; margin: 0 auto;">Create a new secret</a>
</div>
@endsection
