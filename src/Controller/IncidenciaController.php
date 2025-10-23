<?php
// src/Controller/IncidenciaController.php
namespace App\Controller;

use App\Entity\Incidencia;
use App\Repository\IncidenciaRepository;
use App\Repository\JugadorRepository;
use App\Repository\PartidoRepository;
use App\Repository\IncidenciaTipoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class IncidenciaController extends AbstractController
{
    #[Route('/incidencia', name: 'incidencia_list', methods: ['GET'])]
    public function list(IncidenciaRepository $repo): Response
    {
        $incidencias = $repo->findAllActivosWithJoins();
        return $this->render('Incidencia/list.html.twig', ['incidencias' => $incidencias]);
    }

    #[Route('/incidencia/nuevo', name: 'incidencia_new', methods: ['GET','POST'])]
    public function new(
        Request $request,
        JugadorRepository $jugRepo,
        PartidoRepository $partRepo,
        IncidenciaTipoRepository $tipoRepo,
        IncidenciaRepository $incRepo,
        EntityManagerInterface $em
    ): Response {
        if ($request->isMethod('POST')) {
            $jugadorId = (int)$request->request->get('JUGADOR_ID');
            $partidoId = (int)$request->request->get('PARTIDO_ID');
            $tipoId = (int)$request->request->get('TIPO_ID');
            $detalle = $request->request->get('DETALLE') ?: null;
            $fechaRaw = $request->request->get('FECHA_HORA');
            $suspRaw = $request->request->get('FECHA_HORA_SUSPENCION');

            if (!$jugadorId || !$partidoId || !$tipoId) {
                $this->addFlash('error', 'Jugador, partido y tipo son obligatorios.');
                return $this->redirectToRoute('incidencia_new');
            }

            if ($fechaRaw) {
                $fecha = \DateTime::createFromFormat('Y-m-d\TH:i', $fechaRaw) ?: new \DateTime($fechaRaw);
            } else {
                $fecha = new \DateTime();
            }
            if ($fecha > new \DateTime()) {
                $this->addFlash('error', 'La fecha/hora de la incidencia no puede ser en el futuro.');
                return $this->redirectToRoute('incidencia_new');
            }

            $fechaSusp = null;
            if ($suspRaw) {
                $fechaSusp = \DateTime::createFromFormat('Y-m-d\TH:i', $suspRaw) ?: new \DateTime($suspRaw);
                if ($fechaSusp <= new \DateTime()) {
                    $this->addFlash('error', 'La fecha/hora de suspensión debe ser futura.');
                    return $this->redirectToRoute('incidencia_new');
                }
            }

            if (!$incRepo->jugadorPerteneceAlPartido($jugadorId, $partidoId)) {
                $this->addFlash('error', 'El jugador seleccionado no pertenece a los equipos del partido.');
                return $this->redirectToRoute('incidencia_new');
            }

            $tipoObj = $tipoRepo->find($tipoId);
            if (!$tipoObj) {
                $this->addFlash('error', 'Tipo de incidencia no válido.');
                return $this->redirectToRoute('incidencia_new');
            }

            $inc = new Incidencia();
            $inc->setJugadorId($jugadorId);
            $inc->setPartidoId($partidoId);
            $inc->setTipoId($tipoId);
            $inc->setDetalle($detalle);
            $inc->setFechaHora($fecha);
            $inc->setFechaHoraSuspencion($fechaSusp);

            $em->persist($inc);
            $em->flush();

            $this->addFlash('success', 'Incidencia registrada.');
            return $this->redirectToRoute('incidencia_list');
        }

        $jugadores = $jugRepo->findAllActivosWithPersonaEquipo();
        $partidos = $partRepo->findAllActivosWithJoins();
        $tipos = $tipoRepo->findAllActivos();

        return $this->render('Incidencia/new.html.twig', [
            'jugadores' => $jugadores,
            'partidos' => $partidos,
            'tipos' => $tipos
        ]);
    }

    #[Route('/incidencia/borrar/{id}', name: 'incidencia_delete', methods: ['POST'])]
    public function delete(int $id, EntityManagerInterface $em, IncidenciaRepository $repo): Response
    {
        $inc = $repo->find($id);
        if (!$inc) {
            $this->addFlash('error', 'Incidencia no encontrada.');
            return $this->redirectToRoute('incidencia_list');
        }

        $inc->setACTIVO(false);
        $em->flush();

        $this->addFlash('success', 'Incidencia desactivada.');
        return $this->redirectToRoute('incidencia_list');
    }
}
