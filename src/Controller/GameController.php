<?php

namespace App\Controller;

use App\Repository\GameRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/juegos', name: 'api_games_')]
class GameController extends AbstractController
{
    public function __construct(private GameRepository $gameRepository)
    {
    }

    #[Route('', name: 'list', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $appToken = $request->query->get('app_token');
        
        if ($appToken) {
            $games = $this->gameRepository->findByApplicationToken($appToken);
        } else {
            $games = $this->gameRepository->findAll();
        }

        $gamesData = [];
        foreach ($games as $game) {
            $gamesData[] = [
                'id' => $game->getId(),
                'name' => $game->getName(),
                'description' => $game->getDescription(),
                'image' => $game->getImage(),
                'token' => $game->getToken(),
                'activo' => $game->isActivo(),
                'application' => [
                    'id' => $game->getApplication()->getId(),
                    'name' => $game->getApplication()->getName(),
                    'apiKey' => $game->getApplication()->getApiKey(),
                    'activo' => $game->getApplication()->isActivo(),
                ]
            ];
        }

        return $this->json(['games' => $gamesData]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        $game = $this->gameRepository->find($id);

        if (!$game) {
            return $this->json(['error' => 'Game not found'], 404);
        }

        return $this->json([
            'game' => [
                'id' => $game->getId(),
                'name' => $game->getName(),
                'description' => $game->getDescription(),
                'image' => $game->getImage(),
                'token' => $game->getToken(),
                'activo' => $game->isActivo(),
                'application' => [
                    'id' => $game->getApplication()->getId(),
                    'name' => $game->getApplication()->getName(),
                    'apiKey' => $game->getApplication()->getApiKey(),
                    'activo' => $game->getApplication()->isActivo(),
                ]
            ]
        ]);
    }
}
