<?php
/**
 * Created by PhpStorm.
 * User: Anupam
 * Date: 1/10/2022
 * Time: 1:58 PM
 */

namespace App\Repositories\Interfaces;


interface campaignRepositoryInterface
{
    public function campaignValidation($request);
    public function saveCampaign($request);
    public function getCampaignList();
    public function getCampaignDropdownList();
    public function updateCampaignDetail($request);
    public function activeCampaign($id,$request);
    public function getSelectedCampaignList($request);
}
