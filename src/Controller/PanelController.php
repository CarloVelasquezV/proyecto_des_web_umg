<?php
// src/Controller/PanelController.php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PanelController extends AbstractController
{
    #[Route('/', name: 'panel', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('panel/index.html.twig');
    }
}
