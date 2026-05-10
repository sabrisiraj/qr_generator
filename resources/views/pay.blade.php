<!DOCTYPE html>
<html>
<head>
    <title>Payment</title>
</head>
<body>

<button id="pay-button">Bayar Sekarang</button>

<script src="https://app.sandbox.midtrans.com/snap/snap.js"
data-client-key="{{ config('services.midtrans.client_key') }}"></script>

<script>
document.getElementById('pay-button').onclick = function () {
    snap.pay("{{ $snapToken }}");
};
</script>

</body>
</html>