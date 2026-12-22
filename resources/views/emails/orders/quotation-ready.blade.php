<div style="font-family:Arial,sans-serif;line-height:1.6;color:#111;max-width:620px;margin:auto">
    <h1 style="color:#a30013">Your quotation is ready</h1>
    <p>Hello {{ $order->parent_name }},</p>
    <p>We reviewed your request. The confirmed items and delivery charge are ready for you to check.</p>
    <p><strong>Quotation:</strong> {{ $order->reference }}<br>
        <strong>Total to pay:</strong> UGX {{ number_format((int) $order->estimated_total) }}<br>
        <strong>Payment option:</strong> {{ $order->checkout_method === 'cod' ? 'Cash on Delivery' : 'Mobile Money' }}</p>
    <p>Open your quotation to review the items and follow the payment instructions. Your order remains unpaid until AddTech confirms receipt of payment.</p>
    <p><a href="{{ $quoteUrl }}" style="display:inline-block;background:#a30013;color:#fff;padding:12px 18px;text-decoration:none;border-radius:6px">Review quotation and payment steps</a></p>
    @if ($order->checkout_method === 'momo')
        <p>Mobile Money: MTN merchant code <strong>226850</strong> or Airtel Money <strong>0702682187</strong>. Use reference {{ $order->reference }} as the payment reason and share the transaction reference with us on WhatsApp at <strong>+256 780 735606</strong>.</p>
    @else
        <p>For Cash on Delivery, pay the delivery team when your order arrives. Payment will be recorded after the cash is collected.</p>
    @endif
    <p>If you have a question about the quote, contact us on <a href="https://wa.me/256780735606?text={{ rawurlencode('Hello AddTech, I have a question about quotation '.$order->reference) }}" style="color:#a30013;font-weight:bold">WhatsApp +256 780 735606</a>.</p>
    <p>Thank you,<br>AddTech / AddSecurity Limited</p>
</div>
