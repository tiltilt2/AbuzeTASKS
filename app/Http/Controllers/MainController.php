<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{

    public $products = [
        ['id'=>1, 'title'=> 'Сумка 1', 'price'=> '200', 'path'=>'bag.png'],
        ['id'=>2, 'title'=> 'Сумка 2', 'price'=> '300', 'path'=>'bag1.png'],
        ['id'=>3, 'title'=> 'Сумка 3', 'price'=> '400', 'path'=>'bag.png'],
        ['id'=>4, 'title'=> 'Сумка 4', 'price'=> '500', 'path'=>'bag1.png'],
        ['id'=>5, 'title'=> 'Сумка 5', 'price'=> '700', 'path'=>'bag.png'],
        ['id'=>6, 'title'=> 'Сумка 6', 'price'=> '200', 'path'=>'bag1.png'],
        ['id'=>7, 'title'=> 'Сумка 7', 'price'=> '100', 'path'=>'bag.png'],
        ['id'=>8, 'title'=> 'Сумка 8', 'price'=> '500', 'path'=>'bag1.png']
    ];

    public function showIndex(){
        return view('home');
    }

    public function showArray(){
        return view('array', [ 'array' => $this->products ]);
    }

    public function shuffleArray(){
        $array = $this->products;
        shuffle($array);

        return view('array', compact('array'));
    }

    public function sortArray(){
        $array = $this->products;
        usort($array, function ($a, $b) {
            return $a['price'] <=> $b['price'];
        });

       return view('array', compact('array'));
    }

    public function filterArray(){
        $array = array_filter($this->products, function ($product) {
            return $product['price'] < 500;
        });

        return view('array', compact('array'));
    }
}

