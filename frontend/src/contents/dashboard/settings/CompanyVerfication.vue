<template>
    <div class="row" v-if="verification.is_completed == '0'">  
        <form @submit.prevent="submit" name="myform" class="personal_validate" enctype="multipart/form-data" style="width:100%;"> 
            <form-wizard @on-complete="onComplete"
                        @on-loading="setLoading"
                        @on-validate="handleValidation"
                        @on-error="handleErrorMessage"
                        shape="circle"
                        finish-button-text="Submit"
                        color="#77C454">
            <tab-content title="Basic Information" 
                        :before-change="validateFirstTab"                       
                        icon="ti-user">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">                   
                                <div class="form-row">
                                    <validate-field title="Company Name" field="company_name" ref="company_name" :validations.sync="$v.form.company_name" class="col-xl-6" placeholder="Company Name" disable_validate="1"/>
                                    <validate-field title="Company Address" field="address" ref="address" :validations.sync="$v.form.address" class="col-xl-6" placeholder="Company Address" />
                                    <validate-field title="Company Registration No." field="reg_no" ref="reg_no" :validations.sync="$v.form.reg_no" class="col-xl-6" placeholder="Company Registration No." disable_validate="1"/>
                                    <validate-field title="Company Phone" field="company_phone" ref="company_phone" :validations.sync="$v.form.company_phone" class="col-xl-6" placeholder="Company Phone" disable_validate="1"/>
                                    <!--<div class="form-group col-xl-6">
                                        <label class="mr-sm-2">Company Phone</label>
                                        <input-mask id="company_phone" type="text" name="company_phone" ref="company_phone" v-model="form.company_phone" class="form-control" mask="+99 99 999 999"> </input-mask>
                                    </div>-->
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
                                           <p class="mb-0">Upload company registration document or official statement (Image type jpg, png) for company verification process..
                                            </p>
                                            <p class="mb-0">Max file size should be 20mb
                                            </p>
                                        </div>
                                    </div>
                                    <div class="file-upload-wrapper" :data-text="form.fileName1">
                                        <input name="company_verification" id="company_verification" type="file" ref="company_verification" accept='image/*'
                                                class="file-upload-field" value="" @change="updateFileName1">
                                    </div> 
                                    <div id="preview" class="form-group mt-3">
                                        <!-- <a v-if="url_1" href="javascript:void(0);" v-on:click="isCompanyReg = !isCompanyReg">Click to Preview</a> -->
                                        <img v-if="url_1" :src="url_1" style="width:230px;" />
                                    </div>
                                </div>
                                <div class="form-group col-xl-6 ml-5 box-arround">
                                    <label class="mr-sm-2">Sample</label>
                                   <div>
                                        <img src="/images/id.png" style="width:80%;" />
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
                                <div class="form-group col-xl-4 box-arround">
                                    <label class="mr-sm-2">Utility bills/Bank Statement/Phone bills</label>
                                    <div class="media align-items-center mb-3">
                                        <div class="media-body">                                            
                                            <p class="mb-0">Upload your utility bill or bank statment or phone bills (Image type jpg, png) so that we can verify your address.
                                                </p>
                                                <p class="mb-0">Max file size should be 20mb
                                                </p>
                                        </div>
                                    </div>
                                    <div class="file-upload-wrapper" :data-text="form.fileName2">
                                        <input name="address_verification" id="address_verification" type="file" ref="address_verification" accept='image/*'
                                                class="file-upload-field" value="" @change="updateFileName2">
                                    </div>
                                    <div id="preview" class="form-group mt-3">
                                       <!-- <a v-if="url_2" href="javascript:void(0);" v-on:click="isBills = !isBills">Click to Preview</a> -->
                                        <img v-if="url_2" :src="url_2" style="width:230px;"  />
                                    </div> 
                                </div>                                
                                <div class="form-group col-xl-6 ml-5 box-arround ">
                                    <!-- <label class="mr-sm-2">Sample</label> -->
                                   <div>
                                        <!-- <img src="/images/id.png" style="width:80%;" /> -->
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
                                <validate-field title="First Name" ref="first_name" field="first_name" :validations.sync="$v.form.first_name" class="col-xl-6" placeholder="First name"/>
                                <validate-field title="last Name" ref="last_name" field="last_name" :validations.sync="$v.form.last_name" class="col-xl-6" placeholder="Last name"/>
                                <validate-field title="Designation" ref="designation" field="designation" :validations.sync="$v.form.designation" class="col-xl-6" placeholder="Designation" />
                                <!--<validate-field title="Date of Birth" ref="birth_date" field="birth_date" :validations.sync="$v.form.birth_date" type="date" class="col-xl-6"/> -->
                                <div class="form-group col-xl-6">
                                    <label class="mr-sm-2">Date of Birth</label>
                                   <datepicker 
                                        v-model="form.birth_date" 
                                        name="birth_date"
                                        :disabledDates="disableddatesdob"
                                        input-class="form-control"
                                        class="gray"
                                        >
                                    </datepicker>
                            </div>
                                <validate-field title="Gender" ref="gender" field="gender" :validations.sync="$v.form.gender" class="col-xl-6">
                                    <select
                                        v-model="$v.form.gender.$model"
                                        id="gender"
                                        class="form-control"
                                        name="gender"
                                        
                                    >
                                        <option value="">Select</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                    </select>
                                </validate-field>
                                <validate-field title="Country" ref="perm_country" field="perm_country" :validations.sync="$v.form.perm_country" class="col-xl-6">
                                    <select
                                        v-model="$v.form.perm_country.$model"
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
                                <validate-field title="Resident Country" ref="present_country" field="present_country" :validations.sync="$v.form.present_country" class="col-xl-6">
                                    <select
                                        v-model="$v.form.present_country.$model"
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
                                <validate-field title="Present Address" ref="present_address" field="present_address" :validations.sync="$v.form.present_address" class="col-xl-6"/>
                                <!--<validate-field title="Phone" ref="phone" field="phone" :validations.sync="$v.form.phone" class="col-xl-6"/>-->
                                <div class="form-group col-xl-6">
                                    <label class="mr-sm-2">Phone</label>
                                    <!--<input-mask id="phone" ref="phone" type="text" name="phone" v-model="form.phone" class="form-control" mask="+99 99 999 999"> </input-mask>-->
                                    <vue-phone-number-input 
                                        v-model="form.phone" 
                                        name="phone" 
                                        id="phone" 
                                        :no-flags="true" 
                                        :show-code-on-list="true"
                                        size="lg"
                                        :default-country-code="national_number"
                                        :border-radius="15"
                                        @update="results = JSON.stringify($event)"
                                        />
                                </div>
                                <validate-field title="Email" ref="email" field="email" :validations.sync="$v.form.email" class="col-xl-6"/>                        
                            </div>                   
                        </div>
                    </div>
                </div>
            </tab-content>
            <tab-content title="Employment Proof" :before-change="employmentTab" icon="ti-settings">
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
                                                <p class="mb-0">Max file size should be 20mb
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
                            </div>                   
                        </div>
                    </div>
                </div>
            </tab-content>
            <tab-content title="Video Meeting"
                        icon="ti-check">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">                   
                            <div class="form-row">
                                <!--<validate-field title="Meeting Time From" type="datetime-local" ref="meeting_time_from" field="meeting_time_from" :validations.sync="$v.form.meeting_time_from" class="col-xl-6"/> -->
                                <div class="form-group col-xl-4">
                                    <label class="mr-sm-2">Meeting Time From</label>
                                      <datepicker 
                                        v-model="form.meeting_time_from" 
                                        name="meeting_time_from" 
                                        :format="DatePickerFormat"
                                        :disabledDates="disabledDates"
                                        :inline="true" 
                                        input-class="form-control"
                                        @selected="dateSelected()"
                                        >
                                    </datepicker>
                                </div>                            
                                <div class="form-group col-xl-3 col-sm-6 col-6">
                                 <label class="mr-sm-2">Available slots</label>
                                    <div class="chart-stat-app">
                                        <h5 v-for="(slot,index) in slots" :key="index" :class="{'selected': (slot_id == slot.id)}">
                                        <input
                                        class="radio_btn"
                                            type="radio"
                                            :value="slot.id"
                                            name="time_slots"
                                            :id="'slot_id_'+slot.id"
                                            v-model="slot_id"
                                            @click="handleChange(slot,slot.id)"
                                            :disabled="(slot.count >= 3  || (slot.org_time_from < currentTime && selectedDate == CurrentDate) )"
                                        />
                                        <label :class="{'booked': (slot.count >= 3 || (slot.org_time_from < currentTime && selectedDate == CurrentDate) )}" :for="'slot_id_'+slot.id">{{slot.time_from}} - {{slot.time_to}}</label>
                                        </h5>
                                    </div>
                                </div>    
                                <!-- <validate-field title="Number of Cards" type="number" ref="no_of_cards" field="no_of_cards" :validations.sync="$v.form.no_of_cards" class="col-xl-5"/>  -->                
                                <div class="form-group col-12" style="display:none;">
                                    <button ref="submit" class="btn btn-success pl-5 pr-5">Save</button>
                                </div>
                                <!-- <label v-if="$v.$invalid" class="error" for="address_verification">All fields are required</label> -->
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

