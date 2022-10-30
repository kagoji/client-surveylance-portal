<!DOCTYPE html>
<html>
<head>
  <title>Servey Lancer</title>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


  <link rel="stylesheet" href="{{asset('assets/css/bootstrap.min.css')}}">

  <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="{{asset('assets/css/promotion-main.css')}}">
  {{--<link rel="stylesheet" type="text/css" media="screen" href="{{asset('assets/css/promotion-main.blade.php')}}" />--}}

</head>
<header>

</header>
<body id="allPrint" onload="printPdf('allPrint')">
<div class="sl-invoice-sec-wrp" >
  <div class="block-1200">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="block-990 clearfix">
            <div class="header-inr">
              <div class="logo">
                <a href="#"><img src="{{asset('assets/images/logo.png')}}"></a>
                <button onclick="printPdf('allPrint')" id="printBtn" type="button" style="float: right">Print</button>
                <button id="printBtnBack" type="button" style="float: right; margin-right: 5px"><a href="/promotion-view">Back</a></button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="invoice-sec-wrp">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="block-990">
              <div class="invoice-wrp clearfix">
                <h1>Invoice</h1>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="invoice-date-sec-wrp">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="block-990">
              <div class="container">
                <div class="row">
                  <div class="col-sm-8">
                    <div class="invoice-date-dsc col-sm-8">
                      <h4>Invoice To:</h4>
                      <h5>{{$user->name}}</h5>
                      <h5>{{$user->email??'No-Email'}}</h5>
                      <h5>{{$user->user_mobile??'No-Mobile'}}</h5>
                      {{--<p>{{$user->district}},  {{$user->district}}</p>--}}
                    </div>
                  </div>
                  <div class="col-sm-4">
                    <div class="clearfix">
                      <div class="invoice-date-id clearfix" style="padding-top:40px;">
                        <h4>Invoice#</h4>
                        <?php
                        $num = $promotion->id;
                        $numlength = mb_strlen($num);
                        $ac_numlength = 8-$numlength;
                        $str="";
                        for($i=1;$i<=$ac_numlength;$i++){
                          $str .= "0";
                        };?>
                        <p>{{$str.$num}}</p>
                      </div>
                      <div class="invoice-date-id clearfix">
                        <h4>Date: </h4>
                        <p>{{date_format($promotion->created_at,"F j, Y, g:i a")}}</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="quenty-price-tbl-sec-wrp">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="block-990">
              <div class="quenty-price-tbl">
                <table class="table table-striped">
                  <thead>
                  <tr>
                    <th scope="col">SL</th>
                    <th scope="col">Item Description</th>
                    <th scope="col">Qty </th>
                    <th scope="col">price (tk)</th>
                    <th scope="col">Total</th>
                  </tr>
                  </thead>
                  <tbody>
                  @if($promotion->plan_target_sms>0)
                  <tr>
                    <th scope="row">1</th>
                    {{--<td>{{$promotion->plan_type=='broadcast'?'Broadcast':'Purchase Opinion'}}</td>--}}
                    <td><strong>SMS</strong></td>
                    <td><strong>{{$promotion->plan_target_sms}}</strong></td>
                    <td>.5</td>
                    <td><strong>{{$promotion->plan_target_sms_cost}}</strong></td>
                  </tr>
                  @endif
                  @if($promotion->plan_type=='broadcast' && $promotion->plan_target_email>0)
                    <tr>
                      <th scope="row">2</th>
                      {{--<td>{{$promotion->plan_type=='broadcast'?'Broadcast':'Purchase Opinion'}}</td>--}}
                      <td>EMAIL</td>
                      <td><strong>{{$promotion->plan_target_email}}</strong></td>
                      <td>.05</td>
                      <td><strong>{{$promotion->plan_target_email_cost}}</strong></td>
                    </tr>
                  @endif
                  <tr>
                    <th scope="row"></th>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                  </tr>
                  </tbody>
                </table>
              </div>
              <div class="quenty-price-dsc-btm-wrp clearfix">
                <div class="quenty-price-dsc-lft">
                  <h4 style="margin-bottom:20px;">Thank You For Your Business</h4>
                  <h4>Terms & conditions</h4>
                  <p>Lorem Ipsum dolor sit amet, consectetur adipiscing <br> elit.Fusce digissim pretium consecteur.</p>
                  {{--<h4>Payment Info:</h4>
                  <ul class="clearfix reset-list">
                    <li>
                      <span>Account #:</span>
                      <span>1234 5678 9012</span>
                    </li>
                    <li>
                      <span>A/C Name:</span>
                      <span>Lorem Ipsum</span>
                    </li>
                    <li>
                      <span>Bank Deetalis:</span>
                      <span>Add your bank details</span>
                    </li>
                  </ul>--}}
                </div>
                <div class="quenty-price-dsc-rgt">
                  <ul class="clearfix reset-list">
                    <li class="clearfix">
                      <strong>Sub Total:</strong>
                      <strong>{{$promotion->plan_target_subtotal_cost}} TK</strong>
                    </li>
                    <li class="clearfix">
                      <strong>VAT & SD:</strong>
                      <strong>{{$promotion->plan_target_service_cost	}} TK</strong>
                    </li>

                  </ul>
                  <div class="quenty-price-btn">
                    <strong>Total:</strong>
                    <strong>{{$promotion->plan_target_grand_total_cost}} TK</strong>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="footer-sec-wrp">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="block-990">
              <div class="footer-wrp clearfix">
                <div class="footer-menu">
                  <ul class="clearfix reset-list">
                    <li><a href="#">Address 13/2 West, Panthapath, Dhaka 1207, Bangladesh</a></li>
                    <li><a href="#">Website http://live-technologies.net</a></li>
                    <li><a href="#">Phone # +88 02-9134990</a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>
</div><!-- sl-invoice-sec-wrp -->

<script src="{{asset('assets/js/bootstrap.min.js')}}"></script>
<script src="{{asset('assets/js/promotion-main.js')}}"></script>
<script>
  function printPdf(strid) {
    // alert('ok');
    window.print();
    window.setTimeout(()=> console.log('timeout callback'), 500);
  }
</script>

</body>
</html>