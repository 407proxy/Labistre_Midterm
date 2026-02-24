<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('features')->insert([
            [
                'feature' => 'Model',
                'description' => 'Represents the applications data and business logic, and directly handles with the database. In Laravel, we use the Eloquent ORM to perform CRUD actions for records.',
            ],
            [
                'feature' => 'View',
                'description' => 'Reponsible for showing data to the user through the interface. In Laravel, this is where the Blade templates function, providing a visual interface for the users of the website.',
            ],
            [
                'feature' => 'Controller',
                'description' => 'Acts as a middleman between the Model and the View. They process incoming requests, and interacts with the models, then showcases it with the corresponding view.',
            ],
            [
                'feature' => 'Routes',
                'description' => 'Defines the URL (uniform resource locator) of the application and determines which controller handles a request. Typically uses HTTP methods like GET & POST to process or perform actions.',
            ],
            [
                'feature' => 'Middleware',
                'description' => 'Filters requests going inside the application. Uses to make sure a website is secure, allowing access to only authenticated or authorized requests before going in and out of controllers.',
            ],
            [
                'feature' => 'Blade Templates',
                'description' => 'Laravels "View"; used for UI or reusable layouts with familiar HTML/PHP code. Makes it so that developers can easily read, maintain, edit, and collaborate on a website project.',
            ],
            [
                'feature' => 'Migrations',
                'description' => 'Version control for the database. Allows devs to modify and create tables and columns with ease and efficiency.',
            ],
            [
                'feature' => 'Seeders',
                'description' => 'Populates the table with data. Helpful with first setting up the data to see how the websites behaves before it gets into deployment.',
            ],
            [
                'feature' => 'Database',
                'description' => 'Where all the data is stored, only accessed through the the Eloquent ORM. Comprised of fields with differing datatypes, like strings and integers, as well as keys acting as a primary key/connections with other databases.',
            ],
            [
                'feature' => 'Eloquent ORM',
                'description' => 'An Object-Relational Map built into Laravel. Performs object-oriented like operations on the database instead of writing SQL queries.',
            ],
        ]);
    }
}
