<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Throwable;

class TestGmailMail extends Command
{
    protected $signature = 'eduschool:mail-test {recipient : Adresse qui recevra le message de test}';

    protected $description = 'Envoie un e-mail de test avec la configuration SMTP actuelle';

    public function handel()
    {
        $recipient = $this->argument('recipient');

        if (! filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            $this->error('Adresse e-mail invalide.');

            return self::FAILURE;
        }

        try {
            Mail::raw('Ceci est un e-mail de test envoyé par EduSchool.', function (Message $message) use ($recipient) {
                $message->to($recipient)->subject('Test e-mail EduSchool');
            });
        } catch (Throwable $exception) {
            $this->error('Échec de l’envoi. Vérifie les paramètres SMTP et réessaie.');

            return self::FAILURE;
        }

        $this->info('Le message a été transmis au serveur SMTP. Vérifie la boîte de réception et les spams.');

        return self::SUCCESS;
    }
}



















