<?php
// src/Controller/IncidenciaTipoController.php
namespace App\Controller;

use App\Entity\IncidenciaTipo;
use App\Repository\IncidenciaTipoRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class IncidenciaTipoController extends AbstractController
{
    #[Route('/incidencia_tipo', name: 'incidencia_tipo_list', methods: ['GET'])]
    public function list(IncidenciaTipoRepository $repo): Response
    {
        $tipos = $repo->findAllActivos();
        return $this->render('IncidenciaTipo/list.html.twig', [
            'tipos' => $tipos,
        ]);
    }

    #[Route('/incidencia_tipo/nuevo', name: 'incidencia_tipo_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $valor = trim($request->request->get('tipo', ''));
            if ($valor !== '') {
                $tipo = new IncidenciaTipo();
                $tipo->setTipo($valor);
                $em->persist($tipo);
                $em->flush();
                return $this->redirectToRoute('incidencia_tipo_list');
            }
            $this->addFlash('error', 'El campo tipo no debe estar vacío');
        }

        return $this->render('IncidenciaTipo/new.html.twig');
    }

    #[Route('/incidencia_tipo/borrar/{id}', name: 'tipo_delete', methods: ['POST'])]
    public function delete(int $id, EntityManagerInterface $em, IncidenciaTipoRepository $repo): Response
    {
        $tipo = $repo->find($id);
        if (!$tipo) {
            $this->addFlash('error', 'IncidenciaTipo no encontrado');
            return $this->redirectToRoute('incidencia_tipo_list');
        }

        $tipo->setActivo(false);
        $em->flush();

        $this->addFlash('success', 'IncidenciaTipo desactivado correctamente');
        return $this->redirectToRoute('incidencia_tipo_list');
    }
}
