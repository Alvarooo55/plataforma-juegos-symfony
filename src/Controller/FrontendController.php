<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FrontendController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function home(): Response
    {
        return $this->render('frontend/home.html.twig');
    }

    #[Route('/login', name: 'login')]
    public function login(): Response
    {
        return $this->render('frontend/login.html.twig');
    }

    #[Route('/register', name: 'register')]
    public function register(): Response
    {
        return $this->render('frontend/register.html.twig');
    }

    #[Route('/games', name: 'games')]
    public function games(): Response
    {
        return $this->render('frontend/games.html.twig');
    }

    #[Route('/game/{id}/ranking', name: 'game_ranking')]
    public function gameRanking(int $id): Response
    {
        return $this->render('frontend/ranking.html.twig', ['gameId' => $id]);
    }

    #[Route('/game/{id}/play', name: 'game_play')]
    public function gamePlay(int $id): Response
    {
        return $this->render('frontend/play.html.twig', ['gameId' => $id]);
    }
}
