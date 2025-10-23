<?php
// src/Controller/ArbitroController.php
namespace App\Controller;

use App\Entity\Arbitro;
use App\Repository\ArbitroRepository;
use App\Repository\PersonaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ArbitroController extends AbstractController
{
    #[Route('/arbitro', name: 'arbitro_list', methods: ['GET'])]
    public function list(ArbitroRepository $repo): Response
    {
        $arbitros = $repo->findAllActivosWithPersona();
        return $this->render('Arbitro/list.html.twig', ['arbitros' => $arbitros]);
    }

    #[Route('/arbitro/nuevo', name: 'arbitro_new', methods: ['GET','POST'])]
    public function new(Request $request, PersonaRepository $personaRepo, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $personaId = (int)$request->request->get('PERSONA_ID');
            if (!$personaId) {
                $this->addFlash('error', 'Selecciona una persona');
            } else {
                $arbitro = new Arbitro();
                $arbitro->setPersonaId($personaId);
                $em->persist($arbitro);
                $em->flush();
                $this->addFlash('success', 'Árbitro creado');
                return $this->redirectToRoute('arbitro_list');
            }
        }

        $personas = $personaRepo->findEligibleForPlayer(false);

        return $this->render('Arbitro/new.html.twig', [
            'personas' => $personas
        ]);
    }

    #[Route('/arbitro/borrar/{id}', name: 'arbitro_delete', methods: ['POST'])]
    public function delete(int $id, EntityManagerInterface $em, ArbitroRepository $repo): Response
    {
        $arbitro = $repo->find($id);
        if (!$arbitro) {
            $this->addFlash('error', 'Árbitro no encontrado');
            return $this->redirectToRoute('arbitro_list');
        }
        $arbitro->setActivo(false);
        $em->flush();
        $this->addFlash('success', 'Árbitro desactivado');
        return $this->redirectToRoute('arbitro_list');
    }
}
