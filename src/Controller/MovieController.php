<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MovieController extends AbstractController
{
    private $movies = [
        ['id' => 1, 'title' => 'Начало', 'year' => 2010, 'description' => 'Вор, который крадет корпоративные секреты с помощью технологии совместного использования снов.'],
        ['id' => 2, 'title' => 'Матрица', 'year' => 1999, 'description' => 'Компьютерный хакер узнает об истинной природе своей реальности.'],
        ['id' => 3, 'title' => 'Интерстеллар', 'year' => 2014, 'description' => 'Команда исследователей путешествует через червоточину в космосе.'],
        ['id' => 4, 'title' => 'Тёмный рыцарь', 'year' => 2008, 'description' => 'Бэтмен противостоит Джокеру, криминальному гению.'],
        ['id' => 5, 'title' => 'Криминальное чтиво', 'year' => 1994, 'description' => 'Жизни двух киллеров мафии, боксера и пары грабителей закусочной.'],
        ['id' => 6, 'title' => 'Бойцовский клуб', 'year' => 1999, 'description' => 'Офисный работник, страдающий бессонницей, создает подпольный бойцовский клуб.'],
        ['id' => 7, 'title' => 'Форрест Гамп', 'year' => 1994, 'description' => 'Жизнь Форреста Гампа, человека с низким IQ.'],
        ['id' => 8, 'title' => 'Крёстный отец', 'year' => 1972, 'description' => 'Стареющий патриарх организованной преступной династии.'],
    ];

    #[Route('/movies', name: 'app_movie')]
    public function index(): Response
    {
        return $this->render('movie/index.html.twig', [
            'movies' => $this->movies,
        ]);
    }

    #[Route('/movies/random', name: 'app_movie_random')]
    public function random(): Response
    {
        // Выбираем случайный фильм
        $randomIndex = array_rand($this->movies);
        $movie = $this->movies[$randomIndex];

        return $this->render('movie/random.html.twig', [
            'movie' => $movie,
        ]);
    }

    #[Route('/movies/{id}', name: 'app_movie_show')]
    public function show(int $id): Response
    {
        // Ищем фильм по ID
        $movie = null;
        foreach ($this->movies as $m) {
            if ($m['id'] === $id) {
                $movie = $m;
                break;
            }
        }

        // Если фильм не найден - выбрасываем 404
        if (!$movie) {
            throw $this->createNotFoundException('Фильм не найден');
        }

        return $this->render('movie/show.html.twig', [
            'movie' => $movie,
        ]);
    }
}