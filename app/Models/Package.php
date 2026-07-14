<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $primaryKey = 'id';
    //  /**
    //  * The table associated with the model.
    //  *
    //  * @var string
    //  */
    // protected $table = 'packages';
    protected $fillable = [
        'type_package',
        'received_in',
        'processed_by_employee_id',
        'status_id',
        'sender_first_name',
        'sender_last_name',
        'sender_phone_number',
        'receipent_first_name',
        'receipent_last_name',
        'receipent_phone_number',
        'delivery_address',
        'zip_code',
        'is_office_delivery_address',
        'price_package',
        'price_logistic_service'
    ];
    public function statusid()
    {
        return $this->belongsTo('App\Status', 'id');
    }

public function processed_by_employee_id()
    {
        return $this->belongsTo('App\User', 'id');
    }
        // public function senderUser()
    // {
    //     return $this->belongsTo(User::class);
    // }
    // public function receipentUser()
    // {
    //     return $this->belongsTo(User::class);
    // }

}
