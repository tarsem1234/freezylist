@extends ('frontend.layouts.app')
@section ('title', ('advisory to buyers and sellers'))
@section('after-styles')
{{ Html::style(mix('css/disclosure_thankyou_pd.css')) }}
{{ Html::style(mix('css/contract_tools.css')) }}
@endsection 
@section('content') 

<div class="dashboard-page register-page make-an-offer seller-property-condition-disclosure">    
    <div class="container">
        <div class="content">
            @include('frontend.includes.sidebar')
            <div class="col-md-9 col-sm-8">
                <div class="right-dashboard-div">
                    <div class="profile right-dashboard-div-text">
                        <div class="row panel"> 
                            <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                <div class="heading-text">
                                    <h2>Advisory to Buyers and Sellers</h2>
                                </div>                                  
                            </div>
                            <form>
                                <div class="form-group">
                                    <div class="col-md-12">                                      
                                        <h4>PROPERTY ADDRESS:</h4>
                                        <div class="form-group">                           
                                            <textarea id="formatted_address" class="form-control" placeholder="Address" name="address" cols="50" rows="10"></textarea>                                           
                                        </div>
                                        <div class="form-group">                                           
                                            <input id="city" class="form-control" placeholder="City" name="city" type="text">                                          
                                        </div>

                                        <div class="form-group">                                         
                                            <input id="state" class="form-control" placeholder="State" name="state" type="text">                                           
                                        </div>
                                        <div class="form-group">               
                                            <input id="postal_code" class="form-control" min="0" placeholder="Zip Code" name="zip_code" type="number" value="" autocomplete="off">                                          
                                        </div>
                                        <h4>1. BUYER NAME(s):  </h4>
                                        <input type="text" class="form-control" id="" name="bname" value="" readonly="readonly">
                                        <input type="text" class="form-control" id="" name="bname" value="" readonly="readonly"> 
                                        <h4>2. SELLER NAME(s):  </h4>
                                        <input type="text" class="form-control" id="" name="sname" value="" readonly="readonly"> 
                                        <input type="text" class="form-control" id="" name="sname" value="" readonly="readonly"> 
                                        <p><b>It is strongly recommended that Buyers and Sellers include appropriate contingency or other clauses in all Purchase and Sale Agreement offers with respect to these or any other items of concern, and that all such contingencies should include enough time to get a professional evaluation of these items.</b></p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>1. STRUCTURAL AND OVERALL CONDITION OF THE PROPERTY</h4> <p> It is strongly recommended that you use the services of professional home inspectors, structural engineers, contractors, and other qualified specialists to evaluate the structural and overall condition of the property and its systems and components including, but not limited to, electrical, plumbing, water heating, roofing, air conditioning, heating, septic systems, wells, pools, appliances, etc. These professionals should also be utilized: to evaluate any damage from fire, wind, or hail; to advise you as to the condition, safety, and remaining useful life of any systems or components; to evaluate any water infiltration or moisture issues; to discover any hazardous property conditions; and to estimate any repair costs. Buyers should also conduct a final inspection, with inspectors, before closing.</p> 
                                        <p><b>NOTE: </b>Appraisals are different from home inspections. An appraisal is done to determine market value, not to evaluate the condition of the property. Appraisals, Seller's property condition disclosures, and Home Protection plans are not substitutes for a professional home inspection.</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>2.  WOOD DESTROYING INSECTS, PESTS AND INFESTATIONS</h4><p> It is strongly recommended that you use the services of a licensed professional pest control company to determine the presence of wood destroying insects (termites, carpenter ants, etc.) or other pests or infestations, and to examine the property for any potential damage from such.</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>3. ENVIRONMENTAL HAZARDS</h4> <p>  Environmental hazards such as, but not limited to, mold, asbestos, radon gas, drinking water contaminants, lead-based paint, hazardous wastes, land-fills, by-products of methamphetamine production, high voltage electricity, noise levels, etc., require advanced techniques by environmental specialists to evaluate, remediate and repair. The EPA and the Surgeon General have recommended that all houses should be tested for radon. It is strongly recommended that you secure the services of knowledgeable professionals and inspectors in all areas of environmental concern.</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>4. REQUIRED SELLER DISCLOSURES</h4><p> Unless exempt, Sellers must provide either a residential property disclosure statement (disclosing known material defects) or a disclaimer statement (selling "as is") before entering into a sales contract. Buyers should be especially diligent if purchasing a property without a full property condition disclosure from the Sellers. Sellers are also required to disclose in writing the presence of any exterior injection well, and the results of any percolation or soil absorption rate test. Sellers of residential new construction must disclose any impact fees or adequate facilities taxes paid.</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>5. SQUARE FOOTAGE </h4><p> There are many ways of measuring square footage. Information is sometimes gathered from tax or real estate records on the property. Square footage provided by builders, real estate licensees or tax records is only an estimate with which to make comparisons, but it is not guaranteed. It is advised that you have a licensed appraiser determine actual square footage.</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>6. CURRENT VALUE, INVESTMENT POTENTIAL, OR RESALE VALUE OF THE PROPERTY </h4>  <p> A true estimate of value can only be obtained through the services of a licensed appraiser. No one, not even a professional appraiser, can know the future value of a property. Unexpected and unforeseeable things happen.</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>8.   COVENANTS, CONDITIONS, RESTRICTIONS, ZONING, CODES, AND RELATED ISSUES</h4>  <p>  It is strongly recommended that you thoroughly investigate all covenants, conditions, restrictions (CCR's), zoning, codes, limitations, home owner association by-laws, special assessments, city ordinances, governmental repair requirements and related issues affecting the property. Buyers must comply with all such conditions. These matters need to be verified by the appropriate sources in writing. If your projected use requires a zoning or other change, it is advised that you either wait until the change is in effect before committing to a property, or provide for this contingency in your Purchase and Sale Agreement.</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>9.  UTILITY CONNECTIONS, SEPTIC SYSTEM CAPABILITY, AND RELATED SERVICES</h4>  <p>  The availability, adequacy, connection and condition of waste disposal (sewer, septic system, etc.), water supply, electric, gas, cable, internet, telephone, or other utilities and related services to the property need to be verified by the appropriate sources in writing. Governmental or lender regulations may require connection to public sewer and a public water source if available. It is advised that you have a professional check access and connection to public sewer and a public water source, and the condition of any septic system(s) and well(s). To confirm that any septic systems are properly permitted for the actual number of bedrooms, it is recommended that Sellers and Buyers request a copy of the subsurface sewage disposal system permit from the appropriate governmental permitting authority. If such permit has not or cannot be located, you should seek professional advice regarding this matter. For unimproved land, septic system capability can only be determined by using the services of a professional soil scientist and verifying with the appropriate governmental authorities that a septic system of the desired type and cost can be permitted and installed to accommodate the size home that you wish to build.</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>10.FLOODING, DRAINAGE, FLOOD INSURANCE, AND RELATED ITEMS</h4>  <p>  It is recommended that you have a civil or geotechnical engineer, or other independent expert determine the risks of flooding, drainage or run-off problems, erosion, land shifting, unstable colluvial soil, sinkholes and land-fills. The risk of flooding may increase and drainage or storm run-off pathways may change. Be sure to consult with the proper governmental authorities, elevation surveyors, and flood insurance professionals regarding flood and elevation certificates, flood zones, and flood insurance requirements, recommendations and costs.</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>11. SCHOOL DISTRICTS AND OTHER SCHOOL INFORMATION</h4>  <p>   It is advised that you independently confirm public school zoning with the appropriate school authorities, as school districts are subject to change. Other school information (rankings, curriculums, student-teacher ratios, etc.) should be confirmed by appropriate sources in writing.</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>12. INFORMATION ABOUT CRIMES OR SEX OFFENDERS </h4>  <p>  You should consult with local, state, and federal law enforcement agencies for information or statistics regarding criminal activity at or near the property, or for the location of sex offenders in a given area.</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>13. LEGAL AND TAX ADVICE </h4>  <p> You should seek the advice of an attorney and a certified tax specialist on any legal or tax questions regarding any offers, contracts, issues relating to the title or ownership of the property, or any other matters of concern, including those itemized in this Advisory. You should obtain a title insurance policy and have it and the title reviewed by an attorney.</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>14.  WARRANTIES & HOME PROTECTION PLANS </h4>  <p> Buyers and Sellers are advised to research any existing warranties or service contracts which may be transferable, and also to investigate the advantages of any optional Home Protection Plans which may provide limited protective coverage before and/or after the sale. All such available plans have purchase costs, deductibles, service call fees, options, limitations and exclusions that you will need to consider.</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>15.  RECOMMENDED INSPECTORS, SERVICE PROVIDERS, OR VENDORS </h4><p>The furnishing of any inspector, service provider or vendor names by freezylist.com or Narwhal Realty, Inc. is done only as a convenience and a courtesy, and does not in any way constitute any warranty, representation, or endorsement. Buyers and Sellers have the option to select any inspectors, service providers or vendors of the Buyer's or Seller's choice. You are advised to contact several sources and independently investigate the competency and references of any inspector, contractor, or other professional expert, service provider or vendor, and to determine compliance with any licensing, registration, insurance and bonding requirements in your area.</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <h4>16. BUYER/SELLER CERTIFICATION: </h4><p> The Buyers and Sellers acknowledge that they have not relied upon the advice, casual comments, or verbal representations of any real estate licensee relative to any of the matters itemized above, or similar matters. The Buyers and Sellers understand that it has been strongly recommended that they secure the services of appropriately credentialed experts and professionals of the Buyer's or Seller's choice for advice and counsel about these and similar concerns</p>
                                    </div><!--col-md-12-->
                                </div>
                                <div class="lease-agreement-inner-box">
                                    <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                <div class="heading-text-buyer">
                                    <h3>BUYER DETAILS:</h3>
                                </div>                                  
                            </div>
                                    <div class="buyer-details">
                                        <div class="buyer-details-div">
                                            <div class="form-group"> 
                                                <div class="col-md-12">
                                                    <label>BUYER NAME:</label>
                                                    <input id="city" class="form-control" id="part236" name="buyer_name[]" value="testrrry aaa wqd">                                          

                                                    <label>BUYER SIGNATURE::</label>
                                                    <input id="city" class="form-control intro" id="signature236" name="buyer_signature[]" readonly="readonly" value="testrrry aaa wqd" onclick="myFunction236()">                                      

                                                    <label>Date:</label>
                                                    <input id="city" class="form-control" id="buyer_date236" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                         

                                                    <label>Time:</label>
                                                    <input id="city" class="form-control" id="buyer_date236" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        

                                                    <label>IP ADDRESS:</label>
                                                    <input id="city" class="form-control" id="buyer_date236" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        
                                                </div>
                                            </div>
                                        </div>

                                       <div class="buyer-details-div">
                                            <div class="form-group"> 
                                                <div class="col-md-12">
                                                    <label>BUYER NAME:</label>
                                                    <input id="city" class="form-control" id="part236" name="buyer_name[]" value="testrrry aaa wqd">                                          

                                                    <label>BUYER SIGNATURE::</label>
                                                    <input id="city" class="form-control intro" id="signature236" name="buyer_signature[]" readonly="readonly" value="testrrry aaa wqd" onclick="myFunction236()">                                      

                                                    <label>Date:</label>
                                                    <input id="city" class="form-control" id="buyer_date236" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                         

                                                    <label>Time:</label>
                                                    <input id="city" class="form-control" id="buyer_date236" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        

                                                    <label>IP ADDRESS:</label>
                                                    <input id="city" class="form-control" id="buyer_date236" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                        <div class="col-md-12 col-xs-12 col-sm-12 col-lg-12">
                                <div class="heading-text-buyer">
                                    <h3>SELLER DETAILS:</h3>
                                </div>

                                    <div class="seller-details">
                                        <div class="seller-details-div">
                                            <div class="form-group"> 
                                                
                                                    <label>SELLER NAME:</label>
                                                    <input id="city" class="form-control" id="part236" name="buyer_name[]" value="testrrry aaa wqd">                                          

                                                    <label>SELLER SIGNATURE::</label>
                                                    <input id="city" class="form-control intro" id="signature236" name="buyer_signature[]" readonly="readonly" value="testrrry aaa wqd" onclick="myFunction236()">                                      

                                                    <label>Date:</label>
                                                    <input id="city" class="form-control" id="buyer_date236" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                         

                                                    <label>Time:</label>
                                                    <input id="city" class="form-control" id="buyer_date236" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        

                                                    <label>IP ADDRESS:</label>
                                                    <input id="city" class="form-control" id="buyer_date236" name="buyer_date[]" readonly="readonly" value="7/18/2018">                                        
                                             
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                                
                                <div class="form-group btns-green-blue pull-right">
                                    <div class="col-sm-12">
                                        <input type="submit" class="btn btn-default" name="submit" id="inputbutton" value="Submit">
                                    </div>
                                </div>
                                
                        </div><!--panel-->
                    </div><!--right-dashboard-div-text-->
                </div><!--right-dashboard-div-->
            </div><!--col-->
        </div><!--content-->
    </div><!--container-->
</div><!--dashboard-page-->
@endsection