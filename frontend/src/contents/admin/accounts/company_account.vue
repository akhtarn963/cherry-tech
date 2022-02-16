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
            title="Company Name"
            field="company_name"
            :validations="$v.form_company.company_name"
            class="col-xl-6"
          />
          <validate-field
            title="Registration No."
            field="reg_no"
            :validations="$v.form_company.reg_no"
            class="col-xl-6"
          />
          <validate-field
            title="First Name"
            field="first_name"
            :validations="$v.form_company.first_name"
            placeholder="John"
            class="col-xl-6"
          />

          <validate-field
            title="Last Name"
            field="last_name"
            :validations="$v.form_company.last_name"
            placeholder="Doe"
            class="col-xl-6"
          />
          <validate-field
            title="Phone"
            field="phone"
            :custom-errors="customErrors.phone"
            :validations="$v.form_company.phone"
            class="col-xl-6"
          >
            <vue-phone-number-input
              v-model="$v.form_company.phone.$model"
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
            :validations="$v.form_company.email"
            :custom-errors="customErrors.email"
            placeholder="hello@example.com"
            class="col-xl-6"
          />

          <validate-field
            type="password"
            title="Password"
            field="password"
            :custom-errors="customErrors.password"
            :validations="$v.form_company.password"
            class="col-xl-6"
          />
          <!-- <validate-field
            type="password"
            title="Confirm Password"
            field="c_password"
            :custom-errors="customErrors.c_password"
            :validations="$v.form_company.c_password"
            class="col-xl-6"
          /> -->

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
      form_company: {
        first_name: "",
        last_name: "",
        company_name: "",
        reg_no: "",
        phone: "",
        email: "",
        password: "",
      },
      show_phone_error: false,
      national_number: "SG",
      customErrors: {
        first_name: { required: "Please enter your first name" },
        last_name: { required: "Please enter your last name" },
        company_name: { required: "Please enter company name" },
        //company_reg_no: {required: 'Please enter company registration number'},
        phone: {
          valid_phone: "Please enter a valid phone number",
          already_exists: "This phone number already exists",
        },
        email: { already_exists: "This email already exists" },
        password: { required: "Please provide a password" },
        password: {
          valid:
            "Minimum of 8 characters, 1 Uppercase, 1 Lowercase, 1 Symbol, 1 Numeral",
        },
        c_password: {
          sameAsPassword: "Confirm Password is not same as password",
        },
      },
      users: [],
    };
  },

  validations: {
    form_company: {
      first_name: { required },
      last_name: { required },
      company_name: { required },
      reg_no: {},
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
          console.log(this.email);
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
    },
  },
  mounted() {},
  methods: {
    submit() {
      this.$v.$touch();
      console.log(this.form);

      if (!this.$v.$invalid) {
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
        let formData = {
          first_name: this.form_company.first_name,
          last_name: this.form_company.last_name,
          company_name: this.form_company.company_name,
          reg_no: this.form_company.reg_no,
          phone: this.phone_json.formatInternational,
          country_code: this.phone_json.countryCode,
          email: this.form_company.email,
          password: this.form_company.password,
          //confirm_password: this.form_company.c_password,
        };
        axios
          .post(API_BASE_URL + "/admin/register/company", formData, { headers })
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