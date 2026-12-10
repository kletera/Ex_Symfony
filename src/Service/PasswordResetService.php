<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use SymfonyCasts\Bundle\ResetPassword\Exception\ResetPasswordExceptionInterface;
use SymfonyCasts\Bundle\ResetPassword\ResetPasswordHelperInterface;

class PasswordResetService
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly ResetPasswordHelperInterface $resetPasswordHelper,
        private readonly EmailService $emailService,
        private readonly UrlGeneratorInterface $urlGenerator,
        #[Autowire('%env(APP_RESET_ORIGIN)%')]
        private readonly string $resetOrigin,
    ) {}

    public function requestReset(string $email): void
    {
        // TODO 1 : chercher le compte avec findOneBy(['email' => $email]).
        $user=$this->userRepository->findOneBy(['email' => $email]);
        // TODO 2 : si aucun compte, retourner immédiatement sans envoyer de mail.
        if (!$user) {
            return;
        }
        try {
            // TODO 3 : générer le jeton avec le helper pour le compte trouvé.
            $resetToken = $this->resetPasswordHelper->generateResetToken($user);
        } catch (ResetPasswordExceptionInterface) {
            // Exemple : nouvelle demande trop rapprochée.
            // Ne pas révéler cette information à l'utilisateur anonyme.
            return;
        }

        // TODO 4 : générer le chemin de la route app_reset_password_link.
        $path = $this->urlGenerator->generate(
        'app_reset_password_link',
            ['token' => $resetToken->getToken()],
            UrlGeneratorInterface::ABSOLUTE_PATH
        );
        // TODO 5 : préfixer avec l'origine configurée et appeler EmailService.
        $resetUrl = rtrim($this->resetOrigin, '/') . $path;

        $this->emailService->sendResetPasswordEmail($user,$resetUrl);
    }
}