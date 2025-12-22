<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FooterContact;

class FooterContactController extends Controller
{
    public function index()
    {
        $contacts = FooterContact::orderBy('sort')->get()->map(function($contact) {
            return [
                'email' => $contact->email,
                'phone' => $contact->phone,
            ];
        });

        return response()->json($contacts);
    }}
