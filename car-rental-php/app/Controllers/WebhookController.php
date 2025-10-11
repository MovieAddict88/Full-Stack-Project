<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Booking;

class WebhookController extends Controller
{
    public function paymongo(): void
    {
        // Stub: verify signature and payload
        http_response_code(200);
        echo 'ok';
    }

    public function stripe(): void
    {
        http_response_code(200);
        echo 'ok';
    }

    public function paypal(): void
    {
        http_response_code(200);
        echo 'ok';
    }
}
