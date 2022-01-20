<?php
/**
 * Created by PhpStorm.
 * User: Anupam
 * Date: 1/4/2022
 * Time: 5:03 PM
 */

namespace App\Repositories\Interfaces;

interface userRepositoryInterface{
    public function userValidation($request);
    public function userSave($request);
}
