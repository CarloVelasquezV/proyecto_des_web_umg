<?php
// src/Controller/PersonaController.php
namespace App\Controller;

use App\Entity\Persona;
use App\Repository\PersonaRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\Routing\Attribute\Route;

class PersonaController extends AbstractController
{
    private string $uploadDir;

    public function __construct()
    {
        $this->uploadDir = 'uploads/personas';
    }

    #[Route('/persona', name: 'persona_list', methods: ['GET'])]
    public function list(Request $request, \App\Repository\PersonaRepository $repo): Response
    {
        $q = $request->query->get('q', null);
        if (!empty($q)) {
            $personas = $repo->findAllActivosBySearch($q);
        } else {
            $personas = $repo->findAllActivos();
        }
        return $this->render('Persona/list.html.twig', ['personas' => $personas]);
    }

    #[Route('/persona/nuevo', name: 'persona_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $NOMBRE = trim((string)$request->request->get('NOMBRE', ''));
            $NOMBRE_COMPLEMENTO = trim((string)$request->request->get('NOMBRE_COMPLEMENTO', '')) ?: null;
            $APELLIDO_1 = trim((string)$request->request->get('APELLIDO_1', '')) ?: null;
            $APELLIDO_2 = trim((string)$request->request->get('APELLIDO_2', '')) ?: null;
            $fechaRaw = $request->request->get('FECHA_NACIMIENTO', null);
            $fecha = null;
            if ($fechaRaw) {
                $fecha = \DateTime::createFromFormat('Y-m-d\TH:i', $fechaRaw);
                if (!$fecha) {
                    $fecha = \DateTime::createFromFormat('Y-m-d H:i:s', str_replace('T', ' ', $fechaRaw));
                }
            }

            if ($NOMBRE === '') {
                $this->addFlash('error', 'El nombre es obligatorio');
                return $this->render('Persona/new.html.twig');
            }

            $persona = new Persona();
            $persona->setNombre($NOMBRE);
            $persona->setNombreComplemento($NOMBRE_COMPLEMENTO);
            $persona->setApellido_1($APELLIDO_1);
            $persona->setApellido_2($APELLIDO_2);
            $persona->setFechaNacimiento($fecha);

            $file = $request->files->get('FOTOGRAFIA');
            if ($file) {
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $extension = $file->guessExtension() ?: $file->getClientOriginalExtension();
                $guid = bin2hex(random_bytes(16));
                $safeOriginal = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $originalName);
                $newFilename = $guid . '_' . $safeOriginal . '.' . $extension;

                $publicDir = $this->getParameter('kernel.project_dir') . '/public';
                $destDir = $publicDir . '/' . $this->uploadDir;
                if (!is_dir($destDir)) {
                    @mkdir($destDir, 0777, true);
                }

                try {
                    $file->move($destDir, $newFilename);
                    $persona->setFotografia($this->uploadDir . '/' . $newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Error al guardar la fotografía');
                }
            }

            $em->persist($persona);
            $em->flush();

            $this->addFlash('success', 'Persona creada correctamente');
            return $this->redirectToRoute('persona_list');
        }

        return $this->render('Persona/new.html.twig');
    }

    #[Route('/persona/borrar/{id}', name: 'persona_delete', methods: ['POST'])]
    public function delete(int $id, EntityManagerInterface $em, PersonaRepository $repo): Response
    {
        $persona = $repo->find($id);
        if (!$persona) {
            $this->addFlash('error', 'Persona no encontrada');
            return $this->redirectToRoute('persona_list');
        }

        $persona->setActivo(false);
        $em->flush();

        $this->addFlash('success', 'Persona desactivada correctamente');
        return $this->redirectToRoute('persona_list');
    }

    #[Route('/persona/editar/{id}', name: 'persona_edit', methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request, EntityManagerInterface $em, PersonaRepository $repo): Response
    {
        $persona = $repo->find($id);
        if (!$persona) {
            $this->addFlash('error', 'Persona no encontrada');
            return $this->redirectToRoute('persona_list');
        }

        if ($request->isMethod('POST')) {
            $NOMBRE = trim((string)$request->request->get('NOMBRE', ''));
            $NOMBRE_COMPLEMENTO = trim((string)$request->request->get('NOMBRE_COMPLEMENTO', '')) ?: null;
            $APELLIDO_1 = trim((string)$request->request->get('APELLIDO_1', '')) ?: null;
            $APELLIDO_2 = trim((string)$request->request->get('APELLIDO_2', '')) ?: null;
            $fechaRaw = $request->request->get('FECHA_NACIMIENTO', null);
            $fecha = null;
            if ($fechaRaw) {
                $fecha = \DateTime::createFromFormat('Y-m-d\TH:i', $fechaRaw) ?: \DateTime::createFromFormat('Y-m-d H:i:s', str_replace('T', ' ', $fechaRaw));
            }

            if ($NOMBRE === '') {
                $this->addFlash('error', 'El nombre es obligatorio');
                return $this->render('Persona/edit.html.twig', ['persona' => $persona]);
            }

            $persona->setNombre($NOMBRE);
            $persona->setNombreComplemento($NOMBRE_COMPLEMENTO);
            $persona->setApellido_1($APELLIDO_1);
            $persona->setApellido_2($APELLIDO_2);
            $persona->setFechaNacimiento($fecha);

            if ($request->request->get('BORRAR_FOTO')) {
                $persona->setFotografia(null);
            }

            $file = $request->files->get('FOTOGRAFIA');
            if ($file) {
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $extension = $file->guessExtension() ?: $file->getClientOriginalExtension();
                $guid = bin2hex(random_bytes(16));
                $safeOriginal = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $originalName);
                $newFilename = $guid . '_' . $safeOriginal . '.' . $extension;

                $publicDir = $this->getParameter('kernel.project_dir') . '/public';
                $destDir = $publicDir . '/' . $this->uploadDir;
                if (!is_dir($destDir)) {
                    @mkdir($destDir, 0777, true);
                }

                try {
                    $file->move($destDir, $newFilename);
                    $persona->setFotografia($this->uploadDir . '/' . $newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Error al guardar la fotografía');
                }
            }

            $em->flush();
            $this->addFlash('success', 'Persona actualizada correctamente');
            return $this->redirectToRoute('persona_list');
        }

        $fechaValue = null;
        if ($persona->getFechaNacimiento() instanceof \DateTimeInterface) {
            $fechaValue = $persona->getFechaNacimiento()->format('Y-m-d\TH:i');
        }

        return $this->render('Persona/edit.html.twig', [
            'persona' => $persona,
            'fechaValue' => $fechaValue
        ]);
    }
}
