<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $data = [
            [
                "title" => "News Title 1",
                "description" => "Lorem ipsum dolor sit amet, consectetur adipiscing elit."
            ],
            [
                "title" => "News Title 2",
                "description" => "Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua."
            ],
            [
                "title" => "News Title 3",
                "description" => "Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat."
            ]
        ];
        return view('news.index', ['datas' => $data]);
    }
}
