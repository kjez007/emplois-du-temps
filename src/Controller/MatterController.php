<?php

namespace App\Controller;

use App\Entity\Matter;
use App\Entity\Student;
use App\Form\MatterType;
use App\Repository\MatterRepository;
use App\Repository\StudentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/matters', name: 'matter_')]
class MatterController extends AbstractController
{
    #[Route('/', name: 'index', methods: ['GET'])]
    public function index(Request $request, MatterRepository $repo): Response
    {
        $search = $request->query->get('search', '');
        $studentId = $request->query->get('student', '');
        
        $matters = [];
        
        if ($search) {
            $matters = $repo->findBySearch($search);
        } else {
            $matters = $repo->findBy([], ['name' => 'ASC']);
        }

        return $this->render('matter/index.html.twig', [
            'matters' => $matters,
            'search' => $search,
            'total' => count($matters),
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(Request $request, MatterRepository $repo): Response
    {
        $matter = new Matter();
        $form = $this->createForm(MatterType::class, $matter);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $repo->save($matter, true);
            $this->addFlash('success', 'Matière ajoutée avec succès !');
            return $this->redirectToRoute('matter_index');
        }

        return $this->render('matter/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/program', name: 'program', methods: ['GET', 'POST'])]
    public function program(Request $request, MatterRepository $matterRepo, StudentRepository $studentRepo): Response
    {
        $selectedFiliere = null;
        $mattersByDay = [];
        
        $filiere = $request->request->get('filiere');
        if ($filiere) {
            $selectedFiliere = $filiere;
            try {
                $matters = $matterRepo->findByFiliere($filiere);
                $mattersByStudent = $this->groupMattersByStudent($matters);
            } catch (\Exception $e) {
                // En cas d'erreur, on retourne une page simple
                return new Response('Erreur: ' . $e->getMessage());
            }
        }
        
        // Récupérer les filières uniques
        $filieresResult = $matterRepo->findUniqueFilieres();
        $filieres = array_map(function($item) {
            return $item['filiere'];
        }, $filieresResult);

        return $this->render('matter/program.html.twig', [
            'selectedFiliere' => $selectedFiliere,
            'filieres' => $filieres,
            'mattersByStudent' => $mattersByStudent ?? [],
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(Matter $matter): Response
    {
        return $this->render('matter/show.html.twig', ['matter' => $matter]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Matter $matter, MatterRepository $repo): Response
    {
        $form = $this->createForm(MatterType::class, $matter);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $repo->save($matter, true);
            $this->addFlash('success', 'Matière mise à jour avec succès !');
            return $this->redirectToRoute('matter_index');
        }

        return $this->render('matter/edit.html.twig', [
            'form' => $form->createView(),
            'matter' => $matter,
        ]);
    }

    #[Route('/{id}/delete', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, Matter $matter, MatterRepository $repo): Response
    {
        if ($this->isCsrfTokenValid('delete' . $matter->getId(), $request->request->get('_token'))) {
            $repo->remove($matter, true);
            $this->addFlash('success', 'Matière supprimée avec succès.');
        }
        return $this->redirectToRoute('matter_index');
    }

    #[Route('/{id}/next-session', name: 'next_session', methods: ['POST'])]
    public function nextSession(Request $request, Matter $matter, MatterRepository $repo): Response
    {
        if ($this->isCsrfTokenValid('next_session' . $matter->getId(), $request->request->get('_token'))) {
            if ($matter->getCurrentSession() < $matter->getTotalSessions()) {
                $matter->setCurrentSession($matter->getCurrentSession() + 1);
                $repo->save($matter, true);
                $this->addFlash('success', 'Séance suivante enregistrée !');
            } else {
                $this->addFlash('warning', 'Toutes les séances ont été complétées.');
            }
        }
        return $this->redirectToRoute('matter_show', ['id' => $matter->getId()]);
    }

    private function groupMattersByDay(array $matters): array
    {
        $daysOrder = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
        $grouped = [];
        
        foreach ($daysOrder as $day) {
            $grouped[$day] = [];
        }
        
        foreach ($matters as $matter) {
            $day = $matter->getDayOfWeek();
            if (isset($grouped[$day])) {
                $grouped[$day][] = $matter;
            }
        }
        
        // Trier par horaire pour chaque jour
        foreach ($grouped as $day => $dayMatters) {
            usort($dayMatters, function ($a, $b) {
                return $a->getSchedule() <=> $b->getSchedule();
            });
            $grouped[$day] = $dayMatters;
        }
        
        return $grouped;
    }

    private function groupMattersByStudent(array $matters): array
    {
        $grouped = [];
        
        foreach ($matters as $matter) {
            $student = $matter->getStudent();
            if ($student) {
                $studentId = $student->getId();
                if (!isset($grouped[$studentId])) {
                    $grouped[$studentId] = [
                        'student' => $student,
                        'matters' => []
                    ];
                }
                $grouped[$studentId]['matters'][] = $matter;
            }
        }
        
        // Trier les étudiants par nom
        uksort($grouped, function ($a, $b) use ($grouped) {
            $nameA = $grouped[$a]['student']->getFullName();
            $nameB = $grouped[$b]['student']->getFullName();
            return strcasecmp($nameA, $nameB);
        });
        
        // Trier les matières de chaque étudiant par jour puis par horaire
        $daysOrder = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'];
        foreach ($grouped as $studentId => $data) {
            $mattersByDay = [];
            
            // Initialiser les jours
            foreach ($daysOrder as $day) {
                $mattersByDay[$day] = [];
            }
            
            // Grouper par jour
            foreach ($data['matters'] as $matter) {
                $day = $matter->getDayOfWeek();
                if (isset($mattersByDay[$day])) {
                    $mattersByDay[$day][] = $matter;
                }
            }
            
            // Trier par horaire pour chaque jour
            foreach ($mattersByDay as $day => $dayMatters) {
                usort($dayMatters, function ($a, $b) {
                    return $a->getSchedule() <=> $b->getSchedule();
                });
            }
            
            $grouped[$studentId]['mattersByDay'] = $mattersByDay;
        }
        
        return $grouped;
    }

    #[Route('/test-matter', name: 'test_matter', methods: ['GET'])]
    public function testMatter(MatterRepository $matterRepo): Response
    {
        try {
            $matters = $matterRepo->findAll();
            return new Response('Trouvé ' . count($matters) . ' matières');
        } catch (\Exception $e) {
            return new Response('Erreur: ' . $e->getMessage());
        }
    }
}
