<template>
    <div class="row" v-if="verification.is_completed == '0'">  
        <form @submit.prevent="submit" name="myform" class="personal_validate" enctype="multipart/form-data" style="width:100%;"> 
            <form-wizard 
                @on-complete="onComplete"
                @on-loading="setLoading"
                @on-validate="handleValidation"
                @on-error="handleErrorMessage"
                shape="circle"
                finish-button-text="Submit"
                next-button-text="Save & Continue"
                color="#77C454"
            >
            <tab-content title="Basic Information" 
                        :before-change="validateFirstTab"                       
                        icon="ti-user">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">                   
                                <div class="form-row">
                                    <validate-field title="Company Name" field="company_name" ref="company_name" :validations.sync="$v.form.company_name" class="col-xl-6" placeholder="Company Name" disable_validate="1"/>
                                    <validate-field title="Company Address" field="address" ref="address" :validations.sync="$v.form.address" class="col-xl-6" placeholder="Company Address" disable_validate="1"/>
                                    <validate-field title="Company Registration No." field="reg_no" ref="reg_no" :validations.sync="$v.form.reg_no" class="col-xl-6" placeholder="Company Registration No." disable_validate="1"/>
                                    <validate-field title="Company Phone" field="company_phone" ref="company_phone" :validations.sync="$v.form.company_phone" class="col-xl-6" placeholder="Company Phone" disable_validate="1"/>
                                   
                                    <validate-field title="Country" field="country" ref="country" :validations.sync="$v.form.country" class="col-xl-6">
                                    <select
                                        v-model="$v.form.country.$model"
                                        id="country"
                                        class="form-control"
                                        name="country"
                                        disabled
                                    >
                                        <option value="">Select</option>
                                        <option value="Afghanistan">Afghanistan</option>
                                        <option value="Åland Islands">Åland Islands</option>
                                        <option value="Albania">Albania</option>
                                        <option value="Algeria">Algeria</option>
                                        <option value="American Samoa">American Samoa</option>
                                        <option value="Andorra">Andorra</option>
                                        <option value="Angola">Angola</option>
                                        <option value="Anguilla">Anguilla</option>
                                        <option value="Antarctica">Antarctica</option>
                                        <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                                        <option value="Argentina">Argentina</option>
                                        <option value="Armenia">Armenia</option>
                                        <option value="Aruba">Aruba</option>
                                        <option value="Australia">Australia</option>
                                        <option value="Austria">Austria</option>
                                        <option value="Azerbaijan">Azerbaijan</option>
                                        <option value="Bahamas">Bahamas</option>
                                        <option value="Bahrain">Bahrain</option>
                                        <option value="Bangladesh">Bangladesh</option>
                                        <option value="Barbados">Barbados</option>
                                        <option value="Belarus">Belarus</option>
                                        <option value="Belgium">Belgium</option>
                                        <option value="Belize">Belize</option>
                                        <option value="Benin">Benin</option>
                                        <option value="Bermuda">Bermuda</option>
                                        <option value="Bhutan">Bhutan</option>
                                        <option value="Bolivia">Bolivia</option>
                                        <option value="Bosnia and Herzegovina">Bosnia and Herzegovina
                                        </option>
                                        <option value="Botswana">Botswana</option>
                                        <option value="Bouvet Island">Bouvet Island</option>
                                        <option value="Brazil">Brazil</option>
                                        <option value="British Indian Ocean Territory">British Indian
                                            Ocean Territory</option>
                                        <option value="Brunei Darussalam">Brunei Darussalam</option>
                                        <option value="Bulgaria">Bulgaria</option>
                                        <option value="Burkina Faso">Burkina Faso</option>
                                        <option value="Burundi">Burundi</option>
                                        <option value="Cambodia">Cambodia</option>
                                        <option value="Cameroon">Cameroon</option>
                                        <option value="Canada">Canada</option>
                                        <option value="Cape Verde">Cape Verde</option>
                                        <option value="Cayman Islands">Cayman Islands</option>
                                        <option value="Central African Republic">Central African
                                            Republic</option>
                                        <option value="Chad">Chad</option>
                                        <option value="Chile">Chile</option>
                                        <option value="China">China</option>
                                        <option value="Christmas Island">Christmas Island</option>
                                        <option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands
                                        </option>
                                        <option value="Colombia">Colombia</option>
                                        <option value="Comoros">Comoros</option>
                                        <option value="Congo">Congo</option>
                                        <option value="Congo, The Democratic Republic of The">Congo, The
                                            Democratic Republic of The</option>
                                        <option value="Cook Islands">Cook Islands</option>
                                        <option value="Costa Rica">Costa Rica</option>
                                        <option value="Cote D'ivoire">Cote D'ivoire</option>
                                        <option value="Croatia">Croatia</option>
                                        <option value="Cuba">Cuba</option>
                                        <option value="Cyprus">Cyprus</option>
                                        <option value="Czech Republic">Czech Republic</option>
                                        <option value="Denmark">Denmark</option>
                                        <option value="Djibouti">Djibouti</option>
                                        <option value="Dominica">Dominica</option>
                                        <option value="Dominican Republic">Dominican Republic</option>
                                        <option value="Ecuador">Ecuador</option>
                                        <option value="Egypt">Egypt</option>
                                        <option value="El Salvador">El Salvador</option>
                                        <option value="Equatorial Guinea">Equatorial Guinea</option>
                                        <option value="Eritrea">Eritrea</option>
                                        <option value="Estonia">Estonia</option>
                                        <option value="Ethiopia">Ethiopia</option>
                                        <option value="Falkland Islands (Malvinas)">Falkland Islands
                                            (Malvinas)</option>
                                        <option value="Faroe Islands">Faroe Islands</option>
                                        <option value="Fiji">Fiji</option>
                                        <option value="Finland">Finland</option>
                                        <option value="France">France</option>
                                        <option value="French Guiana">French Guiana</option>
                                        <option value="French Polynesia">French Polynesia</option>
                                        <option value="French Southern Territories">French Southern
                                            Territories</option>
                                        <option value="Gabon">Gabon</option>
                                        <option value="Gambia">Gambia</option>
                                        <option value="Georgia">Georgia</option>
                                        <option value="Germany">Germany</option>
                                        <option value="Ghana">Ghana</option>
                                        <option value="Gibraltar">Gibraltar</option>
                                        <option value="Greece">Greece</option>
                                        <option value="Greenland">Greenland</option>
                                        <option value="Grenada">Grenada</option>
                                        <option value="Guadeloupe">Guadeloupe</option>
                                        <option value="Guam">Guam</option>
                                        <option value="Guatemala">Guatemala</option>
                                        <option value="Guernsey">Guernsey</option>
                                        <option value="Guinea">Guinea</option>
                                        <option value="Guinea-bissau">Guinea-bissau</option>
                                        <option value="Guyana">Guyana</option>
                                        <option value="Haiti">Haiti</option>
                                        <option value="Heard Island and Mcdonald Islands">Heard Island
                                            and Mcdonald Islands</option>
                                        <option value="Holy See (Vatican City State)">Holy See (Vatican
                                            City State)</option>
                                        <option value="Honduras">Honduras</option>
                                        <option value="Hong Kong">Hong Kong</option>
                                        <option value="Hungary">Hungary</option>
                                        <option value="Iceland">Iceland</option>
                                        <option value="India">India</option>
                                        <option value="Indonesia">Indonesia</option>
                                        <option value="Iran, Islamic Republic of">Iran, Islamic Republic
                                            of</option>
                                        <option value="Iraq">Iraq</option>
                                        <option value="Ireland">Ireland</option>
                                        <option value="Isle of Man">Isle of Man</option>
                                        <option value="Israel">Israel</option>
                                        <option value="Italy">Italy</option>
                                        <option value="Jamaica">Jamaica</option>
                                        <option value="Japan">Japan</option>
                                        <option value="Jersey">Jersey</option>
                                        <option value="Jordan">Jordan</option>
                                        <option value="Kazakhstan">Kazakhstan</option>
                                        <option value="Kenya">Kenya</option>
                                        <option value="Kiribati">Kiribati</option>
                                        <option value="Korea, Democratic People's Republic of">Korea,
                                            Democratic People's Republic of</option>
                                        <option value="Korea, Republic of">Korea, Republic of</option>
                                        <option value="Kuwait">Kuwait</option>
                                        <option value="Kyrgyzstan">Kyrgyzstan</option>
                                        <option value="Lao People's Democratic Republic">Lao People's
                                            Democratic Republic</option>
                                        <option value="Latvia">Latvia</option>
                                        <option value="Lebanon">Lebanon</option>
                                        <option value="Lesotho">Lesotho</option>
                                        <option value="Liberia">Liberia</option>
                                        <option value="Libyan Arab Jamahiriya">Libyan Arab Jamahiriya
                                        </option>
                                        <option value="Liechtenstein">Liechtenstein</option>
                                        <option value="Lithuania">Lithuania</option>
                                        <option value="Luxembourg">Luxembourg</option>
                                        <option value="Macao">Macao</option>
                                        <option value="Macedonia, The Former Yugoslav Republic of">
                                            Macedonia, The Former Yugoslav Republic of</option>
                                        <option value="Madagascar">Madagascar</option>
                                        <option value="Malawi">Malawi</option>
                                        <option value="Malaysia">Malaysia</option>
                                        <option value="Maldives">Maldives</option>
                                        <option value="Mali">Mali</option>
                                        <option value="Malta">Malta</option>
                                        <option value="Marshall Islands">Marshall Islands</option>
                                        <option value="Martinique">Martinique</option>
                                        <option value="Mauritania">Mauritania</option>
                                        <option value="Mauritius">Mauritius</option>
                                        <option value="Mayotte">Mayotte</option>
                                        <option value="Mexico">Mexico</option>
                                        <option value="Micronesia, Federated States of">Micronesia,
                                            Federated States of</option>
                                        <option value="Moldova, Republic of">Moldova, Republic of
                                        </option>
                                        <option value="Monaco">Monaco</option>
                                        <option value="Mongolia">Mongolia</option>
                                        <option value="Montenegro">Montenegro</option>
                                        <option value="Montserrat">Montserrat</option>
                                        <option value="Morocco">Morocco</option>
                                        <option value="Mozambique">Mozambique</option>
                                        <option value="Myanmar">Myanmar</option>
                                        <option value="Namibia">Namibia</option>
                                        <option value="Nauru">Nauru</option>
                                        <option value="Nepal">Nepal</option>
                                        <option value="Netherlands">Netherlands</option>
                                        <option value="Netherlands Antilles">Netherlands Antilles
                                        </option>
                                        <option value="New Caledonia">New Caledonia</option>
                                        <option value="New Zealand">New Zealand</option>
                                        <option value="Nicaragua">Nicaragua</option>
                                        <option value="Niger">Niger</option>
                                        <option value="Nigeria">Nigeria</option>
                                        <option value="Niue">Niue</option>
                                        <option value="Norfolk Island">Norfolk Island</option>
                                        <option value="Northern Mariana Islands">Northern Mariana
                                            Islands</option>
                                        <option value="Norway">Norway</option>
                                        <option value="Oman">Oman</option>
                                        <option value="Pakistan">Pakistan</option>
                                        <option value="Palau">Palau</option>
                                        <option value="Palestinian Territory, Occupied">Palestinian
                                            Territory, Occupied</option>
                                        <option value="Panama">Panama</option>
                                        <option value="Papua New Guinea">Papua New Guinea</option>
                                        <option value="Paraguay">Paraguay</option>
                                        <option value="Peru">Peru</option>
                                        <option value="Philippines">Philippines</option>
                                        <option value="Pitcairn">Pitcairn</option>
                                        <option value="Poland">Poland</option>
                                        <option value="Portugal">Portugal</option>
                                        <option value="Puerto Rico">Puerto Rico</option>
                                        <option value="Qatar">Qatar</option>
                                        <option value="Reunion">Reunion</option>
                                        <option value="Romania">Romania</option>
                                        <option value="Russian Federation">Russian Federation</option>
                                        <option value="Rwanda">Rwanda</option>
                                        <option value="Saint Helena">Saint Helena</option>
                                        <option value="Saint Kitts and Nevis">Saint Kitts and Nevis
                                        </option>
                                        <option value="Saint Lucia">Saint Lucia</option>
                                        <option value="Saint Pierre and Miquelon">Saint Pierre and
                                            Miquelon</option>
                                        <option value="Saint Vincent and The Grenadines">Saint Vincent
                                            and The Grenadines</option>
                                        <option value="Samoa">Samoa</option>
                                        <option value="San Marino">San Marino</option>
                                        <option value="Sao Tome and Principe">Sao Tome and Principe
                                        </option>
                                        <option value="Saudi Arabia">Saudi Arabia</option>
                                        <option value="Senegal">Senegal</option>
                                        <option value="Serbia">Serbia</option>
                                        <option value="Seychelles">Seychelles</option>
                                        <option value="Sierra Leone">Sierra Leone</option>
                                        <option value="Singapore">Singapore</option>
                                        <option value="Slovakia">Slovakia</option>
                                        <option value="Slovenia">Slovenia</option>
                                        <option value="Solomon Islands">Solomon Islands</option>
                                        <option value="Somalia">Somalia</option>
                                        <option value="South Africa">South Africa</option>
                                        <option value="South Georgia and The South Sandwich Islands">
                                            South Georgia and The South Sandwich Islands</option>
                                        <option value="Spain">Spain</option>
                                        <option value="Sri Lanka">Sri Lanka</option>
                                        <option value="Sudan">Sudan</option>
                                        <option value="Suriname">Suriname</option>
                                        <option value="Svalbard and Jan Mayen">Svalbard and Jan Mayen
                                        </option>
                                        <option value="Swaziland">Swaziland</option>
                                        <option value="Sweden">Sweden</option>
                                        <option value="Switzerland">Switzerland</option>
                                        <option value="Syrian Arab Republic">Syrian Arab Republic
                                        </option>
                                        <option value="Taiwan, Province of China">Taiwan, Province of
                                            China</option>
                                        <option value="Tajikistan">Tajikistan</option>
                                        <option value="Tanzania, United Republic of">Tanzania, United
                                            Republic of</option>
                                        <option value="Thailand">Thailand</option>
                                        <option value="Timor-leste">Timor-leste</option>
                                        <option value="Togo">Togo</option>
                                        <option value="Tokelau">Tokelau</option>
                                        <option value="Tonga">Tonga</option>
                                        <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                                        <option value="Tunisia">Tunisia</option>
                                        <option value="Turkey">Turkey</option>
                                        <option value="Turkmenistan">Turkmenistan</option>
                                        <option value="Turks and Caicos Islands">Turks and Caicos
                                            Islands</option>
                                        <option value="Tuvalu">Tuvalu</option>
                                        <option value="Uganda">Uganda</option>
                                        <option value="Ukraine">Ukraine</option>
                                        <option value="United Arab Emirates">United Arab Emirates
                                        </option>
                                        <option value="United Kingdom">United Kingdom</option>
                                        <option value="United States">United States</option>
                                        <option value="United States Minor Outlying Islands">United
                                            States Minor Outlying Islands</option>
                                        <option value="Uruguay">Uruguay</option>
                                        <option value="Uzbekistan">Uzbekistan</option>
                                        <option value="Vanuatu">Vanuatu</option>
                                        <option value="Venezuela">Venezuela</option>
                                        <option value="Viet Nam">Viet Nam</option>
                                        <option value="Virgin Islands, British">Virgin Islands, British
                                        </option>
                                        <option value="Virgin Islands, U.S.">Virgin Islands, U.S.
                                        </option>
                                        <option value="Wallis and Futuna">Wallis and Futuna</option>
                                        <option value="Western Sahara">Western Sahara</option>
                                        <option value="Yemen">Yemen</option>
                                        <option value="Zambia">Zambia</option>
                                        <option value="Zimbabwe">Zimbabwe</option>
                                    </select>
                                </validate-field>
                                </div>
                        
                        </div>
                    </div>
                </div>
            </tab-content>
            <tab-content title="Company Verification" :before-change="companyVerificationTab" icon="ti-settings">
                 <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">                   
                            <div class="form-row">
                                <div class="form-group col-xl-4 box-arround">
                                    <label class="mr-sm-2">Company Registration / Official Statment</label>
                                    <div class="media align-items-center mb-3">
                                        <div class="media-body">
                                            <p class="mb-0">PDF file to be uploaded only, maximum size of 50MB</p>
                                            <ul>
                                                <li><b>For Singapore Registered Company,</b> please submit your Company's ARCA and Director's Scanned Passport, in a single PDF</li>
                                                <li><b>For Other Countries Registered Company,</b> please submit your Business Registration Certificate and Director's Scanned Passport, in a single PDF</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="file-upload-wrapper" :data-text="form.fileName1">
                                        <input name="company_verification" id="company_verification" type="file" ref="company_verification" accept='application/pdf'
                                                class="file-upload-field" value="" @change="updateFileName1">
                                    </div> 
                                    <div id="preview" class="form-group mt-3">
                                        <a v-if="url_1" :href="url_1" target="_black">{{form.fileName1}}</a>
                                    </div>
                                </div>
                                <div class="form-group col-xl-6 ml-5 box-arround">
                                    <label class="mr-sm-2">You are required to submit the following:</label>
                                   <div>
                                       <ol>
                                            <li><strong>For Singapore Registered Company</strong>, please submit your company's ARCA and Director's Scanned Passport in a single PDF.</li>
                                            <li><strong>For Other Countries Registered Company</strong>, please submit your Business Registration Certificate and Director's Scanned Passport in a single PDF.</li>
                                       </ol>
                                    </div>
                                </div>                                                      
                            </div>                   
                        </div>
                    </div>
                </div>
            </tab-content>
            <tab-content title="Address Verification" :before-change="addressVerificationTab" icon="ti-settings">
                 <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">                   
                            <div class="form-row">
                                <div class="form-group col-xl-6 box-arround">
                                    <label class="mr-sm-2">Utility bills/Bank Statement/Phone bills</label>
                                    <div class="media align-items-center mb-3">
                                        <div class="media-body">                                            
                                            <p class="mb-0">Upload your utility bill or bank statment or phone bills (Image type jpg, png) so that we can verify your address.
                                                </p>
                                                <p class="mb-0">Max file size should be 60kb
                                                </p>
                                        </div>
                                    </div>
                                    <div class="file-upload-wrapper" :data-text="form.fileName2">
                                        <input name="address_verification" id="address_verification" type="file" ref="address_verification" accept='image/*'
                                                class="file-upload-field" value="" @change="updateFileName2">
                                    </div>
                                </div>                                
                                <div class="form-group col-xl-4 ml-5 box-arround">
                                    <div id="preview" class="form-group mt-3">
                                        <img v-if="url_2" :src="url_2" style="width:230px;"  />
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </tab-content>
           <tab-content title="Person In Charge Information"   
                        :before-change="validateFourTab"                   
                        icon="ti-check">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">                   
                            <div class="form-row">
                                <validate-field title="First Name" ref="first_name" field="first_name" :validations.sync="$v.form_four.first_name" class="col-xl-6" placeholder="First name"/>
                                <validate-field title="last Name" ref="last_name" field="last_name" :validations.sync="$v.form_four.last_name" class="col-xl-6" placeholder="Last name"/>
                                <validate-field title="Designation" ref="designation" field="designation" :validations.sync="$v.form_four.designation" class="col-xl-6" placeholder="Designation" />
                                <!--<validate-field title="Date of Birth" ref="birth_date" field="birth_date" :validations.sync="$v.form.birth_date" type="date" class="col-xl-6"/> -->
                                <div class="form-group col-xl-6">
                                    <label class="mr-sm-2">Date of Birth</label>
                                   <datepicker 
                                        v-model="form_four.birth_date" 
                                        name="birth_date"
                                        :disabledDates="disableddatesdob"
                                        input-class="form-control"
                                        class="gray"
                                        >
                                    </datepicker>
                            </div>
                                <validate-field title="Gender" ref="gender" field="gender" :validations.sync="$v.form_four.gender" class="col-xl-6">
                                    <select
                                        v-model="$v.form_four.gender.$model"
                                        id="gender"
                                        class="form-control"
                                        name="gender"
                                        
                                    >
                                        <option value="">Select</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                    </select>
                                </validate-field>
                                <validate-field title="Country" ref="perm_country" field="perm_country" :validations.sync="$v.form_four.perm_country" class="col-xl-6">
                                    <select
                                        v-model="$v.form_four.perm_country.$model"
                                        id="perm_country"
                                        class="form-control"
                                        name="perm_country"
                                        
                                    >
                                        <option value="">Select</option>
                                        <option value="Afghanistan">Afghanistan</option>
                                        <option value="Åland Islands">Åland Islands</option>
                                        <option value="Albania">Albania</option>
                                        <option value="Algeria">Algeria</option>
                                        <option value="American Samoa">American Samoa</option>
                                        <option value="Andorra">Andorra</option>
                                        <option value="Angola">Angola</option>
                                        <option value="Anguilla">Anguilla</option>
                                        <option value="Antarctica">Antarctica</option>
                                        <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                                        <option value="Argentina">Argentina</option>
                                        <option value="Armenia">Armenia</option>
                                        <option value="Aruba">Aruba</option>
                                        <option value="Australia">Australia</option>
                                        <option value="Austria">Austria</option>
                                        <option value="Azerbaijan">Azerbaijan</option>
                                        <option value="Bahamas">Bahamas</option>
                                        <option value="Bahrain">Bahrain</option>
                                        <option value="Bangladesh">Bangladesh</option>
                                        <option value="Barbados">Barbados</option>
                                        <option value="Belarus">Belarus</option>
                                        <option value="Belgium">Belgium</option>
                                        <option value="Belize">Belize</option>
                                        <option value="Benin">Benin</option>
                                        <option value="Bermuda">Bermuda</option>
                                        <option value="Bhutan">Bhutan</option>
                                        <option value="Bolivia">Bolivia</option>
                                        <option value="Bosnia and Herzegovina">Bosnia and Herzegovina
                                        </option>
                                        <option value="Botswana">Botswana</option>
                                        <option value="Bouvet Island">Bouvet Island</option>
                                        <option value="Brazil">Brazil</option>
                                        <option value="British Indian Ocean Territory">British Indian
                                            Ocean Territory</option>
                                        <option value="Brunei Darussalam">Brunei Darussalam</option>
                                        <option value="Bulgaria">Bulgaria</option>
                                        <option value="Burkina Faso">Burkina Faso</option>
                                        <option value="Burundi">Burundi</option>
                                        <option value="Cambodia">Cambodia</option>
                                        <option value="Cameroon">Cameroon</option>
                                        <option value="Canada">Canada</option>
                                        <option value="Cape Verde">Cape Verde</option>
                                        <option value="Cayman Islands">Cayman Islands</option>
                                        <option value="Central African Republic">Central African
                                            Republic</option>
                                        <option value="Chad">Chad</option>
                                        <option value="Chile">Chile</option>
                                        <option value="China">China</option>
                                        <option value="Christmas Island">Christmas Island</option>
                                        <option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands
                                        </option>
                                        <option value="Colombia">Colombia</option>
                                        <option value="Comoros">Comoros</option>
                                        <option value="Congo">Congo</option>
                                        <option value="Congo, The Democratic Republic of The">Congo, The
                                            Democratic Republic of The</option>
                                        <option value="Cook Islands">Cook Islands</option>
                                        <option value="Costa Rica">Costa Rica</option>
                                        <option value="Cote D'ivoire">Cote D'ivoire</option>
                                        <option value="Croatia">Croatia</option>
                                        <option value="Cuba">Cuba</option>
                                        <option value="Cyprus">Cyprus</option>
                                        <option value="Czech Republic">Czech Republic</option>
                                        <option value="Denmark">Denmark</option>
                                        <option value="Djibouti">Djibouti</option>
                                        <option value="Dominica">Dominica</option>
                                        <option value="Dominican Republic">Dominican Republic</option>
                                        <option value="Ecuador">Ecuador</option>
                                        <option value="Egypt">Egypt</option>
                                        <option value="El Salvador">El Salvador</option>
                                        <option value="Equatorial Guinea">Equatorial Guinea</option>
                                        <option value="Eritrea">Eritrea</option>
                                        <option value="Estonia">Estonia</option>
                                        <option value="Ethiopia">Ethiopia</option>
                                        <option value="Falkland Islands (Malvinas)">Falkland Islands
                                            (Malvinas)</option>
                                        <option value="Faroe Islands">Faroe Islands</option>
                                        <option value="Fiji">Fiji</option>
                                        <option value="Finland">Finland</option>
                                        <option value="France">France</option>
                                        <option value="French Guiana">French Guiana</option>
                                        <option value="French Polynesia">French Polynesia</option>
                                        <option value="French Southern Territories">French Southern
                                            Territories</option>
                                        <option value="Gabon">Gabon</option>
                                        <option value="Gambia">Gambia</option>
                                        <option value="Georgia">Georgia</option>
                                        <option value="Germany">Germany</option>
                                        <option value="Ghana">Ghana</option>
                                        <option value="Gibraltar">Gibraltar</option>
                                        <option value="Greece">Greece</option>
                                        <option value="Greenland">Greenland</option>
                                        <option value="Grenada">Grenada</option>
                                        <option value="Guadeloupe">Guadeloupe</option>
                                        <option value="Guam">Guam</option>
                                        <option value="Guatemala">Guatemala</option>
                                        <option value="Guernsey">Guernsey</option>
                                        <option value="Guinea">Guinea</option>
                                        <option value="Guinea-bissau">Guinea-bissau</option>
                                        <option value="Guyana">Guyana</option>
                                        <option value="Haiti">Haiti</option>
                                        <option value="Heard Island and Mcdonald Islands">Heard Island
                                            and Mcdonald Islands</option>
                                        <option value="Holy See (Vatican City State)">Holy See (Vatican
                                            City State)</option>
                                        <option value="Honduras">Honduras</option>
                                        <option value="Hong Kong">Hong Kong</option>
                                        <option value="Hungary">Hungary</option>
                                        <option value="Iceland">Iceland</option>
                                        <option value="India">India</option>
                                        <option value="Indonesia">Indonesia</option>
                                        <option value="Iran, Islamic Republic of">Iran, Islamic Republic
                                            of</option>
                                        <option value="Iraq">Iraq</option>
                                        <option value="Ireland">Ireland</option>
                                        <option value="Isle of Man">Isle of Man</option>
                                        <option value="Israel">Israel</option>
                                        <option value="Italy">Italy</option>
                                        <option value="Jamaica">Jamaica</option>
                                        <option value="Japan">Japan</option>
                                        <option value="Jersey">Jersey</option>
                                        <option value="Jordan">Jordan</option>
                                        <option value="Kazakhstan">Kazakhstan</option>
                                        <option value="Kenya">Kenya</option>
                                        <option value="Kiribati">Kiribati</option>
                                        <option value="Korea, Democratic People's Republic of">Korea,
                                            Democratic People's Republic of</option>
                                        <option value="Korea, Republic of">Korea, Republic of</option>
                                        <option value="Kuwait">Kuwait</option>
                                        <option value="Kyrgyzstan">Kyrgyzstan</option>
                                        <option value="Lao People's Democratic Republic">Lao People's
                                            Democratic Republic</option>
                                        <option value="Latvia">Latvia</option>
                                        <option value="Lebanon">Lebanon</option>
                                        <option value="Lesotho">Lesotho</option>
                                        <option value="Liberia">Liberia</option>
                                        <option value="Libyan Arab Jamahiriya">Libyan Arab Jamahiriya
                                        </option>
                                        <option value="Liechtenstein">Liechtenstein</option>
                                        <option value="Lithuania">Lithuania</option>
                                        <option value="Luxembourg">Luxembourg</option>
                                        <option value="Macao">Macao</option>
                                        <option value="Macedonia, The Former Yugoslav Republic of">
                                            Macedonia, The Former Yugoslav Republic of</option>
                                        <option value="Madagascar">Madagascar</option>
                                        <option value="Malawi">Malawi</option>
                                        <option value="Malaysia">Malaysia</option>
                                        <option value="Maldives">Maldives</option>
                                        <option value="Mali">Mali</option>
                                        <option value="Malta">Malta</option>
                                        <option value="Marshall Islands">Marshall Islands</option>
                                        <option value="Martinique">Martinique</option>
                                        <option value="Mauritania">Mauritania</option>
                                        <option value="Mauritius">Mauritius</option>
                                        <option value="Mayotte">Mayotte</option>
                                        <option value="Mexico">Mexico</option>
                                        <option value="Micronesia, Federated States of">Micronesia,
                                            Federated States of</option>
                                        <option value="Moldova, Republic of">Moldova, Republic of
                                        </option>
                                        <option value="Monaco">Monaco</option>
                                        <option value="Mongolia">Mongolia</option>
                                        <option value="Montenegro">Montenegro</option>
                                        <option value="Montserrat">Montserrat</option>
                                        <option value="Morocco">Morocco</option>
                                        <option value="Mozambique">Mozambique</option>
                                        <option value="Myanmar">Myanmar</option>
                                        <option value="Namibia">Namibia</option>
                                        <option value="Nauru">Nauru</option>
                                        <option value="Nepal">Nepal</option>
                                        <option value="Netherlands">Netherlands</option>
                                        <option value="Netherlands Antilles">Netherlands Antilles
                                        </option>
                                        <option value="New Caledonia">New Caledonia</option>
                                        <option value="New Zealand">New Zealand</option>
                                        <option value="Nicaragua">Nicaragua</option>
                                        <option value="Niger">Niger</option>
                                        <option value="Nigeria">Nigeria</option>
                                        <option value="Niue">Niue</option>
                                        <option value="Norfolk Island">Norfolk Island</option>
                                        <option value="Northern Mariana Islands">Northern Mariana
                                            Islands</option>
                                        <option value="Norway">Norway</option>
                                        <option value="Oman">Oman</option>
                                        <option value="Pakistan">Pakistan</option>
                                        <option value="Palau">Palau</option>
                                        <option value="Palestinian Territory, Occupied">Palestinian
                                            Territory, Occupied</option>
                                        <option value="Panama">Panama</option>
                                        <option value="Papua New Guinea">Papua New Guinea</option>
                                        <option value="Paraguay">Paraguay</option>
                                        <option value="Peru">Peru</option>
                                        <option value="Philippines">Philippines</option>
                                        <option value="Pitcairn">Pitcairn</option>
                                        <option value="Poland">Poland</option>
                                        <option value="Portugal">Portugal</option>
                                        <option value="Puerto Rico">Puerto Rico</option>
                                        <option value="Qatar">Qatar</option>
                                        <option value="Reunion">Reunion</option>
                                        <option value="Romania">Romania</option>
                                        <option value="Russian Federation">Russian Federation</option>
                                        <option value="Rwanda">Rwanda</option>
                                        <option value="Saint Helena">Saint Helena</option>
                                        <option value="Saint Kitts and Nevis">Saint Kitts and Nevis
                                        </option>
                                        <option value="Saint Lucia">Saint Lucia</option>
                                        <option value="Saint Pierre and Miquelon">Saint Pierre and
                                            Miquelon</option>
                                        <option value="Saint Vincent and The Grenadines">Saint Vincent
                                            and The Grenadines</option>
                                        <option value="Samoa">Samoa</option>
                                        <option value="San Marino">San Marino</option>
                                        <option value="Sao Tome and Principe">Sao Tome and Principe
                                        </option>
                                        <option value="Saudi Arabia">Saudi Arabia</option>
                                        <option value="Senegal">Senegal</option>
                                        <option value="Serbia">Serbia</option>
                                        <option value="Seychelles">Seychelles</option>
                                        <option value="Sierra Leone">Sierra Leone</option>
                                        <option value="Singapore">Singapore</option>
                                        <option value="Slovakia">Slovakia</option>
                                        <option value="Slovenia">Slovenia</option>
                                        <option value="Solomon Islands">Solomon Islands</option>
                                        <option value="Somalia">Somalia</option>
                                        <option value="South Africa">South Africa</option>
                                        <option value="South Georgia and The South Sandwich Islands">
                                            South Georgia and The South Sandwich Islands</option>
                                        <option value="Spain">Spain</option>
                                        <option value="Sri Lanka">Sri Lanka</option>
                                        <option value="Sudan">Sudan</option>
                                        <option value="Suriname">Suriname</option>
                                        <option value="Svalbard and Jan Mayen">Svalbard and Jan Mayen
                                        </option>
                                        <option value="Swaziland">Swaziland</option>
                                        <option value="Sweden">Sweden</option>
                                        <option value="Switzerland">Switzerland</option>
                                        <option value="Syrian Arab Republic">Syrian Arab Republic
                                        </option>
                                        <option value="Taiwan, Province of China">Taiwan, Province of
                                            China</option>
                                        <option value="Tajikistan">Tajikistan</option>
                                        <option value="Tanzania, United Republic of">Tanzania, United
                                            Republic of</option>
                                        <option value="Thailand">Thailand</option>
                                        <option value="Timor-leste">Timor-leste</option>
                                        <option value="Togo">Togo</option>
                                        <option value="Tokelau">Tokelau</option>
                                        <option value="Tonga">Tonga</option>
                                        <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                                        <option value="Tunisia">Tunisia</option>
                                        <option value="Turkey">Turkey</option>
                                        <option value="Turkmenistan">Turkmenistan</option>
                                        <option value="Turks and Caicos Islands">Turks and Caicos
                                            Islands</option>
                                        <option value="Tuvalu">Tuvalu</option>
                                        <option value="Uganda">Uganda</option>
                                        <option value="Ukraine">Ukraine</option>
                                        <option value="United Arab Emirates">United Arab Emirates
                                        </option>
                                        <option value="United Kingdom">United Kingdom</option>
                                        <option value="United States">United States</option>
                                        <option value="United States Minor Outlying Islands">United
                                            States Minor Outlying Islands</option>
                                        <option value="Uruguay">Uruguay</option>
                                        <option value="Uzbekistan">Uzbekistan</option>
                                        <option value="Vanuatu">Vanuatu</option>
                                        <option value="Venezuela">Venezuela</option>
                                        <option value="Viet Nam">Viet Nam</option>
                                        <option value="Virgin Islands, British">Virgin Islands, British
                                        </option>
                                        <option value="Virgin Islands, U.S.">Virgin Islands, U.S.
                                        </option>
                                        <option value="Wallis and Futuna">Wallis and Futuna</option>
                                        <option value="Western Sahara">Western Sahara</option>
                                        <option value="Yemen">Yemen</option>
                                        <option value="Zambia">Zambia</option>
                                        <option value="Zimbabwe">Zimbabwe</option>
                                    </select>
                                </validate-field>
                                <validate-field title="Resident Country" ref="present_country" field="present_country" :validations.sync="$v.form_four.present_country" class="col-xl-6">
                                    <select
                                        v-model="$v.form_four.present_country.$model"
                                        id="present_country"
                                        class="form-control"
                                        name="present_country"
                                    >
                                        <option value="">Select</option>
                                        <option value="Afghanistan">Afghanistan</option>
                                        <option value="Åland Islands">Åland Islands</option>
                                        <option value="Albania">Albania</option>
                                        <option value="Algeria">Algeria</option>
                                        <option value="American Samoa">American Samoa</option>
                                        <option value="Andorra">Andorra</option>
                                        <option value="Angola">Angola</option>
                                        <option value="Anguilla">Anguilla</option>
                                        <option value="Antarctica">Antarctica</option>
                                        <option value="Antigua and Barbuda">Antigua and Barbuda</option>
                                        <option value="Argentina">Argentina</option>
                                        <option value="Armenia">Armenia</option>
                                        <option value="Aruba">Aruba</option>
                                        <option value="Australia">Australia</option>
                                        <option value="Austria">Austria</option>
                                        <option value="Azerbaijan">Azerbaijan</option>
                                        <option value="Bahamas">Bahamas</option>
                                        <option value="Bahrain">Bahrain</option>
                                        <option value="Bangladesh">Bangladesh</option>
                                        <option value="Barbados">Barbados</option>
                                        <option value="Belarus">Belarus</option>
                                        <option value="Belgium">Belgium</option>
                                        <option value="Belize">Belize</option>
                                        <option value="Benin">Benin</option>
                                        <option value="Bermuda">Bermuda</option>
                                        <option value="Bhutan">Bhutan</option>
                                        <option value="Bolivia">Bolivia</option>
                                        <option value="Bosnia and Herzegovina">Bosnia and Herzegovina
                                        </option>
                                        <option value="Botswana">Botswana</option>
                                        <option value="Bouvet Island">Bouvet Island</option>
                                        <option value="Brazil">Brazil</option>
                                        <option value="British Indian Ocean Territory">British Indian
                                            Ocean Territory</option>
                                        <option value="Brunei Darussalam">Brunei Darussalam</option>
                                        <option value="Bulgaria">Bulgaria</option>
                                        <option value="Burkina Faso">Burkina Faso</option>
                                        <option value="Burundi">Burundi</option>
                                        <option value="Cambodia">Cambodia</option>
                                        <option value="Cameroon">Cameroon</option>
                                        <option value="Canada">Canada</option>
                                        <option value="Cape Verde">Cape Verde</option>
                                        <option value="Cayman Islands">Cayman Islands</option>
                                        <option value="Central African Republic">Central African
                                            Republic</option>
                                        <option value="Chad">Chad</option>
                                        <option value="Chile">Chile</option>
                                        <option value="China">China</option>
                                        <option value="Christmas Island">Christmas Island</option>
                                        <option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands
                                        </option>
                                        <option value="Colombia">Colombia</option>
                                        <option value="Comoros">Comoros</option>
                                        <option value="Congo">Congo</option>
                                        <option value="Congo, The Democratic Republic of The">Congo, The
                                            Democratic Republic of The</option>
                                        <option value="Cook Islands">Cook Islands</option>
                                        <option value="Costa Rica">Costa Rica</option>
                                        <option value="Cote D'ivoire">Cote D'ivoire</option>
                                        <option value="Croatia">Croatia</option>
                                        <option value="Cuba">Cuba</option>
                                        <option value="Cyprus">Cyprus</option>
                                        <option value="Czech Republic">Czech Republic</option>
                                        <option value="Denmark">Denmark</option>
                                        <option value="Djibouti">Djibouti</option>
                                        <option value="Dominica">Dominica</option>
                                        <option value="Dominican Republic">Dominican Republic</option>
                                        <option value="Ecuador">Ecuador</option>
                                        <option value="Egypt">Egypt</option>
                                        <option value="El Salvador">El Salvador</option>
                                        <option value="Equatorial Guinea">Equatorial Guinea</option>
                                        <option value="Eritrea">Eritrea</option>
                                        <option value="Estonia">Estonia</option>
                                        <option value="Ethiopia">Ethiopia</option>
                                        <option value="Falkland Islands (Malvinas)">Falkland Islands
                                            (Malvinas)</option>
                                        <option value="Faroe Islands">Faroe Islands</option>
                                        <option value="Fiji">Fiji</option>
                                        <option value="Finland">Finland</option>
                                        <option value="France">France</option>
                                        <option value="French Guiana">French Guiana</option>
                                        <option value="French Polynesia">French Polynesia</option>
                                        <option value="French Southern Territories">French Southern
                                            Territories</option>
                                        <option value="Gabon">Gabon</option>
                                        <option value="Gambia">Gambia</option>
                                        <option value="Georgia">Georgia</option>
                                        <option value="Germany">Germany</option>
                                        <option value="Ghana">Ghana</option>
                                        <option value="Gibraltar">Gibraltar</option>
                                        <option value="Greece">Greece</option>
                                        <option value="Greenland">Greenland</option>
                                        <option value="Grenada">Grenada</option>
                                        <option value="Guadeloupe">Guadeloupe</option>
                                        <option value="Guam">Guam</option>
                                        <option value="Guatemala">Guatemala</option>
                                        <option value="Guernsey">Guernsey</option>
                                        <option value="Guinea">Guinea</option>
                                        <option value="Guinea-bissau">Guinea-bissau</option>
                                        <option value="Guyana">Guyana</option>
                                        <option value="Haiti">Haiti</option>
                                        <option value="Heard Island and Mcdonald Islands">Heard Island
                                            and Mcdonald Islands</option>
                                        <option value="Holy See (Vatican City State)">Holy See (Vatican
                                            City State)</option>
                                        <option value="Honduras">Honduras</option>
                                        <option value="Hong Kong">Hong Kong</option>
                                        <option value="Hungary">Hungary</option>
                                        <option value="Iceland">Iceland</option>
                                        <option value="India">India</option>
                                        <option value="Indonesia">Indonesia</option>
                                        <option value="Iran, Islamic Republic of">Iran, Islamic Republic
                                            of</option>
                                        <option value="Iraq">Iraq</option>
                                        <option value="Ireland">Ireland</option>
                                        <option value="Isle of Man">Isle of Man</option>
                                        <option value="Israel">Israel</option>
                                        <option value="Italy">Italy</option>
                                        <option value="Jamaica">Jamaica</option>
                                        <option value="Japan">Japan</option>
                                        <option value="Jersey">Jersey</option>
                                        <option value="Jordan">Jordan</option>
                                        <option value="Kazakhstan">Kazakhstan</option>
                                        <option value="Kenya">Kenya</option>
                                        <option value="Kiribati">Kiribati</option>
                                        <option value="Korea, Democratic People's Republic of">Korea,
                                            Democratic People's Republic of</option>
                                        <option value="Korea, Republic of">Korea, Republic of</option>
                                        <option value="Kuwait">Kuwait</option>
                                        <option value="Kyrgyzstan">Kyrgyzstan</option>
                                        <option value="Lao People's Democratic Republic">Lao People's
                                            Democratic Republic</option>
                                        <option value="Latvia">Latvia</option>
                                        <option value="Lebanon">Lebanon</option>
                                        <option value="Lesotho">Lesotho</option>
                                        <option value="Liberia">Liberia</option>
                                        <option value="Libyan Arab Jamahiriya">Libyan Arab Jamahiriya
                                        </option>
                                        <option value="Liechtenstein">Liechtenstein</option>
                                        <option value="Lithuania">Lithuania</option>
                                        <option value="Luxembourg">Luxembourg</option>
                                        <option value="Macao">Macao</option>
                                        <option value="Macedonia, The Former Yugoslav Republic of">
                                            Macedonia, The Former Yugoslav Republic of</option>
                                        <option value="Madagascar">Madagascar</option>
                                        <option value="Malawi">Malawi</option>
                                        <option value="Malaysia">Malaysia</option>
                                        <option value="Maldives">Maldives</option>
                                        <option value="Mali">Mali</option>
                                        <option value="Malta">Malta</option>
                                        <option value="Marshall Islands">Marshall Islands</option>
                                        <option value="Martinique">Martinique</option>
                                        <option value="Mauritania">Mauritania</option>
                                        <option value="Mauritius">Mauritius</option>
                                        <option value="Mayotte">Mayotte</option>
                                        <option value="Mexico">Mexico</option>
                                        <option value="Micronesia, Federated States of">Micronesia,
                                            Federated States of</option>
                                        <option value="Moldova, Republic of">Moldova, Republic of
                                        </option>
                                        <option value="Monaco">Monaco</option>
                                        <option value="Mongolia">Mongolia</option>
                                        <option value="Montenegro">Montenegro</option>
                                        <option value="Montserrat">Montserrat</option>
                                        <option value="Morocco">Morocco</option>
                                        <option value="Mozambique">Mozambique</option>
                                        <option value="Myanmar">Myanmar</option>
                                        <option value="Namibia">Namibia</option>
                                        <option value="Nauru">Nauru</option>
                                        <option value="Nepal">Nepal</option>
                                        <option value="Netherlands">Netherlands</option>
                                        <option value="Netherlands Antilles">Netherlands Antilles
                                        </option>
                                        <option value="New Caledonia">New Caledonia</option>
                                        <option value="New Zealand">New Zealand</option>
                                        <option value="Nicaragua">Nicaragua</option>
                                        <option value="Niger">Niger</option>
                                        <option value="Nigeria">Nigeria</option>
                                        <option value="Niue">Niue</option>
                                        <option value="Norfolk Island">Norfolk Island</option>
                                        <option value="Northern Mariana Islands">Northern Mariana
                                            Islands</option>
                                        <option value="Norway">Norway</option>
                                        <option value="Oman">Oman</option>
                                        <option value="Pakistan">Pakistan</option>
                                        <option value="Palau">Palau</option>
                                        <option value="Palestinian Territory, Occupied">Palestinian
                                            Territory, Occupied</option>
                                        <option value="Panama">Panama</option>
                                        <option value="Papua New Guinea">Papua New Guinea</option>
                                        <option value="Paraguay">Paraguay</option>
                                        <option value="Peru">Peru</option>
                                        <option value="Philippines">Philippines</option>
                                        <option value="Pitcairn">Pitcairn</option>
                                        <option value="Poland">Poland</option>
                                        <option value="Portugal">Portugal</option>
                                        <option value="Puerto Rico">Puerto Rico</option>
                                        <option value="Qatar">Qatar</option>
                                        <option value="Reunion">Reunion</option>
                                        <option value="Romania">Romania</option>
                                        <option value="Russian Federation">Russian Federation</option>
                                        <option value="Rwanda">Rwanda</option>
                                        <option value="Saint Helena">Saint Helena</option>
                                        <option value="Saint Kitts and Nevis">Saint Kitts and Nevis
                                        </option>
                                        <option value="Saint Lucia">Saint Lucia</option>
                                        <option value="Saint Pierre and Miquelon">Saint Pierre and
                                            Miquelon</option>
                                        <option value="Saint Vincent and The Grenadines">Saint Vincent
                                            and The Grenadines</option>
                                        <option value="Samoa">Samoa</option>
                                        <option value="San Marino">San Marino</option>
                                        <option value="Sao Tome and Principe">Sao Tome and Principe
                                        </option>
                                        <option value="Saudi Arabia">Saudi Arabia</option>
                                        <option value="Senegal">Senegal</option>
                                        <option value="Serbia">Serbia</option>
                                        <option value="Seychelles">Seychelles</option>
                                        <option value="Sierra Leone">Sierra Leone</option>
                                        <option value="Singapore">Singapore</option>
                                        <option value="Slovakia">Slovakia</option>
                                        <option value="Slovenia">Slovenia</option>
                                        <option value="Solomon Islands">Solomon Islands</option>
                                        <option value="Somalia">Somalia</option>
                                        <option value="South Africa">South Africa</option>
                                        <option value="South Georgia and The South Sandwich Islands">
                                            South Georgia and The South Sandwich Islands</option>
                                        <option value="Spain">Spain</option>
                                        <option value="Sri Lanka">Sri Lanka</option>
                                        <option value="Sudan">Sudan</option>
                                        <option value="Suriname">Suriname</option>
                                        <option value="Svalbard and Jan Mayen">Svalbard and Jan Mayen
                                        </option>
                                        <option value="Swaziland">Swaziland</option>
                                        <option value="Sweden">Sweden</option>
                                        <option value="Switzerland">Switzerland</option>
                                        <option value="Syrian Arab Republic">Syrian Arab Republic
                                        </option>
                                        <option value="Taiwan, Province of China">Taiwan, Province of
                                            China</option>
                                        <option value="Tajikistan">Tajikistan</option>
                                        <option value="Tanzania, United Republic of">Tanzania, United
                                            Republic of</option>
                                        <option value="Thailand">Thailand</option>
                                        <option value="Timor-leste">Timor-leste</option>
                                        <option value="Togo">Togo</option>
                                        <option value="Tokelau">Tokelau</option>
                                        <option value="Tonga">Tonga</option>
                                        <option value="Trinidad and Tobago">Trinidad and Tobago</option>
                                        <option value="Tunisia">Tunisia</option>
                                        <option value="Turkey">Turkey</option>
                                        <option value="Turkmenistan">Turkmenistan</option>
                                        <option value="Turks and Caicos Islands">Turks and Caicos
                                            Islands</option>
                                        <option value="Tuvalu">Tuvalu</option>
                                        <option value="Uganda">Uganda</option>
                                        <option value="Ukraine">Ukraine</option>
                                        <option value="United Arab Emirates">United Arab Emirates
                                        </option>
                                        <option value="United Kingdom">United Kingdom</option>
                                        <option value="United States">United States</option>
                                        <option value="United States Minor Outlying Islands">United
                                            States Minor Outlying Islands</option>
                                        <option value="Uruguay">Uruguay</option>
                                        <option value="Uzbekistan">Uzbekistan</option>
                                        <option value="Vanuatu">Vanuatu</option>
                                        <option value="Venezuela">Venezuela</option>
                                        <option value="Viet Nam">Viet Nam</option>
                                        <option value="Virgin Islands, British">Virgin Islands, British
                                        </option>
                                        <option value="Virgin Islands, U.S.">Virgin Islands, U.S.
                                        </option>
                                        <option value="Wallis and Futuna">Wallis and Futuna</option>
                                        <option value="Western Sahara">Western Sahara</option>
                                        <option value="Yemen">Yemen</option>
                                        <option value="Zambia">Zambia</option>
                                        <option value="Zimbabwe">Zimbabwe</option>
                                    </select>
                                </validate-field>
                                <validate-field title="Present Address" ref="present_address" field="present_address" :validations.sync="$v.form_four.present_address" class="col-xl-6"/>
                                <validate-field title="Phone" field="phone" :validations.sync="$v.form_four.phone" class="col-xl-6" :custom-errors="customErrors.phone">
                                    <vue-phone-number-input 
                                            v-model="$v.form_four.phone.$model"
                                            name="phone" 
                                            id="phone" 
                                            :no-flags="true" 
                                            :show-code-on-list="true"
                                            :default-country-code="national_number"
                                            size="lg"
                                            :border-radius="15"
                                            @update="phone_json = $event"
                                        />          
                                </validate-field>
                                <validate-field title="Email" ref="email" field="email" :validations.sync="$v.form_four.email" class="col-xl-6" :custom-errors="customErrors.email"/>                        
                            </div>                   
                        </div>
                    </div>
                </div>
            </tab-content>
            <tab-content title="Employment Proof" icon="ti-settings">
                 <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">                   
                            <div class="form-row">
                                <div class="form-group col-xl-4 box-arround">
                                    <label class="mr-sm-2">Employment Letter</label>
                                    <div class="media align-items-center mb-3">
                                        <div class="media-body">                                            
                                             <p class="mb-0">Upload your employment letter as a proof (Image type jpg, png) that you are a employee of this company.
                                                </p>
                                                <p class="mb-0">Max file size should be 60kb
                                                </p>
                                        </div>
                                    </div>
                                    <div class="file-upload-wrapper" :data-text="form.fileName3">
                                        <input name="employment_letter" id="employment_letter" type="file" ref="employment_letter" accept='image/*'
                                                class="file-upload-field" value="" @change="updateFileName3">
                                    </div> 
                                     <div id="preview" class="form-group mt-3">
                                      <!-- <a v-if="url_3" href="javascript:void(0);" v-on:click="isEmployee = !isEmployee">Click to Preview</a> -->
                                        <img v-if="url_3" :src="url_3" style="width:230px;"  />
                                    </div>
                                </div>
                                <div class="form-group col-xl-6 ml-5 box-arround">
                                    <label class="mr-sm-2">Sample</label>
                                   <div>
                                        <img src="/images/id.png" style="width:80%;" />
                                    </div>
                                </div>
                                <div class="form-group col-12" style="display:none;">
                                    <button ref="submit" class="btn btn-success pl-5 pr-5">Save</button>
                                </div>
                            </div>                 
                        </div>
                    </div>
                </div>           
            </tab-content>
            <div v-if="errorMsg">
                <span class="error">{{errorMsg}}</span>
            </div>
            <div class="loader" v-if="loadingWizard"></div>
            
            </form-wizard>
     </form>
    </div>
        <div class="card" v-else>
        <div class="card-header">
            <h4 class="card-title">Company Verification</h4>
        </div>
        <div class="card-body">
            <div class="form">
                <ul class="linked_account">
                    <li>
                    <div class="row">
                    <h4 class="col-9">{{verification.message}}</h4>
                    </div>
                        <div class="row"> 
                            <div class="col-9">
                                <div class="media">
                                    <span class="mr-3"><i class="fa fa-file"></i></span>
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-1">{{verification.ref_no}}</h5>
                                        <p v-if="verification.status =='success'">{{verification.completion_date}}</p>
                                        <p v-else>{{verification.application_date}}</p>
                                    </div>                                    
                                </div>
                            </div>
                           <div class="col-3">
                                <div class="verify">
                                    <div class="verified" v-if="verification.is_completed == '1' && verification.status =='success'">
                                        <span><i class="la la-check"></i></span>
                                        <a href="#">Success</a>
                                    </div>
                                    <div v-else-if="verification.status =='rejected'" class="not-verify">
                                        <span><i class="la la-times"></i></span>
                                        <a href="#">Rejected</a>
                                    </div>
                                    <div v-else-if="verification.status =='inprogress'" class="inprogress">
                                        <span><i class="la la-tasks"></i></span>
                                        <a href="#">In Progress</a>
                                    </div>
                                    <div v-else-if="verification.status =='submitted'" class="submitted">
                                        <span><i class="la la-bars"></i></span>
                                        <a href="#">Submitted</a>
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </li>                  
                </ul>

                <!-- <div class="mt-5">
                    <router-link to="/dashboard/verify-step-5" class="btn btn-primary px-4 mr-3">Add Bank
                        Account</router-link>
                    <router-link to="/dashboard/verify-step-1" class="btn btn-success px-4">Add Debit
                        Account</router-link>
                </div> -->
            </div>
        </div>
    </div>

