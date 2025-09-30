<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your Receipt</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { text-align: center; background: #4CAF50; color: white; padding: 20px; border-radius: 5px; }
        .order-info { background: #f9f9f9; padding: 15px; border-radius: 5px; margin: 20px 0; }
        .item { border-bottom: 1px solid #ddd; padding: 10px 0; }
        .total { font-size: 1.2em; font-weight: bold; text-align: right; margin-top: 20px; }
        .footer { text-align: center; margin-top: 30px; color: #666; }
        .confirmed { background: #d4edda; border: 1px solid #c3e6cb; padding: 10px; border-radius: 5px; margin: 15px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Thank You for Your Purchase!</h1>
            <p>Order Date: {{ $orderDate }}</p>
        </div>

        <div class="confirmed">
            <strong>✅ Payment Confirmed:</strong> Your order has been successfully processed.
        </div>

        <div class="order-info">
            <h2>Order Details</h2>
            <table width="100%">
                @foreach($cart as $item)
                <tr class="item">
                    <td>{{ $item['name'] }} x{{ $item['quantity'] }}</td>
                    <td align="right">₱{{ number_format($item['subtotal'], 2) }}</td>
                </tr>
                @endforeach
            </table>

            <div class="total">
                Total: ₱{{ number_format($total, 2) }}
            </div>
        </div>

        <div class="footer">
            <p>If you have any questions, please contact our support team.</p>
            <p>Thank you for shopping with us!</p>
        </div>
    </div>
</body>
</html>
