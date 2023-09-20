<template>
  <div class="card">
    <div class="card-header">
      <h4 class="card-title">Create Company Account</h4>
    </div>
    <div class="card-body">
      <form
        @submit.prevent="submit"
        method="post"
        name="myform"
        class="personal_validate"
      >
        <div class="form-row">
          <validate-field
            title="First Name"
            field="first_name"
            :validations="$v.form_individual.first_name"
            placeholder="John"
            class="col-xl-6"
          />

          <validate-field
            title="Last Name"
            field="last_name"
            :validations="$v.form_individual.last_name"
            placeholder="Doe"
            class="col-xl-6"
          />
          <validate-field
            title="Date of birth"
            field="birth_date"
            :custom-errors="customErrors.birth_date"
            :validations="$v.form_individual.birth_date"
            class="col-xl-6"
          >
            <datepicker
              v-model="$v.form_individual.birth_date.$model"
              name="birth_date"
              input-class="form-control"
              placeholder="Date of birth"
              :custom-errors="customErrors.birth_date"
              :validations="$v.form_individual.birth_date"
            >
            </datepicker>
          </validate-field>

          <validate-field
            title="Phone"
            field="phone"
            :custom-errors="customErrors.phone"
            :validations="$v.form_individual.phone"
            class="col-xl-6"
          >
            <vue-phone-number-input
              v-model="$v.form_individual.phone.$model"
              name="phone"
              id="phone"
              :no-flags="true"
              :show-code-on-list="true"
              size="lg"
              :default-country-code="national_number"
              :border-radius="15"
              @update="phone_json = $event"
            />
          </validate-field>

          <validate-field
            title="Email"
            field="email"
            :validations="$v.form_individual.email"
            :custom-errors="customErrors.email"
            placeholder="hello@example.com"
            class="col-xl-6"
          />

          <validate-field
            type="password"
            title="Password"
            field="password"
            :custom-errors="customErrors.password"
            :validations="$v.form_individual.password"
            class="col-xl-6"
          />
          <!-- <validate-field
            type="password"
            title="Confirm Password"
            field="c_password"
            :custom-errors="customErrors.c_password"
            :validations="$v.form_individual.c_password"
            class="col-xl-6"
          /> -->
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
              <option value="Dominican Republic">Dominican Republic</option>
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
              <option value="Korea, Republic of">Korea, Republic of</option>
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
              <option value="Moldova, Republic of">Moldova, Republic of</option>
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
              <option value="Netherlands Antilles">Netherlands Antilles</option>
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
              <option value="Russian Federation">Russian Federation</option>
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
              <option value="South Georgia and The South Sandwich Islands">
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
              <option value="Syrian Arab Republic">Syrian Arab Republic</option>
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
              <option value="Trinidad and Tobago">Trinidad and Tobago</option>
              <option value="Tunisia">Tunisia</option>
              <option value="Turkey">Turkey</option>
              <option value="Turkmenistan">Turkmenistan</option>
              <option value="Turks and Caicos Islands">
                Turks and Caicos Islands
              </option>
              <option value="Tuvalu">Tuvalu</option>
              <option value="Uganda">Uganda</option>
              <option value="Ukraine">Ukraine</option>
              <option value="United Arab Emirates">United Arab Emirates</option>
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
              <option value="Virgin Islands, U.S.">Virgin Islands, U.S.</option>
              <option value="Wallis and Futuna">Wallis and Futuna</option>
              <option value="Western Sahara">Western Sahara</option>
              <option value="Yemen">Yemen</option>
              <option value="Zambia">Zambia</option>
              <option value="Zimbabwe">Zimbabwe</option>
            </select>
          </validate-field>
          <validate-field
            title="Company"
            field="company_id"
            :validations.sync="$v.form_individual.company_id"
            class="col-xl-6"
          >
            <v-select
              v-model="$v.form_individual.company_id.$model"
              label="company_name"
              :options="users"
              class="form-control"
            ></v-select>
          </validate-field>

          <div class="form-group col-12">
            <button class="float-left btn btn-success pl-5 pr-5">Create</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import app from "@app/App.vue";
