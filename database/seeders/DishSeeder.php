<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dish;

class DishSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dishes = [
            [
                'name'        => 'Gulyásleves',
                'description' => 'Hagyományos magyar gulyásleves marhahússal és zöldségekkel.',
                'category'    => 'Leves',
                'price'       => 1890.00,
            ],
            [
                'name'        => 'Húsleves',
                'description' => 'Házi tyúkhúsleves cérnametélttel.',
                'category'    => 'Leves',
                'price'       => 1490.00,
            ],
            [
                'name'        => 'Gombaleves',
                'description' => 'Krémes erdei gombaleves pirítóssal.',
                'category'    => 'Leves',
                'price'       => 1590.00,
            ],
            [
                'name'        => 'Rántott csirkemell',
                'description' => 'Ropogós rántott csirkemell hasábburgonyával.',
                'category'    => 'Főétel',
                'price'       => 2890.00,
            ],
            [
                'name'        => 'Brassói aprópecsenye',
                'description' => 'Sertéshúsból készült brassói sült burgonyával.',
                'category'    => 'Főétel',
                'price'       => 3190.00,
            ],
            [
                'name'        => 'Töltött káposzta',
                'description' => 'Erdélyi töltött káposzta tejföllel.',
                'category'    => 'Főétel',
                'price'       => 2690.00,
            ],
            [
                'name'        => 'Hortobágyi palacsinta',
                'description' => 'Húsos palacsinta paprikás szósszal.',
                'category'    => 'Főétel',
                'price'       => 2490.00,
            ],
            [
                'name'        => 'Somlói galuska',
                'description' => 'Klasszikus somlói galuska csokoládéöntettel és tejszínhabbal.',
                'category'    => 'Desszert',
                'price'       => 1690.00,
            ],
            [
                'name'        => 'Túrógombóc',
                'description' => 'Házi túrógombóc tejföllel és porcukorral.',
                'category'    => 'Desszert',
                'price'       => 1490.00,
            ],
            [
                'name'        => 'Gundel palacsinta',
                'description' => 'Diós palacsinta csokoládéöntettel és flambírozva.',
                'category'    => 'Desszert',
                'price'       => 1990.00,
            ],
        ];

        foreach ($dishes as $dish) {
            Dish::create($dish);
        }
    }
}
