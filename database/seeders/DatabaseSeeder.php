<?php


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
        // User::factory(10)->create();
       
        User::factory()->create([
            'name' => 'Test User',
            'password'=> '123',
            'email' => 'test@example.com',
            'role' => 'aluno',
        ]);
         User::factory()->create([
            'name' => 'Aluno Teste',
            'email' => 'aluno@teste.com',
            'password' => '12345678',
            'role' => 'aluno',
        ]);

        User::factory()->create([
            'name' => 'Professor Teste',
            'email' => 'professor@teste.com',
            'password' => '12345678',
            'role' => 'professor',
        ]);

        User::factory()->create([
            'name' => 'Coordenador Teste',
            'email' => 'coordenador@teste.com',
            'password' => '12345678',
            'role' => 'coordenador',
        ]);
    }
}
