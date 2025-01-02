<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::group(['prefix' => 'app/v1','middleware' => ['api']], function() {
    #GetSurveyCampaignQuestion
    Route::get('/survey/campaign-{campaign_id}/question', array('as'=>'Survey Campaign Question', 'uses'=>'Api\SurveyAppCommonApiControllerV2@appSurveyCampaignQuestion'));
    Route::post('/survey/campaign-{campaign_id}/question/answer', array('as'=>'Survey Campaign Question Answer', 'uses'=>'Api\SurveyAppCommonApiControllerV2@appSurveyCampaignQuestionAnswerSubmit'));
    Route::post('/survey/audio/question', array('as'=>'Survey Campaign Audio Question', 'uses'=>'Api\SurveyAppCommonApiController@appSurveyCampaignAudioQuestionAnswerSubmit'));

});


