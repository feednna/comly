<?php

namespace App\Http\Controllers;

use App\Models\ContactsPageItem;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ContactsController extends Controller
{
    public function index()
    {
        // Берем первую запись с контактами
        $contact = ContactsPageItem::first();

        // Если записей нет, можно задать дефолтные значения
        if (!$contact) {
            $contact = (object)[
                'email' => $contact->email,
                'phone' => $contact->phone,
                'address' => $contact->address,
                'whatsapp' => $contact->whatsapp,
                'telegram' => $contact->telegram,
                'company_name' => $contact->company_name,
                'inn' => $contact->inn,
                'account' => $contact->account,
            ];
        }

        return Inertia::render('contacts/index', [
            'contact' => $contact
        ]);
    }
}
