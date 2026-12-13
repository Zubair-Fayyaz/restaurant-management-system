@extends('layout')
@section('title', 'Payment Verification | Restaurant')
@section('nav')
    <a href="{{ route('admin.dashboard') }}">Dashboard</a><a href="{{ route('admin.payments') }}">Payments</a><a href="{{ route('admin.waiters') }}">Waiters</a>
    <form class="inline-form" method="post" action="{{ route('logout') }}">@csrf<button class="secondary" type="submit">Logout</button></form>
@endsection
@section('content')
    <h2>Payment verification queue</h2>
    <p class="muted">Approve only after confirming the amount and collection details. Rejected payments can be collected again by a waiter.</p>
    <div class="table-wrap"><table>
        <thead><tr><th>Payment / order</th><th>Customer / table</th><th>Collected by</th><th>Amount</th><th>Method / notes</th><th>Status</th><th>Admin decision</th></tr></thead>
        <tbody>
        @forelse($payments as $payment)
            <tr>
                <td><strong>Payment #{{ $payment->id }}</strong><br>Order #{{ $payment->order_id }}<br><span class="muted">{{ $payment->created_at }}</span></td>
                <td>{{ $payment->customer_name }}<br>Table {{ $payment->table_number ?? '—' }}<br><span class="muted">{{ $payment->phone }}</span></td>
                <td>{{ $payment->rider_name ? 'Rider: '.$payment->rider_name : ($payment->waiter_name ?: 'Staff') }}<br>{{ $payment->order_type }}</td>
                <td><strong>Rs. {{ number_format((float)$payment->amount, 2) }}</strong><br><span class="muted">Bill: Rs. {{ number_format((float)$payment->total_amount, 2) }}</span></td>
                <td>{{ $payment->payment_method }}<br><span class="muted">{{ $payment->notes ?: 'No notes' }}</span></td>
                <td><span class="pill {{ strtolower($payment->status) }}">{{ $payment->status }}</span><br><span class="muted">Order: {{ $payment->order_payment_status }}</span></td>
                <td>
                    @if($payment->status === 'Pending')
                        <form method="post" action="{{ route('admin.payments.verify', $payment->id) }}">@csrf
                            <label>Optional admin note<input name="admin_note" maxlength="500" placeholder="Reason / reference"></label>
                            <div class="actions"><button type="submit" name="decision" value="approve">Approve</button><button class="danger" type="submit" name="decision" value="reject" onclick="return confirm('Reject this payment submission?')">Reject</button></div>
                        </form>
                    @else
                        <span class="muted">{{ $payment->verified_at ?: 'Not verified' }}</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7">No payment submissions found.</td></tr>
        @endforelse
        </tbody>
    </table></div>
@endsection
