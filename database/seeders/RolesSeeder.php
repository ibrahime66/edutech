<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Rôles gérés via le champ ENUM `role` sur la table `users`.
     * Ce seeder est conservé comme placeholder (Spatie supprimé).
     */
    public function run(): void
    {
        // Rien à faire — les rôles sont définis par l'ENUM dans users.role :
        // 'admin' | 'teacher' | 'student'
    }
}
