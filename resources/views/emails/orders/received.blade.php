<div style="font-family:Arial,sans-serif;line-height:1.6;color:#111111;max-width:600px;margin:auto">
    <h1 style="color:#a30013">{{ $order->checkout_method === 'quotation' ? 'We received your quotation request' : 'We received your AddTech order' }}</h1>
    <p>Hello {{ $order->parent_name }},</p>
    @if ($order->checkout_method === 'quotation')
        <p>We received your quotation request <strong>{{ $order->reference }}</strong>. Our team will review the requested products and delivery details, then send you the confirmed total and payment options by email. No payment is due yet.</p>
        @if ($quoteUrl)
            <p><a href="{{ $quoteUrl }}" style="display:inline-block;background:#a30013;color:#fff;padding:12px 18px;text-decoration:none;border-radius:6px">View quotation request</a></p>
        @endif
    @elseif ($order->customer_user_id)
        <p>Thank you for shopping with AddTech. We received your order <strong>{{ $order->reference }}</strong>. Sign in to your customer account to review payment and delivery progress.</p>
        <p><a href="{{ route('customer.dashboard') }}" style="display:inline-block;background:#a30013;color:#fff;padding:12px 18px;text-decoration:none;border-radius:6px">View my orders</a></p>
    @else
        <p>Thank you for shopping with AddTech. We received your order <strong>{{ $order->reference }}</strong>.</p>
        <p>You placed this order as a guest, so no account is required to pay. To track it later, create an account or sign in using the email address where you received this message, then verify that email.</p>
        <p><a href="{{ route('customer.register') }}" style="display:inline-block;background:#a30013;color:#fff;padding:12px 18px;text-decoration:none;border-radius:6px">Create an account</a></p>
    @endif
    <p>If you did not place this order, please contact AddSecurity Limited.</p>
    <p>Thank you,<br>AddSecurity Limited</p>
</div>
