<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // Regular Nepali staff users
        $sita = User::create([
            'name'     => 'Sita Sharma',
            'email'    => 'sita@example.com',
            'password' => Hash::make('Password123'),
            'role'     => 'user',
        ]);

        $ramesh = User::create([
            'name'     => 'Ramesh Thapa',
            'email'    => 'ramesh@example.com',
            'password' => Hash::make('Password123'),
            'role'     => 'user',
        ]);

        // 12 Nepali Students (for 3 pages of pagination at 5 per page)
        $students = [
            ['name' => 'Aarav Adhikari',    'email' => 'aarav.adhikari@example.com',    'phone' => '9841000001', 'address' => 'Baneshwor, Kathmandu', 'date_of_birth' => '2002-03-15'],
            ['name' => 'Pratiksha Gurung',  'email' => 'pratiksha.gurung@example.com',  'phone' => '9841000002', 'address' => 'Lakeside, Pokhara',    'date_of_birth' => '2001-07-22'],
            ['name' => 'Bikash Tamang',     'email' => 'bikash.tamang@example.com',     'phone' => '9841000003', 'address' => 'Patan, Lalitpur',      'date_of_birth' => '2003-01-10'],
            ['name' => 'Srijana Shrestha',  'email' => 'srijana.shrestha@example.com',  'phone' => '9841000004', 'address' => 'Thimi, Bhaktapur',     'date_of_birth' => '2002-11-05'],
            ['name' => 'Nischal Poudel',    'email' => 'nischal.poudel@example.com',    'phone' => '9841000005', 'address' => 'Bharatpur, Chitwan',   'date_of_birth' => '2000-09-18'],
            ['name' => 'Anisha Magar',      'email' => 'anisha.magar@example.com',      'phone' => '9841000006', 'address' => 'Traffic Chowk, Butwal','date_of_birth' => '2002-04-29'],
            ['name' => 'Dipesh Rai',        'email' => 'dipesh.rai@example.com',        'phone' => '9841000007', 'address' => 'Dharan, Sunsari',      'date_of_birth' => '2001-12-12'],
            ['name' => 'Kritika Basnet',    'email' => 'kritika.basnet@example.com',    'phone' => '9841000008', 'address' => 'Biratnagar, Morang',   'date_of_birth' => '2003-06-03'],
            ['name' => 'Sabin Karki',       'email' => 'sabin.karki@example.com',       'phone' => '9841000009', 'address' => 'Koteshwor, Kathmandu', 'date_of_birth' => '2001-02-25'],
            ['name' => 'Pooja Bhandari',    'email' => 'pooja.bhandari@example.com',    'phone' => '9841000010', 'address' => 'Hetauda, Makwanpur',   'date_of_birth' => '2002-08-14'],
            ['name' => 'Roshan Limbu',      'email' => 'roshan.limbu@example.com',      'phone' => '9841000011', 'address' => 'Birtamode, Jhapa',     'date_of_birth' => '2000-05-30'],
            ['name' => 'Manisha Acharya',   'email' => 'manisha.acharya@example.com',   'phone' => '9841000012', 'address' => 'Dhangadhi, Kailali',   'date_of_birth' => '2002-10-08'],
        ];

        foreach ($students as $student) {
            Student::create($student);
        }

        // Sample Courses owned by Sita & Ramesh (so search + owner isolation work)
        $sita->courses()->createMany([
            [
                'name'        => 'Laravel Web Development',
                'description' => 'Full-stack PHP and Laravel MVC fundamentals',
                'duration'    => 12,
                'fee'         => 15000.00,
                'difficulty'  => 'Medium',
                'is_active'   => true,
            ],
            [
                'name'        => 'Laravel REST API Mastery',
                'description' => 'Building JSON APIs and Sanctum auth with Laravel',
                'duration'    => 8,
                'fee'         => 12000.00,
                'difficulty'  => 'Hard',
                'is_active'   => true,
            ],
            [
                'name'        => 'HTML & CSS Basics',
                'description' => 'Responsive web design and HCI principles',
                'duration'    => 4,
                'fee'         => 5000.00,
                'difficulty'  => 'Easy',
                'is_active'   => true,
            ],
        ]);

        $ramesh->courses()->createMany([
            [
                'name'        => 'MySQL & MariaDB Design',
                'description' => 'Relational database modeling and SQL queries',
                'duration'    => 6,
                'fee'         => 8500.00,
                'difficulty'  => 'Medium',
                'is_active'   => true,
            ],
            [
                'name'        => 'JavaScript Fetch & Async',
                'description' => 'Modern DOM manipulation, Fetch API and debouncing',
                'duration'    => 6,
                'fee'         => 9000.00,
                'difficulty'  => 'Medium',
                'is_active'   => true,
            ],
            [
                'name'        => 'Git & Linux Essentials',
                'description' => 'Version control and server workflows',
                'duration'    => 3,
                'fee'         => 4000.00,
                'difficulty'  => 'Easy',
                'is_active'   => false,
            ],
        ]);
    }
}