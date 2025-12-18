<?php

namespace App\Command;

use App\Entity\Application;
use App\Entity\Game;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:load-test-data',
    description: 'Carga datos de prueba en la base de datos',
)]
class LoadTestDataCommand extends Command
{
    public function __construct(private EntityManagerInterface $entityManager)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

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
                'image' => '/images/adivina-game.png',
            ],
            [
                'name' => 'Snake',
                'description' => 'Controla la serpiente y come la comida roja. No choques contra las paredes ni contra ti mismo.',
                'image' => '/images/snake-game.png',
            ],
            [
                'name' => 'Snake 2',
                'description' => 'Segunda versión del clásico juego Snake con velocidad incrementada.',
                'image' => '/images/snake2-game.png',
            ],
            [
                'name' => 'Pong',
                'description' => 'Controla la paleta y evita que la pelota se escape. Cada rebote suma puntos.',
                'image' => '/images/pong-game.png',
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
