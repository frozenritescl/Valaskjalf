<?php

namespace App\Actions;

use App\Mail\ShopApplicationReceived;
use App\Models\ShopApplication;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SubmitShopApplication
{
    /**
     * Stores the request first, then emails the team. A mail failure never loses
     * the submission: it stays in the admin and the error is logged.
     *
     * @param  array{contact_name: string, email: string, shop_name: string, category: string, commune: string, instagram: ?string, message: ?string}  $data
     */
    public function handle(array $data, ?string $ip = null): ShopApplication
    {
        $application = ShopApplication::query()->create($data + ['ip_address' => $ip]);

        $to = setting('notification_email') ?: config('mail.from.address');

        try {
            Mail::to($to)->send(new ShopApplicationReceived($application));
        } catch (Throwable $e) {
            Log::error('No se pudo enviar el aviso de solicitud de tienda', [
                'application_id' => $application->id,
                'error' => $e->getMessage(),
            ]);
        }

        return $application;
    }
}
