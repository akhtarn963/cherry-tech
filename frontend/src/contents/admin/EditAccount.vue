<template>
  <div class="content-body">
    <div class="container-fluid">
      <div class="row">
        <div class="col-xl-4 col-lg-4 col-md-6">
          <div class="card profile_card">
            <div class="card-body">
              <div class="media">
                <img
                  class="mr-3 rounded-circle mr-0 mr-sm-3"
                  src="/images/profile/3.png"
                  width="60"
                  height="60"
                  alt=""
                />
                <div
                  class="media-body"
                  v-if="
                    user.user_type == 'individual' || user.user_type == 'staff'
                  "
                >
                  <h4 class="mb-2">
                    {{ user.first_name }} {{ user.last_name }}
                  </h4>
                  <p class="mb-1">
                    <span><i class="fa fa-phone mr-2 text-primary"></i></span>
                    {{ user.phone }}
                  </p>
                  <p class="mb-1">
                    <span
                      ><i class="fa fa-envelope mr-2 text-primary"></i
                    ></span>
                    {{ user.email }}
                  </p>
                </div>
                <div class="media-body" v-if="user.user_type == 'company'">
                  <h4 class="mb-2">{{ other_info.company_name }}</h4>
                  <p class="mb-1">
                    <span><i class="fa fa-phone mr-2 text-primary"></i></span>
                    {{ other_info.company_phone }}
                  </p>
                  <p class="mb-1">
                    <span
                      ><i class="fa fa-envelope mr-2 text-primary"></i
                    ></span>
                    {{ user.email }}
                  </p>
                </div>
              </div>

              <ul
                class="card-profile__info"
                v-if="
                  user.user_type == 'individual' || user.user_type == 'staff'
                "
              >
                <li>
                  <h5 class="mr-2">Dob :</h5>
                  <span class="text-muted">{{ other_info.birth_date }}</span>
                </li>
                <li>
                  <h5 class="mr-2">Gender :</h5>
                  <span class="text-muted">{{ other_info.gender }}</span>
                </li>
                <li>
                  <h5 class="mr-2">Permanent Country :</h5>
                  <span class="text-muted">{{ other_info.perm_country }}</span>
                </li>
                <li>
                  <h5 class="mr-2">Resident Country :</h5>
                  <span class="text-muted">{{
                    other_info.present_country
                  }}</span>
                </li>
                <li>
                  <h5 class="mr-2">Present Address :</h5>
                  <span class="text-muted address"
                    >{{ other_info.present_address }},
                    {{ other_info.present_post_code }},
                    {{ other_info.present_city }},
                    {{ other_info.present_country }}</span
                  >
                </li>
                <li>
                  <h5 class="mr-2">Mailing Address :</h5>
                  <span class="text-muted address"
                    >{{ other_info.perm_address }},
                    {{ other_info.perm_post_code }},
                    {{ other_info.perm_city }},
                    {{ other_info.perm_country }}</span
                  >
                </li>
              </ul>

              <ul class="card-profile__info" v-if="user.user_type == 'company'">
                <li>
                  <h5 class="mr-2">Registration No. :</h5>
                  <span class="text-muted">{{ other_info.reg_no }}</span>
                </li>
                <li>
                  <h5 class="mr-2">Address :</h5>
                  <span class="text-muted">{{ other_info.address }}</span>
                </li>
                <li>
                  <h5 class="mr-2">City :</h5>
                  <span class="text-muted">{{ other_info.city }}</span>
                </li>
                <li>
                  <h5 class="mr-2">Post Code :</h5>
                  <span class="text-muted">{{ other_info.post_code }}</span>
                </li>
                <li>
                  <h5 class="mr-2">Country :</h5>
                  <span class="text-muted">{{ other_info.country }}</span>
                </li>
              </ul>
            </div>
          </div>
          <div class="col-xl-6 col-lg-6 col-md-6">
            <div class="btn-group">
              <a
                href="javascript:;"
                v-on:click="showInfo()"
                class="btn btn-success"
                title="Edit Info"
                ><i class="fa fa-pencil"></i> Edit Info</a
              >
            </div>
          </div>
        </div>
        <div class="col-xl-6 col-lg-6 col-md-6">
          <div class="card">
            <div class="card-header border-0">
              <h4 class="card-title">Assigned Cards</h4>
            </div>
            <div class="card-body pt-0">
              <div class="form">
                <ul class="linked_account" v-if="cards.length > '0'">
                  <li v-for="item in cards" :key="item.card_id">
                    <div class="row">
                      <div class="col-9">
                        <div class="media">
                          <span class="mr-3"
                            ><i class="fa fa-credit-card"></i
                          ></span>
                          <div class="media-body">
                            <h5 class="mt-0 mb-1">Amex Card</h5>
                            <p>Prepaid Card {{ item.card_no }}</p>
                          </div>
                          <div class="mr-3">
                            <router-link
                              :to="'/admin/topup/card/' + item.card_id"
                              ><i class="fa fa-pencil"></i
                            ></router-link>
                          </div>
                        </div>
                      </div>
                      <div class="col-3">
                        <div class="verify">
                          <div class="verified" v-if="item.status == 'active'">
                            <span><i class="la la-check"></i></span>
                            <a href="#">Active</a>
                          </div>
                          <div
                            v-else-if="item.status == 'inactive'"
                            class="not-verify"
                          >
                            <span><i class="la la-times"></i></span>
                            <a href="#">Inactive</a>
                          </div>
                          <div
                            v-else-if="item.status == 'blocked'"
                            class="not-verify"
                          >
                            <span><i class="la la-ban"></i></span>
                            <a href="#">Blocked</a>
                          </div>
                          <div
                            v-else-if="item.status == 'freezed'"
                            class="not-verify"
                          >
                            <span><i class="la la-times"></i></span>
                            Freezed
                          </div>
                        </div>
                      </div>
                    </div>
                  </li>
                </ul>
                 <ul class="linked_account" v-else>
                  <li>
                    <div class="row">
                      <div class="col-9">
                        <div class="media">
                          <span class="mr-3"
                            ><i class="fa fa-credit-card"></i
                          ></span>
                          <div class="media-body">
                            <h5 class="mt-0 mb-1">No Card Assigned!</h5>
                          </div>
                        </div>
                      </div>
                      <div class="col-3">
                        <div class="verify"></div>
                      </div>
                    </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row" v-if="editInfo">
        <div class="card">
          <div class="card-header">
            <h4 class="card-title">Personal Information</h4>
          </div>
          <div class="card-body">
            <form
              @submit.prevent="submit"
              name="myform"
              class="personal_validate"
            >
              <!-- for individal -->
              <div class="form-row">
                <div class="form-group col-xl-6">
                  <label class="mr-sm-2">Date of Birth</label>
                  <datepicker
                    v-model="form_individual.birth_date"
                    name="birth_date"
                    :disabledDates="disabledDates"
                    input-class="form-control"
                  >
                  </datepicker>
                </div>
                <validate-field
                  title="Gender"
                  ref="gender"
                  field="gender"
                  :validations="$v.form_individual.gender"
                  class="col-xl-6"
                >
                  <select
                    v-model="$v.form_individual.gender.$model"
                    id="gender"
                    class="form-control"
                    name="gender"
                  >
                    <option value="">Select</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                  </select>
                </validate-field>
                <div
                  class="form-group col-xl-12"
                  style="margin-bottom: 5px; border-bottom: 1px solid #423a6f"
                >
                  <label class="mr-sm-2" style="font-size: 20px">Address</label>
                </div>
                <validate-field
                  title="Street Address"
                  field="present-address"
                  :validations="$v.form_individual.present_address"
                  class="col-xl-6"
                />
                <validate-field
                  title="City"
                  field="present_city"
                  :validations="$v.form_individual.present_city"
                  class="col-xl-6"
                />
                <validate-field
                  title="Postal / ZipCode"
                  field="present_post_code"
                  :validations="$v.form_individual.present_post_code"
                  class="col-xl-6"
                />
                <validate-field
                  title="Country"
                  field="present_country"
                  :validations="$v.form_individual.present_country"
                  class="col-xl-6"
                >
                  <select
                    v-model="$v.form_individual.present_country.$model"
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
                    <option value="Antigua and Barbuda">
                      Antigua and Barbuda
                    </option>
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
                    <option value="Bosnia and Herzegovina">
                      Bosnia and Herzegovina
                    </option>
                    <option value="Botswana">Botswana</option>
                    <option value="Bouvet Island">Bouvet Island</option>
                    <option value="Brazil">Brazil</option>
                    <option value="British Indian Ocean Territory">
                      British Indian Ocean Territory
                    </option>
                    <option value="Brunei Darussalam">Brunei Darussalam</option>
                    <option value="Bulgaria">Bulgaria</option>
                    <option value="Burkina Faso">Burkina Faso</option>
                    <option value="Burundi">Burundi</option>
                    <option value="Cambodia">Cambodia</option>
                    <option value="Cameroon">Cameroon</option>
                    <option value="Canada">Canada</option>
                    <option value="Cape Verde">Cape Verde</option>
                    <option value="Cayman Islands">Cayman Islands</option>
                    <option value="Central African Republic">
                      Central African Republic
                    </option>
                    <option value="Chad">Chad</option>
                    <option value="Chile">Chile</option>
                    <option value="China">China</option>
                    <option value="Christmas Island">Christmas Island</option>
                    <option value="Cocos (Keeling) Islands">
                      Cocos (Keeling) Islands
                    </option>
                    <option value="Colombia">Colombia</option>
                    <option value="Comoros">Comoros</option>
                    <option value="Congo">Congo</option>
                    <option value="Congo, The Democratic Republic of The">
                      Congo, The Democratic Republic of The
                    </option>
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
                    <option value="Dominican Republic">
                      Dominican Republic
                    </option>
                    <option value="Ecuador">Ecuador</option>
                    <option value="Egypt">Egypt</option>
                    <option value="El Salvador">El Salvador</option>
                    <option value="Equatorial Guinea">Equatorial Guinea</option>
                    <option value="Eritrea">Eritrea</option>
                    <option value="Estonia">Estonia</option>
                    <option value="Ethiopia">Ethiopia</option>
                    <option value="Falkland Islands (Malvinas)">
                      Falkland Islands (Malvinas)
                    </option>
                    <option value="Faroe Islands">Faroe Islands</option>
                    <option value="Fiji">Fiji</option>
                    <option value="Finland">Finland</option>
                    <option value="France">France</option>
                    <option value="French Guiana">French Guiana</option>
                    <option value="French Polynesia">French Polynesia</option>
                    <option value="French Southern Territories">
                      French Southern Territories
                    </option>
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
                    <option value="Heard Island and Mcdonald Islands">
                      Heard Island and Mcdonald Islands
                    </option>
                    <option value="Holy See (Vatican City State)">
                      Holy See (Vatican City State)
                    </option>
                    <option value="Honduras">Honduras</option>
                    <option value="Hong Kong">Hong Kong</option>
                    <option value="Hungary">Hungary</option>
                    <option value="Iceland">Iceland</option>
                    <option value="India">India</option>
                    <option value="Indonesia">Indonesia</option>
                    <option value="Iran, Islamic Republic of">
                      Iran, Islamic Republic of
                    </option>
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
                    <option value="Korea, Democratic People's Republic of">
                      Korea, Democratic People's Republic of
                    </option>
                    <option value="Korea, Republic of">
                      Korea, Republic of
                    </option>
                    <option value="Kuwait">Kuwait</option>
                    <option value="Kyrgyzstan">Kyrgyzstan</option>
                    <option value="Lao People's Democratic Republic">
                      Lao People's Democratic Republic
                    </option>
                    <option value="Latvia">Latvia</option>
                    <option value="Lebanon">Lebanon</option>
                    <option value="Lesotho">Lesotho</option>
                    <option value="Liberia">Liberia</option>
                    <option value="Libyan Arab Jamahiriya">
                      Libyan Arab Jamahiriya
                    </option>
                    <option value="Liechtenstein">Liechtenstein</option>
                    <option value="Lithuania">Lithuania</option>
                    <option value="Luxembourg">Luxembourg</option>
                    <option value="Macao">Macao</option>
                    <option value="Macedonia, The Former Yugoslav Republic of">
                      Macedonia, The Former Yugoslav Republic of
                    </option>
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
                    <option value="Micronesia, Federated States of">
                      Micronesia, Federated States of
                    </option>
                    <option value="Moldova, Republic of">
                      Moldova, Republic of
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
                    <option value="Netherlands Antilles">
                      Netherlands Antilles
                    </option>
                    <option value="New Caledonia">New Caledonia</option>
                    <option value="New Zealand">New Zealand</option>
                    <option value="Nicaragua">Nicaragua</option>
                    <option value="Niger">Niger</option>
                    <option value="Nigeria">Nigeria</option>
                    <option value="Niue">Niue</option>
                    <option value="Norfolk Island">Norfolk Island</option>
                    <option value="Northern Mariana Islands">
                      Northern Mariana Islands
                    </option>
                    <option value="Norway">Norway</option>
                    <option value="Oman">Oman</option>
                    <option value="Pakistan">Pakistan</option>
                    <option value="Palau">Palau</option>
                    <option value="Palestinian Territory, Occupied">
                      Palestinian Territory, Occupied
                    </option>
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
                    <option value="Russian Federation">
                      Russian Federation
                    </option>
                    <option value="Rwanda">Rwanda</option>
                    <option value="Saint Helena">Saint Helena</option>
                    <option value="Saint Kitts and Nevis">
                      Saint Kitts and Nevis
                    </option>
                    <option value="Saint Lucia">Saint Lucia</option>
                    <option value="Saint Pierre and Miquelon">
                      Saint Pierre and Miquelon
                    </option>
                    <option value="Saint Vincent and The Grenadines">
                      Saint Vincent and The Grenadines
                    </option>
                    <option value="Samoa">Samoa</option>
                    <option value="San Marino">San Marino</option>
                    <option value="Sao Tome and Principe">
                      Sao Tome and Principe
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
                    <option
                      value="South Georgia and The South Sandwich Islands"
                    >
                      South Georgia and The South Sandwich Islands
                    </option>
                    <option value="Spain">Spain</option>
                    <option value="Sri Lanka">Sri Lanka</option>
                    <option value="Sudan">Sudan</option>
                    <option value="Suriname">Suriname</option>
                    <option value="Svalbard and Jan Mayen">
                      Svalbard and Jan Mayen
                    </option>
                    <option value="Swaziland">Swaziland</option>
                    <option value="Sweden">Sweden</option>
                    <option value="Switzerland">Switzerland</option>
                    <option value="Syrian Arab Republic">
                      Syrian Arab Republic
                    </option>
                    <option value="Taiwan, Province of China">
                      Taiwan, Province of China
                    </option>
                    <option value="Tajikistan">Tajikistan</option>
                    <option value="Tanzania, United Republic of">
                      Tanzania, United Republic of
                    </option>
                    <option value="Thailand">Thailand</option>
                    <option value="Timor-leste">Timor-leste</option>
                    <option value="Togo">Togo</option>
                    <option value="Tokelau">Tokelau</option>
                    <option value="Tonga">Tonga</option>
                    <option value="Trinidad and Tobago">
                      Trinidad and Tobago
                    </option>
                    <option value="Tunisia">Tunisia</option>
                    <option value="Turkey">Turkey</option>
                    <option value="Turkmenistan">Turkmenistan</option>
                    <option value="Turks and Caicos Islands">
                      Turks and Caicos Islands
                    </option>
                    <option value="Tuvalu">Tuvalu</option>
                    <option value="Uganda">Uganda</option>
                    <option value="Ukraine">Ukraine</option>
                    <option value="United Arab Emirates">
                      United Arab Emirates
                    </option>
                    <option value="United Kingdom">United Kingdom</option>
                    <option value="United States">United States</option>
                    <option value="United States Minor Outlying Islands">
                      United States Minor Outlying Islands
                    </option>
                    <option value="Uruguay">Uruguay</option>
                    <option value="Uzbekistan">Uzbekistan</option>
                    <option value="Vanuatu">Vanuatu</option>
                    <option value="Venezuela">Venezuela</option>
                    <option value="Viet Nam">Viet Nam</option>
                    <option value="Virgin Islands, British">
                      Virgin Islands, British
                    </option>
                    <option value="Virgin Islands, U.S.">
                      Virgin Islands, U.S.
                    </option>
                    <option value="Wallis and Futuna">Wallis and Futuna</option>
                    <option value="Western Sahara">Western Sahara</option>
                    <option value="Yemen">Yemen</option>
                    <option value="Zambia">Zambia</option>
                    <option value="Zimbabwe">Zimbabwe</option>
                  </select>
                </validate-field>
                <div
                  class="form-group col-xl-12"
                  style="margin-bottom: 5px; border-bottom: 1px solid #423a6f"
                >
                  <label class="mr-sm-2" style="font-size: 20px; display: block"
                    >Mailing Address</label
                  >
                  <input
                    v-on:change="same_add()"
                    type="checkbox"
                    name="same_as_add"
                    id="same_as_add"
                    v-model="same_as_add"
                    value="1"
                  />
                  <label class="otp_label" for="is_otp"> Same as Address</label>
                </div>
                <validate-field
                  title="Street Address"
                  field="perm_address"
                  :validations="$v.form_individual.perm_address"
                  class="col-xl-6"
                />
                <validate-field
                  title="City"
                  field="perm_city"
                  :validations="$v.form_individual.perm_city"
                  class="col-xl-6"
                />
                <validate-field
                  title="Postal / ZipCode"
                  field="perm_post_code"
                  :validations="$v.form_individual.perm_post_code"
                  class="col-xl-6"
                />
                <validate-field
                  title="Country"
                  field="perm_country"
                  :validations="$v.form_individual.perm_country"
                  class="col-xl-6"
                >
                  <select
                    v-model="$v.form_individual.perm_country.$model"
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
                    <option value="Antigua and Barbuda">
                      Antigua and Barbuda
                    </option>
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
                    <option value="Bosnia and Herzegovina">
                      Bosnia and Herzegovina
                    </option>
                    <option value="Botswana">Botswana</option>
                    <option value="Bouvet Island">Bouvet Island</option>
                    <option value="Brazil">Brazil</option>
                    <option value="British Indian Ocean Territory">
                      British Indian Ocean Territory
                    </option>
                    <option value="Brunei Darussalam">Brunei Darussalam</option>
                    <option value="Bulgaria">Bulgaria</option>
                    <option value="Burkina Faso">Burkina Faso</option>
                    <option value="Burundi">Burundi</option>
                    <option value="Cambodia">Cambodia</option>
                    <option value="Cameroon">Cameroon</option>
                    <option value="Canada">Canada</option>
                    <option value="Cape Verde">Cape Verde</option>
                    <option value="Cayman Islands">Cayman Islands</option>
                    <option value="Central African Republic">
                      Central African Republic
                    </option>
                    <option value="Chad">Chad</option>
                    <option value="Chile">Chile</option>
                    <option value="China">China</option>
                    <option value="Christmas Island">Christmas Island</option>
                    <option value="Cocos (Keeling) Islands">
                      Cocos (Keeling) Islands
                    </option>
                    <option value="Colombia">Colombia</option>
                    <option value="Comoros">Comoros</option>
                    <option value="Congo">Congo</option>
                    <option value="Congo, The Democratic Republic of The">
                      Congo, The Democratic Republic of The
                    </option>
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
                    <option value="Dominican Republic">
                      Dominican Republic
                    </option>
                    <option value="Ecuador">Ecuador</option>
                    <option value="Egypt">Egypt</option>
                    <option value="El Salvador">El Salvador</option>
                    <option value="Equatorial Guinea">Equatorial Guinea</option>
                    <option value="Eritrea">Eritrea</option>
                    <option value="Estonia">Estonia</option>
                    <option value="Ethiopia">Ethiopia</option>
                    <option value="Falkland Islands (Malvinas)">
                      Falkland Islands (Malvinas)
                    </option>
                    <option value="Faroe Islands">Faroe Islands</option>
                    <option value="Fiji">Fiji</option>
                    <option value="Finland">Finland</option>
                    <option value="France">France</option>
                    <option value="French Guiana">French Guiana</option>
                    <option value="French Polynesia">French Polynesia</option>
                    <option value="French Southern Territories">
                      French Southern Territories
                    </option>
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
                    <option value="Heard Island and Mcdonald Islands">
                      Heard Island and Mcdonald Islands
                    </option>
                    <option value="Holy See (Vatican City State)">
                      Holy See (Vatican City State)
                    </option>
                    <option value="Honduras">Honduras</option>
                    <option value="Hong Kong">Hong Kong</option>
                    <option value="Hungary">Hungary</option>
                    <option value="Iceland">Iceland</option>
                    <option value="India">India</option>
                    <option value="Indonesia">Indonesia</option>
                    <option value="Iran, Islamic Republic of">
                      Iran, Islamic Republic of
                    </option>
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
                    <option value="Korea, Democratic People's Republic of">
                      Korea, Democratic People's Republic of
                    </option>
                    <option value="Korea, Republic of">
                      Korea, Republic of
                    </option>
                    <option value="Kuwait">Kuwait</option>
                    <option value="Kyrgyzstan">Kyrgyzstan</option>
                    <option value="Lao People's Democratic Republic">
                      Lao People's Democratic Republic
                    </option>
                    <option value="Latvia">Latvia</option>
                    <option value="Lebanon">Lebanon</option>
                    <option value="Lesotho">Lesotho</option>
                    <option value="Liberia">Liberia</option>
                    <option value="Libyan Arab Jamahiriya">
                      Libyan Arab Jamahiriya
                    </option>
                    <option value="Liechtenstein">Liechtenstein</option>
                    <option value="Lithuania">Lithuania</option>
                    <option value="Luxembourg">Luxembourg</option>
                    <option value="Macao">Macao</option>
                    <option value="Macedonia, The Former Yugoslav Republic of">
                      Macedonia, The Former Yugoslav Republic of
                    </option>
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
                    <option value="Micronesia, Federated States of">
                      Micronesia, Federated States of
                    </option>
                    <option value="Moldova, Republic of">
                      Moldova, Republic of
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
                    <option value="Netherlands Antilles">
                      Netherlands Antilles
                    </option>
                    <option value="New Caledonia">New Caledonia</option>
                    <option value="New Zealand">New Zealand</option>
                    <option value="Nicaragua">Nicaragua</option>
                    <option value="Niger">Niger</option>
                    <option value="Nigeria">Nigeria</option>
                    <option value="Niue">Niue</option>
                    <option value="Norfolk Island">Norfolk Island</option>
                    <option value="Northern Mariana Islands">
                      Northern Mariana Islands
                    </option>
                    <option value="Norway">Norway</option>
                    <option value="Oman">Oman</option>
                    <option value="Pakistan">Pakistan</option>
                    <option value="Palau">Palau</option>
                    <option value="Palestinian Territory, Occupied">
                      Palestinian Territory, Occupied
                    </option>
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
                    <option value="Russian Federation">
                      Russian Federation
                    </option>
                    <option value="Rwanda">Rwanda</option>
                    <option value="Saint Helena">Saint Helena</option>
                    <option value="Saint Kitts and Nevis">
                      Saint Kitts and Nevis
                    </option>
                    <option value="Saint Lucia">Saint Lucia</option>
                    <option value="Saint Pierre and Miquelon">
                      Saint Pierre and Miquelon
                    </option>
                    <option value="Saint Vincent and The Grenadines">
                      Saint Vincent and The Grenadines
                    </option>
                    <option value="Samoa">Samoa</option>
                    <option value="San Marino">San Marino</option>
                    <option value="Sao Tome and Principe">
                      Sao Tome and Principe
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
                    <option
                      value="South Georgia and The South Sandwich Islands"
                    >
                      South Georgia and The South Sandwich Islands
                    </option>
                    <option value="Spain">Spain</option>
                    <option value="Sri Lanka">Sri Lanka</option>
                    <option value="Sudan">Sudan</option>
                    <option value="Suriname">Suriname</option>
                    <option value="Svalbard and Jan Mayen">
                      Svalbard and Jan Mayen
                    </option>
                    <option value="Swaziland">Swaziland</option>
                    <option value="Sweden">Sweden</option>
                    <option value="Switzerland">Switzerland</option>
                    <option value="Syrian Arab Republic">
                      Syrian Arab Republic
                    </option>
                    <option value="Taiwan, Province of China">
                      Taiwan, Province of China
                    </option>
                    <option value="Tajikistan">Tajikistan</option>
                    <option value="Tanzania, United Republic of">
                      Tanzania, United Republic of
                    </option>
                    <option value="Thailand">Thailand</option>
                    <option value="Timor-leste">Timor-leste</option>
                    <option value="Togo">Togo</option>
                    <option value="Tokelau">Tokelau</option>
                    <option value="Tonga">Tonga</option>
                    <option value="Trinidad and Tobago">
                      Trinidad and Tobago
                    </option>
                    <option value="Tunisia">Tunisia</option>
                    <option value="Turkey">Turkey</option>
                    <option value="Turkmenistan">Turkmenistan</option>
                    <option value="Turks and Caicos Islands">
                      Turks and Caicos Islands
                    </option>
                    <option value="Tuvalu">Tuvalu</option>
                    <option value="Uganda">Uganda</option>
                    <option value="Ukraine">Ukraine</option>
                    <option value="United Arab Emirates">
                      United Arab Emirates
                    </option>
                    <option value="United Kingdom">United Kingdom</option>
                    <option value="United States">United States</option>
                    <option value="United States Minor Outlying Islands">
                      United States Minor Outlying Islands
                    </option>
                    <option value="Uruguay">Uruguay</option>
                    <option value="Uzbekistan">Uzbekistan</option>
                    <option value="Vanuatu">Vanuatu</option>
                    <option value="Venezuela">Venezuela</option>
                    <option value="Viet Nam">Viet Nam</option>
                    <option value="Virgin Islands, British">
                      Virgin Islands, British
                    </option>
                    <option value="Virgin Islands, U.S.">
                      Virgin Islands, U.S.
                    </option>
                    <option value="Wallis and Futuna">Wallis and Futuna</option>
                    <option value="Western Sahara">Western Sahara</option>
                    <option value="Yemen">Yemen</option>
                    <option value="Zambia">Zambia</option>
                    <option value="Zimbabwe">Zimbabwe</option>
                  </select>
                </validate-field>

                <div class="form-group col-12">
                  <button class="float-left btn btn-success pl-5 pr-5">
                    Update Info
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import contentBody from "@app/components/dashboard/ContentBody.vue";
import app from "@app/App.vue";
import validateField from "@app/components/ValidateField.vue";
import { required, email, minLength } from "vuelidate/lib/validators";
import axios from "axios";
import { API_BASE_URL } from "./../../config";
import "izitoast/dist/css/iziToast.min.css";
import iZtoast from "izitoast";

