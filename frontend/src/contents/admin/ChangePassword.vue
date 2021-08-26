<template>
  <content-body>
    <div class="row">
      <div class="col-xl-12 col-lg-12 col-xxl-12">
        <div class="card">
          <div class="card-header border-0 py-0">
            <h4 class="card-title">Change Password</h4>
          </div>
          <div class="card-body">
            <div class="transaction-table">
              <form
                @submit.prevent="submit"
                name="myform2"
                class="password_validate"
              >
                <div class="form-row align-items-center">
                  <div class="form-group col-xl-6">
                    <validate-field
                      type="password"
                      title="Old Password"
                      field="old_password"
                      :validations="$v.old_password"
                      placeholder="Old Password"
                    />
                    <validate-field
                      type="password"
                      title="New Password"
                      field="password"
                      :validations="$v.password"
                      :custom-errors="customErrors.password"
                      placeholder="New Password"
                    />
                    <validate-field
                      type="password"
                      title="Confirm Password"
                      field="c_password"
                      :validations="$v.c_password"
                      :custom-errors="customErrors.c_password"
                      placeholder="Confirm Password"
                    />
                    <button class="btn btn-success mt-4">Reset</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </content-body>
</template>

<script>
import contentBody from "@app/components/admin/ContentBody.vue";
import app from "@app/App.vue";
import validateField from "@app/components/ValidateField.vue";
import { required, email, minLength, sameAs } from "vuelidate/lib/validators";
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
      old_password: "",
      password: "",
      c_password: "",
      customErrors: {
        phone: {
          valid_phone: "Please enter a valid phone number",
          already_exists: "This phone number already exists",
        },
        password: {
          valid:
            "Minimum of 8 characters, 1 Uppercase, 1 Lowercase, 1 Symbol, 1 Numeral",
        },
        c_password: {
          sameAsPassword: "Confirm Password is not same as password",
        },
      },
    };
  },

  validations: {
    old_password: { required },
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
    c_password: { required, sameAsPassword: sameAs("password") },
  },
  methods: {
    submit() {
      this.$v.$touch();
      console.log(this.$v);
      if (!this.$v.old_password.$invalid && !this.$v.password.$invalid) {
        let userID = this.$session.get("ref_model_id");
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
        //console.log(headers);
        return axios
          .post(
            API_BASE_URL + "/reset/admin/password",
            {
              old_password: this.old_password,
              password: this.password,
              confirm_password: this.c_password,
            },
            { headers }
          )
          .then((res) => {
            toast.success(res.data.message);
            if(res.data.success==1){
                this.$session.destroy();
                this.$router.push("/");
            }
          })
          .catch((error) => {
            if (error.response.data.error["confirm_password"])
              toast.error(error.response.data.error["confirm_password"]);
            else if (error.response.data.error["password"])
              toast.error(error.response.data.error["password"]);
            else toast.error(error.response.data.error);
          })
          .finally((error) => {
            loader.hide();
          });
      }
    },
  },
};
</script>

