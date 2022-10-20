<?php
/**
 * Created by PhpStorm.
 * User: Anupam
 * Date: 1/4/2022
 * Time: 5:03 PM
 */

namespace App\Repositories\Interfaces;

interface promotionRepositoryInterface{
    public function savePromotionOpinion($request);
    public function savePromotionBroadcast($request);
    public function getAllPromotion();
}
