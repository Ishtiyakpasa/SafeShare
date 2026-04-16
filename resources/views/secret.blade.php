@extends('layouts.app')

@section('title', 'Secret Revealed')

@section('content')
<div class="card">
    <p class="page-title">Secret unlocked</p>

    <div class="warning-banner">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        This is a one-time message — it has been permanently destroyed.
    </div>

    <div class="secret-box">
        <p class="secret-label">Decrypted message</p>
        <button class="copy-secret-btn" id="copySecretBtn" onclick="copySecret()">Copy</button>
        <p class="secret-text" id="secretContent">{{ $decrypted }}</p>
    </div>

    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
        <span class="destroyed-badge">Message destroyed from server</span>
        <a href="/" style="font-size:0.82rem; color:var(--text-muted); text-decoration:none; font-family:'DM Mono',monospace;">
            Share your own →
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script>
function copySecret() {
    const text = document.getElementById('secretContent').innerText;
    const btn  = document.getElementById('copySecretBtn');
    navigator.clipboard.writeText(text).then(() => {
        btn.textContent = 'Copied!';
        btn.classList.add('copied');
        setTimeout(() => { btn.textContent = 'Copy'; btn.classList.remove('copied'); }, 2500);
    });
}
</script>
@endpush