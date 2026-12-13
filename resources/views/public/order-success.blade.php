@extends('site-layout')
@section('title','Track Your Order | Restaurant Manager')
@section('content')
<main class="form-panel order-track" style="text-align:center">
    <p class="eyebrow" style="color:#a77b31">ORDER TRACKING</p>
    <h1 class="page-title">Thank you! Your order is received.</h1>
    <h2>Order #{{ $order->id }}</h2>
    <p>Order type: {{ $order->order_type }} @if($order->order_type === 'Dine-In') · Table {{ $order->table_number ?? '—' }} @endif</p>
    <p>Total: Rs. {{ number_format((float)$order->total_amount, 2) }}</p>
    <div class="order-status-card" aria-live="polite" aria-atomic="true">
        <span class="status-dot" id="status-dot"></span>
        <strong id="live-message">Your order has been received and is waiting for the kitchen.</strong>
        <div class="status-meta">Order: <span id="order-state">{{ $order->status }}</span> · Payment: <span id="payment-state">{{ $order->payment_status }}</span></div>
        <small id="last-checked">Live updates are on. This page checks for updates every 5 seconds.</small>
    </div>
    <section id="customer-review" class="form-panel" style="margin:24px auto 0;max-width:720px;text-align:left;display:{{ $reviewAllowed ? 'block' : 'none' }}">
        <h2>Payment completed — rate your dishes</h2>
        <p>Share a separate rating for each dish in this order. Your ratings will appear on the menu.</p>
        @if($existingReview)
            <p class="notice">Your earlier overall order review is saved. You can also rate individual dishes below.</p>
        @endif
        @foreach($orderItems as $item)
            <div class="dish-review-item" style="padding:16px 0;border-bottom:1px solid #e5e5e5">
                <h3>{{ $item->food_name }} <small>× {{ $item->quantity }}</small></h3>
                @if($item->review)
                    <p class="dish-rating"><span class="stars">★</span> Your rating: {{ $item->review->rating }}/5</p>
                    @if($item->review->review_text)<p>{{ $item->review->review_text }}</p>@endif
                @else
                    <form method="post" action="{{ route('review.save') }}">@csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        <input type="hidden" name="food_id" value="{{ $item->food_id }}">
                        <label>Rating *</label><select name="rating" required><option value="">Choose rating</option>@for($i=5;$i>=1;$i--)<option value="{{$i}}">{{ str_repeat('★',$i) }} ({{$i}}/5)</option>@endfor</select>
                        <label>Your review</label><textarea name="review_text" rows="3" required maxlength="3000" placeholder="What did you think of this dish?"></textarea>
                        <button type="submit">Submit dish rating</button>
                    </form>
                @endif
            </div>
        @endforeach
    </section>
    @if(session('success'))<p class="notice">{{session('success')}}</p>@endif
    @if($errors->any())<div class="error">{{$errors->first()}}</div>@endif
    <div class="notification-controls">
        <button type="button" class="primary-btn" id="enable-notifications">Enable browser notifications</button>
        <button type="button" class="secondary-btn dark-btn" id="enable-sound">Turn on sound alerts</button>
    </div>
    <p class="track-help">This page updates for dine-in, takeaway and delivery orders. When payment is approved by the admin, the review form will appear here automatically.</p>
    <a class="primary-btn" href="{{ route('home') }}">Back to Home</a>
</main>
<script>
(() => {
    const endpoint = @json(route('order.status', $order->id));
    const messageEl = document.getElementById('live-message');
    const orderEl = document.getElementById('order-state');
    const paymentEl = document.getElementById('payment-state');
    const checkedEl = document.getElementById('last-checked');
    const dot = document.getElementById('status-dot');
    const reviewSection = document.getElementById('customer-review');
    const notifyButton = document.getElementById('enable-notifications');
    const soundButton = document.getElementById('enable-sound');
    let previous = { status: @json($order->status), payment_status: @json($order->payment_status) };
    let soundEnabled = false;

    notifyButton.addEventListener('click', async () => {
        if (!('Notification' in window)) { notifyButton.textContent = 'Notifications not supported'; return; }
        const permission = await Notification.requestPermission();
        notifyButton.textContent = permission === 'granted' ? 'Browser notifications enabled' : 'Notifications not enabled';
    });
    soundButton.addEventListener('click', () => {
        soundEnabled = !soundEnabled;
        soundButton.textContent = soundEnabled ? 'Sound alerts are on' : 'Turn on sound alerts';
        if (soundEnabled) playTone();
    });
    function playTone() {
        try {
            const AudioContext = window.AudioContext || window.webkitAudioContext;
            if (!AudioContext) return;
            const ctx = new AudioContext(); const oscillator = ctx.createOscillator();
            const gain = ctx.createGain(); oscillator.connect(gain); gain.connect(ctx.destination);
            oscillator.frequency.value = 740; gain.gain.value = 0.07;
            oscillator.start(); oscillator.stop(ctx.currentTime + 0.18);
            oscillator.onended = () => ctx.close();
        } catch (_) {}
    }
    function announce(title, body) {
        if ('Notification' in window && Notification.permission === 'granted') {
            try { new Notification(title, { body, icon: @json(asset('favicon.ico')) }); } catch (_) {}
        }
        if (soundEnabled) playTone();
    }
    async function refreshStatus() {
        try {
            const response = await fetch(endpoint, { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
            if (!response.ok) return;
            const data = await response.json();
            messageEl.textContent = data.message;
            orderEl.textContent = data.status;
            paymentEl.textContent = data.payment_status;
            if (data.review_available && reviewSection) {
                reviewSection.style.display = 'block';
            }
            checkedEl.textContent = 'Last updated: ' + new Date().toLocaleTimeString();
            dot.classList.toggle('is-ready', data.status === 'Completed');
            if (data.status !== previous.status || data.payment_status !== previous.payment_status) {
                announce('Order update', data.message);
                previous = { status: data.status, payment_status: data.payment_status };
            }
        } catch (_) { checkedEl.textContent = 'Connection interrupted. Retrying automatically…'; }
    }
    window.setInterval(refreshStatus, 5000);
    document.addEventListener('visibilitychange', () => { if (!document.hidden) refreshStatus(); });
    refreshStatus();
})();
</script>
@endsection
