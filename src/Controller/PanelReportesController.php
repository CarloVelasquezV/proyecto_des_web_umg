<?php
// src/Controller/PanelController.php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\PanelReportesRepository;
use App\Repository\ArbitroRepository;
use App\Repository\IncidenciaRepository;
use App\Repository\EquipoRepository;
use App\Repository\JugadorRepository;

class PanelReportesController extends AbstractController
{
    #[Route('/reportes', name: 'panel_reportes', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('PanelReportes/index.html.twig');
    }

    #[Route('/reportes/equipos-jugadores-arbitro/todas-jornadas', name: 'reporte_equipos_jugadores_por_arbitro', methods: ['GET'])]
    public function equiposJugadoresArbitroAll(Request $request, PanelReportesRepository $repo, ArbitroRepository $arbRepo): Response
    {
        $arbitroId = (int)$request->query->get('arbitro_id', 0);

        if (!$arbitroId) {
            $arbitros = $arbRepo->findAllActivosWithPersona();
            return $this->render('PanelReportes/reporte_equipos_jugadores_por_arbitro_seleccionar.html.twig', [
                'arbitros' => $arbitros,
                'arbitroId' => $arbitroId
            ]);
        }

        $rows = $repo->getPlayersForArbitroAllJornadas($arbitroId);

        return $this->render('PanelReportes/reporte_equipos_jugadores_por_arbitro.html.twig', [
            'arbitroId' => $arbitroId,
            'rows' => $rows
        ]);
    }

    #[Route('/reportes/incidencias-equipo', name: 'reporte_incidencias_equipo', methods: ['GET'])]
    public function incidenciasPorEquipo(Request $request, PanelReportesRepository $repo, EquipoRepository $equipoRepo, JugadorRepository $jugadorRepo): Response
    {
        $equipoId = (int)$request->query->get('EQUIPO_ID', 0);
        $jugadorId = (int)$request->query->get('JUGADOR_ID', '');

        if (!$equipoId) {
            $equipos = $equipoRepo->findAllActivos();
            $jugadores = $jugadorRepo->findAllActivosWithPersonaEquipo();
            return $this->render('PanelReportes/reporte_incidencias_equipo_seleccionar.html.twig', [
                'equipos' => $equipos,
                'jugadores' => $jugadores
            ]);
        }

        $rows = $repo->getIncidenciasPorEquipoJugador($equipoId, $jugadorId);

        return $this->render('PanelReportes/reporte_incidencias_equipo.html.twig', [
            'rows' => $rows
        ]);
    }

    #[Route('/reportes/goleadores', name: 'reporte_goleadores', methods: ['GET'])]
    public function goleadores(Request $request, PanelReportesRepository $repo): Response
    {
        $rows = $repo->getGoleadores();

        return $this->render('PanelReportes/reporte_goleadores.html.twig', [
            'rows' => $rows
        ]);
    }

    #[Route('/reportes/informacion-jugador', name: 'reporte_informacion_jugador', methods: ['GET'])]
    public function informacionJugador(Request $request, PanelReportesRepository $repo, JugadorRepository $jugadorRepo): Response
    {
        
        $jugadorId = (int)$request->query->get('JUGADOR_ID', 0);

        if (!$jugadorId) {
            $jugadores = $jugadorRepo->findAllActivosWithPersonaEquipo();
            return $this->render('PanelReportes/reporte_informacion_jugador_seleccionar.html.twig', [
                'jugadores' => $jugadores
            ]);
        }

        $rows = $repo->getReporteJugador($jugadorId);

        return $this->render('PanelReportes/reporte_informacion_jugador.html.twig', [
            'rows' => $rows
        ]);
    }
}
