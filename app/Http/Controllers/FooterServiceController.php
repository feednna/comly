<?php

namespace App\Http\Controllers;

use App\Models\FooterService;
use Illuminate\Http\Request;

class FooterServiceController extends Controller
{
    public function index()
    {
        $services = FooterService::orderBy('sort')
            ->get(['title', 'link', 'disabled'])
            ->map(function ($item) {
                return [
                    'title' => $item->title,
                    'link' => $item->link,
                    'disabled' => $item->disabled,
                ];
            });

        return response()->json($services);
    }
}
