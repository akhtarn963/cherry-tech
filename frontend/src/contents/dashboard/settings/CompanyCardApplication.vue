<template>
  <div
    class="row"
    v-if="verification.is_completed == '1' && verification.status == 'success'"
  >
    <form @submit.prevent="AddCardRequest">
      <validate-field
        title="Verification process for this company is completed. Please enter the number of cards you need."
        field="no_of_cards"
        type="number"
        :validations="$v.no_of_cards"
        placeholder="Enter number of Cards"
      />
      <div class="text-center">
        <button type="submit" class="btn btn-success btn-block">Submit</button>
      </div>
    </form>
  </div>
  <div class="row" v-else-if="verification.is_completed == '0'">
    <div class="identity-content" style="width: 50%;">
      <h4>Note</h4>
      <p>
        The company verification is under process. Please wait untill process is
        completed. You will be informed about the completion of process via
        email.
      </p>
      <p>Thanks</p>
    </div>
  </div>
  <div class="row" v-else>
  {{message}}
  </div>
</template>

<script>
import app from "@app/App.vue";
import validateField from "@app/components/ValidateField.vue";
import { required, email, minLength } from "vuelidate/lib/validators";
import axios from "axios";
import { API_BASE_URL } from "./../../../config";
import "izitoast/dist/css/iziToast.min.css";
import iZtoast from "izitoast";
import moment from "moment";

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
  components: { validateField },

  data() {
    return {
      message:'',
      no_of_cards: "",
      verification: {},
    };
  },

  validations: {
    no_of_cards: {},
  },
  mounted() {
    this.checkCompanyDocs();
  },
  methods: {
    checkCompanyDocs() {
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

      return axios
        .get(API_BASE_URL + "/check/company/docs", { headers })
        .then((res) => {
        if(res.data.response==0){
          this.message = 'Note: '+res.data.message+' Redirecting to the verification form......';
          toast.error(res.data.message);
          this.$router.push("/dashboard/settings/company-verification");
        }else{
          this.verification = res.data.response;
          }
        })
        .catch((error) => {
          //toast.error(error.response.data.error);
        })
        .finally((error) => {
          loader.hide();
        });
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
          color: "#342C58",
        });
        let headers = {
          Authorization: "Bearer " + this.$session.get("authtoken"),
          Accept: "application/json",
        };
        let formData = {
          no_of_cards: this.no_of_cards,
        };
        axios
          .post(API_BASE_URL + "/company/card/request", formData, { headers })
          .then((res) => {
            toast.success(res.data.response);
            this.$router.push("/dashboard/settings/cards");
          })
          .catch((error) => {
            console.log(error.response.data.error);
            if (error.response.data.error["no_of_cards"])
              toast.error(error.response.data.error["no_of_cards"]);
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
