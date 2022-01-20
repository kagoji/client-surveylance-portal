<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $table='clients';

    protected $fillable = [
        'client_name',
        'client_name_slug',
        'client_email',
        'client_mobile',
        'client_join_date',
        'client_district',
        'client_address',
        'client_post_code',
        'client_nid',
        'client_zone',
        'client_profile_image',
        'client_total_participate',
        'client_total_success_participate',
        'client_total_earn',
        'client_total_paid',
        'client_status',
        'client_created_by',
        'client_updated_by'
    ];
}
