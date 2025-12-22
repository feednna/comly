<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class CaseController extends Controller
{
    public function index()
    {
        $groupTag = [
            //
        ];
        return Inertia::render('cases/case-detail', [
            'groupTag' => $groupTag
        ]);
    }
}
