@extends('layouts.app')

@section('title', 'Enter Passphrase')

@section('content')
<div class="card">
    <div class="lock-icon">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
    </div>

    <p class="page-title">Passphrase required</p>
    <p class="page-subtitle">This secret is protected. Enter the passphrase provided by the sender to unlock it.</p>

    @if(session('error'))
        <div class="alert alert-error">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            {{ session('error') }}
        </div>
    @endif

    <form method="POST">
        @csrf
        <div class="field">
            <label for="passphrase">Passphrase</label>
            <input
                type="password"
                name="passphrase"
                id="passphrase"
                placeholder="Enter passphrase…"
                autofocus
                required
            >
        </div>
        <button type="submit" class="btn" style="margin-top: 0.5rem;">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg>
            Unlock Secret
        </button>
    </form>
</div>
@endsection