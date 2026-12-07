<?php

namespace App\Service;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Exception\ORMException;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class UserService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly UserRepository $userRepository,
        public readonly UploadFileService $upload,
    ) {}

    public function getAllUser(){
        return $this->userRepository->findAll() ?? [];
    }

    public function saveUser(User $user): void
    {
        $this->em->persist($user);
        $this->em->flush();
    }

    public function create(User $user, ?UploadedFile $file=null): array{

        $user->setIcon('profil.png');

        // Verifier si le compte n'existe pas
        if ($this->userRepository->findOneBy(["email" => $user->getEmail()])){
            return ["type" => "error", "message"=> "Le compte n'existe pas"];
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

        return ['type' => 'success', 'message' => 'Votre compte a bien été créé.'];
    }
}