const validImageTypes = ['image/gif', 'image/jpeg', 'image/png'];

    export default {
        extends: app,
        components: {validateField,FormWizard, TabContent},
        

        data() {
            return {
                results: null,
                loadingWizard: false,
                errorMsg: '',
                errors: {},
                form:{},
                url_1:null,
                url_2:null,
                url_3:null,
                slots: {},
                slot_id:0,
                currentTime:'',
                CurrentDate:'',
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
            verification:{is_completed:0},
            no_of_cards:'',
            isCompanyReg:false,
            isBills:false,
            isEmployee:false,
            national_number:'SG',
            }
        },

        validations: {
            form:{
                company_name: {required},
                address: {required},
                reg_no: {required},
                company_phone: {required},
                country: {required},
                first_name: {},
                last_name: {},
                designation: {},
                birth_date: {},
                gender: {},
                perm_country: {},
                present_country: {},
                present_address: {},
                phone: {},
                email: {required, email},   
                meeting_time_from:{},
                meeting_time_to:{},
               
            } ,
             no_of_cards:{},  
        },
        mounted() {
        //var a = new Date(); ;
            //console.log(new Date(new Date().setDate(a.getDate()+1)));
            const today = new Date();
            this.currentTime = moment(today).format("H:mm:00");
            console.log(this.currentTime);
            this.checkCompanyDocs();
           //this.companyData();
        },
        methods: {
            dateSelected(){
                this.$nextTick(() => {
                    this.selectedDate = moment(this.form.meeting_time_from).format('YYYY-MM-DD');
                    console.log('dateSelected');
                    console.log(this.selectedDate);
                    this.getSlots(this.selectedDate);
                });
            },
            handleChange(e,id){
                this.slots.filter(o=>o.id===id)
                {
                    this.slot_id=id;
                    this.form.time_slot_id=id;
                }
            },
            updateFileName1($e) {              
                this.form.fileName1 = $e.target.value.replace(/.*(\/|\\)/, '');
                const file = $e.target.files[0];
                this.url_1 = "";
                if (file && validImageTypes.includes(file.type)) {
                    this.url_1 = URL.createObjectURL(file);
                }
            },
            updateFileName2($e) {
                this.form.fileName2 = $e.target.value.replace(/.*(\/|\\)/, '');
                const file = $e.target.files[0];
                this.url_2 = "";
                if (file && validImageTypes.includes(file.type)) {
                    this.url_2 = URL.createObjectURL(file);
                }
            },
            updateFileName3($e) {
                this.form.fileName3 = $e.target.value.replace(/.*(\/|\\)/, '');
                const file = $e.target.files[0];
                this.url_3 = "";
                if (file && validImageTypes.includes(file.type)) {
                    this.url_3 = URL.createObjectURL(file);
                }
            },
            companyVerificationTab: function(){
                this.errors = {};
                const company_verification = this.$refs.company_verification.files[0];

                if (!company_verification) {
                    this.errors.company_verification = "Please upload Company Registration / Official Statment";
                    toast.error('Please upload Company Registration / Official Statment');
                }
                if(company_verification && !validImageTypes.includes(company_verification.type)){
                    this.errors.company_verification = "Please upload file type 'image/jpeg', 'image/png' for Company Registration / Official Statment";
                    toast.error("Please upload file type 'image/jpeg', 'image/png' for Company Registration / Official Statment");
                }

                console.log(this.errors);
                console.log(Object.keys(this.errors).length);

                return new Promise((resolve, reject) => {
                    setTimeout(() => {
                        if(Object.keys(this.errors).length >0){
                            reject()
                        }else{
                            this.errors='';
                            resolve(true)
                        }
                    }, 1000)
                })

            },
            addressVerificationTab: function(){
                this.errors = {};
                const address_verification = this.$refs.address_verification.files[0];

                if (!address_verification) {
                    this.errors.address_verification = "Please upload Utility bills for address verification";
                    toast.error('Please upload Utility bills for address verification');
                }
                if(address_verification && !validImageTypes.includes(address_verification.type)){
                    this.errors.address_verification = "Please upload file type 'image/jpeg', 'image/png' for Utility bills";
                    toast.error("Please upload file type 'image/jpeg', 'image/png' for Utility bills");
                }

                console.log(this.errors);
                console.log(Object.keys(this.errors).length);

                return new Promise((resolve, reject) => {
                    setTimeout(() => {
                        if(Object.keys(this.errors).length >0){
                            reject()
                        }else{
                            this.errors='';
                            resolve(true)
                        }
                    }, 1000)
                })

            },
            employmentTab: function(){
                this.errors = {};
                const employment_letter = this.$refs.employment_letter.files[0];

                if (!employment_letter) {
                    this.errors.employment_letter = "Please upload Employment proof";
                    toast.error('Please upload Employment proof');
                }
                if(employment_letter && !validImageTypes.includes(employment_letter.type)){
                    this.errors.employment_letter = "Please upload file type 'image/jpeg', 'image/png' for Employment proof";
                    toast.error("Please upload file type 'image/jpeg', 'image/png' for Employment proof");
                }

                console.log(this.errors);
                console.log(Object.keys(this.errors).length);

                return new Promise((resolve, reject) => {
                    setTimeout(() => {
                        if(Object.keys(this.errors).length >0){
                            reject()
                        }else{
                            this.errors='';
                            resolve(true)
                        }
                    }, 1000)
                })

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

                return axios.get(API_BASE_URL + '/check/company/docs',
                {headers}).then((res) => { 
                if(res.data.response!=0){   
                    this.verification =   res.data.response;  
                     this.verification.message =   res.data.message;  
                    if(this.verification.is_completed==0){  
                    console.log(this.verification.id); 
                         if(this.verification.id){
                            this.$router.push('/dashboard/settings/company/application/'+this.verification.id); 
                         }else{
                            this.companyData();
                         }  
                    }
                }else{                    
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
            get_selected_date() {
                var myDate = moment().add(2,"days");
                if(myDate.day() == 6) { // if saturday
                    myDate.add(2,"days");
                }
                if(myDate.day() == 0) { // if sunday
                    myDate.add(1,"days");
                }
                return moment(myDate).format("YYYY-MM-DD");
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
                return axios.get(API_BASE_URL + '/get/company/customer/profile',
                {headers}).then((res) => {
                    //  var currentDate = new Date();
                    this.form = res.data.response;    
                          
                    this.form.first_name = '';
                    this.form.last_name = '';
                    this.form.designation = '';
                    this.form.designation = '';
                    this.form.birth_date = '';
                    
                    var default_dob = new Date(new Date().setFullYear(new Date().getFullYear()-19));
                    this.is_default_birth_date = (this.form.birth_date) ? false : true;
                    this.form.birth_date = (this.form.birth_date) ? this.form.birth_date : default_dob; 

                    this.form.gender = '';
                    this.form.present_address = '';                    
                    this.form.present_country = '';                    
                    this.form.perm_country = '';
                    this.form.phone = '';
                    this.form.email = '';
                     this.form.time_slot_id = '';
                    // this.form.meeting_time_from = moment(currentDate).format('YYYY-MM-DD HH:mm:ss');
                    this.CurrentDate = moment(new Date()).format('YYYY-MM-DD');
                    // this.selectedDate = moment(res.data.response.meeting_time_to).format('YYYY-MM-DD');
                    // this.selectedDate = moment().add(2,"days").format('YYYY-MM-DD');
                    this.selectedDate = this.get_selected_date();
                    this.form.meeting_time_from = this.selectedDate;
                    console.log(this.form);
                    this.getSlots(this.selectedDate);
                }).catch((error) => {
                        //toast.error(error.response.data.error);
                }).finally((error) => {
                        loader.hide();
                    }) 
            },
            show_errors(){
                console.log(this.errors);
                console.log(Object.keys(this.errors).length);

                // 1. Loop the keys
                for (let key in Object.keys(this.errors)) {
                    // 2. Extract the input
                    const input = Object.keys(this.errors)[key];
                    // 3. Remove special properties
                    if (input.includes("$")) return false;

                    // 4. Check for errors
                    if (this.errors[input]) {
                        // 5. Focus the input with the error
                        console.log(this.$refs[input].$el.lastElementChild);
                        //this.$refs[input].$el.children[1].add('error');
                        this.$refs[input].$el.children[1].focus();
                        // 6. Break out of the loop
                        break;
                    }
                }

                return new Promise((resolve, reject) => {
                    setTimeout(() => {
                        if(Object.keys(this.errors).length >0){
                            reject();
                        }else{
                            this.errors='';
                            resolve(true)
                        }
                    }, 1000)
                }) 
            },
            getSlots(dt) {
                let loader = this.$loading.show({
                    // Optional parameters
                    container: this.fullPage ? null : this.$refs.formContainer,
                    canCancel: false,
                    onCancel: this.onCancel,
                    color: '#342C58',
                });

                let headers = {
                    Authorization: 'Bearer ' + this.$session.get('authtoken'),
                    Accept: 'application/json',
                }

                return axios.get(API_BASE_URL + '/get/time/slots/'+dt, {
                    headers
                }).then((res) => {
                    var currentDate = new Date();
                    this.slots = res.data.response;
                    console.log(this.slots);
                    loader.hide();
                }).catch((error) => {
                    //toast.error(error.response.data.error);
                })
            },
            submit() {
                this.$v.$touch();
                console.log(this.form);
                if (!this.$v.$invalid) {                   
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
                                let result1 = JSON.parse(this.results);
                                if(!result1.isValid){
                                    toast.error("Invalid phone number");
                                    loader.hide();
                                    return false;
                                } 
                                this.form.phone= result1.formatInternational;
                                this.form.country_code=result1.countryCode;
                                
                                let formData = new FormData();
                                formData.append('first_name', this.form.first_name);
                                formData.append('last_name', this.form.last_name);
                                formData.append('email', this.form.email);
                                formData.append('phone', this.form.phone);
                                formData.append('country_code', this.form.country_code);
                                formData.append('designation', this.form.country_code);
                                formData.append('birth_date', this.form.birth_date);
                                formData.append('gender', this.form.gender);
                                formData.append('present_address', this.form.present_address);
                                formData.append('present_country', this.form.present_country);
                                formData.append('perm_country', this.form.perm_country);
                                formData.append('meeting_time_from', this.form.meeting_time_from);
                                formData.append('time_slot_id', this.form.time_slot_id);
                                formData.append('company_verification', this.$refs.company_verification.files[0]);
                                formData.append('address_verification', this.$refs.address_verification.files[0]);
                                formData.append('employment_letter', this.$refs.employment_letter.files[0]);

                                axios.post(API_BASE_URL + '/card/application/company/customer', formData,{headers})
                                .then((res) => {
                                    toast.success(res.data.response);
                                    this.$router.push('/dashboard/card-success');
                                })
                                .catch((error) => {
                                    console.log(error.response.data.error);
                                    if(error.response.data.error['meeting_time_from'])
                                        toast.error(error.response.data.error['meeting_time_from']);
                                    else if(error.response.data.error['time_slot_id'])
                                        toast.error(error.response.data.error['time_slot_id']);
                                   // else if(error.response.data.error['no_of_cards'])
                                        //toast.error(error.response.data.error['no_of_cards']);     
                                }).finally((error) => {
                                loader.hide();
                                }) 
                }
            },
            onComplete: function(){
                this.$refs.submit.click();                 
            },
            setLoading: function(value) {
                this.loadingWizard = value
            },
            validateFirstTab: function(){
                this.errors = {};
                const company_name = validateName(this.form.company_name);
               
                if (company_name.error) {
                     this.errors.company_name = company_name.error;
                }

                const address = validateName(this.form.address);               
                if (address.error) {
                    this.errors.address = address.error;
                }

                const reg_no = validateName(this.form.reg_no);               
                if (reg_no.error) {
                     this.errors.reg_no = reg_no.error;
                }

                const company_phone = validateName(this.form.company_phone);                
                if (company_phone.error) {
                   this.errors.company_phone = company_phone.error;
                }

                const country = validateName(this.form.country);
                
                if (country.error) {
                   this.errors.country = country.error;
                }

                console.log(this.errors);
                console.log(Object.keys(this.errors).length);// 1. Loop the keys
                for (let key in Object.keys(this.errors)) {
                // 2. Extract the input
                const input = Object.keys(this.errors)[key];
                // 3. Remove special properties
                if (input.includes("$")) return false;

                // 4. Check for errors
                if (this.errors[input]) {
                    // 5. Focus the input with the error
                    console.log(this.$refs[input].$el.lastElementChild);
                    //this.$refs[input].$el.children[1].add('error');
                    this.$refs[input].$el.children[1].focus();
                    // 6. Break out of the loop
                    break;
                }
                }

                return new Promise((resolve, reject) => {
                setTimeout(() => {
                    if(Object.keys(this.errors).length >0){
                        reject()
                    }else{
                        this.errors='';
                        resolve(true)
                    }
                }, 1000)
                })
            },
            validateFourTab: function(){
                // this.$v.$touch();
                
                this.errors = {};
                const first_name = validateName(this.form.first_name);

                if (first_name.error) {
                     this.errors.first_name = first_name.error;
                }

                const last_name = validateName(this.form.last_name);

                if (last_name.error) {
                     this.errors.last_name = last_name.error;
                }

                const designation = validateName(this.form.designation);

                if (designation.error) {
                     this.errors.designation = designation.error;
                }
                let birth_date_conv = (this.form.birth_date) ? moment(this.form.birth_date).format('YYYY-MM-DDThh:mm') : this.form.birth_date;
                const birth_date = validateName(birth_date_conv);               
                if (birth_date.error) {
                    this.errors.birth_date = birth_date.error;
                }

                const gender = validateName(this.form.gender);               
                if (gender.error) {
                     this.errors.gender = gender.error;
                }

                const country = validateName(this.form.perm_country);                
                if (country.error) {
                   this.errors.country = country.error;
                }

                const present_country = validateName(this.form.present_country);
                
                if (present_country.error) {
                   this.errors.present_country = present_country.error;
                }

                const present_address = validateName(this.form.present_address);
                
                if (present_address.error) {
                   this.errors.present_address = present_address.error;
                }

                const phone = validateName(this.form.phone);
                
                if (phone.error) {
                   this.errors.phone = phone.error;
                }

                const email = validateEmail(this.form.email);
                
                if (email.error) {
                    this.errors.email = email.error;
                    return this.show_errors();
                }
                else{
                    let headers = {
                        Authorization: 'Bearer '+this.$session.get('authtoken'),
                        Accept: 'application/json',
                    }

                    return axios.post(API_BASE_URL + '/email_already_exists', {email : this.form.email},{headers})
                    .then((res) => {
                        if(res.data.success == 1){
                            this.errors.email = "Email already exists, Use another!";
                        }
                        return this.show_errors();
                    })
                    .catch((error) => {
                        // console.log(error.response.data.error);
                    }).finally((error) => {
                        return this.show_errors();
                    }) 
                }
            },
            handleValidation: function(isValid, tabIndex){                
                console.log('Tab: '+tabIndex+ ' valid: '+isValid);
            },
            handleErrorMessage: function(errorMsg){
                this.errorMsg = errorMsg
            },
            AddCardRequest() {
                this.$v.$touch();
                console.log(this.no_of_cards);
               if (!this.$v.no_of_cards.$invalid) {             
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
                                 let formData = {
                                    no_of_cards: this.no_of_cards
                                }
                                axios.post(API_BASE_URL + '/company/card/request', formData,{headers})
                                .then((res) => {
                                    toast.success(res.data.response);
                                    this.$router.push('/dashboard/settings/cards');
                                })
                                .catch((error) => {
                                    console.log(error.response.data.error);
                                    if(error.response.data.error['no_of_cards'])
                                        toast.error(error.response.data.error['no_of_cards']);
                                    else
                                     toast.error(error.response.data.error);     
                                }).finally((error) => {
                                loader.hide();
                                }) 
                }
            },
            
        }
    }
</script>
