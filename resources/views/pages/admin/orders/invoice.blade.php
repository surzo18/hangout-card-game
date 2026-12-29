<!-- resources/views/pages/admin/orders/invoice.blade.php -->
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <title>Faktúra č. {{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 14px; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; }
        .invoice-header { text-align: center; font-size: 24px; font-weight: bold; }
        .info-block { margin-top: 20px; }
        table.order-items { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table.order-items th, table.order-items td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .total { text-align: right; margin-top: 15px; font-size: 16px; font-weight: bold; }
    </style>
</head>
<body>
<div class="invoice-box">
    <div class="invoice-header">FAKTÚRA č. {{ $order->order_number }}</div>

    <div class="info-block">
        <strong>Dodávateľ:</strong><br>
        Demo store<br>
        store@example.com<br>
        SAMPLE INVOICE
    </div>

    <div class="info-block">
        <strong>Odberateľ:</strong><br>
        {{ $order->firstname }} {{ $order->surname }}<br>
        {{ $order->street }}, {{ $order->postal_code }} {{ $order->city }}<br>
        {{ $order->country }}<br>
        Email: {{ $order->email }}<br>
        Telefón: {{ $order->phone }}
    </div>

    <div class="info-block">
        <strong>Dátum vystavenia:</strong> {{ $order->created_at->format('d.m.Y') }}<br>
        <strong>Dátum dodania:</strong> {{ $order->created_at->format('d.m.Y') }}<br>
        <strong>Dátum splatnosti:</strong> {{ $order->created_at->addDays(14)->format('d.m.Y') }}<br>
        <strong>Forma úhrady:</strong> Bankovým prevodom<br>
        <strong>Variabilný symbol:</strong> {{ $order->order_number }}
    </div>

    <table class="order-items">
        <thead>
        <tr>
            <th>Položka</th>
            <th>SKU</th>
            <th>Množstvo</th>
            <th>Jednotková cena bez DPH (€)</th>
            <th>DPH (20%)</th>
            <th>Celkom s DPH (€)</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($order->products as $product)
            @php
                $quantity = $product->pivot->quantity;
                $priceWithVat = $product->pivot->price;
                $unitPriceExclVat = $priceWithVat / 1.2;
                $unitDph = $priceWithVat - $unitPriceExclVat;
            @endphp
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->sku }}</td>
                <td>{{ $quantity }}</td>
                <td>{{ number_format($unitPriceExclVat, 2, ',', ' ') }}</td>
                <td>{{ number_format($unitDph, 2, ',', ' ') }}</td>
                <td>{{ number_format($priceWithVat, 2, ',', ' ') }}</td>
            </tr>
        @endforeach

        @if($order->shipping->price > 0)
            @php
                $shippingPrice = $order->shipping->price;
                $shippingPriceExclVat = $shippingPrice / 1.2;
                $shippingDph = $shippingPrice - $shippingPriceExclVat;
            @endphp
            <tr>
                <td>{{ $order->shipping->label }}</td>
                <td>-</td>
                <td>1</td>
                <td>{{ number_format($shippingPriceExclVat, 2, ',', ' ') }}</td>
                <td>{{ number_format($shippingDph, 2, ',', ' ') }}</td>
                <td>{{ number_format($shippingPrice, 2, ',', ' ') }}</td>
            </tr>
        @endif

        @php
            $sumExclVat = $order->products->sum(fn($p) => ($p->pivot->price / 1.2) * $p->pivot->quantity);
            $sumDph = $order->products->sum(fn($p) => (($p->pivot->price - ($p->pivot->price / 1.2)) * $p->pivot->quantity));

            if ($order->shipping->price > 0) {
                $sumExclVat += $order->shipping->price / 1.2;
                $sumDph += $order->shipping->price - ($order->shipping->price / 1.2);
            }
        @endphp
        </tbody>
    </table>

    <p class="total">Základ dane: €{{ number_format($sumExclVat, 2, ',', ' ') }}</p>
    <p class="total">DPH (20 %): €{{ number_format($sumDph, 2, ',', ' ') }}</p>
    <p class="total">Celkom k úhrade: €{{ number_format($order->order_total_price, 2, ',', ' ') }}</p>


    <div class="info-block">
        <strong>Vystavil:</strong> Mgr. Marián Škorik<br><br>
        <strong>Podpis a pečiatka:</strong> __________________________
    </div>
</div>
</body>
</html>
