<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


//Route::get('/', function () {
//    return view('dashboard');
//});

    // Route::get('/welcome', function () {
    //     return view('pages/welcome_user');
    // });


//     Route::get('/cash-clr', function () {

//         $client = new \GuzzleHttp\Client(['base_uri' => 'http://127.0.0.1:8000/']);
//         $client = new \GuzzleHttp\Client(['base_uri' => 'https://surveylancer.com/']);
//         $res = $client->request('GET', '/portal-cache-clear');
//         return $res->getBody();


//         $client = new \GuzzleHttp\Client();
//         $response = $client->get('https://surveylancer.com/portal-cache-clear');
// //        https://surveylancer.com/portal-cache-clear
//         return $response;
//     });
    // Route::get('/signup', function () {
    //     return view('pages/signup');
    // });
    Route::post('/login-submit', 'userLoginController@login')->name('user-login-submit');
    Route::get('logout', 'userLoginController@logout');
//    Route::get('/admin-login', 'userLoginController@adminUser')->name('admin-login');
//    Route::get('/', 'userRegistrationController@registrationUser')->name('/')->middleware(['check_url']);
    Route::get('/', 'Auth\LoginController@showLoginForm')->name('login')->middleware(['check_url']);
    //Route::get('/', 'userRegistrationController@registrationUser')->name('/')->middleware(['check_url']);
    Route::get('/user-registration', 'userRegistrationController@RegistarUserView')->name('user-registration');
    Route::post('/user-insert', 'userRegistrationController@saveRegistarUser')->name('user-insert');
    Route::get('/user-otp/{mobile}', 'userRegistrationController@userOtp')->name('user-otp');
    Route::get('/otp', 'userRegistrationController@otp')->name('otp');
    Route::get('/resent-otp', 'userRegistrationController@resentOtp')->name('resend-otp');
    Route::get('/resend-register-otp', 'userRegistrationController@resendRegisterOtp')->name('resend-register-otp');
    Route::get('/resend-profile-otp', 'userRegistrationController@resendProfileOtp')->name('resend-profile-otp');
    Route::post('/otp-verify', 'userRegistrationController@otpVarify')->name('otp-verify');
    Route::get('/otp-time-review', 'userRegistrationController@OtpTimeReview')->name('otp-time-review');
    Route::get('/otp-time-count', 'userRegistrationController@OtpTimeCount')->name('otp-time-count');
    //Route::get('/registration-user', 'userRegistrationController@registrationUser')->name('registration-user');
    Route::get('/forget-password', 'userRegistrationController@forgetPassword')->name('forget-password');
    Route::post('/forget-password-otp', 'userRegistrationController@passwordOtp')->name('forget-password-otp');
    Route::post('/password-otp-verify', 'userRegistrationController@passwordOtpVarify')->name('password-otp-verify');
    Route::get('/forget-password-update', 'userRegistrationController@forgetPasswordUpdate')->name('forget-password-update');
    Route::post('/update-password-submit', 'userRegistrationController@updatePasswordSubmit')->name('update-password-submit');


Auth::routes();

