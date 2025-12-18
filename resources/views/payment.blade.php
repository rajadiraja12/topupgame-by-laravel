<!DOCTYPE html>
<html>
<head>
    <title>Order Details</title>
    <script src="https://app.sanbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
</head>
<body>
    <h1>Order Details</h1>
    <p>Order Number: {{ $order->number }}</p>
    <p>Total Price: {{ $order->total_price }}</p>
    <p>Status: {{ $order->payment_status == 1 ? 'Waiting' : 'Paid' }}</p>

    @if ($order->payment_status == 1)
        <button id="pay-button">Pay Now</button>
        <script>
            document.getElementById('pay-button').onclick = function () {
                snap.pay('{{ $snapToken }}', {
                    onSuccess: function(result) {
                        alert('Payment success!'); 
                        // Update payment status in your database
                    },
                    onPending: function(result) {
                        alert('Waiting for your payment!'); 
                    },
                    onError: function(result) {
                        alert('Payment failed!'); 
                    }
                });
            };
        </script>
    @else
        <p>Payment successful</p>
    @endif
</body>
</html>