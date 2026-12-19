<?php

namespace App\Notifications;

use App\Models\Shop;
use Filament\Facades\Filament;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Welcome mail for a new shop owner, with a link to choose their password in /tienda. */
class ShopInvitation extends Notification
{
    public function __construct(public Shop $shop, public string $token)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = Filament::getPanel('tienda')->getResetPasswordUrl($this->token, $notifiable);

        return (new MailMessage)
            ->subject('Tu tienda ya está en Frozen Rites')
            ->greeting('¡Hola '.$notifiable->name.'!')
            ->line('**'.$this->shop->name.'** ya es parte de la comunidad de Frozen Rites.')
            ->line('Crea tu contraseña para entrar a tu panel: ahí puedes editar tu ficha y mandarnos publicaciones para el muro.')
            ->action('Crear mi contraseña', $url)
            ->line('El link dura 3 días. Si vence, pídenos uno nuevo respondiendo este correo.')
            ->salutation('Hail the night . . .');
    }
}
