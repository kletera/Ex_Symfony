Questions : qui construit le courriel ? 
- Le service EmailService.php
Qui le transmet ? 
- C'est le composant Symfony Mailer, via MailerInterface, qui transmet le courriel.
Où est stockée la demande lorsque le transport est asynchrone ? 
- Lorsque le transport est asynchrone (async), la demande est placée dans une file d'attente (queue) gérée par Symfony Messenger.
Pourquoi un utilisateur non connecté doit-il accéder aux deux formulaires ?
- Parce que ces formulaires permettent à un utilisateur qui a perdu l'accès à son compte de le récupérer.

