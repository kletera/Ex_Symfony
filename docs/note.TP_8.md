Questions : qui construit le courriel ? 
- Le service EmailService.php
Qui le transmet ? 
- C'est le composant Symfony Mailer, via MailerInterface, qui transmet le courriel.
Où est stockée la demande lorsque le transport est asynchrone ? 
- Lorsque le transport est asynchrone (async), la demande est placée dans une file d'attente (queue) gérée par Symfony Messenger.
Pourquoi un utilisateur non connecté doit-il accéder aux deux formulaires ?
- Parce que ces formulaires permettent à un utilisateur qui a perdu l'accès à son compte de le récupérer.


Question : pourquoi transmettre une URL complète au template plutôt que lui transmettre l'entité User ou utiliser path() ? Le mail peut être rendu dans un autre processus, sans contexte HTTP.
- C'est pour pouvoir séparer les responsabilités : le service construit l'URL et le template se contente de l'afficher. De plus sa empèche d'envoyer des donnée inutile. Il n'a donc pas besoin de connaître l'entité User ou d'utiliser path.
- ??

