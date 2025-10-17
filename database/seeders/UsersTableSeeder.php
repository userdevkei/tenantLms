<?php
namespace Database\Seeders;


use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\User::updateOrCreate(['id' => 1], ['full_name' => 'Sapphital Admin', 'mobile' => '09379332830','role_name' => 'root', 'email' => 'admin@sapphital.com', 'role_id' => 5, 'password' => password_hash('123456', PASSWORD_BCRYPT),'status' => 'active','created_at' => time(),'updated_at' => time(), 'verified' => 1]);
    }
}
