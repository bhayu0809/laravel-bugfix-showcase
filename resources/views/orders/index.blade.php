<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Orders</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 2rem; color: #1f2937; }
        table { border-collapse: collapse; width: 100%; max-width: 720px; }
        th, td { padding: .5rem .75rem; border-bottom: 1px solid #e5e7eb; text-align: left; }
        td.amount, th.amount { text-align: right; }
    </style>
</head>
<body>
    <h1>Orders</h1>
    <table>
        <thead>
            <tr><th>Order</th><th>Customer</th><th>Status</th><th>Items</th><th class="amount">Total</th></tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>{{ $order->number }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->status }}</td>
                    <td>{{ $order->items->sum('quantity') }}</td>
                    <td class="amount">{{ $order->formattedTotal() }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr><th colspan="4">All orders</th><th class="amount">{{ $grandTotal }}</th></tr>
        </tfoot>
    </table>
</body>
</html>
