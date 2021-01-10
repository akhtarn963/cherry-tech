<template>
    <div class="row">  
     <form @submit.prevent="submit" name="myform" class="personal_validate" enctype="multipart/form-data" style="width:100%;"> 
            <form-wizard @on-complete="onComplete"
                        @on-loading="setLoading"
                        @on-validate="handleValidation"
                        @on-error="handleErrorMessage"
                        finish-button-text="Submit"
                        shape="circle"
                        color="#77C454">
            <tab-content title="Personal Information"                        
                        icon="ti-user">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">                   
                            <div class="form-row">
                                <validate-field title="First Name" ref="first_name" field="first_name" :validations.sync="$v.user_data.first_name" class="col-xl-6" placeholder="First name" disable_validate="1"/>
                                <validate-field title="last Name" ref="last_name" field="last_name" :validations.sync="$v.user_data.last_name" class="col-xl-6" placeholder="Last name" disable_validate="1"/>
                                <!--<validate-field title="Date of Birth" ref="birth_date" field="birth_date" :validations.sync="$v.user_data.birth_date" type="date" class="col-xl-6" disable_validate="1"/> -->
                                <div class="form-group col-xl-6">
                                    <label class="mr-sm-2">Date of Birth</label>
                                    <datepicker v-model="user_data.birth_date" name="birth_date" input-class="form-control" disabled></datepicker>
                            </div>
                                <validate-field title="Gender" ref="gender" field="gender" :validations.sync="$v.user_data.gender" class="col-xl-6" disable_validate="1">
                                    <select
                                        v-model="$v.user_data.gender.$model"
                                        id="gender"
                                        class="form-control"
                                        name="gender"
                                        disabled
                                    >
                                        <option value="">Select</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                    </select>
                                </validate-field>
                                <validate-field title="Country" ref="perm_country" field="perm_country" :validations.sync="$v.user_data.perm_country" class="col-xl-6" disable_validate="1">
                                    <select
                                        v-model="$v.user_data.perm_country.$model"
                                        id="perm_country"
                                        class="form-control"
                                        name="perm_country"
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
                                <validate-field title="Resident Country" ref="present_country" field="present_country" :validations.sync="$v.user_data.present_country" class="col-xl-6" disable_validate="1">
                                    <select
                                        v-model="$v.user_data.present_country.$model"
                                        id="present_country"
                                        class="form-control"
                                        name="present_country"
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
                                <validate-field title="Present Address" ref="present_address" field="present_address" :validations.sync="$v.user_data.present_address" class="col-xl-6" disable_validate="1"/>
                               <validate-field title="Phone" ref="phone" field="phone" :validations.sync="$v.user_data.phone" class="col-xl-6" disable_validate="1"/>
                                 <!--<div class="form-group col-xl-6">
                                    <label class="mr-sm-2">Phone</label>
                                    <input-mask id="phone" ref="phone" type="text" name="phone" v-model="user_data.phone" class="form-control" mask="+99 99 999 999" disabled> </input-mask>
                                </div> -->
                                <validate-field title="Email" ref="email" field="email" :validations.sync="$v.user_data.email" class="col-xl-6" disable_validate="1"/>                        
                            </div>                   
                        </div>
                    </div>
                </div>
            </tab-content>
            <tab-content title="Identity Proof" :before-change="validateSecondTab" icon="ti-settings">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">                   
                            <div class="form-row">
                                <div class="form-group col-xl-4 box-arround">
                                    <label class="mr-sm-2">Passport / Personal ID</label>
                                    <div class="media align-items-center mb-3">
                                        <div class="media-body">
                                            <p class="mb-0">Upload your passport image or your personal ID image <b>(jpg, png)</b> for the verification(Image) as shown in the sample image.
                                            </p>
                                            <p class="mb-0">Max file size should be 60kb
                                            </p>
                                        </div>
                                    </div>
                                    <div class="file-upload-wrapper" :data-text="user_data.fileName1">
                                        <input name="passport_id_img" id="passport_id_img" type="file" ref="passport_id_img" accept='image/*'
                                                class="file-upload-field" value="" @change="updateFileName1">
                                    </div> 
                                    <div id="preview" class="form-group mt-3">
                                        <!-- <a v-if="url_1" href="javascript:void(0);" v-on:click="isPassport = !isPassport">Click to Preview</a> -->
                                        <img v-if="url_1" :src="url_1" style="width:230px;" />
                                    </div>
                                </div>
                                <div class="form-group col-xl-4 ml-5 box-arround">
                                    <label class="mr-sm-2">Sample</label>
                                    <div>
                                        <img src="/images/sample_passport.jpg" style="width:100%;" />
                                    </div> 
                                </div> 
                            </div>
                            <div class="form-row">
                                <div class="form-group col-xl-4 box-arround">
                                    <label class="mr-sm-2">Passport Holding Selfie</label>
                                    <div class="media align-items-center mb-3">
                                        <div class="media-body">
                                            <p class="mb-0">Upload your selfie holding your passport <b>(jpg, png)</b> for the verification as shown in the sample image.
                                                </p>
                                                <p class="mb-0">Max file size should be 60kb
                                                </p>
                                        </div>
                                    </div>
                                    <div class="file-upload-wrapper" :data-text="user_data.fileName2">
                                        <input name="passport_holding_img" id="passport_holding_img" type="file" ref="passport_holding_img" accept='image/*'
                                                class="file-upload-field" value="" @change="updateFileName2">
                                                <!-- <label v-if="$v.passport_holding_img" class="error" for="passport_holding_img">{{ firstError }}</label> -->
                                    </div> 
                                    <div id="preview" class="form-group mt-3">
                                       <!-- <a v-if="url_2" href="javascript:void(0);" v-on:click="isHoldingSelfie = !isHoldingSelfie">Click to Preview</a> -->
                                        <img v-if="url_2" :src="url_2" style="width:230px;"  />
                                    </div>
                                </div>
                                <div class="form-group col-xl-4 ml-5 box-arround">
                                    <label class="mr-sm-2">Sample</label>
                                    <div>
                                        <img src="/images/sample_selfie.png" style="width:100%;" />
                                    </div>
                                </div>
                            </div>  
                            <div class="form-row">
                                <div class="form-group col-xl-4 box-arround">
                                    <label class="mr-sm-2">Selfie Video</label>
                                    <div class="media align-items-center mb-3">
                                        <div class="media-body">
                                            <p class="mb-0">Upload your selfie video <b>(mp4)</b> for the verification as shown in the sample image.</p>
                                            <p class="mb-0">Max file size should be 3mb (5 seconds)</p>
                                        </div>
                                    </div>
                                    <div class="file-upload-wrapper" :data-text="user_data.fileName4">
                                        <input name="selfie_video" id="selfie_video" type="file" ref="selfie_video" accept='video/mp4'
                                                class="file-upload-field" value="" @change="updateFileName4">
                                    </div> 
                                    <div id="preview" class="form-group mt-3">
                                        <!-- <a v-if="url_4" href="javascript:void(0);" v-on:click="isSelfieVideo = !isSelfieVideo">Click to Preview</a> -->

                                        <video style="width:100%;" controls v-if="url_4">
                                            <source v-if="url_4" :src="url_4" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                    </div>
                                </div>
                                <div class="form-group col-xl-4 ml-5 box-arround">
                                    <!-- <label class="mr-sm-2">Sample</label> -->
                                    <div>
                                        <!-- <img src="/images/sample_selfie.png" style="width:100%;" /> -->
                                    </div>
                                </div>
                            </div>              
                        </div>
                    </div>
                </div>
            </tab-content>
            <tab-content title="Address Verification" :before-change="validateThirdTab" icon="ti-check">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">                   
                            <div class="form-row">
                                <div class="form-group col-xl-4 box-arround">
                                    <label class="mr-sm-2">Utility bills/Bank Statement/Phone bills</label>
                                    <div class="media align-items-center mb-3">
                                        <div class="media-body">                                            
                                             <p class="mb-0">Upload your utility bill or bank statment or phone bills <b>(jpg, png)</b> so that we can verify your address.
                                                </p>
                                                <p class="mb-0">Max file size should be 60kb
                                                </p>
                                        </div>
                                    </div>
                                    <div class="file-upload-wrapper" :data-text="user_data.fileName3">
                                        <input name="address_verification" id="address_verification" type="file" ref="address_verification" accept='image/*'
                                                class="file-upload-field" value="" @change="updateFileName3">
                                    </div> 
                                    <div id="preview" class="form-group mt-3">
                                       <!-- <a v-if="url_3" href="javascript:void(0);" v-on:click="isBills = !isBills">Click to Preview</a> -->
                                        <img v-if="url_3" :src="url_3" style="width:230px;" />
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
                                <!--<validate-field title="Meeting Time From" type="datetime-local" ref="meeting_time_from" field="meeting_time_from" :validations.sync="$v.user_data.meeting_time_from" class="col-xl-6"/> -->
                                <div class="form-group col-xl-4">
                                    <label class="mr-sm-2">Meeting Time From</label>
                                    <datepicker 
                                        v-model="user_data.meeting_time_from" 
                                        name="meeting_time_from" 
                                        :format="DatePickerFormat"
                                        :disabledDates="disabledDates"
                                        :inline="true" 
                                        input-class="form-control"
                                        @selected="dateSelected()"
                                        >
                                    </datepicker>
                                </div>                            
                                <!--<validate-field title="Meeting Time To" type="datetime-local" ref="meeting_time_to" field="meeting_time_to" :validations.sync="$v.user_data.meeting_time_to" class="col-xl-6"/>   --> 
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

