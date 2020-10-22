<?php
use App\Player;
use Illuminate\Database\Seeder;

class PlayersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Let's truncate our existing records to start from scratch.
        Player::truncate();

        $faker = \Faker\Factory::create();

        // And now, let's create a few articles in our database:
        for ($i = 0; $i < 10; $i++) {
            Player::create([
                'name' => $faker->sentence,
                'answers' => $faker->randomDigit,
                'points' => $faker->randomDigit,
            ]);
        }
    }
}
