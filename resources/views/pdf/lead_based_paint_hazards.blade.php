<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>lead-based-paint-hazards</title>
        <style>
            body {
    font-family: 'Poppins', sans-serif;
     color: #222222;
}
            .heading-text{
                border-bottom: 1px solid #dcdcd4;
            }
            .contract-tools-seller-common h2 {                
                font-size: 22px;
                font-weight: 700;
                line-height: 28px;
                margin-top: 0;
                text-transform: uppercase;
            }
            p, h5, h4, a{
                line-height: 25px;
                font-size: 15px !important;
                font-weight: 400;
            }
            a{
                color:#25bbe2; 
            }
            h5,h4 { 
                font-weight: 600;
                margin-bottom: 10px !important;
            }
/*            .navbar-header{
                margin: 10px auto;
                width: 100%;
                display: inline-block;
                text-align: center; 
            } 
            .navbar-header img{
                margin: 10px auto;
            }*/
      .form-control {
                border: 1px solid #f0f0f0;
                border-radius: 30px;
                text-transform: uppercase;
                box-shadow: none;
                font-weight: 700;
                font-size: 12px;
                margin-bottom: 20px;
                padding: 22px 20px;
                color: #000 ! important;
                opacity: 1;
            }
            .form-control:focus {
                outline: #f0f0f0;
                -webkit-box-shadow: none;
                box-shadow: none;
            }
            .form-control:focus {
                border-color: #98cbe8;
            }
            .form-control:active {
                border-color: #98cbe8;
            }
            ::placeholder {
                color: #000;
                opacity: 1; /* Firefox */
            }
            :-ms-input-placeholder {
                color: #000;
            }
            ::-ms-input-placeholder {
                color: #000;
            }
            .styled-checkbox {
                position: absolute;
                opacity: 0;
                margin-bottom: 20px;
            }
            .styled-checkbox + label {
              position: relative;
              cursor: pointer;
              padding: 0;
            }
            .styled-checkbox + label:before {
              content: '';
              margin-right: 5px;
              display: inline-block;
              vertical-align: text-top;
              width: 20px;
              height: 20px;
              background: white;
              border: 1px solid #ddd;
            }
            .styled-checkbox:hover + label:before {
              background: #276993;
            }
            .styled-checkbox:focus + label:before {
              box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.12);
            }
            .styled-checkbox:checked + label:before {
              background: #276993;
            }
            .styled-checkbox:disabled + label {
              color: #b8b8b8;
              cursor: auto;
            }
            .styled-checkbox:disabled + label:before {
              box-shadow: none;
              background: #ddd;
            }
            .styled-checkbox:checked + label:after {
              content: '';
              position: absolute;
              left: 5px;
              top: 9px;
              background: white;
              width: 3px;
              height: 3px;
              box-shadow: 2px 0 0 white, 4px 0 0 white, 4px -2px 0 white, 4px -4px 0 white, 4px -6px 0 white, 4px -8px 0 white;
              transform: rotate(45deg);
            }
