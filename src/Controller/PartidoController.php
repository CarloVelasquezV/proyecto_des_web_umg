<?php
// src/Controller/PartidoController.php
namespace App\Controller;

use App\Entity\Partido;
use App\Repository\PartidoRepository;
use App\Repository\EquipoRepository;
use App\Repository\ArbitroRepository;
use App\Repository\JornadaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PartidoController extends AbstractController
{
    #[Route('/partido', name: 'partido_list', methods: ['GET'])]
    public function list(PartidoRepository $repo): Response
    {
        $partidos = $repo->findAllActivosWithJoins();
        return $this->render('Partido/list.html.twig', ['partidos' => $partidos]);
    }

    #[Route('/partido/nuevo', name: 'partido_new', methods: ['GET','POST'])]
    public function new(
        Request $request,
        PartidoRepository $partidoRepo,
        EquipoRepository $equipoRepo,
        ArbitroRepository $arbitroRepo,
        JornadaRepository $jornadaRepo,
        EntityManagerInterface $em
    ): Response {
        if ($request->isMethod('POST')) {
            $local = (int) $request->request->get('EQUIPO_ID_LOCAL');
            $visitante = (int) $request->request->get('EQUIPO_ID_VISITANTE');
            $arbitro = (int) $request->request->get('ARBITRO_ID');
            $jornada = (int) $request->request->get('JORNADA_ID');

            if (!$local || !$visitante || !$arbitro || !$jornada) {
                $this->addFlash('error', 'Todos los campos son obligatorios.');
                return $this->redirectToRoute('partido_new');
            }

            if ($local === $visitante) {
                $this->addFlash('error', 'Equipo local debe ser diferente del equipo visitante.');
                return $this->redirectToRoute('partido_new');
            }

            if ($partidoRepo->existsByJornada($jornada)) {
                $this->addFlash('error', 'Ya existe un partido activo para la jornada seleccionada.');
                return $this->redirectToRoute('partido_new');
            }

            if ($partidoRepo->arbitroAsignadoEnJornada($arbitro, $jornada)) {
                $this->addFlash('error', 'El árbitro ya está asignado a otro partido en esa jornada.');
                return $this->redirectToRoute('partido_new');
            }

            if ($partidoRepo->equipoAsignadoEnJornada($local, $jornada) || $partidoRepo->equipoAsignadoEnJornada($visitante, $jornada)) {
                $this->addFlash('error', 'Alguno de los equipos ya está citado a otro partido en la misma jornada.');
                return $this->redirectToRoute('partido_new');
            }

            $jObj = $jornadaRepo->find($jornada);
            $aObj = $arbitroRepo->find($arbitro);
            $localObj = $equipoRepo->find($local);
            $visitanteObj = $equipoRepo->find($visitante);
            if (!$jObj || !$aObj || !$localObj || !$visitanteObj) {
                $this->addFlash('error', 'Jornada, árbitro o equipo no encontrado.');
                return $this->redirectToRoute('partido_new');
            }

            $partido = new Partido();
            $partido->setEquipoIdLocal($local);
            $partido->setEquipoIdVisitante($visitante);
            $partido->setArbitroId($arbitro);
            $partido->setJornadaId($jornada);

            $em->persist($partido);
            $em->flush();

            $this->addFlash('success', 'Partido creado correctamente.');
            return $this->redirectToRoute('partido_list');
        }

        $equipos = $equipoRepo->findAllActivos();
        $arbitros = $arbitroRepo->findAllActivosWithPersona();
        $jornadas = $jornadaRepo->findAllActivos();

        return $this->render('Partido/new.html.twig', [
            'equipos' => $equipos,
            'arbitros' => $arbitros,
            'jornadas' => $jornadas
        ]);
    }

    #[Route('/partido/borrar/{id}', name: 'partido_delete', methods: ['POST'])]
    public function delete(int $id, EntityManagerInterface $em, PartidoRepository $repo): Response
    {
        $partido = $repo->find($id);
        if (!$partido) {
            $this->addFlash('error', 'Partido no encontrado.');
            return $this->redirectToRoute('partido_list');
        }

        $partido->setActivo(false);
        $em->flush();

        $this->addFlash('success', 'Partido desactivado.');
        return $this->redirectToRoute('partido_list');
    }
}
