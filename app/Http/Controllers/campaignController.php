<?php

namespace App\Http\Controllers;

use DB;
use Auth;
use Session;
use App\Model\Campaign;
use App\Model\Category;
use App\Model\Postcode;
use App\Model\Question;
use Illuminate\Http\Request;
use App\Repositories\questionRepository;
use App\Repositories\Interfaces\campaignRepositoryInterface;

class campaignController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct(campaignRepositoryInterface $campaignRepository,questionRepository $question)
    {
        session()->forget('url');
        Session::push('url','/campaign');
        $this->campaign = $campaignRepository;
        $this->question = $question;
    }

    public function index()
    {
        try{
            $campaigns = $this->campaign->getCampaignList();
            return view('pages/campaign/campaign',compact('campaigns'));
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        try{
            $categorys = Category::where('category_status',1)->get();
            $districts = DB::table('districts')->orderBy('district_name')->get();
            return view('pages/campaign/create',compact('categorys','districts'));
        }catch (\Exception $e) {
            
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try{
//            $district = DB::table('districts')->whereIn('id',$request->campaign_zone)->pluck('district_name')->toArray();

//            echo '<pre>';
////            print_r($district);
//            print_r($request->campaign_zone);
////            print_r(implode(",", $district));
//            exit;
            $validation = $this->campaign->campaignValidation($request);
            if($validation->fails()){
                return back()->withErrors($validation)->withInput();
            }
            //dd($request->all());
            $success = $this->campaign->saveCampaign($request);
            return redirect('/question/create?campaign_category='.$success->id)->with('success', 'Campaign Create Successfully!');
//            return redirect('/campaign')->with('success', 'Campaign Create Successfully!');
//        return back()->with('success', 'Campaign Create Successfully!');
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return redirect('/campaign/create')->with('error_msg', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id,Request $request)
    {
        try{
            $client = new \GuzzleHttp\Client(['base_uri' => 'https://cms.surveylancer.com/']);
            $res = $client->request('GET', '/portal-cache-clear');
            $body = $res->getBody();
            $success = $this->campaign->activeCampaign($id,$request);
            return back()->with('success', 'Campaign Status Update Successfully!');
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        try{
            $user = Auth::user();
            $categorys = Category::where('category_status',1)->get();
            $campaign = Campaign::where('id',$id)->first();
            $districts = DB::table('districts')->orderBy('district_name')->get();
            if($user->id != $campaign->campaign_requester_id){
                return back()->with('error_msg', 'Invalid Campaign!');
            }
            $postcodes = Postcode::all();
            return view('pages/campaign/edit',compact('categorys','campaign','districts','postcodes'));
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try{

//                        $district = DB::table('districts')->whereIn('id',$request->campaign_zone)->pluck('district_name')->toArray();

//            echo '<pre>';
//            print_r($district);
//            print_r($request->campaign_postcode);
//            print_r(implode(",", $district));
//            exit;





            $validation = $this->campaign->campaignValidation($request);
            if($validation->fails()){
                return back()->withErrors($validation)->withInput();
            }
            $success = $this->campaign->updateCampaignDetail($request);
            return redirect('/campaign')->with('success', 'Campaign Updated Successfully!');
            return back()->with('success', 'Campaign Updated Successfully!');
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        try{
            $campaign = Campaign::find($id);
            $campaign->delete();
            if (isset($campaign)){
                $question = Question::where('question_campaign_id',$id)->get();
                if(isset($question) && count($question)>0) {
                    $questionDelete = Question::where('question_campaign_id', $id)->delete();
                }
            }
            \App\Model\Campaign::SurveyPortalCacheClear();
            return back()->with('success', 'Campaign Was Deleted Successfully!');
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    public function campaignCreateType()
    {
        return view('pages.campaign.index');
    }

    public function storeCampaign(Request $request)
    {
        try{
//            echo '<pre>';
//            print_r($request->all());
//            exit;
            $success = $this->campaign->saveCampaign($request);
            if ($request->demo_question==1){
                session()->forget('last_campaign_id');
                Session::push('last_campaign_id',$success->id);
                $demo_question_list_store = DB::table('demo_question_tbl')->where('question_category',$request->campaign_category)->get();
                $save_question = $this->question->saveBatchQuestion($demo_question_list_store,$success->id,$success->campaign_name);
            }
            return $success;
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }
    public function searchCampaign(Request $request)
    {
        try{
            $campaigns = $this->campaign->getSelectedCampaignList($request);
            return view('pages/campaign/campaign',compact('campaigns'));
        }catch (\Exception $e) {
            //dd($e->getMessage());
            $message = "Message : ".$e->getMessage().", File : ".$e->getFile().", Line : ".$e->getLine();
            \App\System::ErrorLogWrite($message);
            return ['status' => false, 'message' => 'Something wrong!!!'];
        }
    }

    public function demoQuestionModal($id){
//        echo $id;

        $demo_question_list = DB::table('question_tbl')->where('question_campaign_id',$id)->get();


//        echo '<pre>';
//        print_r($demo_question_list);exit;

        return view('pages/campaign/question_list_modal',compact('demo_question_list'));


    }

    public function getZipCodeByDistrictbk(Request $request)
    {

        try {


            $district_list = [];

            if ($request->district) {
                $district_list = explode(',', $request->district);
            }

            $items = Postcode::whereIn('district_name', $district_list)->get();

            ?>

            <div class="form-group formBox">
                <label class=" col-form-label" for="campaign_postcode"> Police Station </label>
                <div class="formInput">
                    <!--<select name="campaign_postcode[]" id="campaign_postcode"  class="form-control" multiple>


                        <?php /*
                            if(count($items)>0){
                            foreach ($items as $item) { */?>
                                <option value="<?php /*echo $item->postCode; */?>"><?php /*echo ucfirst($item->postOffice).'('.$item->postCode.')'; */?></option>
                        <?php /*}
                            } */?>

                    </select>-->
                    <select name="campaign_postcode[]" class="form-control " id="campaign_postcode" multiple multiselect-search='true' multiselect-select-all='true' multiselect-max-items='1'>
                        <?php
                        if(count($items)>0){
                            foreach ($items as $item) { ?>
                                <option value="<?php echo $item->postCode; ?>"><?php echo ucfirst($item->postOffice).'('.$item->postCode.')'; ?></option>
                            <?php }
                        } ?>
                    </select>
                </div>
            </div>

            <?php


        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }

    public function getZipCodeByDistrict(Request $request)
    {

        try {


            $district_list = [];

            if ($request->district) {
                $district_list = explode(',', $request->district);
            }

            $items = Postcode::whereIn('district_name', $district_list)->get();
//            $option_array = array();


         /*   */?><!--

             <?php
/*                        if(count($items)>0){
                            foreach ($items as $item) { */?>
                                <?php /*$ops = '<option value="'.$item->postCode.'">'.ucfirst($item->postOffice).'('.$item->postCode.')</option>';
                                array_push($option_array,$ops);*/?>
                            <?php /*}

                        } */?>

            --><?php
/*
            return $items;*/


            return view('pages/campaign/post_office',compact('items'));


        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }
}
