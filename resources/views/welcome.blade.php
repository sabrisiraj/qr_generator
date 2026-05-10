<!DOCTYPE html>
<html>
<head>

    <title>Universal QR Code Generator</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f1f5f9;
            font-family:Arial, sans-serif;
        }

        .title{
            font-weight:bold;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
        }

        .box{
            background:white;
            padding:25px;
            border-radius:15px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        .qr-box{
            text-align:center;
        }

        .time{
            font-weight:bold;
            color:#2563eb;
        }

        [v-cloak]{
            display:none;
        }

    </style>

</head>

<body>

<div id="app" v-cloak>

<div class="container mt-4">

    <div class="topbar">

        <h2 class="title">@{{ title }}</h2>

        <div class="time" id="clock"></div>

    </div>

    <div class="row">

        <!-- LEFT -->
        <div class="col-md-6">

            <div class="box">

                <h4 class="mb-4">Create QR</h4>

                <form method="POST" action="/generate">

                    @csrf

                    <div class="mb-3">

                        <label>Subject</label>

                        <input type="text" name="subject" class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>Type</label>

                        <select name="type" class="form-control">

                            <option value="website">Website</option>
                            <option value="instagram">Instagram</option>
                            <option value="youtube">YouTube</option>
                            <option value="whatsapp">WhatsApp</option>
                            <option value="tiktok">TikTok</option>
                            <option value="facebook">Facebook</option>
                            <option value="email">Email</option>
                            <option value="payment">Payment</option>
                            <option value="text">Text</option>

                        </select>

                    </div>

                    <div class="mb-3">

                        <label>Data / Amount</label>

                        <input type="text" name="data" class="form-control">

                    </div>

                    <button class="btn btn-primary w-100">

                        Generate QR Code

                    </button>

                </form>

            </div>

        </div>

        <!-- RIGHT -->
        <div class="col-md-6">

            <div class="box qr-box">

                <h4>QR Result</h4>

                @isset($subject)
                    <h5>{{ $subject }}</h5>
                @endisset

                {{-- PAYMENT --}}
                @if(isset($payment_qr))

                    <h5>Payment Rp {{ $amount }}</h5>

                    <img src="{{ $payment_qr }}" width="250">

                    <p class="mt-3">
                        Scan QRIS untuk pembayaran 📱
                    </p>

                {{-- NORMAL QR --}}
                @elseif(!empty($qr))

                    {!! $qr !!}

                    <p class="mt-3">

                        Scan pakai kamera HP 📱

                    </p>

                @else

                    <p class="mt-5">

                        QR Code muncul di sini

                    </p>

                @endif

            </div>

        </div>

    </div>

</div>

</div>

<!-- CLOCK -->
<script>
setInterval(() => {
    document.getElementById('clock').innerText =
        new Date().toLocaleTimeString();
}, 1000);
</script>

<!-- VUE -->
<script src="https://unpkg.com/vue@3"></script>

<script>
Vue.createApp({
    data(){
        return {
            title: "QR Generator"
        }
    }
}).mount('#app')
</script>

</body>
</html>