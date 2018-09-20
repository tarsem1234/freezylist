<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Lead Based Paint Hazards</title>
        <style>
            body {
                font-family: 'Poppins', sans-serif !important;
                color: #222222;
                margin: 2cm;
            } 
            /** Define the header rules **/
            header {
                position: fixed;
                top: 0cm;
                left: 0cm;
                right: 0cm;
                height: 2cm;
                text-align: center;
                line-height: 1.5cm;
            }

            /** Define the footer rules **/
            footer {
                display: none;
                position: fixed; 
                bottom: 0cm; 
                left: 0cm; 
                right: 0cm;
                height: 1cm;
                text-align: center;
                line-height: 1.5cm;
            }
            .navbar-header{ 
                display: block;
                text-align: center;
                margin-top: 0; 
            }
            .heading-text {                               
                margin-top: 30px;    
                text-transform: uppercase;
                border-bottom: 1px solid #dcdcd4;
            }
            h2{ 
                font-size: 18px; 
                font-weight: 700;
                line-height: 28px; 
                margin-top: 20px; 
            } 
            p, h5, h4, a, label{ 
                line-height: 29px  !important;  
                font-size: 15px  !important;
                font-weight: 400;
            }
            a{
                color:#25bbe2; 
            }
            h5,h4 { 
                font-weight: 600;
                margin-bottom: 10px !important;
                color:#222222;
                text-align: left!important;
                margin-bottom: 10px; 
            }  
            table {
                border-collapse: collapse  !important;                 
            }
            .table-bordered {
                border: 1px solid #f6f6f6 !important;
                width: 100%  !important;
            }
            .table-bordered td { 
                border: 1px solid #f6f6f6 !important;
                text-align: left !important;
                font-size: 15px;
                color: #222222;  
                font-weight: 400;
                padding: 12px !important; 
            } 
            .table-bordered th{
                padding: 10px;  
            }
            .form-control {
                border: 1px solid #f0f0f0;
                border-radius: 20px  ! important; 
                text-transform: uppercase;
                box-shadow: none;
                font-weight: 700;
                font-size: 12px;
                padding: 15px 20px  ! important;
                color: #000 ! important; 
                width: 100% ! important;
                height: 15px ! important;  
            } 
            .readonly {
                border-radius: 5px;
                border: 1px solid #f0f0f0;
                margin: 0 10px;
                max-width: 90px;
                max-height: 22px;
            }  
            .text-height {
                min-height: 120px !important;
            }
            .mr-top{
                margin-top: 20px; 
            }
            input[type="radio"]{
                margin: 3px 3px 0px 5px;
            } 
            input[type="checkbox"] {
                margin: 3px 3px 3px 0px;
            }
            .margin-left{
                margin-right: 20px;  
            } 
        </style>
    </head>
    <body>
        <!-- header  -->
    <header>
        <div class="navbar-header"> 
            <a href="#">
                <img src="img/frontend/logo.png" class="img-responsive" alt="logo-img"> 
            </a> 
        </div> 
    </header> 
    <!--  content pdf-->
    <main>
        <div class="nested-div">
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
                        <span class="margin-left">
                            <input type="radio" name="lead_based" id="lead_based" <?php
                            if (isset($property->lead_based) && ($property->lead_based) == config('constant.inverse_common_yes_no.Yes')) {
                                ?>
                                       checked="checked"
                                   <?php } ?> value="{{config('constant.inverse_common_yes_no.Yes')}}">
                        </span>
                        <label for="lead_based">Known lead-based paint and/or lead-based paint hazards are present in the housing.</label><br>
                        <span class="margin-left">
                            <input type="radio" name="lead_based" id="lead_based-no" <?php
                            if (isset($property->lead_based) && ($property->lead_based) == config('constant.inverse_common_yes_no.No')) {
                                ?>
                                       checked="checked"
                                   <?php } ?>value="{{config('constant.inverse_common_yes_no.No')}}">
                        </span>
                        <label for="lead_based-no">Seller has no knowledge of lead-based paint and/or lead-based paint hazards in the housing.</label><br>

                        <h5>b. Records and reports available to the seller below:</h5>
                        <span class="margin-left margin-bottom">
                            <input type="radio" name="lead_based_report" id="lead_based_report" <?php
                            if (isset($property->lead_based_report) && ($property->lead_based_report) == config('constant.inverse_common_yes_no.Yes')) {
                                ?>
                                       checked="checked"
                                   <?php } ?> value="{{config('constant.inverse_common_yes_no.Yes')}}">
                        </span>
                        <label for="lead_based_report">Seller has provided the purchaser with all available records and reports pertaining to lead-based paint and/or lead-based paint hazards in the housing (list documents below).Known lead-based paint and/or lead-based paint hazards are present in the housing.</label><br>
                        <span class="margin-left margin-bottom1">
                            <input type="radio" name="lead_based_report" id="lead_based_report-no" <?php
                            if (isset($property->lead_based_report) && ($property->lead_based_report) == config('constant.inverse_common_yes_no.No')) {
                                ?>
                                       checked="checked"
                                   <?php } ?> value="{{config('constant.inverse_common_yes_no.No')}}">
                        </span>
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
                            <span class="">  
                                <input type="checkbox" class="styled-checkbox"  value="Lead-Based Paint Disclosure" disabled="disabled">
                            </span>
                            <label for="addenda">I have read the EPA's "Lead Based Paint Disclosure Pamphlet" </label><br> 
                        </div>
                    </div><!--col-md-12-->
                    <div class="col-md-12">
                        <div class="checkbox clearfix">
                            <span class="margin-left">
                                <input type="checkbox" class="styled-checkbox"  value="Lead-Based Paint Disclosure"  disabled="disabled"> 
                            </span>
                            <label for="addenda">Purchaser has received copies of all information from the seller/lessor listed above. </label>
                        </div>
                    </div><!--col-md-12-->
                </div>


                <div class="form-group clearfix">
                    <div class="col-md-12">
                        <h5 class="first-child">d. Purchaser has check below:</h5>
                        <span class="margin-left">
                            <input type="radio"  id="opportunityDay" value="10-day opportunity" disabled="disabled">
                        </span>
                        <label for="opportunityDay">Received a 10-day opportunity (or mutually agreed upon period) to conduct a risk assess-ment or inspection for the presence of lead-based paint and/or lead-based paint hazards; or</label><br>
                        <span class="margin-left">
                            <input type="radio" id="opportunityWaived" value="Waived the opportunity" disabled="disabled">
                        </span>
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
    </main>
    <div style="clear:both;"></div>
    <!-- footer  -->
    <footer>
        <a>http://freezylist.lusites.xyz</a>
    </footer>
</body>
</html>