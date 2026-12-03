@extends('layouts.app')
@section('title','QR payment')
@section('content')
<h1>QR payment</h1><p class="muted">Generate your personal QR or scan/upload another user's QR to prepare a payment.</p>
<div class="grid">
    <section class="card"><h2>My payment QR</h2><p class="muted">Let another user scan this code to identify your wallet.</p>
        @if($qrCode)<div style="max-width:280px;margin:15px auto;text-align:center">{!! $qrCode !!}</div>@else<p class="muted">QR package not installed. Run <code>composer require simplesoftwareio/simple-qrcode</code>.</p>@endif
        <p style="text-align:center"><strong>{{ auth()->user()->username }}</strong></p>
        <input readonly value="{{ $payload }}" onclick="this.select()">
    </section>
    <section class="card"><h2>Scan or upload QR</h2><p class="muted">Camera access requires permission and HTTPS, except on localhost.</p>
        <div id="reader" style="width:100%;max-width:420px"></div>
        <div class="actions"><button type="button" id="startScan">Start camera</button><button type="button" class="btn secondary" id="stopScan">Stop camera</button></div>
        <label for="qr-file">Or upload a QR image</label><input type="file" id="qr-file" accept="image/*">
        <p id="scan-status" class="small muted" aria-live="polite"></p>
    </section>
</div>
@endsection
@push('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
// This script only reads the QR content; it does not send money automatically.
let scanner = null;
const statusBox = document.getElementById('scan-status');
function useQrText(text) {
    // Accept only our own wallet QR format and extract the username safely.
    if (!text.startsWith('EWALLET:')) { statusBox.textContent = 'This QR code is not a MyWallet payment code.'; return; }
    const username = text.substring(8).trim();
    if (!username) { statusBox.textContent = 'The QR code does not contain a username.'; return; }
    window.location.href = @json(route('send')) + '?recipient=' + encodeURIComponent(username);
}
document.getElementById('startScan').addEventListener('click', async () => {
    if (typeof Html5Qrcode === 'undefined') { statusBox.textContent = 'QR scanner library could not load. Check your internet connection.'; return; }
    try {
        if (!scanner) scanner = new Html5Qrcode('reader');
        await scanner.start({ facingMode: 'environment' }, { fps: 10, qrbox: { width: 230, height: 230 } }, useQrText,
            () => {});
        statusBox.textContent = 'Camera started. Point it at a payment QR code.';
    } catch (error) { statusBox.textContent = 'Camera could not start: ' + error; }
});
document.getElementById('stopScan').addEventListener('click', async () => {
    if (scanner && scanner.isScanning) { await scanner.stop(); statusBox.textContent = 'Camera stopped.'; }
});
document.getElementById('qr-file').addEventListener('change', async (event) => {
    const file = event.target.files[0]; if (!file) return;
    try {
        if (!scanner) scanner = new Html5Qrcode('reader');
        const decoded = await scanner.scanFile(file, true); useQrText(decoded);
    } catch (error) { statusBox.textContent = 'Could not read that image. Try a clear, well-lit QR image.'; }
});
</script>
@endpush
