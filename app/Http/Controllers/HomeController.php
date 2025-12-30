<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        return Inertia::render('Home', [
            'title' => 'Welcome to E-Shop',
            'subtitle' => 'Buy quality products at the best price',
            'products' => [
                [
                    'id' => 1,
                    'name' => 'Laptop',
                    'price' => 899,
                    'image' => 'https://via.placeholder.com/400x250',
                ],
                [
                    'id' => 2,
                    'name' => 'Phone',
                    'price' => 499,
                    'image' => 'https://via.placeholder.com/400x250',
                ],
                [
                    'id' => 3,
                    'name' => 'Headphones',
                    'price' => 99,
                    'image' => 'https://via.placeholder.com/400x250',
                ],
            ],
        ]);
    }
}
