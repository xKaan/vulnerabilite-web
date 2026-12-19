<?php

namespace App\Controller;

use App\Repository\AtelierRepository;
use App\Repository\InscriptionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use App\Form\ImageType;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class UserProfileController extends AbstractController
{
    #[Route('/student/user-profile/{id}', name: 'user-profile')]

    public function index(
        InscriptionRepository $inscriptionRepository, 
        $id, 
        Request $request, 
        #[Autowire('%kernel.project_dir%/public/uploads/images')] string $imagesDirectory,
        EntityManagerInterface $em
    ): Response
    {
        $inscription = $inscriptionRepository->find($id);

        // Un utilisateur ne peut voir et modifier que son propre profil :
        // l'id de l'URL doit correspondre à l'inscription de l'utilisateur connecté.
        // Même réponse si l'id n'existe pas, pour ne pas révéler quels profils existent.
        if (!$inscription || $inscription->getId() !== $this->getUser()->getInscriptionId()) {
            throw $this->createAccessDeniedException();
        }

        $form = $this->createForm(ImageType::class);
        $form->handleRequest($request);
        
        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile $imageFile */
            $imageFile = $form->get('image')->getData();
            $user = $this->getUser();

            // Nom aléatoire et extension déduite du contenu réel du fichier :
            // on ne réutilise jamais le nom ni l'extension envoyés par le client,
            // donc impossible de déposer un .php, et chaque utilisateur a son propre fichier.
            $newFilename = bin2hex(random_bytes(16)) . '.' . $imageFile->guessExtension();

            try {
                $imageFile->move($imagesDirectory, $newFilename);
            } catch (FileException $e) {
                $form->addError(new FormError("L'image n'a pas pu être enregistrée."));

                return $this->render('user-profile/index.html.twig', [
                    'inscription' => $inscription,
                    'form' => $form,
                ]);
            }

            $user->setImageFilename($newFilename);
            $em->flush();

            return $this->redirectToRoute('user-profile', ['id' => $inscription->getId()]);
        }

        return $this->render('user-profile/index.html.twig', [
            'inscription' => $inscription,
            'form' => $form,
        ]);
    }

}