</template>

<script>
    import app from '@app/App.vue';
    import validateField from '@app/components/ValidateField.vue';
    import {required, email, minLength} from 'vuelidate/lib/validators';
    import {FormWizard, TabContent} from 'vue-form-wizard';
    import axios from 'axios';
    import { API_BASE_URL } from './../../../config';
    import 'izitoast/dist/css/iziToast.min.css'
    import iZtoast from 'izitoast';
    import moment from 'moment';

    const toast = {
        error: (message, title = 'Error') => {
            return iZtoast.error({
                title: title,
                message: message,
                position: 'topRight',
                backgroundColor: '#FF788E',
                messageColor: '#FFF',
            });
        },
        success: (message, title = 'Success') => {
            return iZtoast.success({
                title: title,
                message: message,
                position: 'topRight',
                backgroundColor: '#63b43e',
                messageColor: '#FFF',
            });
        }
    };

// custom validations
    const validateName = name => {
    if (!name.length) {
        return { valid: false, error: "This field is required" };
    }
    return { valid: true, error: null };
    };

const validateEmail = email => {
  if (!email.length) {
    return { valid: false, error: "This field is required" };
  }
  if (!email.match(/^(([^<>()\]\\.,;:\s@"]+(\.[^<>()\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,24}))$/)) {
    return { valid: false, error: "Please, enter a valid email." };
  }
  return { valid: true, error: null };
};

const validEmail = email => {
    if (!email.match(/^(([^<>()\]\\.,;:\s@"]+(\.[^<>()\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,24}))$/)) {
        return false;
    }
    return true;
};
const validImageTypes = ['image/gif', 'image/jpeg', 'image/png'];

    export default {
        extends: app,
        components: {validateField,FormWizard, TabContent},
        
        data() {
            return {
                phone_json: null,
                loadingWizard: false,
                errorMsg: '',
                errors: {},
                form:{
                    company_name: '',
                    address: '',
                    reg_no: '',
                    company_phone: '',
                    country: '',
                },
                form_four:{
                    first_name: '',
                    last_name: '',
                    designation: '',
                    birth_date: '',
                    gender: '',
                    perm_country: '',
                    present_country: '',
                    present_address: '',
                    phone: '',
                    email: '',   
                },
                url_1:null,
                url_2:null,
                url_3:null,
                selectedDate:'',
                DatePickerFormat: "yyyy-MM-dd",
                disabledDates: {
                    to: new Date(new Date().setDate(new Date().getDate()+1)),
                    from: new Date(new Date().setDate(new Date().getDate()+9)),
                    days: [6, 0],
                },
                disableddatesdob: {
                    from: new Date(new Date().setFullYear(new Date().getFullYear()-18)),
                },
                customErrors: {
                    phone: {valid_phone: 'Please enter a valid phone number'},
                    email: {exists: 'Email already exists, please another'},
                },
                verification:{is_completed:0},
                no_of_cards:'',
                isCompanyReg:false,
                isBills:false,
                isEmployee:false,
                national_number:'SG',
                submitted:0,
                application_id:'',
                fileName1_changed:false,
                fileName2_changed:false,
            }
        },

        validations: {
            form:{
                company_name: {required},
                address: {required},
                reg_no: {required},
                company_phone: {required},
                country: {required},
            },
            form_four:{
                first_name: {required},
                last_name: {required},
                designation: {required},
                birth_date: {required},
                gender: {required},
                perm_country: {required},
                present_country: {required},
                present_address: {required},
                phone: {
                    required,
                    valid_phone:function(model) {
                        if(this.phone_json){
                            return this.phone_json.isValid
                        }
                        else{
                            return true;
                        }
                    }
                },
                email: {
                    required, 
                    email:function(value) {
                        return validEmail(value);
                    },
                    exists:function(value) {
                        // console.log(value);
                        if(!validEmail(value)){
                            return true;
                        }

                        return axios.post(API_BASE_URL + '/email_already_exists', {email : value})
                        .then((res) => {
                            return !res.data.success;
                        })
                        .catch((error) => {
                        }).finally((error) => {
                            console.log(error);
                            return false;
                        }) 
                    }
                },
            },
            no_of_cards:{},  
        },
        mounted() {
            this.checkCompanyDocs();
        },
        methods: {
            updateFileName1($e) {              
                this.form.fileName1 = $e.target.value.replace(/.*(\/|\\)/, '');
                const file = $e.target.files[0];
                this.url_1 = "";
                this.fileName1_changed = true;
                if (file && file.type == "application/pdf" && file.size < 52428800) {
                    this.url_1 = URL.createObjectURL(file);
                }
                else{
                    toast.error("Please upload a pdf file less than 50mb for Company Registration / Official Statment");
                }
            },
            updateFileName2($e) {
                this.form.fileName2 = $e.target.value.replace(/.*(\/|\\)/, '');
                const file = $e.target.files[0];
                this.url_2 = "";
                this.fileName2_changed = true;
                if (file && validImageTypes.includes(file.type) && file.size < 61440) {
                    this.url_2 = URL.createObjectURL(file);
                }
                else{
                    toast.error("Please upload file type 'image/jpeg', 'image/png' less than 60kb for Utility bills");
                }
            },
            updateFileName3($e) {
                this.form.fileName3 = $e.target.value.replace(/.*(\/|\\)/, '');
                const file = $e.target.files[0];
                this.url_3 = "";
                if (file && validImageTypes.includes(file.type) && file.size < 61440) {
                    this.url_3 = URL.createObjectURL(file);
                }
                else{
                    toast.error("Please upload file type 'image/jpeg', 'image/png' less than 60kb for Employment proof");
                }
            },
            companyVerificationTab: function(){
                this.errors = {};
                const company_verification = this.$refs.company_verification.files[0];
                if (!company_verification) {
                    this.errors.company_verification = "Please upload Company Registration / Official Statment";
                    toast.error('Please upload Company Registration / Official Statment');
                    return false;
                }
                if(company_verification && (company_verification.type != "application/pdf" || company_verification.size > 52428800)){
                    this.errors.company_verification = "Please upload a PDF file less than 50mb for Company Registration / Official Statment";
                    toast.error("Please upload a PDF file less than 50mb for Company Registration / Official Statment");
                    return false;
                }
                if(company_verification){
                    let formData = new FormData();
                    formData.append('company_verification', this.$refs.company_verification.files[0]);
                    formData.append('application_id', this.application_id);
                    console.log(formData);
                    if(this.fileName1_changed){
                        this.fileName1_changed = false;
                        return this.saveMedia(formData);
                    }
                    else{
                        return true; //already uploaded
                    }
                }
                else{
                    return true;
                }
            },
            addressVerificationTab: function(){
                this.errors = {};
                const address_verification = this.$refs.address_verification.files[0];

                if (!address_verification) {
                    this.errors.address_verification = "Please upload Utility bills for address verification";
                    toast.error('Please upload Utility bills for address verification');
                    return false;
                }
                if(address_verification && (!validImageTypes.includes(address_verification.type) || address_verification.size > 61440)){
                    this.errors.address_verification = "Please upload file type 'image/jpeg', 'image/png' less than 60kb for Utility bills";
                    toast.error("Please upload file type 'image/jpeg', 'image/png' less than 60kb for Utility bills");
                    return false;
                }

                if(address_verification){
                    let formData = new FormData();
                    formData.append('address_verification', this.$refs.address_verification.files[0]);
                    formData.append('application_id', this.application_id);
                    console.log(formData);
                    if(this.fileName2_changed){
                        this.fileName2_changed = false;
                        return this.saveMedia(formData);
                    }
                    else{
                        return true; //already uploaded
                    }
                }
                else{
                    return true;
                }
            },
            checkCompanyDocs(){
                let userID = this.$session.get('ref_model_id');
                let loader = this.$loading.show({
                    // Optional parameters
                    container: this.fullPage ? null : this.$refs.formContainer,
                    canCancel: false,
                    onCancel: this.onCancel,
                    color: '#342C58',
                });
                let headers = {
                    Authorization: 'Bearer '+this.$session.get('authtoken'),
                    Accept: 'application/json',
                }

                return axios.get(API_BASE_URL + '/check/company/docs', {headers}).then((res) => { 
                    if(res.data.response!=0){
                        this.verification =   res.data.response;  
                        this.verification.message =   res.data.message;  
                        if(this.verification.is_completed==0){  
                            console.log(this.verification.id); 
                            if(this.verification.id){
                                this.$router.push('/dashboard/settings/company/application/'+this.verification.id); 
                            }
                            else{
                                this.companyData();
                            }  
                        }                  
                    }
                    else{      
                        this.verification.is_completed=0;
                        this.verification.message =   res.data.message;  
                        //console.log(this.verification);
                        this.companyData();
                    }
                }).catch((error) => {
                    //toast.error(error.response.data.error);
                }).finally((error) => {
                    loader.hide();
                }) 
            },
            companyData(){
                let userID = this.$session.get('ref_model_id');
                let loader = this.$loading.show({
                    // Optional parameters
                    container: this.fullPage ? null : this.$refs.formContainer,
                    canCancel: false,
                    onCancel: this.onCancel,
                    color: '#342C58',
                });
                let headers = {
                    Authorization: 'Bearer '+this.$session.get('authtoken'),
                    Accept: 'application/json',
                }
                return axios.get(API_BASE_URL + '/get/company/customer/profile', {headers}).then((res) => {
                    this.form = res.data.response;    
                    this.form.address = res.data.response.address + " (" + res.data.response.post_code + ")";
                    
                    var default_dob = new Date(new Date().setFullYear(new Date().getFullYear()-19));
                    this.is_default_birth_date = (this.form_four.birth_date) ? false : true;
                    this.form_four.birth_date = (this.form_four.birth_date) ? this.form_four.birth_date : default_dob; 
                }).catch((error) => {
                    //toast.error(error.response.data.error);
                }).finally((error) => {
                    loader.hide();
                }) 
            },
            submit() {
                this.errors = {};
                const employment_letter = this.$refs.employment_letter.files[0];
                if (!employment_letter) {
                    this.errors.employment_letter = "Please upload Employment proof";
                    toast.error('Please upload Employment proof');
                    return false;
                }
                if(employment_letter && (!validImageTypes.includes(employment_letter.type) || employment_letter.size > 61440)){
                    this.errors.employment_letter = "Please upload file type 'image/jpeg', 'image/png' less than 60kb for Employment proof";
                    toast.error("Please upload file type 'image/jpeg', 'image/png' less than 60kb for Employment proof");
                    return false;
                }
                this.submitted++;
                console.log(this.submitted);
                if(this.submitted > 1){
                    console.log("form already submitted");
                    return false;
                }
                let formData = new FormData();
                formData.append('last_step', 1);
                formData.append('application_id', this.application_id);
                formData.append('employment_letter', this.$refs.employment_letter.files[0]);
                if(this.saveMedia(formData)){
                    toast.success(res.data.message);
                    this.$router.push('/dashboard/card-success');
                }
                else{
                    return false;
                }
            },
            saveMedia(formData) {
                let headers = {
                    Authorization: 'Bearer '+this.$session.get('authtoken'),
                    Accept: 'application/json',
                }
                
                return axios.post(API_BASE_URL + '/card/application/company_app_media_upload', formData,{headers})
                .then((res) => {
                    this.application_id = res.data.app_id;
                    return true;
                })
                .catch((error) => {
                    console.log(error.response.data.error);
                    toast.error(error.response.data.error);
                    return false;
                }).finally((error) => {
                    return true;
                }) 
            },
            onComplete: function(){
                this.$refs.submit.click();                 
            },
            setLoading: function(value) {
                this.loadingWizard = value
            },
            validateFirstTab: function () {
                this.$v.form.$touch();
                return !this.$v.form.$invalid;
            },
            validateFourTab: function(){
                this.$v.form_four.$touch();
                if(!this.$v.form_four.$invalid){
                    this.form_four.phone= this.phone_json.formatInternational;
                    this.form_four.country_code = this.phone_json.countryCode;

                    let formData = new FormData();
                    formData.append('application_id', this.application_id);
                    formData.append('first_name', this.form_four.first_name);
                    formData.append('last_name', this.form_four.last_name);
                    formData.append('email', this.form_four.email);
                    formData.append('phone', this.form_four.phone);
                    formData.append('country_code', this.form_four.country_code);
                    formData.append('designation', this.form_four.designation);
                    formData.append('birth_date', this.form_four.birth_date);
                    formData.append('gender', this.form_four.gender);
                    formData.append('present_address', this.form_four.present_address);
                    formData.append('present_country', this.form_four.present_country);
                    formData.append('perm_country', this.form_four.perm_country);
                    console.log(formData);
                    let loader = this.$loading.show({
                        // Optional parameters
                        container: this.fullPage ? null : this.$refs.formContainer,
                        canCancel: false,
                        onCancel: this.onCancel,
                        color: '#342C58',
                    });
                    let headers = {
                        Authorization: 'Bearer '+this.$session.get('authtoken'),
                        Accept: 'application/json',
                    }
                    return axios.post(API_BASE_URL + '/card/application/company/customer', formData,{headers})
                    .then((res) => {
                        return (res.data.success == 1) ? true : false;
                        // toast.success(res.data.message);
                        // this.$router.push('/dashboard/card-success');
                    })
                    .catch((error) => {
                        console.log(error.response.data.error);
                        toast.error(error.response.data.error);     
                        return false;
                    }).finally((error) => {
                        loader.hide();
                        return true;
                    }) 
                }
                else{
                    return false;
                }
            },
            handleValidation: function(isValid, tabIndex){                
                console.log('Tab: '+tabIndex+ ' valid: '+isValid);
            },
            handleErrorMessage: function(errorMsg){
                this.errorMsg = errorMsg
            },            
        }
    }
</script>
