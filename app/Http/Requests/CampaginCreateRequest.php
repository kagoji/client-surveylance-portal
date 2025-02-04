<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CampaginCreateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'campaign_title' => 'required',
            'campaign_category' => 'required',
            'campaign_start_date' => 'required',
            'campaign_end_date' => 'required',
            'campaign_num_of_days' => 'required',
            'campaign_total_cost' => 'required',
            'campaign_for' => 'required',
            'campaign_target_user' => 'required',
            //'is_login_required' => 'required',
            'is_login_required' => 'required',
            'campaign_zone' => ['required_if:is_login_required,1', 'array', 'min:1'],
            'campaign_zone.*' => ['required'], // Ensures each array item is not empty
            'campaign_postcode' => ['required_if:is_login_required,1', 'array', 'min:1'],
            'campaign_postcode.*' => ['required'] // Ensures each array item is not empty
        ];
    }

    /**
     * Custom message for validation
     *
     * @return array
     */
    public function messages()
    {
        return [
            'campaign_title.required' => "Campaign Title is Required",
                'campaign_category.required' => "Campaign Category is Required",
                'campaign_start_date.required' => "Campaign Start Date is Required",
                'campaign_end_date.required' => "Campaign End Date is Required",
                'campaign_num_of_days.required' => "Campaign Num Of Days is Required",
                'campaign_total_cost.required' => "Campaign Total Cost is Required",
                'campaign_for.required' => "Campaign For is Required",
                'campaign_target_user.required' => "Campaign Total Target User is Required",
                'is_login_required.required' => "Campaign Login Status is Required",
        ];
    }
}
