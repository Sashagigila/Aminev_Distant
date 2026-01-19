<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Status;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
{
    Status::create(['title' => 'новая']);
    Status::create(['title' => 'в процессе']);
    Status::create(['title' => 'завершена']);
    Status::create(['title' => 'отменена']);

    User::create([
        'firstname' => 'Админ',
        'middlename' => 'Админович',
        'lastname' => 'Администратор',
        'email' => 'admin@restoration.ru',
        'login' => 'admin',
        'password' => Hash::make('admin2025'),
        'tel' => '+7 (999) 123-45-67',
        'role' => 'admin',
    ]);

    $products = [
        [
            'name' => 'Табурет деревянный',
            'description' => 'Простой табурет для кухни',
            'price' => 500.00,
            'quantity' => 10,
            'category' => 'табуреты',
        ],
        [
            'name' => 'Стул офисный',
            'description' => 'Эргономичный стул',
            'price' => 1500.00,
            'quantity' => 5,
            'category' => 'стулья',
        ],
        [
            'name' => 'Кресло мягкое',
            'description' => 'Кресло для отдыха',
            'price' => 3000.00,
            'quantity' => 3,
            'category' => 'кресла',
        ],
        [
            'name' => 'Диван угловой',
            'description' => 'Большой угловой диван',
            'price' => 10000.00,
            'quantity' => 2,
            'category' => 'диваны',
        ],
    ];

    foreach ($products as $productData) {
        \App\Models\Product::create($productData);
    }
}
}
