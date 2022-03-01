<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Model\Campaign;
use App\Repositories\Interfaces\campaignRepositoryInterface;
use App\Model\Category;
use Session;
use Auth;

class campaignController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct(campaignRepositoryInterface $campaignRepository)
    {
        session()->forget('url');
        Session::push('url','/campaign');
        $this->campaign = $campaignRepository;
    }

    public function index()
    {
        $campaigns = $this->campaign->getCampaignList();
        return view('pages/campaign/campaign',compact('campaigns'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categorys = Category::where('category_status',1)->get();
        return view('pages/campaign/create',compact('categorys'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validation = $this->campaign->campaignValidation($request);
        if($validation->fails()){
            return back()->withErrors($validation)->withInput();
        }
        $success = $this->campaign->saveCampaign($request);
        return redirect('/campaign')->with('success', 'Campaign Create Successfully!');
//        return back()->with('success', 'Campaign Create Successfully!');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id,Request $request)
    {
        $success = $this->campaign->activeCampaign($id,$request);
        return back()->with('success', 'Campaign Status Update Successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = Auth::user();
        $categorys = Category::where('category_status',1)->get();
        $campaign = Campaign::where('id',$id)->first();
        if($user->id != $campaign->campaign_requester_id){
            return back()->with('error', 'Invalid Campaign!');
        }
        return view('pages/campaign/edit',compact('categorys','campaign'));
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
        $validation = $this->campaign->campaignValidation($request);
        if($validation->fails()){
            return back()->withErrors($validation)->withInput();
        }
        $success = $this->campaign->updateCampaignDetail($request);
        return redirect('/campaign')->with('success', 'Campaign Updated Successfully!');
        return back()->with('success', 'Campaign Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $campaign = Campaign::find($id);
        $campaign->delete();
        return back()->with('success', 'Campaign Was Deleted Successfully!');
    }

    public function storeCampaign(Request $request)
    {
        $success = $this->campaign->saveCampaign($request);
        return $success;
    }
    public function searchCampaign(Request $request)
    {
        $campaigns = $this->campaign->getSelectedCampaignList($request);
        return view('pages/campaign/campaign',compact('campaigns'));
    }
}