/*radio-button*/
[type="radio"]:checked,
[type="radio"]:not(:checked) {
    position: absolute;
    left: -9999px;
    font-size: 15px; 
}
[type="radio"]:checked + label,
[type="radio"]:not(:checked) + label
{
    position: relative;
    padding-left: 22px;
    cursor: pointer;
    line-height: 20px;
    display: inline-block;
    color: #222222;
    margin-bottom: 20px;
    font-size: 14px;
    font-weight: 600  ! important;
    margin-right: 20px;
}
[type="radio"]:checked + label:before,
[type="radio"]:not(:checked) + label:before {
    content: '';
    position: absolute;
    left: 0;
    top: 0px;
    width: 18px;
    height: 18px;
    border: 1px solid #ddd;
    border-radius: 100%;
    background: #fff;
}
[type="radio"]:checked + label:after,
[type="radio"]:not(:checked) + label:after {
    content: '';
    width: 12px;
    height: 12px;
    background: #276993;
    position: absolute;
    top: 3px;
    left: 3px;
    border-radius: 100%;
    -webkit-transition: all 0.2s ease;
    transition: all 0.2s ease;
}
[type="radio"]:not(:checked) + label:after {
    opacity: 0;
    -webkit-transform: scale(0);
    transform: scale(0);
}
[type="radio"]:checked + label:after {
    opacity: 1;
    -webkit-transform: scale(1);
    transform: scale(1);
}
@media screen and (max-width: 480px) {
    [type="radio"] + label {
        width: 100% !important;
        margin-bottom: 15px;
    }
    [type="radio"] + label {
        width: 100%;
        margin-bottom: 15px; 
    }
}
          .readonly {
            border-radius: 5px;
            border: 1px solid #f0f0f0;
            margin: 0 10px;
            max-width: 90px;
            max-height: 22px;
        } 
        .btns-green-blue a, .btns-green-blue .button {
  border-radius: 20px;
  color: #fff !important;
  font-size: 15px;
  font-weight: 400;
  line-height: 10px;
  padding: 15px 45px;
  cursor: pointer;
  text-transform: uppercase ! important;
  letter-spacing: 2px;
}
.btns-green-blue .btn-green {
  background-color: #92c800;
  border: 1px solid #92c800 !important;
  margin: 0;
  margin-right: 15px !important;
  border-style: solid;
}
.btns-green-blue .btn-green:hover, .btns-green-blue .btn-green:active, .btns-green-blue .btn-green:focus {
  color: #92c800 !important;
  border: 1px solid #92c800 !important;
  background-color: #fff;
  outline: none;
}
.btns-green-blue .btn-green:active, .btns-green-blue .btn-green:focus {
  outline: 0;
}
.btns-green-blue .btn-blue {
  border: 1px solid #25bbe2;
  background-color: #25bbe2;
}
.btns-green-blue .btn-blue:hover {
  background-color: #fff;
  color: #25bbe2 !important;
  border: 1px solid #25bbe2 !important;
}
.btns-green-blue .btn-blue:active, .btns-green-blue .btn-blue:focus {
  outline: 0;
}

        </style>
    </head>
    <body>
        <div class="navbar-header text-center">
                        <a href="#">
                            <img src="img/frontend/logo.png" class="img-responsive" alt="logo-img"> 
                        </a>
                    </div>

                        <div class="nested-div register-page">
                            <div class="heading-text">
                                <h2>Lead-Based Paint Hazards</h2>
                            </div>
                            <div class="para-text row">
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4 class="first-child">1. Lead Warning Statement</h4><p>Every purchaser of any interest in residential real property on which a residential dwelling was built prior to 1978 is notified that such property may present exposure to lead from lead-based paint that may place young children at risk of developing lead poisoning. Lead poisoning in young children may produce permanent neurological damage, including learning disabilities, reduced intelligence quotient, behavioral problems, and impaired memory. Lead poisoning also poses a particular risk to pregnant women. The seller of any interest in residential real property is required to provide the buyer with any information on lead-based paint hazards from risk assessments or inspections in the seller's possession and notify the buyer of any known lead-based paint hazards. A risk assessment or inspection for possible lead-based paint hazards is recommended prior to purchase.<br>
                                            <i><b>Please note seller's disclosure obligations under 42 U.S.C. 4852d.</b></i></p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group para-text">
                                    <div class="col-md-12">
                                        <h4>2.Seller's/Lessor's Disclosure </h4>
                                        <h5>a. Presence of lead-based paint and/or lead-based paint hazards below:</h5>
                                        <input type="radio" name="lead_based" id="lead_based" <?php
                                        if (isset($property->lead_based) && ($property->lead_based) == config('constant.inverse_common_yes_no.Yes')) {
                                            ?>
                                                   checked="checked"
                                               <?php } ?> value="{{config('constant.inverse_common_yes_no.Yes')}}">
                                        <label for="lead_based">Known lead-based paint and/or lead-based paint hazards are present in the housing.</label><br>
                                        <input type="radio" name="lead_based" id="lead_based-no" <?php
                                               if (isset($property->lead_based) && ($property->lead_based) == config('constant.inverse_common_yes_no.No')) { 
                                                   ?>
                                                   checked="checked"
                                        <?php } ?>value="{{config('constant.inverse_common_yes_no.No')}}">
                                        <label for="lead_based-no">Seller has no knowledge of lead-based paint and/or lead-based paint hazards in the housing.</label><br>
                                        
                                        <h5>b. Records and reports available to the seller below:</h5>
                                        <input type="radio" name="lead_based_report" id="lead_based_report" <?php
                                        if (isset($property->lead_based_report) && ($property->lead_based_report) == config('constant.inverse_common_yes_no.Yes')) {
                                            ?>
                                                   checked="checked"
                                        <?php } ?> value="{{config('constant.inverse_common_yes_no.Yes')}}">
                                        <label for="lead_based_report">Seller has provided the purchaser with all available records and reports pertaining to lead-based paint and/or lead-based paint hazards in the housing (list documents below).Known lead-based paint and/or lead-based paint hazards are present in the housing.</label><br>
                                        <input type="radio" name="lead_based_report" id="lead_based_report-no" <?php
                                               if (isset($property->lead_based_report) && ($property->lead_based_report) == config('constant.inverse_common_yes_no.No')) {
                                                   ?>
                                                   checked="checked"
                                        <?php } ?> value="{{config('constant.inverse_common_yes_no.No')}}">
                                        <label for="lead_based_report-no">Seller has no reports or records pertaining to lead-based paint and/or lead-based paint hazards in the housing.</label><br>
                                    </div>
                                </div><!--col-md-12-->
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>3.Purchaser's/Lessee's Acknowledgment (initial) </h4>
                                        <h5>c. Seller/Lessor hereby provides the Buyer/Lessee with the EPA's Lead Based Paint Pamphlet Here:<a href=""> "Lead Based Paint Disclosure Pamphlet".</a> </h5>
                                        <p> Adobe Reader may be required to view this form- you may download a free version here:<a href="https://get.adobe.com/reader/otherversions/"> "Download Adobe Reader".</a> </p>
                                    </div><!--col-md-12-->
                                    <div class="col-md-12 clearfix">
                                        <div class="checkbox">
                                            <input type="checkbox" class="styled-checkbox"  value="Lead-Based Paint Disclosure" disabled="disabled">
                                            <label for="addenda">I have read the EPA's "Lead Based Paint Disclosure Pamphlet" </label><br> 
                                        </div>
                                    </div><!--col-md-12-->
                                    <div class="col-md-12">
                                        <div class="checkbox clearfix">
                                            <input type="checkbox" class="styled-checkbox"  value="Lead-Based Paint Disclosure"  disabled="disabled">
                                            <label for="addenda">Purchaser has received copies of all information from the seller/lessor listed above. </label>
                                        </div>
                                    </div><!--col-md-12-->
                                </div>


                                <div class="form-group clearfix">
                                    <div class="col-md-12">
                                        <h5 class="first-child">d. Purchaser has check below:</h5>
                                        <input type="radio"  id="opportunityDay" value="10-day opportunity" disabled="disabled">
                                        <label for="opportunityDay">Received a 10-day opportunity (or mutually agreed upon period) to conduct a risk assess-ment or inspection for the presence of lead-based paint and/or lead-based paint hazards; or</label><br>
                                        <input type="radio" id="opportunityWaived" value="Waived the opportunity" disabled="disabled">
                                        <label for="opportunityWaived">Waived the opportunity to conduct a risk assessment or inspection for the presence of lead-based paint and/or lead-based paint hazards.</label>
                                    </div><!--col-md-12-->
                                </div>

                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>4. Certification of Accuracy</h4><p>The following parties have reviewed the information above and certify, to the best of their knowledge, that the information they have provided is true and accurate.</p>
                                    </div><!--col-md-12-->
                                </div>
                            </div>
                        </div>

    </body>
</html>