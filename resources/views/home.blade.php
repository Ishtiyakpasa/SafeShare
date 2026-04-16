@extends('layouts.app')

@section('title', 'Share a Secret')

@section('content')
<div class="card">
    <p class="page-title">Share a Secret</p>
    <p class="page-subtitle">Your message is encrypted before it leaves your browser. The link self-destructs after being viewed or after expiry.</p>

    <form method="POST" action="/secret">
        @csrf

        <div class="field">
            <label for="secret">Secret message</label>
            <textarea
                id="secret"
                name="secret"
                placeholder="Type or paste your secret here…"
                required
            ></textarea>
        </div>

        <hr class="divider">

        <div class="section-label">Access control</div>

        <div class="field-row">
            <div class="field">
                <label for="type">Destruction rule</label>
                <select name="type" id="type" onchange="toggleExpiry(this.value)">
                    <option value="one_time">One-time view</option>
                    <option value="expiry">Expire after time</option>
                </select>
            </div>
            <div class="field" id="expiry-field" style="display:none;">
                <label for="expiry_minutes">Minutes until expiry</label>
                <input type="number" name="expiry_minutes" id="expiry_minutes" placeholder="e.g. 60" min="1">
            </div>
        </div>

        <div class="field">
            <label for="passphrase">Passphrase <span style="color:var(--text-muted); text-transform:none; font-family:'DM Sans',sans-serif; letter-spacing:0;">(optional)</span></label>
            <input type="password" name="passphrase" id="passphrase" placeholder="Add an extra layer of protection">
            <p class="field-hint">Recipient will need this to unlock the secret.</p>
        </div>

        <hr class="divider">

        <button type="submit" class="btn">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            Generate Secure Link
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script>
function toggleExpiry(val) {
    const f = document.getElementById('expiry-field');
    const inp = document.getElementById('expiry_minutes');
    if (val === 'expiry') {
        f.style.display = 'block';
        inp.required = true;
    } else {
        f.style.display = 'none';
        inp.required = false;
    }
}
</script>
@endpush