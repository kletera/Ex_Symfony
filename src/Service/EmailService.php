<?php

namespace App\Service;

use App\Entity\User;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;

class EmailService{
    public function __construct(
        public readonly MailerInterface $mailer
    ){}

    public function sendEmail(User $user){
        $email = new Email()
            ->from('you@example.com')
            ->to($user->getEmail())
            ->subject('Time for Symfony Mailer!')
            ->html("
                <h1>Welcome {$user->getFirstname()} {$user->getLastname()}!</h1>

                <p>You signed up with the following email:</p>

                <p><code>{$user->getEmail()}</code></p>

                <p>
                    <a href='http://127.0.0.1:8000/'>
                        Activate your account
                    </a>
                </p>
            ");
        try {

            $this->mailer->send($email);
        } catch (TransportExceptionInterface $t) {
            //traitement de l'exception
            // echo $t->getMessage();
        }
    }
}