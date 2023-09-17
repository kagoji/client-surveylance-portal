<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use App\Model\Category;

class Campaign extends Model
{
    
    protected $table='campaign_tbl';

    protected $fillable = [
        'campaign_name',
        'campaign_name_slug',
        'campaign_category',
        'campaign_title',
        'campaign_requester_name',
        'campaign_requester_id',
        'campaign_requester_mobile',
        'campaign_create_date',
        'campaign_start_date',
        'campaign_end_date',
        'campaign_num_of_days',
        'campaign_unique_code',
        'campaign_total_cost',
        'campaign_total_cost_paid',
        'campaign_cost_for_surveyer',
        'campaign_prize_amount',
        'campaign_physical_prize',
        'campaign_zone',
        'campaign_postcode',
        'campaign_total_num_of_zone',
        'campaign_image',
        'campaign_description',
        'campaign_for',
        'campaign_published_status',
        'campaign_payment_status',
        'campaign_status',
        'campaign_is_in_general',
        'campaign_target_user',
        'is_disclose',
        'is_paid_campaign',
        'is_kiosk',
        'answer_editable',
        'target_user_type',
        'is_conditional_question',
        'is_hidden_campaign',
        'campaign_created_by',
        'campaign_updated_by'
    ];

    public function getCategory() {
        return $this->hasOne(Category::class,'id','campaign_category');
    }

    /**
     * get all content.
     *
     * @param int $count
     * @return mixed
     */
    public static function getAllContent($count)
    {
        $data = Campaign::where('campaign_status',1)
            ->orderBy('id','desc')
            ->paginate($count);
        return $data;
    }

    /**
     * get all paid Campaign.
     *
     * @param int $count
     * @return mixed
     */
    public static function getAllPaidCampaign()
    {
        $data = Campaign::where('is_paid_campaign',1)
            ->orderBy('id','desc')
            ->get();
        return $data;
    }

    /********************************************
    ## SurveyPortalCacheClear
     *********************************************/
    public static function SurveyPortalCacheClear(){

        try{

            $url = "https://surveylancer.com/clear-cache";
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            $htmlText = curl_exec($ch);
            curl_close($ch);

            $message = $url.' | API Response '.trim($htmlText);
            \App\System::CustomLogWritter("cacheClear","cache_clear_log",$message);
            return trim($htmlText);

        }catch(\Exception $e){

            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return 0;
        }

    }

}
