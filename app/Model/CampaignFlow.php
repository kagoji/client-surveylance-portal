<?php

namespace App\Model;

use App\System;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class CampaignFlow extends Model
{
    
    protected $table='campaign_flow_question_tbl';
    protected $guarded = [];
    
    
    /**
     * campaignNodeInsert
     *
     * @param int $count
     * @return mixed
     */
    public static function branchNodeInsert($request,$campaign_id,$level,$branch,$levelQuestion_id)
    {
        
        
        try{

            $now = date('Y-m-d H:i:s');
            $CampaignFlow = new CampaignFlow();
            $Questionary = Question::find($levelQuestion_id);
            $CampaignFlow->conditional_question_id = $levelQuestion_id;
            $CampaignFlow->conditional_question_campaign_id = $campaign_id;
            $CampaignFlow->conditional_question_level = $level;
            
            //initialize
            $CampaignFlow->conditional_question_child = $branch;

            if($Questionary->answer_type !='text'){
                //option question
                for ($op = 1; $op <= 11; $op++) {
                    $options = 'question_option_' . $op;
                    $options_col = 'question_for_option_' . $op;
                    $options_name = 'name_of_option_' . $op;
                    if (isset($Questionary->$options) && !empty($Questionary->$options)) {
                        $branch_question = 'branch_question_' . $levelQuestion_id.'_'.$level.'_'.$branch.'_'.$op;
                        $branch_question_str = $request->$branch_question;

                        if(!empty($branch_question_str)){
                            $branch_question_arr = explode('_',$branch_question_str);
                            $branchQuestion_id = $branch_question_arr[0];
                            $nest_branch = 'nestSwitch_'.$levelQuestion_id.'_'.$level.'_'.$branch.'_'.$op;

                            $CampaignFlow->$options_col = $branchQuestion_id;
                            $CampaignFlow->$options_name = $Questionary->$options;

                            if($request->$nest_branch==1){
                                //call recursive
                                CampaignFlow::branchNodeInsert($request,$campaign_id,$level,$branch+1,$branchQuestion_id);
                                System::CustomLogWritter('eventlog','flow_design_log',"$levelQuestion_id:$op Sub branch $campaign_id,$level,$branch+1,$branchQuestion_id");
                            }else{
                                //leafnode insert
                                CampaignFlow::leafNodeInsert($campaign_id,$level,$branch+2,$branchQuestion_id);
                                System::CustomLogWritter('eventlog','flow_design_log',"$levelQuestion_id:$op leaf $campaign_id,$level,$branch+2,$branchQuestion_id");
                            }

                        }else{
                            //no question select in option
                            $CampaignFlow->$options_col = -1;
                            $CampaignFlow->$options_name = $Questionary->$options;
                        }
                    }
                }
            }else{
                $CampaignFlow->question_for_option_text = 1;
            }

            $CampaignFlow->conditional_question_status = 1;
            $CampaignFlow->conditional_question_created_by = Auth::user()->id;
            $CampaignFlow->created_at = $now;
            $CampaignFlow->updated_at = $now;
            $CampaignFlow->save();

        }catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return false;
        }

    }


    /**
     * leafNodeInsert
     *
     * @param int $count
     * @return mixed
     */
    public static function leafNodeInsert($campaign_id,$level,$branch,$levelQuestion_id)
    {
        try{
            $now = date('Y-m-d H:i:s');
            $Questionary = Question::find($levelQuestion_id);
            $CampaignFlow = new CampaignFlow();
            $CampaignFlow->conditional_question_id = $levelQuestion_id;
            $CampaignFlow->conditional_question_campaign_id = $campaign_id;
            $CampaignFlow->conditional_question_level = $level;
            $CampaignFlow->conditional_question_child = $branch;
            if($Questionary->answer_type !='text'){
                for ($op = 1; $op <= 11; $op++) {
                    $options = 'question_option_' . $op;
                    $options_col = 'question_for_option_' . $op;
                    $options_name = 'name_of_option_' . $op;
                    if (isset($Questionary->$options) && !empty($Questionary->$options)) {
                        $CampaignFlow->$options_col = -1;
                        $CampaignFlow->$options_name = $Questionary->$options;
                    }
                }
            }else{
                $CampaignFlow->question_for_option_text = 1;
            }
            
            $CampaignFlow->conditional_question_status = 1;
            $CampaignFlow->conditional_question_created_by = Auth::user()->id;
            $CampaignFlow->created_at = $now;
            $CampaignFlow->updated_at = $now;
            $CampaignFlow->save();

        }catch (\Exception $e) {

            $message = "Message : " . $e->getMessage() . ", File : " . $e->getFile() . ", Line : " . $e->getLine();
            System::ErrorLogWrite($message);
            return false;
        }
        

    }


}
