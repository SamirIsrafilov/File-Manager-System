<?php

namespace Database\Seeders;



use App\Models\File;
use App\Models\Folder;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $users = collect([
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]),
            User::factory()->create([
                'name' => 'Second User',
                'email' => 'second@example.com',
            ])

        ]);

        foreach ($users as $user) {
            $this->seedUserData($user);
        }
    }


    private function seedUserData(User $user): void
    {
        // Əsas qovluqlar

        $roots = Folder::factory()
            ->count(3)
            ->for($user)
            ->create();


        // Hər əsas qovluğun içində alt qovluqlar

        foreach ($roots as $root) {
            $children = Folder::factory()
                ->count(2)
                ->for($user)
                ->create(['parent_id' => $root->id]);


            // Alt qovluqlarda fayllar

            foreach ($children as $child) {
                File::factory()
                    ->count(4)
                    ->for($user)
                    ->create(['folder_id' => $child->id]);
            }

            // Əsas qovluqda fayllar

            File:: factory()
            ->count(3)
            ->for($user)
            ->create(['folder_id'=>$root->id]);
        }

        // Ən üst səviyyədə (folder_id = null) fayllar

        File::factory()
        ->count(5)
        ->for($user)
        ->create();
    }
}
