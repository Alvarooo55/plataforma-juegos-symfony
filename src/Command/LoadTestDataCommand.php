<?php

namespace App\Command;

use App\Entity\Application;
use App\Entity\Game;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:load-test-data',
    description: 'Carga datos de prueba en la base de datos',
)]
class LoadTestDataCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private UserPasswordHasherInterface $passwordHasher
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        // Crear usuario administrador
        $admin = new User();
        $admin->setUsername('admin');
        $admin->setEmail('admin@juegos.com');
        $admin->setRoles(['ROLE_ADMIN', 'ROLE_USER']);
        $admin->setActivo(true);
        
        $hashedPassword = $this->passwordHasher->hashPassword($admin, 'admin123');
        $admin->setPassword($hashedPassword);
        $admin->setApiToken(bin2hex(random_bytes(32)));
        
        $this->entityManager->persist($admin);
        
        $io->success('Usuario administrador creado:');
        $io->table(
            ['Campo', 'Valor'],
            [
                ['Email', 'admin@juegos.com'],
                ['Password', 'admin123'],
                ['Roles', 'ROLE_ADMIN, ROLE_USER'],
            ]
        );

        // Crear aplicación de prueba
        $application = new Application();
        $application->setName('Plataforma de Juegos Principal');
        $application->setApiKey('app_' . bin2hex(random_bytes(16)));
        $application->setActivo(true);

        $this->entityManager->persist($application);

        $io->info('Aplicación creada con API Key: ' . $application->getApiKey());

        // Crear juegos de prueba
        $games = [
            [
                'name' => 'Adivina el Número',
                'description' => 'Adivina el número secreto entre 1 y 100. Cada intento incorrecto reduce tu puntuación.',
                'image' => '/images/adivina-game.jpg',
            ],
            [
                'name' => 'Snake',
                'description' => 'Controla la serpiente y come la comida roja. No choques contra las paredes ni contra ti mismo.',
                'image' => '/images/snake-game.jpg',
            ],
            [
                'name' => 'Pong',
                'description' => 'Controla la paleta y evita que la pelota se escape. Cada rebote suma puntos.',
                'image' => '/images/pong-game.jpg',
            ],
        ];

        foreach ($games as $gameData) {
            $game = new Game();
            $game->setName($gameData['name']);
            $game->setDescription($gameData['description']);
            $game->setImage($gameData['image']);
            $game->setToken('game_' . bin2hex(random_bytes(16)));
            $game->setActivo(true);
            $game->setApplication($application);

            $this->entityManager->persist($game);

            $io->success('Juego creado: ' . $game->getName() . ' (Token: ' . $game->getToken() . ')');
        }

        $this->entityManager->flush();

        $io->success('Datos de prueba cargados correctamente!');
        $io->note('Ahora puedes registrar usuarios y empezar a jugar.');

        return Command::SUCCESS;
    }
}
