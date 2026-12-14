<?php

namespace App\Controller;

use App\Form\CvDownloadFormType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// Mon unique controller : chaque fonction = une page du site
final class MainController extends AbstractController
{
    // Page d'accueil (en anglais)
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig');
    }

    // Page "Learn more" avec les photos de mes loisirs (en anglais)
    #[Route('/galerie', name: 'app_galerie')]
    public function galerie(): Response
    {
        return $this->render('home/galerie.html.twig');
    }

    // Page CV
    #[Route('/cv', name: 'app_cv')]
    public function cv(): Response
    {
        return $this->render('cv/index.html.twig');
    }

    // Page E-portfolio de compétences
    #[Route('/portfolio', name: 'app_portfolio')]
    public function portfolio(): Response
    {
        return $this->render('portfolio/index.html.twig');
    }

    // Page avec le formulaire pour télécharger mon CV
    #[Route('/telecharger-cv', name: 'app_download_cv')]
    public function downloadCv(Request $request): Response
    {
        // 1. Je crée le formulaire
        $form = $this->createForm(CvDownloadFormType::class);

        // 2. Je récupère ce que le visiteur a tapé
        $form->handleRequest($request);

        // 3. Si le formulaire est envoyé et que tout est correct
        if ($form->isSubmitted() && $form->isValid()) {
            // Format choisi : "pdf" ou "docx"
            $format = $form->get('format')->getData();

            // Chemin du fichier dans le dossier public/documents
            $fichier = $this->getParameter('kernel.project_dir') . '/public/documents/CV.' . $format;

            // J'envoie le fichier au visiteur
            return $this->file($fichier, 'CV_Mehdi_MOUMITE.' . $format);
        }

        // Sinon j'affiche la page avec le formulaire
        return $this->render('cv/form.html.twig', [
            'form' => $form,
        ]);
    }
}
