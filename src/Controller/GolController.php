<?php
// src/Controller/GolController.php
namespace App\Controller;

use App\Entity\Gol;
use App\Repository\GolRepository;
use App\Repository\JugadorRepository;
use App\Repository\PartidoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class GolController extends AbstractController
{
    #[Route('/gol', name: 'gol_list', methods: ['GET'])]
    public function list(GolRepository $repo): Response
    {
        $goles = $repo->findAllActivosWithJoins();
        return $this->render('Gol/list.html.twig', ['goles' => $goles]);
    }

    #[Route('/gol/nuevo', name: 'gol_new', methods: ['GET','POST'])]
    public function new(Request $request, JugadorRepository $jugRepo, PartidoRepository $partRepo, GolRepository $golRepo, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $jugadorId = (int)$request->request->get('JUGADOR_ID');
            $partidoId = (int)$request->request->get('PARTIDO_ID');
            $fechaRaw = $request->request->get('FECHA_HORA');

            if (!$jugadorId || !$partidoId) {
                $this->addFlash('error', 'Selecciona jugador y partido.');
                return $this->redirectToRoute('gol_new');
            }

            if ($fechaRaw) {
                $fecha = \DateTime::createFromFormat('Y-m-d\TH:i', $fechaRaw) ?: new \DateTime($fechaRaw);
            } else {
                $fecha = new \DateTime();
            }

            $now = new \DateTime();
            if ($fecha > $now) {
                $this->addFlash('error', 'La fecha/hora del gol no puede ser en el futuro.');
                return $this->redirectToRoute('gol_new');
            }

            if (!$golRepo->jugadorPerteneceAlPartido($jugadorId, $partidoId)) {
                $this->addFlash('error', 'El jugador seleccionado no pertenece a ninguno de los equipos del partido.');
                return $this->redirectToRoute('gol_new');
            }

            $gol = new Gol();
            $gol->setJugadorId($jugadorId);
            $gol->setPartidoId($partidoId);
            $gol->setFechaHora($fecha);

            $em->persist($gol);
            $em->flush();

            $this->addFlash('success', 'Gol registrado correctamente.');
            return $this->redirectToRoute('gol_list');
        }

        $jugadores = $jugRepo->findAllActivosWithPersonaEquipo();
        $partidos = $partRepo->findAllActivosWithJoins();

        return $this->render('Gol/new.html.twig', [
            'jugadores' => $jugadores,
            'partidos'  => $partidos
        ]);
    }

    #[Route('/gol/borrar/{id}', name: 'gol_delete', methods: ['POST'])]
    public function delete(int $id, EntityManagerInterface $em, GolRepository $repo): Response
    {
        $gol = $repo->find($id);
        if (!$gol) {
            $this->addFlash('error', 'Gol no encontrado.');
            return $this->redirectToRoute('gol_list');
        }

        $gol->setACTIVO(false);
        $em->flush();

        $this->addFlash('success', 'Gol desactivado.');
        return $this->redirectToRoute('gol_list');
    }
}