Route::group(['middleware' => ['auth']], function() {
//    Route::get('/home', 'HomeController@index')->name('home');
    Route::get('/home', function () {
        return view('dashboard');
    });
    //Dashboard

    Route::get('/dashboard', 'dashboardController@index')->name('view-profile');

    //user
    // Route::get('/welcome', 'userRegistrationController@welcome')->name('/welcome');
    Route::get('/view-profile', 'userRegistrationController@viewProfile')->name('view-profile');
    Route::get('/edit-profile/{id}', 'userRegistrationController@editProfile')->name('edit-profile');
    Route::get('/change-password', 'userRegistrationController@changePassword')->name('change-password');
    Route::post('/update-password', 'userRegistrationController@UpdatePassword')->name('update-password');
    Route::post('/profile-update', 'userRegistrationController@updateProfile')->name('profile-update');
    Route::get('/survey', 'surveyController@survey')->name('survey');
    Route::post('/privacy-profile-update', 'userRegistrationController@updatePrivacyProfile')->name('privacy-profile-update');
    Route::get('/privacy-profile-otp/{mob}', 'userRegistrationController@privacyProfileOtp')->name('privacy-profile-otp');
    Route::post('/submit-privacy-profile-update', 'userRegistrationController@submitUpdatePrivacyProfile')->name('submit-privacy-profile-update');


    //campaign
    /* Route::resource('/campaign', 'campaignController')->name('*','/campaign');
    //Route::get('/campaign-create', 'campaignController@campaignCreateType')->name('campaign-create');
    //Route::post('/campaign-store', 'campaignController@storeCampaign')->name('campaign-store');
    Route::get('/campaign-search', 'campaignController@searchCampaign')->name('campaign-search');
    */
    Route::get('/view-question-modal/{id}', 'campaignController@demoQuestionModal')->name('view-question-modal');

    Route::get('/campaign/excel/{campaign_id}',array('as'=>'Campaign Excel' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@CampaignExcelReport'));
    ##Postcode for Campaign
    Route::get('/get-zip-code-by-district/{district}','campaignController@getZipCodeByDistrict');

    


    //question
    Route::resource('/question', 'questionController')->name('*','question');
    Route::post('/text_question_store', 'questionController@textQuestionstore')->name('text_question_storesearch-question');
    Route::get('/question-edit/{id}', 'questionController@questionEdit')->name('question-edit');
    Route::post('/question_update', 'questionController@questionUpdate')->name('question_update');
    Route::get('/question-create', 'questionController@questionCreateType')->name('question-create');
    Route::get('/question-campaign', 'questionController@questionCampaign')->name('question-campaign');
    Route::get('/publish-question', 'questionController@publishQuestion')->name('publish-question');
    Route::get('/search-question', 'questionController@searchQuestion')->name('search-question');
    Route::get('/campaign-question-list/campaign/{id}', 'questionController@campaignQuestion')->name('question-edit');

    // conditional-question
    Route::get('/conditional-question', 'questionController@conditionalQuestion')->name('conditional-question');
    #Create
    Route::get('/conditional/question/create/{campaign_id}/{question_id}','questionController@conditionalQuestionCreate')->name('conditional/question/create');
    #Store
    Route::post('/conditional/question/save','questionController@conditionalQuestionStore');

    Route::get('/search-conditional-question', 'questionController@searchConditionalQuestion')->name('search-question');
    #Edit
    Route::get('/conditional/question/edit/id-{id}/{campaign_id}/{question_id}','questionController@conditionalQuestionEdit')->name('/conditional/question/edit/id-');
    #Update
    Route::post('/conditional/question/update/id-{id}/{campaign_id}/{question_id}','questionController@conditionalQuestionUpdate');
    #ChangeStatus
    Route::get('/conditional/question/change/status/{id}/{status}','questionController@ChangePublishStatus');
    #Delete
    Route::get('/conditional/question/delete/id-{id}','questionController@conditionalQuestionDelete');
    #ajax tree view
    Route::get('/conditional/question/treeView','questionController@ajaxGetTreeView');






    //report
    Route::get('/question-report', 'QuestionAnswerController@getQuestionReport')->name('campaign-create');
    Route::get('/admin/campaign/participate/countdown',array('as'=>'Campaign Survey Countdown' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@getAllContentCountdown'));
    Route::get('/question/campaign/participate/countdown',array('as'=>'Campaign Survey Countdown' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@getAllQuestionContentCountdown'));
    Route::get('text/answer/{campaign_id}/{question_id}',array('as'=>'Campaign Survey Text Answer' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@getAllTextAnswer'));
    Route::get('audio/answer/{campaign_id}/{question_id}',array('as'=>'Campaign Survey Audio Answer' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@getAllAudioAnswer'));
    Route::get('/corelation/report',array('as'=>'Corelation Report' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@CorelationReport'));
    Route::get('/corelation/report/excel',array('as'=>'Corelation Excel Report' , 'desc'=>'export excel', 'uses' =>'AnalyticReportController@CorelationReportExcel'));
    Route::get('/corelation/user/details/{campaign_id}/{question_id}/{option}/{independent_question}/{independent_option}',array('as'=>'Corelation Wise Participate' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@CorelationUserDetails'));
    Route::get('/ajax/get/answer/by/question-{question_id}',array('as'=>'Answer List' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@AjaxGetAnswer'));
    Route::get('/ajax/get/question/by/campaign-{campaign_id}',array('as'=>'Question List' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@AjaxGetQuestion'));
    Route::get('/nps/report',array('as'=>'NPS Report' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@NpsReport'));
    Route::get('/ces/report',array('as'=>'CES Report' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@CesReport'));
    Route::get('/csat/report',array('as'=>'CSAT Report' , 'desc'=>'entry & edit', 'uses' =>'AnalyticReportController@CsatReport'));
    Route::get('/all/admin/campaign/participate/question-{question_id}/{option}',array('as'=>'Campaign Wise Participate Count' , 'desc'=>'entry & edit', 'uses' =>'QuestionAnswerController@getCategoryPercentForSingleQuestionAnswer'));

    //template
    /*Route::get('/template', 'categoryController@index')->name('campaign-create');
    Route::get('/demo-question-view/{id}', 'categoryController@demoQuestion')->name('edit-profile');
    Route::get('/demo-question-modal/{id}', 'categoryController@demoQuestionModal')->name('demo-question-modal');
    Route::get('/demo-campaign-modal', 'demoCampaignController@demoCampaignModal')->name('edit-profile');
    Route::get('/demo-survey-question-modal/{id}', 'demoCampaignController@demoQuestionModal')->name('demo-survey-question-modal');
    */
    //demo campaign
    Route::get('/demo-campaign-create', 'demoCampaignController@create')->name('demo-campaign-create');
    Route::post('/demo-campaign-store', 'demoCampaignController@store')->name('demo-campaign-store');
    Route::get('/demo-question-create', 'demoCampaignController@store_questions')->name('demo-question-create');
    Route::get('/demo-question-list', 'demoCampaignController@demo_question')->name('demo-question-list');
    Route::get('/demo-question-discourage', 'demoQuestionController@discourage')->name('demo-question-discourage');
    Route::get('/demo-question-publish', 'demoQuestionController@publish')->name('demo-question-publish');
    Route::resource('/demo-question', 'demoQuestionController')->name('*','demo-question');
    Route::get('/demo-question-create-modal', 'demoQuestionController@demoQuestionCreate')->name('demo-question');

    //Promotion Plane
    Route::get('/promotion', 'promotionPlaneController@index')->name('promotion');
    Route::get('/broadcast', 'promotionPlaneController@broadcast')->name('broadcast');
    Route::get('/purchase-opinion', 'promotionPlaneController@purchaseOpinion')->name('purchase-opinion');
    Route::get('/promotion-view', 'promotionPlaneController@viewPromotion')->name('purchase-opinion');
    Route::get('/promotion-print-view/{id}', 'promotionPlaneController@viewPromotionPrint')->name('promotion-print-view');
    Route::get('/promotion-pdf-detail/{id}', 'promotionPlaneController@generatePDF')->name('generate-pdf');
    Route::post('/purchase-opinion-store', 'promotionPlaneController@storePurchaseOpinion')->name('purchase-opinion-store');
    Route::post('/purchase-broadcast-store', 'promotionPlaneController@storePurchaseBroadcast')->name('purchase-broadcast-store');
    Route::delete('/promotion-delete/{id}', 'promotionPlaneController@promotionDelete')->name('promotion-delete');


    ####################### V2   #################################
    #CampaignLanding Page
    Route::get('/campaign', 'CampaignV2Controller@index')->name('campaign');
    
    #Campaign Question Modal
    Route::get('/campaign/view-question-modal/{id}/ajax', 'CampaignV2Controller@campaignQuestionModal')->name('campaign-view-question-modal');
    
    #Campaigncreate Option Page
    Route::get('/campaign-create', 'CampaignV2Controller@campaignCreatOptionPage')->name('campaign-create');


    #CampaignEdit Page
    Route::get('/campaign/{campaign_id}/edit', 'CampaignV2Controller@campaignEditPage')->name('campaign-edit');
    Route::post('/campaign/{campaign_id}/edit', 'CampaignV2Controller@campaignUpdateStore')->name('campaign-edit');

    #CampaignPublish Status change
    Route::get('/campaign/{campaign_id}/publish-status/{status}', 'CampaignV2Controller@campaignPublishStatusChange')->name('campaign-status-change');

    Route::get('/campaign-build', 'CampaignV2Controller@campaignCreate')->name('campaign-build');
    Route::post('/campaign-build', 'CampaignV2Controller@campaignStore')->name('campaign-build');
    Route::get('/campaign-build/{campaign_id}/question/add', 'CampaignV2Controller@campaignQuestionCreate')->name('campaign-question-create');
    Route::post('/campaign-build/{campaign_id}/question/add', 'CampaignV2Controller@campaignQuestionStore')->name('campaign-question-create');
    Route::get('/campaign-build/{campaign_id}/question/list', 'CampaignV2Controller@campaignQuestionList')->name('campaign-question-list');

    Route::get('/campaign-build/{campaign_id}/question/{question_id}/edit', 'CampaignV2Controller@campaignQuestionEdit')->name('campaign-question-edit');
    Route::post('/campaign-build/{campaign_id}/question/{question_id}/edit', 'CampaignV2Controller@campaignQuestionUpdate')->name('campaign-question-update');
    Route::post('/campaign-build/{campaign_id}/question/{question_id}/delete', 'CampaignV2Controller@campaignQuestionDelete')->name('campaign-question-delete');

    #Tempalte import
    Route::get('/campaign-build/{campaign_id}/template/import', 'CampaignV2Controller@questionTempalteStoreInCampaign')->name('campaign-question-template-store');

    #Flow-design
    Route::get('/campaign-build/{campaign_id}/flow-design', 'CampaignV2Controller@generateCampaignDesing')->name('campaign-flow-design');
    Route::post('/campaign-build/{campaign_id}/flow-design', 'CampaignV2Controller@designCampaignFlowSubmit')->name('campaign-flow-design-submit');

    Route::get('/campaign-build/{campaign_id}/{question_id}/{level}/{branch}/{option}/question', 'CampaignV2Controller@generateBranchingOption')->name('campaign-designing-ajax');

    #Treeview
    Route::get('/campaign-build/{campaign_id}/tree-view', 'CampaignV2Controller@generateCampaignTreeview')->name('campaign-build-tree-view');
    Route::get('/campaign-build/{campaign_id}/tree-view/ajax', 'CampaignV2Controller@generateCampaignTreeAjaxview')->name('campaign-build-tree-view-ajax');


    //Generalize with branch question $campaign_id,$question_id,$level,$branch,$option
    // Route::get('/campaign-designing-by-question', 'DesignCampaignController@generateCampaignDesing')->name('campaign-designing');
    // Route::post('/campaign-designing-by-question', 'DesignCampaignController@designCampaignFlowSubmit')->name('campaign-designing-submit');
    // Route::get('/campaign-design/{campaign_id}/{question_id}/{level}/{branch}/{option}/question', 'DesignCampaignController@generateBranchingOption')->name('campaign-designing');
    // Route::get('/campaign-design/{campaign_id}/tree-view', 'DesignCampaignController@generateCampaignTreeview')->name('campaign-tree-view');
    // Route::get('/campaign-design/{campaign_id}/tree-view/ajax', 'DesignCampaignController@generateCampaignTreeAjaxview')->name('campaign-tree-view');

    //Tempalte to campaign
    Route::get('/template', 'CampaignV2Controller@DemoQuestionTempaltePage')->name('campaign-demo-template');
    Route::get('/template-question-modal/{category_id}', 'CampaignV2Controller@DemoQuestionModalAjax')->name('template-question-modal-ajax');

});


Route::get('/user-remove',function(){

    try {
        if(!empty($_GET['mobile'])){

            $mobile = $_GET['mobile'];
            $users= \DB::table('users')->where('user_mobile', $mobile)->delete();
            $participate_tbl= \DB::table('participate_tbl')->where('participate_mobile', $mobile)->delete();
            $surveyer_tbl= \DB::table('surveyer_tbl')->where('surveyer_mobile', $mobile)->delete();
            $campaign_participate_tbl= \DB::table('campaign_participate_tbl')->where('campaign_participate_mobile', $mobile)->delete();
            $campaign_participate_tbl= \DB::table('campaign_participate_tbl')->where('campaign_participate_surveyer_mobile', $mobile)->delete();
            $earn_paid_tbl= \DB::table('earn_paid_tbl')->where('earn_paid_surveyer_mobile', $mobile)->delete();
            $earn_paid_tbl= \DB::table('earn_paid_tbl')->where('earn_paid_participate_mobile', $mobile)->delete();
            $question_answer_tbl= \DB::table('question_answer_tbl')->where('answer_participate_mobile', $mobile)->delete();
            $surveyer_assign_tbl= \DB::table('surveyer_assign_tbl')->where('assign_surveyer_mobile', $mobile)->delete();
            echo "Deleted successfully";
            exit;

            return redirect()->back()->with('message',"Profile deleted successfully");
        }
        return redirect()->back()->with('errormessage',"Please provide valid mobile number");

    } catch (\Exception $e) {
        $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
        return redirect()->back()->with('errormessage',"Something is wrong!");
    }


});

