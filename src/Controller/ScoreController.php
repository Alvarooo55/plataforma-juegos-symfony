<?php

namespace App\Controller;

use App\Entity\Score;
use App\Repository\GameRepository;
use App\Repository\ScoreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api', name: 'api_scores_')]
class ScoreController extends AbstractController
{
    public function __construct(
        private ScoreRepository $scoreRepository,
        private GameRepository $gameRepository,
        private EntityManagerInterface $entityManager
    ) {
    }

    #[Route('/juegos/{gameId}/puntuaciones', name: 'ranking', methods: ['GET'])]
    public function getRanking(int $gameId): JsonResponse
    {
        $game = $this->gameRepository->find($gameId);
        
        if (!$game) {
            return $this->json(['error' => 'Game not found'], Response::HTTP_NOT_FOUND);
        }

        $topScores = $this->scoreRepository->findTopScoresByGame($gameId, 10);
        $user = $this->getUser();
        $userScore = null;

        if ($user) {
            $userScore = $this->scoreRepository->findUserScoreForGame($user->getId(), $gameId);
        }

        $rankingData = [];
        foreach ($topScores as $score) {
            $rankingData[] = [
                'id' => $score->getId(),
                'points' => $score->getPoints(),
                'playedAt' => $score->getPlayedAt()->format('Y-m-d H:i:s'),
                'user' => [
                    'id' => $score->getUser()->getId(),
                    'username' => $score->getUser()->getUsername(),
                ]
            ];
        }

        $response = [
            'game' => [
                'id' => $game->getId(),
                'name' => $game->getName(),
            ],
            'ranking' => $rankingData,
        ];

        if ($userScore) {
            $response['userScore'] = [
                'id' => $userScore->getId(),
                'points' => $userScore->getPoints(),
                'playedAt' => $userScore->getPlayedAt()->format('Y-m-d H:i:s'),
            ];
        }

        return $this->json($response);
    }

    #[Route('/puntuaciones', name: 'save', methods: ['POST'])]
    public function saveScore(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['gameId']) || !isset($data['points'])) {
            return $this->json(['error' => 'Game ID and points are required'], Response::HTTP_BAD_REQUEST);
        }

        $game = $this->gameRepository->find($data['gameId']);
        
        if (!$game) {
            return $this->json(['error' => 'Game not found'], Response::HTTP_NOT_FOUND);
        }

        $user = $this->getUser();

        $score = new Score();
        $score->setUser($user);
        $score->setGame($game);
        $score->setPoints($data['points']);

        $this->entityManager->persist($score);
        $this->entityManager->flush();

        return $this->json([
            'message' => 'Score saved successfully',
            'score' => [
                'id' => $score->getId(),
                'points' => $score->getPoints(),
                'playedAt' => $score->getPlayedAt()->format('Y-m-d H:i:s'),
            ]
        ], Response::HTTP_CREATED);
    }
}
