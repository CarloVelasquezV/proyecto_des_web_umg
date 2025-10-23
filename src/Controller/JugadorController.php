<?php
// src/Controller/JugadorController.php
namespace App\Controller;

use App\Entity\Jugador;
use App\Repository\JugadorRepository;
use App\Repository\PersonaRepository;
use App\Repository\EquipoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class JugadorController extends AbstractController
{
    #[Route('/jugador', name: 'jugador_list', methods: ['GET'])]
    public function list(JugadorRepository $repo): Response
    {
        $jugadores = $repo->findAllActivosWithPersonaEquipo();
        return $this->render('Jugador/list.html.twig', ['jugadores' => $jugadores]);
    }

    #[Route('/jugador/nuevo', name: 'jugador_new', methods: ['GET', 'POST'])]
    public function new(Request $request, PersonaRepository $personaRepo, EquipoRepository $equipoRepo, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $personaId = (int)$request->request->get('PERSONA_ID');
            $equipoId = (int)$request->request->get('EQUIPO_ID');

            if (!$personaId || !$equipoId) {
                $this->addFlash('error', 'Selecciona persona y equipo');
            } else {
                $jugador = new Jugador();
                $jugador->setPersonaId($personaId);
                $jugador->setEquipoId($equipoId);
                $em->persist($jugador);
                $em->flush();
                $this->addFlash('success', 'Jugador creado');
                return $this->redirectToRoute('jugador_list');
            }
        }

        $personas = $personaRepo->findEligibleForPlayer(true);
        $equipos = $equipoRepo->findAllActivos();

        return $this->render('Jugador/new.html.twig', [
            'personas' => $personas,
            'equipos' => $equipos
        ]);
    }

    #[Route('/jugador/borrar/{id}', name: 'jugador_delete', methods: ['POST'])]
    public function delete(int $id, EntityManagerInterface $em, JugadorRepository $repo): Response
    {
        $jugador = $repo->find($id);
        if (!$jugador) {
            $this->addFlash('error', 'Jugador no encontrado');
            return $this->redirectToRoute('jugador_list');
        }
        $jugador->setActivo(false);
        $em->flush();
        $this->addFlash('success', 'Jugador desactivado');
        return $this->redirectToRoute('jugador_list');
    }
}