</template>

<script>
    import app from '@app/App.vue';
    import validateField from '@app/components/ValidateField.vue';
    import {required, email, minLength} from 'vuelidate/lib/validators';
    import {FormWizard, TabContent} from 'vue-form-wizard';
    import axios from 'axios';
    import { API_BASE_URL } from './../../../config';
    import 'izitoast/dist/css/iziToast.min.css';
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

    const validatePhone = phone => {
  if (!phone.length) {
    return { valid: false, error: 'This field is required.' };
  }

  if (!phone.match(/^[+][(]?[0-9]{1,3}[)]?[-\s.]?[0-9]{3}[-\s.]?[0-9]{4,7}$/gm)) {
    return { valid: false, error: 'Please, enter a valid international phone number.' };
  }

  return { valid: true, error: null };
}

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
                loadingWizard: false,
                errorMsg: '',
                errors: {},
                user_data:{},
                form:{},
                url_1:null,
                url_2:null,
                url_3:null,
                url_4:null,
                slots:{},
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
                isPassport:false,
                isHoldingSelfie:false,
                isSelfieVideo:false,
                isBills:false
            }
        },

        validations: {
            user_data:{
                first_name: {required},
                last_name: {required},
                birth_date: {required},
                gender: {required},
                perm_country: {required},
                present_country: {required},
                present_address: {required},
                phone: {required},
                email: {required, email},   
                meeting_time_from:{},
                //meeting_time_to:{},  
            } ,
            

        },
        mounted() {
        //var a = new Date(); ;
        //console.log(new Date(new Date().setDate(a.getDate()+1)));
        const today = new Date();
        this.currentTime = moment(today).format("H:mm:00");
        console.log(this.currentTime);
            this.ApplicationData();
        },
        methods: {    
            dateSelected(){
                this.$nextTick(() => {
                    this.selectedDate = moment(this.user_data.meeting_time_from).format('YYYY-MM-DD');
                    console.log('dateSelected');
                    console.log(this.selectedDate);
                    this.getSlots(this.selectedDate);
                })
            },
             handleChange(e,id){
                this.slots.filter(o=>o.id===id)
                {
                    this.slot_id=id;
                    this.user_data.time_slot_id=id;
                }
            },
            ApplicationData(){
                 let AppID = this.$route.params.id;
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

                return axios.get(API_BASE_URL + '/view/card/application/'+AppID,
                {headers}).then((res) => {
                    this.user_data = res.data.response;
                    var media = res.data.media;
                    this.user_data.meeting_time_from = moment(res.data.response.meeting_time_from).format('YYYY-MM-DD');
                    this.CurrentDate = moment(new Date()).format('YYYY-MM-DD');
                    this.selectedDate = moment(res.data.response.meeting_time_to).format('YYYY-MM-DD');
                    this.user_data.fileName1 = '';
                    this.user_data.fileName2 = '';
                    this.user_data.fileName3 = '';
                    this.slot_id = this.user_data.time_slot_id;

                    var application_date = moment(res.data.response.application_date).format('YYYY-MM-DD');
                    this.disabledDates.to = new Date(new Date().setDate(new Date().getDate()-1))
                    if(application_date == this.CurrentDate){
                        this.disabledDates.to = new Date(new Date().setDate(new Date().getDate()+1))
                    }
                    console.log(media);
                    this.getSlots(this.selectedDate);
                    if(media){
                        media.forEach((value, index) => {
                            if(value.name=='passport_id_img'){
                                this.url_1 = value.url;
                                this.user_data.fileName1 = value.filename;
                            }
                            if(value.name=='passport_holding_img'){
                                this.url_2 = value.url;
                                this.user_data.fileName2 = value.filename;
                            }
                            if(value.name=='address_verification'){
                                this.url_3 = value.url;
                                this.user_data.fileName3 = value.filename;
                            }
                            if(value.name=='selfie_video'){
                                this.url_4 = value.url;
                                this.user_data.fileName4 = value.filename;
                            }
                        });
                      
                        console.log(this.url_1);
                        console.log(this.url_2);
                        console.log(this.url_3);
                        console.log(this.url_4);
                    }                 

                }).catch((error) => {
                        //toast.error(error.response.data.error);
                }).finally((error) => {
                        loader.hide();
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
                    this.slots = res.data.response;
                    console.log(this.slots);
                    loader.hide();
                }).catch((error) => {
                    //toast.error(error.response.data.error);
                })
            },

            submit() {
                this.$v.$touch();
                if (!this.$v.$invalid) {
                    console.log(this.user_data);
                     let AppID = this.$route.params.id;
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
                               let meeting_time_from = moment(this.user_data.meeting_time_from).format('YYYY-MM-DDThh:mm');
                                let formData = new FormData();
                                formData.append('meeting_time_from', meeting_time_from);
                                formData.append('time_slot_id', this.user_data.time_slot_id);
                                formData.append('address_verification', this.$refs.address_verification.files[0]);
                                formData.append('passport_id_img', this.$refs.passport_id_img.files[0]);
                                formData.append('passport_holding_img', this.$refs.passport_holding_img.files[0]);
                                formData.append('selfie_video', this.$refs.selfie_video.files[0]);
                                console.log(formData);
 
                                axios.post(API_BASE_URL + '/update/card/application/'+AppID, formData,{headers})
                                .then((res) => {
                                    toast.success(res.data.response);
                                    this.$router.push('/dashboard/settings/applications');
                                })
                                .catch((error) => {
                                    console.log(error.response.data.error);
                                    if(error.response.data.error['meeting_time_from'])
                                        toast.error(error.response.data.error['meeting_time_from']);
                                    else if(error.response.data.error['time_slot_id'])
                                        toast.error(error.response.data.error['time_slot_id']);
                                    else
                                        toast.error(error.response.data.error);
                                }).finally((error) => {
                                loader.hide();
                                }) 
                }
            },
            onComplete: function(){
                this.$refs.submit.click();  
            },
            updateFileName1($e) {              
                this.user_data.fileName1 = $e.target.value.replace(/.*(\/|\\)/, '');
                const file = $e.target.files[0];
                this.url_1 = "";
                if (file && validImageTypes.includes(file.type) && file.size < 61440) {
                    this.url_1 = URL.createObjectURL(file);
                }
                else{
                    toast.error( "Please upload file types 'image/jpeg', 'image/png' less than 60kb passport / personal ID");
                }
            },
            updateFileName2($e) {
                this.user_data.fileName2 = $e.target.value.replace(/.*(\/|\\)/, '');
                const file = $e.target.files[0];
                this.url_2 = "";
                if (file && validImageTypes.includes(file.type) && file.size < 61440) {
                    this.url_2 = URL.createObjectURL(file);
                }
                else{
                    toast.error("Please upload file type 'image/jpeg', 'image/png' less than 60kb for passport holding selfie");
                }
            },
            updateFileName3($e) {
                this.user_data.fileName3 = $e.target.value.replace(/.*(\/|\\)/, '');
                const file = $e.target.files[0];
                this.url_3 = "";
                if (file && validImageTypes.includes(file.type) && file.size < 61440) {
                    this.url_3 = URL.createObjectURL(file);
                }
                else{
                    toast.error("Please upload file type 'image/jpeg', 'image/png' less than 60kb for utility /phone bill");
                }
            },
            updateFileName4($e) {
                this.user_data.fileName4 = $e.target.value.replace(/.*(\/|\\)/, '');
                const file = $e.target.files[0];
                this.url_4 = "";
                if(file && file.type == 'video/mp4' && file.size < 3145728){
                    this.url_4 = URL.createObjectURL(file);
                }
                else{
                    toast.error("Please upload video type 'video/mp4' less than 3mb for selfie video");
                }
            },
            validateSecondTab: function(){
                this.errors = {};
                console.log(this.user_data);
                const passport_id_img = this.$refs.passport_id_img.files[0];

                if (!passport_id_img && this.user_data.fileName1 == "") {
                    this.errors.passport_id_img = "Please upload passport / personal ID";
                    toast.error('Please upload passport / personal ID');
                }
                if(passport_id_img && (!validImageTypes.includes(passport_id_img.type) || passport_id_img.size > 61440)){
                    this.errors.passport_id_img = "Please upload file types 'image/jpeg', 'image/png' less than 60kb for passport / personal ID";
                    toast.error( "Please upload file types 'image/jpeg', 'image/png' less than 60kb passport / personal ID");
                }

                const passport_holding_img = this.$refs.passport_holding_img.files[0];

                if (!passport_holding_img && this.user_data.fileName2 == "") {
                    this.errors.passport_holding_img = "Please upload passport holding selfie";
                    toast.error('Please upload passport holding selfie');
                }
                if(passport_holding_img && (!validImageTypes.includes(passport_holding_img.type) || passport_holding_img.size > 61440)){
                    this.errors.passport_holding_img = "Please upload file type 'image/jpeg', 'image/png' less than 60kb for passport holding selfie";
                    toast.error("Please upload file type 'image/jpeg', 'image/png' less than 60kb for passport holding selfie");
                }

                const selfie_video = this.$refs.selfie_video.files[0];

                if (!selfie_video && this.user_data.fileName4 == "") {
                    this.errors.selfie_video = "Please upload a selfie video ('type .mp4')";
                    toast.error("Please upload a selfie video ('type .mp4')");
                }
                if(selfie_video && (selfie_video.type !== 'video/mp4' || selfie_video.size > 3145728)){
                    this.errors.selfie_video = "Please upload video type 'video/mp4' less than 3mb for selfie video";
                    toast.error("Please upload video type 'video/mp4' less than 3mb for selfie video");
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
            validateThirdTab: function(){
                this.errors = {};
                const address_verification = this.$refs.address_verification.files[0];

                if (!address_verification && this.user_data.fileName3 == "") {
                    this.errors.address_verification = "Please upload utility /phone bill";
                    toast.error("Please upload utility /phone bill");
                }
                if(address_verification && (!validImageTypes.includes(address_verification.type)|| address_verification.size > 61440)){
                    this.errors.address_verification = "Please upload file type 'image/jpeg', 'image/png' less than 60kb for utility /phone bill";
                    toast.error("Please upload file type 'image/jpeg', 'image/png' less than 60kb for utility /phone bill");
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
            setLoading: function(value) {
                this.loadingWizard = value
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

