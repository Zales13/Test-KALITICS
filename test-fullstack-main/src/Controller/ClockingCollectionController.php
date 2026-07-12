<?php

declare(strict_types = 1);

namespace App\Controller;

use App\Entity\Clocking;
use App\Entity\ClockingLine;
use App\Repository\ClockingLineRepository;
use App\Repository\ClockingRepository;
use App\Repository\ProjectRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/clockings')]
class ClockingCollectionController extends
    AbstractController
{

    /**
     *
     * @param \App\Repository\UserRepository    $userRepository
     * @param \App\Repository\ProjectRepository $projectRepository
     *
     * @return \Symfony\Component\HttpFoundation\Response
     */
    #[Route('/create', name: 'app_Clocking_create', methods: ['GET'])]
    public function createClocking(
        UserRepository    $userRepository,
        ProjectRepository $projectRepository,
    ) : Response {
        return $this->render('app/Clocking/create.html.twig', [
            'users'    => $userRepository->findBy([], ['lastName' => 'ASC']),
            'projects' => $projectRepository->findBy([], ['name' => 'ASC']),
        ]);
    }

    /**
     *
     * @param \Symfony\Component\HttpFoundation\Request           $request
     * @param \App\Repository\UserRepository                      $userRepository
     * @param \App\Repository\ProjectRepository                   $projectRepository
     * @param \Doctrine\ORM\EntityManagerInterface                $entityManager
     * @param \Symfony\Component\Validator\Validator\ValidatorInterface $validator
     *
     * @return \Symfony\Component\HttpFoundation\JsonResponse
     */
    #[Route('/api', name: 'app_Clocking_create_api', methods: ['POST'])]
    public function createClockingApi(
        Request                $request,
        UserRepository          $userRepository,
        ProjectRepository       $projectRepository,
        ClockingRepository      $clockingRepository,
        EntityManagerInterface  $entityManager,
        ValidatorInterface      $validator,
    ) : JsonResponse {
        $payload = json_decode($request->getContent(), true);

        if(!is_array($payload)) {
            return $this->json(['errors' => ['Payload JSON invalide.']], 400);
        }

        $dateString = $payload['date'] ?? null;
        $userIds    = $payload['userIds'] ?? [];
        $lines      = $payload['lines'] ?? [];

        $errors = [];

        if(!$dateString) {
            $errors[] = 'La date est obligatoire.';
        }

        if(!is_array($userIds) || count($userIds) === 0) {
            $errors[] = 'Au moins un collaborateur doit être sélectionné.';
        }

        if(!is_array($lines) || count($lines) === 0) {
            $errors[] = 'Au moins une ligne (chantier + durée) doit être renseignée.';
        }

        if(count($errors) > 0) {
            return $this->json(['errors' => $errors], 400);
        }

        try {
            $date = new \DateTimeImmutable($dateString);
        } catch(\Exception) {
            return $this->json(['errors' => ['Date invalide.']], 400);
        }

        $users = $userRepository->findBy(['id' => $userIds]);
        if(count($users) !== count(array_unique($userIds))) {
            return $this->json(['errors' => ['Un ou plusieurs collaborateurs sont introuvables.']], 400);
        }

        $createdClockings = [];
        $updatedCount     = 0;

        foreach($users as $user) {
            $clocking = $clockingRepository->findOneByUserAndDate($user->getId(), $date);

            if($clocking === null) {
                $clocking = new Clocking();
                $clocking->setClockingUser($user);
                $clocking->setDate($date);
            } else {
                $updatedCount++;
            }

            foreach($lines as $lineData) {
                $projectId = $lineData['projectId'] ?? null;
                $duration  = $lineData['duration'] ?? null;

                $project = $projectId ? $projectRepository->find($projectId) : null;

                if(!$project) {
                    return $this->json(['errors' => ['Chantier introuvable pour une des lignes.']], 400);
                }

                $line = new ClockingLine();
                $line->setClockingProject($project);
                $line->setDuration($duration === null ? null : (int) $duration);

                $clocking->addLine($line);
            }

            $violations = $validator->validate($clocking);
            if(count($violations) > 0) {
                $messages = [];
                foreach($violations as $violation) {
                    $messages[] = $violation->getMessage();
                }

                return $this->json(['errors' => $messages], 400);
            }

            $entityManager->persist($clocking);
            $createdClockings[] = $clocking;
        }

        $entityManager->flush();

        return $this->json([
            'success'  => true,
            'created'  => count($createdClockings) - $updatedCount,
            'updated'  => $updatedCount,
        ], 201);
    }

    /**
     * @param \App\Repository\ClockingLineRepository $clockingLineRepository
     *
     * @return \Symfony\Component\HttpFoundation\Response
     */
    #[Route('/', name: 'app_Clocking_list', methods: ['GET'])]
    public function listClockings(ClockingLineRepository $clockingLineRepository) : Response
    {
        $clockingLines = $clockingLineRepository->findAllWithRelations();

        return $this->render('app/Clocking/list.html.twig', [
            'clockingLines' => $clockingLines,
        ]);
    }
}
