<?php

namespace Database\Seeders;

use App\Enums\GameStatus;
use App\Models\Category;
use App\Models\Game;
use App\Models\Platform;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');
        $platforms = Platform::pluck('id', 'name');

        // Les 4 jeux du tableau PHP de la S2, + 2 nouveaux
        $games = [
            [
                'title' => 'The Witcher 3',
                'steam_id' => 292030,
                'synopsis' => 'Incarnez Geralt de Riv, un chasseur de monstres professionnel, dans un monde ouvert fantastique.',
                'release_year' => 2015,
                'rating' => 9.6,
                'playtime_hours' => 100,
                'category' => 'RPG',
                'platforms' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Elden Ring',
                'steam_id' => 1245620,
                'synopsis' => "Un RPG d'action en monde ouvert développé par FromSoftware et George R.R. Martin.",
                'release_year' => 2022,
                'rating' => 9.8,
                'playtime_hours' => 80,
                'category' => 'Action',
                'platforms' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'Cyberpunk 2077',
                'steam_id' => 1091500,
                'synopsis' => 'Plongez dans Night City, une mégalopole obsédée par le pouvoir, le glamour et les modifications corporelles.',
                'release_year' => 2020,
                'rating' => 9.0,
                'playtime_hours' => 60,
                'category' => 'RPG',
                'platforms' => ['PC', 'PS5'],
            ],
            [
                'title' => 'Red Dead Redemption 2',
                'steam_id' => 1174180,
                'synopsis' => "L'épopée de hors-la-loi Arthur Morgan et de la bande de Dutch van der Linde.",
                'release_year' => 2018,
                'rating' => 9.4,
                'playtime_hours' => 70,
                'category' => 'Aventure',
                'platforms' => ['PC', 'PS5', 'Xbox'],
            ],
            [
                'title' => 'God of War',
                'steam_id' => 1593500,
                'synopsis' => 'Kratos et son fils Atreus entreprennent un voyage épique dans les royaumes nordiques.',
                'release_year' => 2018,
                'rating' => 9.6,
                'playtime_hours' => 30,
                'category' => 'Action',
                'platforms' => ['PC', 'PS5'],
            ],
            [
                'title' => 'Civilization VI',
                'steam_id' => 289070,
                'synopsis' => 'Bâtissez un empire qui résistera à l\'épreuve du temps, de l\'Antiquité à l\'ère de l\'information.',
                'release_year' => 2016,
                'rating' => 8.8,
                'playtime_hours' => 150,
                'category' => 'Stratégie',
                'platforms' => ['PC', 'Switch'],
            ],
        ];

        foreach ($games as $data) {
            $game = Game::create([
                'title' => $data['title'],
                'slug' => Str::slug($data['title']),
                'synopsis' => $data['synopsis'],
                'release_year' => $data['release_year'],
                'rating' => $data['rating'],
                'playtime_hours' => $data['playtime_hours'],
                // Jaquette officielle, affichée depuis les serveurs de Steam (le lien de la maquette ne répond plus)
                'cover_url' => "https://shared.steamstatic.com/store_item_assets/steam/apps/{$data['steam_id']}/library_600x900.jpg",
                'featured' => $data['featured'] ?? false,
                'status' => GameStatus::Released,
                'category_id' => $categories[$data['category']],
            ]);

            $game->platforms()->attach(
                collect($data['platforms'])->map(fn ($name) => $platforms[$name])
            );
        }

        // Partie B (US1) : 14 jeux inventés créés avec la factory (note, année, durée et statut au hasard)
        $inventes = [
            ['Les Cendres de Valmor', 'RPG', 'Un forgeron parcourt un royaume brûlé pour rallumer la dernière flamme sacrée.'],
            ['Néon Rōnin', 'Action', 'Dans une ville qui ne dort jamais, une mercenaire traque ceux qui ont volé sa mémoire.'],
            ['L\'Archipel Oublié', 'Aventure', 'À bord d\'un petit voilier, explorez des îles qui disparaissent à chaque marée.'],
            ['Couronnes de Fer', 'Stratégie', 'Unissez les clans du nord ou écrasez-les avant que l\'hiver ne tombe.'],
            ['Le Dernier Phare', 'Aventure', 'La gardienne d\'un phare enquête sur les navires qui reviennent sans équipage.'],
            ['Chroniques d\'Ombreval', 'RPG', 'Trois voyageurs doivent choisir entre sauver leur village et briser une ancienne malédiction.'],
            ['Turbo Falaise', 'Action', 'Des courses folles sur des routes de montagne où chaque virage peut être le dernier.'],
            ['Colonie Kepler', 'Stratégie', 'Construisez la première cité humaine sur une planète où les saisons durent dix ans.'],
            ['La Forêt qui Murmure', 'Aventure', 'Un enfant suit les voix des arbres pour retrouver sa soeur.'],
            ['Lames du Crépuscule', 'Action', 'Un duelliste affronte un par un les sept gardiens de la cité interdite.'],
            ['L\'Alchimiste de Brume', 'RPG', 'Mélangez des ingrédients rares pour soigner une ville envahie par un brouillard étrange.'],
            ['Empire des Sables', 'Stratégie', 'Gérez l\'eau, les caravanes et les alliances au coeur d\'un désert sans pitié.'],
            ['Station Abysse', 'Aventure', 'À trois mille mètres sous la mer, le silence de la base cache quelque chose.'],
            ['Griffes et Boulons', 'Action', 'Un chat mécanicien défend son quartier contre une armée de robots ménagers.'],
        ];
        $allPlatforms = Platform::all();

        foreach ($inventes as $index => [$title, $category, $synopsis]) {
            $factory = Game::factory();

            // Le premier est LE jeu « à la une » (un seul, bonus 1 S5)
            if ($index === 0) {
                $factory = $factory->featured();
            }

            $game = $factory->create([
                'title' => $title,
                'slug' => Str::slug($title),
                'synopsis' => $synopsis,
                'category_id' => $categories[$category],
                'cover_url' => 'https://picsum.photos/seed/'.Str::slug($title).'/300/450',
            ]);

            $game->platforms()->attach($allPlatforms->random(rand(1, 3))->pluck('id'));
        }
    }
}
