<div style="font-family:Arial,sans-serif;line-height:1.6;color:#111;max-width:620px;margin:auto">
    <h1 style="color:#a30013">New quotation request</h1>
    <p>A customer has requested a quotation through the AddTech / AddSecurity Limited store.</p>
    <p><strong>Reference:</strong> {{ $order->reference }}<br>
        <strong>Customer:</strong> {{ $order->parent_name }}<br>
        <strong>Email:</strong> {{ $order->email ?: $order->customer?->email ?: 'Not provided' }}<br>
        <strong>Phone:</strong> {{ $order->phone }}</p>
    <h2 style="font-size:16px">Requested items</h2>
    <ul>
        @foreach ($order->lineItems as $item)
            <li>{{ $item->product_name }} × {{ $item->quantity }}</li>
        @endforeach
    </ul>
    <p><a href="{{ route('admin.invoices.show', $order) }}" style="display:inline-block;background:#a30013;color:#fff;padding:12px 18px;text-decoration:none;border-radius:6px">Review quotation in dashboard</a></p>
    <p>Review the requested items, confirm the prices and delivery fee, select a payment option, then set the invoice to Ready for Payment. The customer will receive one email with the final total and payment steps.</p>
    <p>AddTech / AddSecurity Limited</p>
</div>
