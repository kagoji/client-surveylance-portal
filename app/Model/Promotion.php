<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Model\Campaign;

class Promotion extends Model
{
    protected $table='client_promotion_plan_tbl';

    protected $fillable = [
        'plan_client_user_id',
        'plan_campaign_id',
        'plan_campaign_name',
        'plan_type',
        'plan_target_user',
        'plan_channel',
        'plan_target_sms',
        'plan_target_email',
        'plan_target_gender',
        'plan_target_aged_group',
        'plan_target_location',
        'plan_target_profession',
        'plan_target_sms_cost',
        'plan_target_email_cost',
        'plan_target_subtotal_cost',
        'plan_target_service_cost',
        'plan_target_grand_total_cost',
        'plan_paymnet_channel',
        'plan_paymnet_status',
        'plan_status'
    ];

    public static function getCampaignName($id)
    {
        $data = Campaign::where('id',$id)->first();
        return $data->campaign_name;
    }
}
