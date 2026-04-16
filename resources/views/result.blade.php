@extends('layouts.app')

@section('title', 'Your Link is Ready')

@section('content')
<div class="card">
    <div class="success-icon">
        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>
    </div>

    <p class="page-title">Link is ready</p>
    <p class="page-subtitle">Share this link with the intended recipient. It will self-destruct according to your settings.</p>

    <div class="link-box">
        <input type="text" id="secretLink" value="{{ $link }}" readonly>
        <button class="copy-btn" id="copyBtn" onclick="copyLink()">Copy</button>
    </div>

    <div class="info-grid">
        <div class="info-chip">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            AES-256 encrypted
        </div>
        <div class="info-chip">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            Auto-destroys on view
        </div>
        <div class="info-chip">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            Zero knowledge server
        </div>
        <div class="info-chip">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
            No logs retained
        </div>
    </div>

    <a href="/" class="btn btn-ghost" style="text-decoration:none; width: 94%;">
        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 5 5 12"/></svg>
        Share another secret
    </a>
</div>
@endsection

@push('scripts')
<script>
function copyLink() {
    const input = document.getElementById('secretLink');
    const btn   = document.getElementById('copyBtn');
    navigator.clipboard.writeText(input.value).then(() => {
        btn.textContent = 'Copied!';
        btn.classList.add('copied');
        setTimeout(() => { btn.textContent = 'Copy'; btn.classList.remove('copied'); }, 2500);
    });
}
</script>
@endpush