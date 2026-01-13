<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Game;
use App\Entity\Score;
use App\Entity\Application;
use App\Repository\UserRepository;
use App\Repository\GameRepository;
use App\Repository\ScoreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[Route('/admin')]
class AdminController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserRepository $userRepository,
        private GameRepository $gameRepository,
        private ScoreRepository $scoreRepository,
        private UserPasswordHasherInterface $passwordHasher
    ) {}

    #[Route('/', name: 'admin_dashboard')]
    public function dashboard(): Response
    {
        $users = $this->userRepository->findAll();
        $games = $this->gameRepository->findAll();
        
        // Estadísticas por usuario
        $userStats = [];
        foreach ($users as $user) {
            $userScores = [];
            foreach ($games as $game) {
                $scores = $this->scoreRepository->findBy([
                    'user' => $user,
                    'game' => $game
                ], ['score' => 'DESC'], 1);
                
                $userScores[$game->getName()] = [
                    'count' => count($this->scoreRepository->findBy(['user' => $user, 'game' => $game])),
                    'bestScore' => $scores[0]->getScore() ?? 0
                ];
            }
            
            $userStats[] = [
                'user' => $user,
                'games' => $userScores,
                'totalGames' => count($this->scoreRepository->findBy(['user' => $user]))
            ];
        }
        
        // Estadísticas generales
        $stats = [
            'totalUsers' => $this->userRepository->count([]),
            'activeUsers' => $this->userRepository->count(['activo' => true]),
            'totalGames' => $this->gameRepository->count([]),
            'totalScores' => $this->scoreRepository->count([]),
        ];

        // Estadísticas por juego con puntuaciones recientes
        $gameStats = [];
        foreach ($games as $game) {
            $allScores = $this->scoreRepository->findBy(['game' => $game], ['score' => 'DESC']);
            $totalPlays = count($allScores);
            $uniquePlayers = count(array_unique(array_map(fn($s) => $s->getUser()->getId(), $allScores)));
            
            $scores = array_map(fn($s) => $s->getScore(), $allScores);
            $avgScore = $totalPlays > 0 ? array_sum($scores) / $totalPlays : 0;
            
            $recentScoresForGame = $this->scoreRepository->findBy(
                ['game' => $game], 
                ['createdAt' => 'DESC'], 
                10
            );
            
            $gameStats[] = [
                'game' => $game,
                'totalPlays' => $totalPlays,
                'uniquePlayers' => $uniquePlayers,
                'bestScore' => $totalPlays > 0 ? max($scores) : 0,
                'avgScore' => round($avgScore, 2),
                'status' => $game->isActivo() ? 'Activo' : 'Inactivo',
                'recentScores' => $recentScoresForGame
            ];
        }

        // Actividad reciente
        $recentScores = $this->scoreRepository->findBy([], ['createdAt' => 'DESC'], 10);

        // Endpoints de la API con DTOs completos
        $endpoints = [
            'Autenticación' => [
                [
                    'method' => 'POST', 
                    'path' => '/api/auth/register', 
                    'description' => 'Registrar nuevo usuario en el sistema',
                    'requestDTO' => [
                        'username' => ['type' => 'string', 'required' => true, 'description' => 'Nombre de usuario único'],
                        'email' => ['type' => 'string', 'required' => true, 'description' => 'Correo electrónico válido'],
                        'password' => ['type' => 'string', 'required' => true, 'description' => 'Contraseña (mínimo 6 caracteres)']
                    ],
                    'responseDTO' => [
                        'id' => ['type' => 'integer', 'description' => 'ID del usuario creado'],
                        'username' => ['type' => 'string', 'description' => 'Nombre de usuario'],
                        'email' => ['type' => 'string', 'description' => 'Email del usuario'],
                        'apiToken' => ['type' => 'string', 'description' => 'Token de autenticación']
                    ]
                ],
                [
                    'method' => 'POST', 
                    'path' => '/api/auth/login', 
                    'description' => 'Autenticar usuario existente',
                    'requestDTO' => [
                        'username' => ['type' => 'string', 'required' => true, 'description' => 'Nombre de usuario o email'],
                        'password' => ['type' => 'string', 'required' => true, 'description' => 'Contraseña del usuario']
                    ],
                    'responseDTO' => [
                        'apiToken' => ['type' => 'string', 'description' => 'Token de autenticación'],
                        'userId' => ['type' => 'integer', 'description' => 'ID del usuario autenticado'],
                        'username' => ['type' => 'string', 'description' => 'Nombre de usuario']
                    ]
                ],
            ],
            'Juegos' => [
                [
                    'method' => 'GET', 
                    'path' => '/api/juegos', 
                    'description' => 'Obtener lista completa de juegos disponibles',
                    'requestDTO' => [],
                    'responseDTO' => [
                        'id' => ['type' => 'integer', 'description' => 'ID del juego'],
                        'name' => ['type' => 'string', 'description' => 'Nombre del juego'],
                        'description' => ['type' => 'string', 'description' => 'Descripción del juego'],
                        'file' => ['type' => 'string', 'description' => 'Archivo HTML del juego'],
                        'activo' => ['type' => 'boolean', 'description' => 'Estado activo/inactivo']
                    ]
                ],
                [
                    'method' => 'GET', 
                    'path' => '/api/juegos/{id}', 
                    'description' => 'Obtener información detallada de un juego específico',
                    'requestDTO' => [
                        'id' => ['type' => 'integer', 'required' => true, 'description' => 'ID del juego (URL parameter)']
                    ],
                    'responseDTO' => [
                        'id' => ['type' => 'integer', 'description' => 'ID del juego'],
                        'name' => ['type' => 'string', 'description' => 'Nombre del juego'],
                        'description' => ['type' => 'string', 'description' => 'Descripción completa'],
                        'file' => ['type' => 'string', 'description' => 'Ruta del archivo'],
                        'activo' => ['type' => 'boolean', 'description' => 'Estado del juego']
                    ]
                ],
                [
                    'method' => 'GET', 
                    'path' => '/api/juegos/{id}/puntuaciones', 
                    'description' => 'Obtener ranking de puntuaciones de un juego',
                    'requestDTO' => [
                        'id' => ['type' => 'integer', 'required' => true, 'description' => 'ID del juego']
                    ],
                    'responseDTO' => [
                        'score' => ['type' => 'integer', 'description' => 'Puntuación obtenida'],
                        'username' => ['type' => 'string', 'description' => 'Nombre del usuario'],
                        'createdAt' => ['type' => 'datetime', 'description' => 'Fecha y hora de la partida']
                    ]
                ],
            ],
            'Puntuaciones' => [
                [
                    'method' => 'POST', 
                    'path' => '/api/puntuaciones', 
                    'description' => 'Guardar nueva puntuación de una partida',
                    'requestDTO' => [
                        'gameId' => ['type' => 'integer', 'required' => true, 'description' => 'ID del juego'],
                        'score' => ['type' => 'integer', 'required' => true, 'description' => 'Puntuación obtenida']
                    ],
                    'responseDTO' => [
                        'id' => ['type' => 'integer', 'description' => 'ID de la puntuación guardada'],
                        'score' => ['type' => 'integer', 'description' => 'Puntuación registrada'],
                        'gameName' => ['type' => 'string', 'description' => 'Nombre del juego'],
                        'username' => ['type' => 'string', 'description' => 'Usuario que registró'],
                        'createdAt' => ['type' => 'datetime', 'description' => 'Fecha y hora del registro']
                    ]
                ],
                [
                    'method' => 'GET', 
                    'path' => '/api/puntuaciones', 
                    'description' => 'Obtener todas las puntuaciones del sistema',
                    'requestDTO' => [],
                    'responseDTO' => [
                        'id' => ['type' => 'integer', 'description' => 'ID de la puntuación'],
                        'score' => ['type' => 'integer', 'description' => 'Puntos obtenidos'],
                        'game' => ['type' => 'object', 'description' => 'Datos del juego'],
                        'user' => ['type' => 'object', 'description' => 'Datos del usuario'],
                        'createdAt' => ['type' => 'datetime', 'description' => 'Timestamp de creación']
                    ]
                ],
            ],
        ];

        return $this->render('admin/dashboard.html.twig', [
            'stats' => $stats,
            'userStats' => $userStats,
            'games' => $games,
            'gameStats' => $gameStats,
            'recentScores' => $recentScores,
            'endpoints' => $endpoints
        ]);
    }

    // ==================== USUARIOS ====================
    
    #[Route('/usuarios', name: 'admin_users')]
    public function users(): Response
    {
        $users = $this->userRepository->findAll();
        
        return $this->render('admin/users.html.twig', [
            'users' => $users
        ]);
    }

    #[Route('/usuarios/nuevo', name: 'admin_user_new', methods: ['GET', 'POST'])]
    public function newUser(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            $user = new User();
            $user->setUsername($request->request->get('username'));
            $user->setEmail($request->request->get('email'));
            $user->setActivo($request->request->get('activo', true));
            
            $roles = $request->request->all('roles') ?? ['ROLE_USER'];
            $user->setRoles($roles);
            
            $hashedPassword = $this->passwordHasher->hashPassword(
                $user,
                $request->request->get('password')
            );
            $user->setPassword($hashedPassword);
            $user->setApiToken(bin2hex(random_bytes(32)));
            
            $this->entityManager->persist($user);
            $this->entityManager->flush();
            
            $this->addFlash('success', 'Usuario creado correctamente');
            return $this->redirectToRoute('admin_users');
        }
        
        return $this->render('admin/user_form.html.twig', [
            'user' => null
        ]);
    }

    #[Route('/usuarios/{id}/editar', name: 'admin_user_edit', methods: ['GET', 'POST'])]
    public function editUser(Request $request, User $user): Response
    {
        if ($request->isMethod('POST')) {
            $user->setUsername($request->request->get('username'));
            $user->setEmail($request->request->get('email'));
            $user->setActivo((bool)$request->request->get('activo'));
            
            $roles = $request->request->all('roles') ?? ['ROLE_USER'];
            $user->setRoles($roles);
            
            if ($password = $request->request->get('password')) {
                $hashedPassword = $this->passwordHasher->hashPassword($user, $password);
                $user->setPassword($hashedPassword);
            }
            
            $this->entityManager->flush();
            
            $this->addFlash('success', 'Usuario actualizado correctamente');
            return $this->redirectToRoute('admin_users');
        }
        
        return $this->render('admin/user_form.html.twig', [
            'user' => $user
        ]);
    }

    #[Route('/usuarios/{id}/eliminar', name: 'admin_user_delete', methods: ['POST'])]
    public function deleteUser(User $user): Response
    {
        $this->entityManager->remove($user);
        $this->entityManager->flush();
        
        $this->addFlash('success', 'Usuario eliminado correctamente');
        return $this->redirectToRoute('admin_users');
    }

    #[Route('/usuarios/{id}/toggle', name: 'admin_user_toggle', methods: ['POST'])]
    public function toggleUser(User $user): Response
    {
        $user->setActivo(!$user->isActivo());
        $this->entityManager->flush();
        
        $status = $user->isActivo() ? 'activado' : 'desactivado';
        $this->addFlash('success', "Usuario {$status} correctamente");
        return $this->redirectToRoute('admin_users');
    }

    // ==================== JUEGOS ====================
    
    #[Route('/juegos', name: 'admin_games')]
    public function games(): Response
    {
        $games = $this->gameRepository->findAll();
        
        return $this->render('admin/games.html.twig', [
            'games' => $games
        ]);
    }

    #[Route('/juegos/nuevo', name: 'admin_game_new', methods: ['GET', 'POST'])]
    public function newGame(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            // Obtener la primera aplicación disponible
            $application = $this->entityManager->getRepository(Application::class)->findOneBy([]);
            
            if (!$application) {
                $this->addFlash('error', 'No hay aplicaciones disponibles. Ejecuta app:load-test-data primero.');
                return $this->redirectToRoute('admin_games');
            }
            
            $game = new Game();
            $game->setName($request->request->get('name'));
            $game->setDescription($request->request->get('description'));
            $game->setActivo($request->request->get('activo', true));
            $game->setToken('game_' . bin2hex(random_bytes(20)));
            $game->setApplication($application);
            
            $this->entityManager->persist($game);
            $this->entityManager->flush();
            
            $this->addFlash('success', 'Juego creado correctamente');
            return $this->redirectToRoute('admin_games');
        }
        
        return $this->render('admin/game_form.html.twig', [
            'game' => null
        ]);
    }

    #[Route('/juegos/{id}/editar', name: 'admin_game_edit', methods: ['GET', 'POST'])]
    public function editGame(Request $request, Game $game): Response
    {
        if ($request->isMethod('POST')) {
            $game->setName($request->request->get('name'));
            $game->setDescription($request->request->get('description'));
            $game->setActivo((bool)$request->request->get('activo'));
            
            $this->entityManager->flush();
            
            $this->addFlash('success', 'Juego actualizado correctamente');
            return $this->redirectToRoute('admin_games');
        }
        
        return $this->render('admin/game_form.html.twig', [
            'game' => $game
        ]);
    }

    #[Route('/juegos/{id}/eliminar', name: 'admin_game_delete', methods: ['POST'])]
    public function deleteGame(Game $game): Response
    {
        $this->entityManager->remove($game);
        $this->entityManager->flush();
        
        $this->addFlash('success', 'Juego eliminado correctamente');
        return $this->redirectToRoute('admin_games');
    }

    // ==================== PUNTUACIONES ====================
    
    #[Route('/puntuaciones', name: 'admin_scores')]
    public function scores(): Response
    {
        $scores = $this->scoreRepository->findBy([], ['createdAt' => 'DESC']);
        
        return $this->render('admin/scores.html.twig', [
            'scores' => $scores
        ]);
    }

    #[Route('/puntuaciones/{id}/eliminar', name: 'admin_score_delete', methods: ['POST'])]
    public function deleteScore(Score $score): Response
    {
        $this->entityManager->remove($score);
        $this->entityManager->flush();
        
        $this->addFlash('success', 'Puntuación eliminada correctamente');
        return $this->redirectToRoute('admin_scores');
    }

    // ==================== API ENDPOINTS ====================
    
    #[Route('/api/endpoints', name: 'admin_api_endpoints')]
    public function apiEndpoints(): Response
    {
        $endpoints = [
            'Autenticación' => [
                ['method' => 'POST', 'path' => '/api/auth/register', 'description' => 'Registrar nuevo usuario'],
                ['method' => 'POST', 'path' => '/api/auth/login', 'description' => 'Iniciar sesión'],
            ],
            'Juegos' => [
                ['method' => 'GET', 'path' => '/api/juegos', 'description' => 'Listar todos los juegos'],
                ['method' => 'GET', 'path' => '/api/juegos/{id}', 'description' => 'Obtener detalles de un juego'],
                ['method' => 'GET', 'path' => '/api/juegos/{id}/puntuaciones', 'description' => 'Rankings de un juego'],
            ],
            'Puntuaciones' => [
                ['method' => 'POST', 'path' => '/api/puntuaciones', 'description' => 'Guardar nueva puntuación'],
                ['method' => 'GET', 'path' => '/api/puntuaciones', 'description' => 'Obtener todas las puntuaciones'],
            ],
        ];
        
        return $this->render('admin/api_endpoints.html.twig', [
            'endpoints' => $endpoints
        ]);
    }
}
