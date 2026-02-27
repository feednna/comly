<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $address
 * @property string|null $whatsapp
 * @property string|null $telegram
 * @property string|null $company_name
 * @property string|null $inn
 * @property string|null $account
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactsPageItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactsPageItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactsPageItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactsPageItem whereAccount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactsPageItem whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactsPageItem whereCompanyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactsPageItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactsPageItem whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactsPageItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactsPageItem whereInn($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactsPageItem wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactsPageItem whereTelegram($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactsPageItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ContactsPageItem whereWhatsapp($value)
 * @mixin \Eloquent
 */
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
