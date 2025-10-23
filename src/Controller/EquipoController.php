<?php
// src/Controller/EquipoController.php
namespace App\Controller;

use App\Entity\Equipo;
use App\Repository\EquipoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class EquipoController extends AbstractController
{
    #[Route('/equipo', name: 'equipo_list', methods: ['GET'])]
    public function list(EquipoRepository $repo): Response
    {
        $equipos = $repo->findAllActivos();
        return $this->render('Equipo/list.html.twig', [
            'equipos' => $equipos,
        ]);
    }

    #[Route('/equipo/nuevo', name: 'equipo_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $valor = trim((string)$request->request->get('nombre', ''));
            if ($valor !== '') {
                $equipo = new Equipo();
                $equipo->setNombre($valor);
                $em->persist($equipo);
                $em->flush();
                return $this->redirectToRoute('equipo_list');
            }
            $this->addFlash('error', 'El campo nombre no debe estar vacío');
        }

        return $this->render('Equipo/new.html.twig');
    }

    #[Route('/equipo/borrar/{id}', name: 'equipo_delete', methods: ['POST'])]
    public function delete(int $id, EntityManagerInterface $em, EquipoRepository $repo): Response
    {
        $equipo = $repo->find($id);
        if (!$equipo) {
            $this->addFlash('error', 'Equipo no encontrado');
            return $this->redirectToRoute('equipo_list');
        }

        $equipo->setActivo(false);
        $em->flush();

        $this->addFlash('success', 'Equipo desactivado correctamente');
        return $this->redirectToRoute('equipo_list');
    }
}