import validateField from "@app/components/ValidateField.vue";
import {
  required,
  email,
  minLength,
  requiredIf,
  sameAs,
} from "vuelidate/lib/validators";
import axios from "axios";
import { API_BASE_URL } from "./../../../config";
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
const validEmail = (email) => {
  if (
    !email.match(
      /^(([^<>()\]\\.,;:\s@"]+(\.[^<>()\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,24}))$/
    )
  ) {
    return false;
  }
  return true;
};
export default {
  extends: app,
  components: { validateField },

  data() {
    return {
      national_number: "SG",
      form_individual: {
        first_name: "",
        last_name: "",
        email: "",
        birth_date: "",
        phone: "",
        perm_address: "",
        perm_city: "",
        perm_post_code: "",
        perm_country: "",
        password: "",
        company_id: "",
      },
      is_default_birth_date: true,
      disabledDates: {
        //to: new Date(new Date().setDate(new Date().getDate()-1)),
        from: new Date(new Date().setFullYear(new Date().getFullYear() - 18)),
      },
      show_phone_error: false,
      national_number: "SG",
      customErrors: {
        first_name: { required: "Please enter your first name" },
        last_name: { required: "Please enter your last name" },
        birth_date: { required: "Please enter your date of birth" },
        birth_date: { age_limit: "You are under 18." },
        phone: {
          valid_phone: "Please enter a valid phone number",
          //already_exists: "This phone number already exists",
        },
        email: { required: "Please enter your email" },
        email: { already_exists: "This email already exists" },
        password: { required: "Please provide a password" },
        password: {
          valid:
            "Minimum of 8 characters, 1 Uppercase, 1 Lowercase, 1 Symbol, 1 Numeral",
        },
        /* c_password: {
          sameAsPassword: "Confirm Password is not same as password",
        }, */
      },
      users: [],
    };
  },

  validations: {
    form_individual: {
      first_name: { required },
      last_name: { required },
      birth_date: {
        required,
        age_limit: function (model) {
          let currentDate = new Date();
          let birthDate = new Date(this.form_individual.birth_date);
          let difference = currentDate - birthDate;
          let age = Math.floor(difference / 31557600000);
          //return age
          console.log(age);
          if (age < 18) return false;
          else return true;
        },
      },
      phone: {
        required,
        valid_phone: function (model) {
          if (this.phone_json) {
            return this.phone_json.isValid;
          } else {
            return false;
          }
        },
        already_exists: function (value) {
          return true; // will remove this line after testing is completed
          if (this.phone_json == null || !this.phone_json.isValid) {
            return false;
          }
          return axios
            .post(API_BASE_URL + "/phone_already_exists", {
              phone: this.phone_json.formatInternational,
            })
            .then((res) => {
              return res.data.success;
            })
            .catch((error) => {})
            .finally((error) => {
              console.log(error);
              return false;
            });
        },
      },
      email: {
        required,
        email: function (value) {
          return validEmail(value);
        },
        already_exists: function (value) {
          if (!validEmail(value)) {
            return false;
          }

          return axios
            .post(API_BASE_URL + "/email_already_exists", { email: value })
            .then((res) => {
              return res.data.success;
            })
            .catch((error) => {})
            .finally((error) => {
              console.log(error);
              return false;
            });
        },
      },
      password: {
        required,
        valid: function (value) {
          const minLength = value.toString().length;
          const containsUppercase = /[A-Z]/.test(value);
          const containsLowercase = /[a-z]/.test(value);
          const containsNumber = /[0-9]/.test(value);
          const containsSpecial = /[#?!@$%^&*_`,{[}.()/<>?;'\\:"|+=~-]/.test(
            value
          );
          return (
            minLength >= 8 &&
            containsUppercase &&
            containsLowercase &&
            containsNumber &&
            containsSpecial
          );
        },
      },
      //c_password: { required, sameAsPassword: sameAs("password") },
      perm_address: { required },
      perm_city: { required },
      perm_post_code: { required },
      perm_country: { required },
      company_id: {},
    },
  },
  mounted() {
    this.getCompanyUsers();
    var default_dob = new Date(
      new Date().setFullYear(new Date().getFullYear() - 18)
    );
    this.is_default_birth_date = this.form_individual.birth_date ? false : true;
  },
  methods: {
    getCompanyUsers() {
      /* let loader = this.$loading.show({
        // Optional parameters
        container: this.fullPage ? null : this.$refs.formContainer,
        canCancel: false,
        onCancel: this.onCancel,
        color: "#342C58",
      }); */
      let headers = {
        Authorization: "Bearer " + this.$session.get("authtoken"),
        Accept: "application/json",
      };
      //console.log(headers);
      return axios
        .get(API_BASE_URL + "/get/users/dropdownmenu?user_type=company", {
          headers,
        })
        .then((res) => {
          this.users = res.data.response;
        })
        .catch((error) => {})
        .finally((error) => {
          loader.hide();
        });
    },
    submit() {
      this.$v.$touch();
      console.log(this.phone_json.countryCode);
      if (!this.$v.$invalid) {
        /*  let loader = this.$loading.show({
          // Optional parameters
          container: this.fullPage ? null : this.$refs.formContainer,
          canCancel: false,
          onCancel: this.onCancel,
          color: "#342C58",
        }); */
        let headers = {
          Authorization: "Bearer " + this.$session.get("authtoken"),
          Accept: "application/json",
        };

        let formData = {
          first_name: this.form_individual.first_name,
          last_name: this.form_individual.last_name,
          birth_date: this.form_individual.birth_date,
          phone: this.phone_json.formatInternational,
          country_code: this.phone_json.countryCode,
          email: this.form_individual.email,
          password: this.form_individual.password,
          //confirm_password: this.form_individual.c_password,
          perm_address: this.form_individual.perm_address,
          perm_city: this.form_individual.perm_city,
          perm_post_code: this.form_individual.perm_post_code,
          perm_country: this.form_individual.perm_country,
          company_id: this.form_individual.company_id,
        };
        console.log(formData);
        //return false;
        axios
          .post(API_BASE_URL + "/admin/register/individual", formData, {
            headers,
          })
          .then((res) => {
            if (res.data.status == 1) {
              toast.success(res.data.message);
              this.$router.push("/admin/account");
            } else {
              toast.error(res.data.message);
            }
          })
          .catch((error) => {
            /* if (error.response.data.error["confirm_password"]) {
              console.log(error.response.data.error["confirm_password"]);
              toast.error(error.response.data.error["confirm_password"]);
            } else */ if (error.response.data.error["email"]) {
              console.log(error.response.data.error["email"]);
              toast.error(error.response.data.error["email"]);
            } else {
              toast.error(error.response.data.error);
            }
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
.vdp-datepicker__calendar .day__month_btn {
  background: none !important;
}
.vdp-datepicker__calendar .day-header {
  background: #342c58 !important;
}
.vdp-datepicker__calendar .blank {
  background: none !important;
}
</style>