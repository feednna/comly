<?php

namespace App\Http\Controllers;
use App\Models\MenuItem;

use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menu = MenuItem::orderBy('sort')->get()->map(function($item) {
            return [
                'title' => $item->title,
                'link'  => $item->link,
            ];
        });

        return response()->json($menu);
    }
}
