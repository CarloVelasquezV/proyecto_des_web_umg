<?php
// src/Controller/JornadaController.php
namespace App\Controller;

use App\Entity\Jornada;
use App\Repository\JornadaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class JornadaController extends AbstractController
{
    #[Route('/jornada', name: 'jornada_list', methods: ['GET'])]
    public function list(JornadaRepository $repo): Response
    {
        $jornadas = $repo->findAllActivos();
        return $this->render('Jornada/list.html.twig', ['jornadas' => $jornadas]);
    }

    #[Route('/jornada/nuevo', name: 'jornada_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, JornadaRepository $repo): Response
    {
        $fechaValue = null;

        if ($request->isMethod('POST')) {
            $fechaRaw = $request->request->get('FECHA_HORA');
            if ($fechaRaw) {
                $fecha = \DateTime::createFromFormat('Y-m-d\TH:i', $fechaRaw) ?: new \DateTime($fechaRaw);
                $fechaValue = $fecha->format('Y-m-d\TH:i');
            } else {
                $fecha = new \DateTime();
                $fechaValue = $fecha->format('Y-m-d\TH:i');
            }

            if ($repo->existsInRange($fecha, 2)) {
                $this->addFlash('error', 'Ya existe una jornada dentro de ±2 horas de la fecha seleccionada.');
                return $this->render('Jornada/new.html.twig', ['fechaValue' => $fechaValue]);
            }

            $jornada = new Jornada();
            $jornada->setFechaHora($fecha);
            $em->persist($jornada);
            $em->flush();

            $this->addFlash('success', 'Jornada creada correctamente');
            return $this->redirectToRoute('jornada_list');
        }

        return $this->render('Jornada/new.html.twig', ['fechaValue' => $fechaValue]);
    }

    #[Route('/jornada/borrar/{id}', name: 'jornada_delete', methods: ['POST'])]
    public function delete(int $id, EntityManagerInterface $em, JornadaRepository $repo): Response
    {
        $jornada = $repo->find($id);
        if (!$jornada) {
            $this->addFlash('error', 'Jornada no encontrada');
            return $this->redirectToRoute('jornada_list');
        }

        $jornada->setActivo(false);
        $em->flush();

        $this->addFlash('success', 'Jornada desactivada');
        return $this->redirectToRoute('jornada_list');
    }
}
