<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KitchenController extends Controller
{
    public function dashboard()
    {
        $orders = DB::table('orders')
            ->whereIn('status', ['Pending', 'Sent to Kitchen', 'Preparing'])
            ->orderBy('created_at')
            ->get();

        $items = DB::table('order_items')
            ->whereIn('order_id', $orders->pluck('id'))
            ->get()->groupBy('order_id');

        $completedToday = DB::table('orders')
            ->where('status', 'Completed')
            ->whereDate('created_at', today())
            ->count();

        return view('kitchen.dashboard', compact('orders', 'items', 'completedToday'));
    }

    public function updateStatus(Request $request, int $order)
    {
        $data = $request->validate([
            'new_status' => 'required|in:Preparing,Completed',
        ]);

        DB::transaction(function () use ($order, $data) {
            $record = DB::table('orders')->where('id', $order)->lockForUpdate()->first();
            abort_unless($record, 404);

            if ($data['new_status'] === 'Preparing') {
                abort_unless(in_array($record->status, ['Pending', 'Sent to Kitchen'], true), 422, 'This order cannot be started from its current status.');
                DB::table('orders')->where('id', $order)->update([
                    'status' => 'Preparing', 'kitchen_status' => 'Preparing',
                ]);
                return;
            }

            abort_unless($record->status === 'Preparing', 422, 'Start preparing this order before completing it.');
            DB::table('orders')->where('id', $order)->update([
                'status' => $record->order_type === 'Delivery' ? 'Ready for Dispatch' : 'Completed',
                'kitchen_status' => 'Completed',
            ]);
        });

        return back()->with('success', $data['new_status'] === 'Preparing'
            ? "Order #{$order} moved to Preparing."
            : "Order #{$order} is ready. The next step depends on the order type.");
    }

    public function logout()
    {
        session()->forget(['kitchen_id', 'kitchen_name']);
        session()->regenerate();
        return redirect()->route('kitchen.login');
    }
}
