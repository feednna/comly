<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactsPageItem extends Model
{
    use HasFactory;

    protected $table = 'contacts_page_items';

    protected $fillable = [
        'email',
        'phone',
        'address',
        'whatsapp',
        'telegram',
        'company_name',
        'inn',
        'account',
    ];
}
