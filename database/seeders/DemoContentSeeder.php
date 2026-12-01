<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $countries = Country::query()
            ->whereIn('name', ['Кыргызстан', 'Россия', 'США', 'Южная Корея', 'Новая Зеландия'])
            ->get()
            ->keyBy('name');
        $categories = Category::query()
            ->whereIn('name', ['Комедия', 'Драма', 'Фантастика', 'Триллер', 'Мультфильм'])
            ->get()
            ->keyBy('name');
        $genders = Gender::query()->get()->keyBy('name');

        $people = [
            ['fio' => 'Иван Иванов', 'email' => 'demo.ivan@example.test', 'birthday' => '2000-04-15', 'gender' => 'Мужской'],
            ['fio' => 'Айжан Садыкова', 'email' => 'demo.aizhan@example.test', 'birthday' => '1999-08-22', 'gender' => 'Женский'],
            ['fio' => 'Алексей Петров', 'email' => 'demo.alex@example.test', 'birthday' => '2002-01-09', 'gender' => 'Мужской'],
        ];

        $users = collect($people)->mapWithKeys(function (array $person) use ($genders): array {
            $user = User::withTrashed()->updateOrCreate(
                ['email' => $person['email']],
                [
                    'fio' => $person['fio'],
                    'birthday' => $person['birthday'],
                    'gender_id' => $genders->get($person['gender'])?->id ?? $genders->first()->id,
                    'password' => 'demo12345',
                ],
            );

            if ($user->trashed()) {
                $user->restore();
            }

            return [$person['email'] => $user];
        })->values();

        $filmData = [
            [
                'name' => 'Интерстеллар',
                'country' => 'США',
                'duration' => 169,
                'year' => 2014,
                'age' => 12,
                'categories' => ['Фантастика', 'Драма'],
            ],
            [
                'name' => 'Паразиты',
                'country' => 'Южная Корея',
                'duration' => 132,
                'year' => 2019,
                'age' => 18,
                'categories' => ['Триллер', 'Драма'],
            ],
            [
                'name' => 'Властелин колец: Братство кольца',
                'country' => 'Новая Зеландия',
                'duration' => 178,
                'year' => 2001,
                'age' => 12,
                'categories' => ['Фантастика', 'Драма'],
            ],
            [
                'name' => 'Ирония судьбы, или С лёгким паром!',
                'country' => 'Россия',
                'duration' => 184,
                'year' => 1975,
                'age' => 6,
                'categories' => ['Комедия', 'Драма'],
            ],
            [
                'name' => 'Курманжан датка',
                'country' => 'Кыргызстан',
                'duration' => 135,
                'year' => 2014,
                'age' => 12,
                'categories' => ['Драма'],
            ],
            [
                'name' => 'Тайна Коко',
                'country' => 'США',
                'duration' => 105,
                'year' => 2017,
                'age' => 6,
                'categories' => ['Мультфильм', 'Комедия'],
            ],
        ];

        $reviewTexts = [
            'Сюжет захватывает с первых минут, хочется пересмотреть ещё раз.',
            'Отличная игра актёров и очень сильная атмосфера.',
            'Хороший фильм для вечера, музыка и визуальный стиль понравились.',
        ];
        $scores = [5, 4, 3];

        foreach ($filmData as $filmIndex => $data) {
            $film = Film::withTrashed()->updateOrCreate(
                ['name' => $data['name']],
                [
                    'country_id' => $countries->get($data['country'])->id,
                    'duration' => $data['duration'],
                    'year_of_issue' => $data['year'],
                    'age' => $data['age'],
                    'link_img' => 'https://placehold.co/600x900/17243c/ffffff?text='.rawurlencode($data['name']),
                    'link_kinopoisk' => 'https://www.kinopoisk.ru/index.php?kp_query='.rawurlencode($data['name']),
                    'link_video' => 'https://www.youtube.com/results?search_query='.rawurlencode($data['name'].' трейлер'),
                ],
            );

            if ($film->trashed()) {
                $film->restore();
            }

            $film->categories()->sync(collect($data['categories'])
                ->map(fn (string $name) => $categories->get($name)->id)
                ->all());

            foreach ($users as $userIndex => $user) {
                $review = Review::withTrashed()->updateOrCreate(
                    ['film_id' => $film->id, 'user_id' => $user->id],
                    [
                        'message' => 'Тестовый отзыв к фильму «'.$film->name.'»: '.$reviewTexts[$userIndex],
                        'is_approved' => $userIndex !== 2,
                    ],
                );

                if ($review->trashed()) {
                    $review->restore();
                }

                Rating::updateOrCreate(
                    ['film_id' => $film->id, 'user_id' => $user->id],
                    ['ball' => $scores[($filmIndex + $userIndex) % count($scores)]],
                );
            }
        }
    }
}