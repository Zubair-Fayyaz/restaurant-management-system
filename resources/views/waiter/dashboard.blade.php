@extends('layout')
@section('title', 'Waiter Desk | Restaurant')
@section('nav')
    <a href="{{ route('waiter.dashboard') }}">Waiter desk</a>
    <form class="inline-form" method="post" action="{{ route('waiter.logout') }}">@csrf<button class="secondary" type="submit">Logout</button></form>
@endsection
@section('content')
    <h2>Completed dine-in & takeaway bills</h2>
    <p class="muted">Collect the full bill at the table or takeaway counter, then submit the details. The order remains unpaid until an admin approves the submission.</p>
    @forelse($orders as $order)
        <div class="box">
            <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap"><h3>Order #{{ $order->id }} · {{ $order->order_type }} · Table {{ $order->table_number ?? '—' }}</h3><span class="pill">{{ $order->payment_status }}</span></div>
            <p><strong>{{ $order->customer_name }}</strong> · {{ $order->phone }}</p>
            <p class="muted">Completed: {{ $order->created_at }}</p>
            <h3>Bill total: Rs. {{ number_format((float)$order->total_amount, 2) }}</h3>
            <form method="post" action="{{ route('waiter.payment.collect', $order->id) }}">@csrf
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:12px">
                    <label>Amount collected (Rs.)<input name="amount" type="number" min="0.01" step="0.01" value="{{ number_format((float)$order->total_amount, 2, '.', '') }}" required></label>
                    <label>Payment method<select name="payment_method" required><option value="Cash">Cash</option><option value="Card">Card</option><option value="Other">Other</option></select></label>
                </div>
                <label>Notes (optional)<textarea name="notes" maxlength="500" placeholder="Card reference, receipt number, or other details"></textarea></label>
                <button type="submit">Submit payment for admin verification</button>
            </form>
        </div>
    @empty
        <div class="box"><strong>No completed dine-in bills are currently available.</strong><p class="muted">Orders awaiting admin verification or already paid are intentionally hidden from this collection list.</p></div>
    @endforelse

    <h2 style="margin-top:32px">My recent payment submissions</h2>
    <div class="table-wrap"><table><thead><tr><th>Payment</th><th>Order / table</th><th>Customer</th><th>Amount</th><th>Method</th><th>Status</th><th>Submitted</th></tr></thead><tbody>
        @forelse($history as $item)<tr><td>#{{ $item->id }}</td><td>#{{ $item->order_id }} / {{ $item->table_number ?? '—' }}</td><td>{{ $item->customer_name }}</td><td>Rs. {{ number_format((float)$item->amount, 2) }}</td><td>{{ $item->payment_method }}</td><td><span class="pill {{ strtolower($item->status) }}">{{ $item->status }}</span></td><td>{{ $item->created_at }}</td></tr>
        @empty<tr><td colspan="7">No payment submissions yet.</td></tr>@endforelse
    </tbody></table></div>
@endsection
