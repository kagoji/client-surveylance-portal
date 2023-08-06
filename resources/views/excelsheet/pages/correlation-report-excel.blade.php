<!DOCTYPE html>
<html xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office"
  xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv=Content-Type content="text/html; charset=windows-1252">
    <meta name=ProgId content=Excel.Sheet>
    <meta name=Generator content="Microsoft Excel 15">
    <title>Document</title>
</head>

<body>
    <?php
        $campaign_info = $data['campaign_info'];
        $question_info = $data['question_info'];
        $compare_question_info = $data['compare_question_info'];
        $question_summery = $data['question_summery'];
    ?>

    <table class="table bestcrickterTable" cellpadding="0" cellspacing="0" style="width: 511px; margin-bottom: 40px;">
        <tr>
            <th colspan="3" ></th>
        </tr>
        <tr>
            <th colspan="3" style="
                    padding-top: 1px;
                    padding-right: 1px;
                    padding-left: 1px;
                    color: black;
                    font-size: 11.0pt;
                    font-weight: 400;
                    font-style: normal;
                    text-decoration: none;
                    font-family: Calibri, sans-serif;
                    text-align: general;
                    vertical-align: bottom;
                    border: none;
                    white-space: nowrap;
                    color: #9C6500;
                    font-size: 12.0pt;
                    font-weight: 700;
                    text-align: center;
                    vertical-align: middle;
                    border-top: .5pt solid windowtext;
                    border-right: none;
                    border-bottom: none;
                    border-left: .5pt solid windowtext;
                    background: #FFEB9C;
                    border-right: .5pt solid black;
                ">Search Detail</th>
        </tr>

        <tr>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: none;
                border-bottom: none;
                width: 300px;
                border-left: .5pt solid windowtext;">
                Campaign Name
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                ">
                {{isset($campaign_info->campaign_title)? $campaign_info->campaign_title : ''}}
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: .5pt solid windowtext;
                border-bottom: none;
                width: 108px;
                border-left: none;">&nbsp;</td>
        </tr>
        <tr>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: none;
                border-bottom: none;
                width: 300px;
                border-left: .5pt solid windowtext;">
                Main Question
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                ">
                {{isset($question_info->question_title)? $question_info->question_title : ''}}
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: .5pt solid windowtext;
                border-bottom: none;
                width: 108px;
                border-left: none;">&nbsp;</td>
        </tr>
        <tr>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: none;
                border-bottom: none;
                width: 300px;
                border-left: .5pt solid windowtext;">
                <b><u>Main Question Answer </u></b>
            </td>
            <td style="
                color: black;
                font-size: 14px;
                font-family: Calibri, sans-serif;
                vertical-align: middle;
                border: none;
                white-space: nowrap;                
                font-weight: 400;
                text-align:  right;
                border-top: none;
                border-right: none;
                border-bottom: none;
                padding: 5px 20px;
                ">
                {{isset($_GET['search_answer'])? $_GET['search_answer'] : ''}}
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: .5pt solid windowtext;
                border-bottom: none;
                width: 108px;
                border-left: none;">&nbsp;</td>
        </tr>
        <tr>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: none;
                border-bottom: none;
                width: 300px;
                border-left: .5pt solid windowtext;">
                Compare Question
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                ">
                {{isset($compare_question_info->question_title)? $compare_question_info->question_title : ''}}
            </td>
            <td style="
                padding-top: 1px;
                padding-right: 1px;
                padding-left: 1px;
                color: black;
                font-size: 11.0pt;
                font-weight: 400;
                font-style: normal;
                text-decoration: none;
                font-family: Calibri, sans-serif;
                vertical-align: bottom;
                border: none;
                white-space: nowrap;
                text-align: right;
                border-top: none;
                border-right: .5pt solid windowtext;
                border-bottom: none;
                width: 108px;
                border-left: none;">&nbsp;</td>
        </tr>
    </table>


    <table cellpadding="0" cellspacing="0" style="width: 511px;" class="table QuestionnaireTable">
        <tr>
            <th colspan="3" ></th>
        </tr>
        <tr>
            <th colspan="3" style="
                    padding-top: 1px;
                    padding-right: 1px;
                    padding-left: 1px;
                    color: black;
                    font-size: 11.0pt;
                    font-weight: 400;
                    font-style: normal;
                    text-decoration: none;
                    font-family: Calibri, sans-serif;
                    text-align: general;
                    vertical-align: bottom;
                    border: none;
                    white-space: nowrap;
                    color: #9C6500;
                    font-size: 12.0pt;
                    font-weight: 700;
                    text-align: center;
                    vertical-align: middle;
                    border-top: .5pt solid windowtext;
                    border-right: none;
                    border-bottom: none;
                    border-left: .5pt solid windowtext;
                    background: #FFEB9C;
                    border-right: .5pt solid black;
                ">Correlation Answer Report</th>
        </tr>
        <tr>
            <th class="hidden-xs">Sl</th>
            <th>Option</th>
            <th>Answered
            <!-- ({{isset($question_summery['total_check_content'])? $question_summery['total_check_content'] : ''}}) -->
            </th>
        </tr>

                @if(isset($question_summery['question_option_1']) && !empty($question_summery['question_option_1']))

                    <tr>
                        <td class="hidden-xs">1</td>
                        <td>
                                {{isset($question_summery['question_option_1'])? $question_summery['question_option_1'] : ''}}
                        </td>
                        <td>{{isset($question_summery['question_answer_option_1'])? $question_summery['question_answer_option_1'] : ''}}</td>

                    </tr>

                @endif

                @if(isset($question_summery['question_option_2']) && !empty($question_summery['question_option_2']))

                    <tr>
                        <td class="hidden-xs">2</td>
                        <td>
                                {{isset($question_summery['question_option_2'])? $question_summery['question_option_2'] : ''}}
                        </td>
                        <td>{{isset($question_summery['question_answer_option_2'])? $question_summery['question_answer_option_2'] : ''}}</td>

                    </tr>

                @endif

                @if(isset($question_summery['question_option_3']) && !empty($question_summery['question_option_3']))

                    <tr>
                        <td class="hidden-xs">3</td>
                        <td>
                                {{isset($question_summery['question_option_3'])? $question_summery['question_option_3'] : ''}}
                        </td>
                        <td>{{isset($question_summery['question_answer_option_3'])? $question_summery['question_answer_option_3'] : ''}}</td>

                    </tr>

                @endif

                @if(isset($question_summery['question_option_4']) && !empty($question_summery['question_option_4']))

                    <tr>
                        <td class="hidden-xs">4</td>
                        <td>
                                {{isset($question_summery['question_option_4'])? $question_summery['question_option_4'] : ''}}
                        </td>
                        <td>{{isset($question_summery['question_answer_option_4'])? $question_summery['question_answer_option_4'] : ''}}</td>

                    </tr>

                @endif

                @if(isset($question_summery['question_option_5']) && !empty($question_summery['question_option_5']))

                    <tr>
                        <td class="hidden-xs">5</td>
                        <td>
                                {{isset($question_summery['question_option_5'])? $question_summery['question_option_5'] : ''}}
                        </td>
                        <td>{{isset($question_summery['question_answer_option_5'])? $question_summery['question_answer_option_5'] : ''}}</td>

                    </tr>

                @endif

                @if(isset($question_summery['question_option_6']) && !empty($question_summery['question_option_6']))

                    <tr>
                        <td class="hidden-xs">6</td>
                        <td>
                                {{isset($question_summery['question_option_6'])? $question_summery['question_option_6'] : ''}}
                        </td>
                        <td>{{isset($question_summery['question_answer_option_6'])? $question_summery['question_answer_option_6'] : ''}}</td>

                    </tr>

                @endif

                @if(isset($question_summery['question_option_7']) && !empty($question_summery['question_option_7']))

                    <tr>
                        <td class="hidden-xs">7</td>
                        <td>
                                {{isset($question_summery['question_option_7'])? $question_summery['question_option_7'] : ''}}
                        </td>
                        <td>{{isset($question_summery['question_answer_option_7'])? $question_summery['question_answer_option_7'] : ''}}</td>

                    </tr>

                @endif

                @if(isset($question_summery['question_option_8']) && !empty($question_summery['question_option_8']))

                    <tr>
                        <td class="hidden-xs">8</td>
                        <td>
                                {{isset($question_summery['question_option_8'])? $question_summery['question_option_8'] : ''}}
                        </td>
                        <td>{{isset($question_summery['question_answer_option_8'])? $question_summery['question_answer_option_8'] : ''}}</td>

                    </tr>

                @endif

                @if(isset($question_summery['question_option_9']) && !empty($question_summery['question_option_9']))

                    <tr>
                        <td class="hidden-xs">9</td>
                        <td>
                                {{isset($question_summery['question_option_9'])? $question_summery['question_option_9'] : ''}}
                        </td>
                        <td>{{isset($question_summery['question_answer_option_9'])? $question_summery['question_answer_option_9'] : ''}}</td>

                    </tr>

                @endif

                @if(isset($question_summery['question_option_10']) && !empty($question_summery['question_option_10']))

                    <tr>
                        <td class="hidden-xs">10</td>
                        <td>
                                {{isset($question_summery['question_option_10'])? $question_summery['question_option_10'] : ''}}
                        </td>
                        <td>{{isset($question_summery['question_answer_option_10'])? $question_summery['question_answer_option_10'] : ''}}</td>

                    </tr>

                @endif

                @if(isset($question_summery['question_option_11']) && !empty($question_summery['question_option_11']))

                    <tr>
                        <td class="hidden-xs">11</td>
                        <td>
                                {{isset($question_summery['question_option_11'])? $question_summery['question_option_11'] : ''}}
                        </td>
                        <td>{{isset($question_summery['question_answer_option_11'])? $question_summery['question_answer_option_11'] : ''}}</td>

                    </tr>

                @endif


    </table>



</body>

</html>
