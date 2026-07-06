<?php

namespace App\Controller;

use App\Entity\Student;
use App\Form\StudentType;
use App\Repository\StudentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/students', name: 'student_')]
class StudentController extends AbstractController
{
    #[Route('/', name: 'index', methods: ['GET'])]
    public function index(Request $request, StudentRepository $repo): Response
    {
        $search = $request->query->get('search', '');
        $students = $search ? $repo->findBySearch($search) : $repo->findBy([], ['lastName' => 'ASC']);

        return $this->render('student/index.html.twig', [
            'students' => $students,
            'search'   => $search,
            'total'    => count($students),
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, StudentRepository $repo): Response
    {
        $student = new Student();
        $form = $this->createForm(StudentType::class, $student, ['submit_label' => 'Ajouter l\'étudiant']);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $repo->save($student, true);
            $this->addFlash('success', 'Étudiant ajouté avec succès !');
            return $this->redirectToRoute('student_index');
        }

        return $this->render('student/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(Student $student): Response
    {
        return $this->render('student/show.html.twig', ['student' => $student]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Student $student, StudentRepository $repo): Response
    {
        $form = $this->createForm(StudentType::class, $student, ['submit_label' => 'Mettre à jour']);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $repo->save($student, true);
            $this->addFlash('success', 'Étudiant mis à jour avec succès !');
            return $this->redirectToRoute('student_index');
        }

        return $this->render('student/edit.html.twig', [
            'form'    => $form->createView(),
            'student' => $student,
        ]);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, Student $student, StudentRepository $repo): Response
    {
        if ($this->isCsrfTokenValid('delete' . $student->getId(), $request->request->get('_token'))) {
            $repo->remove($student, true);
            $this->addFlash('success', 'Étudiant supprimé avec succès.');
        }
        return $this->redirectToRoute('student_index');
    }
}
