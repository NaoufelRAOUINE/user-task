<?php

namespace App\Security\Voter;

use App\Entity\User;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\User\UserInterface;

final class UserVoter extends Voter
{
    public const EDIT = 'USER_EDIT';
    public const VIEW = 'USER_VIEW';
    public const DELETE = 'USER_DELETE';

    /**
     * Méthode 1 : supports()
     * Ici on dit à Symfony : "Ce voter ne s’applique que
     * si l'attribut est l'une de nos constantes ET
     * si l’objet est bien un User".
     */
    protected function supports(string $attribute, mixed $subject): bool
    {
        // replace with your own logic
        // https://symfony.com/doc/current/security/voters.html
        return in_array($attribute, [self::EDIT, self::VIEW, self::DELETE])
            && $subject instanceof User;
    }

    /**
     * Méthode 2 : voteOnAttribute()
     * Ici on dit à Symfony : "Si supports() a retourné true,
     * c’est que l’objet est bien un User, donc on peut le
     * typer ainsi. Ensuite on récupère l’utilisateur courant
     * via le TokenInterface. Si l’utilisateur n’est pas
     * connecté, on refuse l’accès. Enfin, on peut vérifier
     * les conditions d’accès en fonction de l’attribut."
     */
    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $currentUser = $token->getUser();

        // if the user is anonymous, do not grant access
        if (!$currentUser instanceof UserInterface) {
            return false;
        }
        
        return match ($attribute) {
            self::EDIT, self::VIEW => in_array('ROLE_ADMIN', $currentUser->getRoles()) || $currentUser === $subject,
            self::DELETE => in_array('ROLE_ADMIN', $currentUser->getRoles()),
            default => false,
        };
    }
}
