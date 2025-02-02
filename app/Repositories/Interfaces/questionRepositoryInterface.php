<?php
/**
 * Created by PhpStorm.
 * User: Anupam
 * Date: 1/17/2022
 * Time: 4:08 PM
 */

namespace App\Repositories\Interfaces;


interface questionRepositoryInterface
{
    public function getCampaignQuestionListByCampaign($campaign);
    public function importBatchQuestionFromTempalte($campaign_id,$question_category);
    public function importCampaignFlow($campaign_id);
    public function publishQuestionByCampaign($campaign_id);
}
