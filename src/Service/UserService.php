<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly UserRepository $userRepository,
        public readonly UploadFileService $upload,
        public readonly ValidatorInterface $validator,
        private readonly UserPasswordHasherInterface $hash
    ) {}

    public function getAllUser(){
        return $this->userRepository->findAll() ?? [];
    }

    public function saveUser(User $user, ?string $newEmail, ?UploadedFile $file=null): array
    {
         //Erreur de validations
        $errors = $this->validator->validate($user);

        //Test si on a des erreurs de validation
        if(count($errors) > 0) {
            //récupération du premier message d'erreur
            return ["type"=>"warning", "message" =>$errors[0]->getMessage()];
        }

        //  Vérifier si le nouveau mail n'existe pas 
        if($newEmail && $newEmail !== $user->getEmail()){
            if ($this->userRepository->findOneBy(["email" => $newEmail])) {
    
                return ["type" => "danger", "message" => "Le compte " . $user->getEmail() . " existe déja"];
            }
            $user->setEmail($newEmail);
        }

        // Récupération du fichier
        if($file){
            try {
                //Appel du service
                $newFilename = $this->upload->upload($file);

                //Set du nom du fichier renommé
                $user->setIcon($newFilename);
            } catch (FileException $e) {
                return ['type'=>'warning', 'message'=>$e->getMessage()];
            }
        
        }
        
        try{
            $this->em->persist($user);
            $this->em->flush();
        }catch(ORMException $or){
            return ['type'=>'error', 'message'=>"Enregistrement échouer"];
        }

        return ['type' => 'success', 'message' => 'Votre compte a été mis a jour avec succéer.'];
    }

    public function create(User $user, ?UploadedFile $file = null): array
    {
        //Setter le nom de l'image
        $user->setIcon('profil.png');

        //Vérifier si le compte n'existe pas déja
        if ($this->userRepository->findOneBy(["email" => $user->getEmail()])) {

            return ["type" => "danger", "message" => "Le compte " . $user->getEmail() . " existe déja"];
        }
   
        //Erreur de validations
        $errors = $this->validator->validate($user);

        //Test si on a des erreurs de validation
        if (count($errors) > 0) {
            //récupération du premier message d'erreur
            return ["type" => "warning", "message" => $errors[0]->getMessage()];
        }

        //Récupération du fichier
        if ($file) {
            try {
                //Appel du service
                $newFilename = $this->upload->upload($file);
                //Set du nom du fichier renommé
                $user->setIcon($newFilename);
            } catch (FileException $e) {
                return ["type" => "warning", "message" => $e->getMessage()];
            }
        }

        try {
            $user->setPassword($this->hash->hashPassword($user, $user->getPassword()));
            //persister
            $this->em->persist($user);
            //flush
            $this->em->flush();
        } catch (ORMException $or) {

            return ["type" => "danger", "message" => "Enregistrement impossible"];
        }

        return ["type" => "success", "message" => "Le compte " . $user->getEmail() . " a été ajouté"];
    }

    public function changePassword(User $user, string $plainPassword): array {
        // TODO : hacher le mot de passe avec le hasher injecté.
        $hashedPassword = $this->hash->hashPassword($user, $plainPassword);
        // TODO : affecter le hash à l'entité User.
        $user->setPassword($hashedPassword);
        // TODO : enregistrer la modification avec Doctrine.

        try{
            $this->em->flush();
        }catch(ORMException $or){
            return ['type'=>'error', 'message'=>"Échec de l'enregistrement."];
        }

        return ['type' => 'success', 'message' => 'Votre mot de passe a été mis à jour avec succès.'];
    }
}
