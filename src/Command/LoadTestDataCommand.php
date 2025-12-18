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
                'name' => 'Juego de Memoria',
                'description' => 'Encuentra las parejas de cartas iguales',
                'image' => '/images/memory-game.png',
            ],
            [
                'name' => 'Snake',
                'description' => 'El clásico juego de la serpiente',
                'image' => '/images/snake-game.png',
            ],
            [
                'name' => 'Tetris',
                'description' => 'Organiza las piezas que caen',
                'image' => '/images/tetris-game.png',
            ],
            [
                'name' => 'Pong',
                'description' => 'El juego clásico de ping pong',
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
