<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Midtrans\Config;
use Midtrans\Snap;

class QrcodeController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function generate(Request $request)
    {
        $type = $request->type;
        $data = $request->data;
        $subject = $request->subject;

        // =========================
        // 💳 PAYMENT MIDTRANS
        // =========================
        if ($type == "payment") {

            Config::$serverKey = config('services.midtrans.server_key');
            Config::$isProduction = false;
            Config::$isSanitized = true;
            Config::$is3ds = true;

            try {

                $params = [

                    'transaction_details' => [
                        'order_id' => 'ORDER-' . time(),
                        'gross_amount' => max((int) $data, 1000),
                    ],

                    'customer_details' => [
                        'first_name' => $subject ?? 'User',
                    ],
                ];

                // 🔥 CREATE PAYMENT LINK
                $snap = Snap::createTransaction($params);

                // 🔥 LINK MIDTRANS
                $content = $snap->redirect_url;

                // 🔥 GENERATE QR
                $qr = QrCode::format('svg')
                    ->encoding('UTF-8')
                    ->size(300)
                    ->errorCorrection('H')
                    ->generate($content);

                return view('welcome', compact('qr', 'subject'));

            } catch (\Exception $e) {

                return dd("MIDTRANS ERROR: " . $e->getMessage());
            }
        }

        // =========================
        // 🌐 NORMAL QR MODE
        // =========================

        $content = $data;

        switch ($type) {

            case "website":
                $content = $data;
                break;

            case "instagram":
                $content = "https://instagram.com/" . $data;
                break;

            case "youtube":
                $content = "https://youtube.com/@" . $data;
                break;

            case "whatsapp":
                $content = "https://wa.me/62" . ltrim($data, '0');
                break;

            case "tiktok":
                $content = "https://tiktok.com/@" . $data;
                break;

            case "facebook":
                $content = "https://facebook.com/" . $data;
                break;

            case "email":
                $content = "mailto:" . $data;
                break;

            case "wifi":
                $content = "WIFI:T:WPA;S:" . $data . ";P:password;H:false;;";
                break;

            case "text":
                $content = $data;
                break;
        }

        // =========================
        // 🔳 GENERATE NORMAL QR
        // =========================

        $qr = QrCode::format('svg')
            ->encoding('UTF-8')
            ->size(300)
            ->errorCorrection('H')
            ->generate($content);

        return view('welcome', compact('qr', 'subject'));
    }
}