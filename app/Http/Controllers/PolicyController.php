<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class PolicyController extends Controller
{
    public function index()
    {
        $groupTag = [
            //
        ];
        return Inertia::render('policy/index', [
            'groupTag' => $groupTag
        ]);
    }
}
