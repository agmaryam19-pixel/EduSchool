<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class EduSchoolNotification extends Notification
{
    private $titre;
    private $message;
    private $url;

    public function __construct($titre, $message, $url)
    {
        $this->titre = $titre;
        $this->message = $message;
        $this->url = $url;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'titre' => $this->titre,
            'message' => $this->message,
            'url' => $this->url,
        ];
    }
}
