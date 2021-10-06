<?php

namespace App\Controller;

use App\Entity\Agence;
use App\Entity\Espace;
use App\Repository\AgenceRepository;
use App\Repository\EspaceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;


class HomeController extends AbstractController
{
    /**
     * @Route("/home", name="home")
     */
    public function index(AgenceRepository $agenceRepository,EspaceRepository $espaceRepository): Response
    {
        return $this->render('home/index.html.twig', [
            'agences' => $agenceRepository->findAll(),
            'espaces' => $espaceRepository->findAll(),

        ]);
    }
    
    /**
     * @Route("overview/{id}/agence", name="home_details_agence", methods={"GET"})
     */
    public function details_agence(Agence $agence, EspaceRepository $espaceRepository): Response
    {   
        $espaces = $espaceRepository->EspacesParAgence($agence);
        //dump($espaces);
        //die();
        return $this->render('frontend/agence/details.html.twig', [
            'agence' => $agence,
            'espaces' => $espaces,
        ]); 
    }
  
    /**
     * @Route("overview/{id}/espace", name="home_details_espace", methods={"GET"})
     */
    public function details_espace(Espace $espace): Response
    {
        return $this->render('frontend/espace/details.html.twig', [
            'espace' => $espace,
        ]); 
    }

    /**
     * @Route("/admin", name="admin")
     */
    public function admin(): Response
    {
        return $this->render('administration/layout.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }
    
}