const toast = {
  error: (message, title = "Error") => {
    return iZtoast.error({
      title: title,
      message: message,
      position: "topRight",
      backgroundColor: "#FF788E",
      messageColor: "#FFF",
    });
  },
  success: (message, title = "Success") => {
    return iZtoast.success({
      title: title,
      message: message,
      position: "topRight",
      backgroundColor: "#63b43e",
      messageColor: "#FFF",
    });
  },
};

export default {
  extends: app,
  components: { contentBody, validateField },

  data() {
    return {
      user: {},
      cards: {},
      other_info: {},
      editInfo: false,
      form_individual: {
        birth_date: "",
        gender: "",
        present_address: "",
        present_city: "",
        present_post_code: "",
        present_country: "",
        perm_address: "",
        perm_city: "",
        perm_post_code: "",
        perm_country: "",
      },
      same_as_add: 0,
      disabledDates: {
        //to: new Date(new Date().setDate(new Date().getDate()-1)),
        from: new Date(new Date().setFullYear(new Date().getFullYear() - 18)),
      },
    };
  },

  validations: {
    user: {
      first_name: {},
      last_name: {},
      email: {},
      phone: {},
      status: {},
    },
    form_individual: {
      birth_date: { required },
      gender: { required },
      present_address: { required },
      present_city: {},
      present_post_code: {},
      present_country: { required },
      perm_address: {},
      perm_city: {},
      perm_post_code: {},
      perm_country: { required },
    },
  },
  mounted() {
    this.EditRecord();
  },
  beforeCreate: function () {
    if (!this.$session.exists()) {
      this.$router.push("/admin/sign-in");
    }
  },
  methods: {
    EditRecord() {
      let userID = this.$route.params.id;

      let headers = {
        Authorization: "Bearer " + this.$session.get("authtoken"),
        Accept: "application/json",
      };
      //console.log(headers);
      return axios
        .get(API_BASE_URL + "/get/user/" + userID, { headers })
        .then((res) => {
          this.user = res.data.response;
          this.cards = res.data.cards;
          this.other_info = res.data.other_info;
          this.form_individual.birth_date = res.data.other_info.birth_date;
          this.form_individual.gender = res.data.other_info.gender;
          this.form_individual.gender =
            this.form_individual.gender.toLowerCase();
          this.form_individual.present_address =
            res.data.other_info.present_address;
          this.form_individual.present_city = res.data.other_info.present_city;
          this.form_individual.present_post_code =
            res.data.other_info.present_post_code;
          this.form_individual.present_country =
            res.data.other_info.present_country;
          this.form_individual.perm_address = res.data.other_info.perm_address;
          this.form_individual.perm_city = res.data.other_info.perm_city;
          this.form_individual.perm_post_code =
            res.data.other_info.perm_post_code;
          this.form_individual.perm_country = res.data.other_info.perm_country;
          this.form_individual.user_id = res.data.other_info.user_id;
        })
        .catch((error) => {
          //toast.error(error.response.data.error);
        })
        .finally((error) => {
          //loader.hide();
        });
    },
    showInfo() {
      this.editInfo = true;
    },
    same_add() {
      // let same_add = (this.same_as_add) ? 1 : 0;
      if (this.same_as_add) {
        this.form_individual.perm_address =
          this.form_individual.present_address;
        this.form_individual.perm_city = this.form_individual.present_city;
        this.form_individual.perm_post_code =
          this.form_individual.present_post_code;
        this.form_individual.perm_country =
          this.form_individual.present_country;
      } else {
        this.form_individual.perm_address = "";
        this.form_individual.perm_city = "";
        this.form_individual.perm_post_code = "";
        this.form_individual.perm_country = "";
      }
    },
    submit() {
      this.$v.form_individual.$touch();
      if (!this.$v.form_individual.$invalid) {
        let loader = this.$loading.show({
          // Optional parameters
          container: this.fullPage ? null : this.$refs.formContainer,
          canCancel: false,
          onCancel: this.onCancel,
          color: "#342C58",
        });
        let headers = {
          Authorization: "Bearer " + this.$session.get("authtoken"),
          Accept: "application/json",
        };
        this.form_individual.birth_date = new Date(
          this.form_individual.birth_date
        );
        //console.log(headers);
        let API_URL = API_BASE_URL + "/admin/update/customer/profile";
        return axios
          .post(API_URL, this.form_individual, { headers })
          .then((res) => {
            if (res.data.success == 0) {
              toast.info(res.data.message);
            } else {
              toast.success(res.data.message);
            }
            if (process.env.NODE_ENV == "production") {
              this.$router.go(0);
            }
          })
          .catch((error) => {
            // toast.error(error.response.data.error);
          })
          .finally((error) => {
            loader.hide();
          });
      }
    },
  },
};
</script>
<style scoped>
.content-body {
  margin-left: 260px !important;
}
li {
    list-style: none;
    float: left;
    width: 100%;
}
</style>