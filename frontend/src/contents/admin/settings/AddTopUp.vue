<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Add Top Up (Adhoc)</h4>
                </div>
                <div class="card-body">
                    <form @submit.prevent="submit" method="post" name="myform" class="personal_validate">
                        <div class="form-row">
                            <!-- Card Number -->
                            <validate-field
                                title="Card Number"
                                field="card_no"
                                :validations.sync="$v.card_no" 
                                :custom-errors="customErrors.card_no"
                                placeholder="15 digit Amex card"
                                class="col-xl-6"
                            >  
                            <input
                                id="card_no"
                                v-model="$v.card_no.$model"
                                :custom-errors="customErrors.card_no"
                                placeholder="15 digit Amex card"
                                class="form-control"
                                v-mask="'9999 9999 9999 999'" 
                            >
                            </validate-field> 
                            <!-- Currency -->
                            <validate-field title="Currency" field="currency" :validations.sync="$v.currency" class="col-xl-6">
                                <v-select v-model="$v.currency.$model" label="label" :options="[{label: 'USD', value: 'usd'}]" class="form-control"></v-select>
                            </validate-field>
                        </div>
                        <div class="form-row">
                            <!-- Payment Method -->
                            <validate-field title="Payment Method" field="payment_method" :validations.sync="$v.payment_method" class="col-xl-6">
                                <v-select v-model="$v.payment_method.$model" label="label" :options="[{label: 'Bank Transfer', value: 'bank'}]" class="form-control"></v-select>
                            </validate-field>                            
                            <!-- Amount Sent -->
                            <validate-field title="Amount Send" field="amount" :validations.sync="$v.amount" class="col-xl-6">
                                <input v-model="$v.amount.$model" id="amount" name="amount" class="form-control">
                            </validate-field>
                        </div>
                        <div class="form-row">
                            <!-- Amount Received -->
                            <validate-field title="Amount Received" field="amount_received" :validations.sync="$v.amount_received" class="col-xl-6">
                                <input v-model="$v.amount_received.$model" id="amount_received" name="amount_received" class="form-control">
                            </validate-field>
                            <!--<validate-field title="Service Charges (3%)" field="service_charges_value" :validations.sync="$v.service_charges_value" disable_validate="1" class="col-xl-6">
                            </validate-field>-->
                            <!-- Submit Request Button -->
                            <div class="form-group col-12">
                                <button type="submit" name="submit" class="btn btn-success pl-5 pr-5 waves-effect">Send Request</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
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
    fullPage: false,
    card_no: "",
    card_id: "",
    currency: {},
    payment_method: {},
    amount: "",
    amount_received: "",
    service_charge:'3',
    service_charges_value:'0',
    customErrors: {
                    card_no: {
                        already_exists: 'This card number does not exists'
                        },
                    
                },
    };
  },

  validations: {
    card_no: {
        required,
        already_exists:function(value) {
                            var card = value.replace(/[_ ]/g,'');
                            if(card.length >14){
                                let headers = {
                                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                                            Accept: 'application/json',
                                        }
                                return axios.post(API_BASE_URL + '/card/exist', {card_no : this.card_no},{headers})
                                .then((res) => {
                                    if(res.data.success==0){
                                        this.card_id = res.data.response.id;
                                        return true;
                                    }else{
                                        return false;
                                    }                                    
                                })
                                .catch((error) => {
                                }).finally((error) => {
                                    console.log(error);
                                    return false;
                                })   
                            }else{
                                return true;
                            }        
                        }
        },
    currency: {required},
    payment_method: {required},
    amount: {required},
    amount_received: {required},
    service_charge: {},
    service_charges_value: {},
  },

  mounted() {
      if(this.$route.params.id){
          this.EditRecord();
      }    
  },
  methods: {
      calcReceived() {                    
                    this.amount_received = (this.amount * 0.97).toFixed(2);  
                    this.service_charges_value = (parseFloat(this.amount - this.amount_received)).toFixed(2);  
                    return true;                      
            },
            calcSend() {
                this.amount = (this.amount_received / 0.97).toFixed(2);  
                this.service_charges_value = (parseFloat(this.amount - this.amount_received)).toFixed(2);  
                return true;                      
            }, 
    submit() {
      this.$v.$touch();

      if (!this.$v.$invalid) {
        let headers = {
          Authorization: "Bearer " + this.$session.get("authtoken"),
          Accept: "*/*",
        };

        let formData = new FormData();
        formData.append("currency", this.currency.value);
        formData.append("payment_method", this.payment_method.value);
        formData.append("card_id", this.card_id);
        formData.append("amount", this.amount);
        formData.append("amount_received", this.amount_received);
        formData.append("service_charge", this.service_charge);
        formData.append("service_charges_value", this.service_charges_value);
        formData.append("status", "success");

        axios
          .post(API_BASE_URL + "/top-up-request", formData, { headers })
          .then((res) => {
            toast.success(res.data.response);
            this.$router.push('/admin/settings/cards');
          })
          .catch((error) => {
            toast.error(error.response.data.error);
          })
          .finally((error) => {});
      }
    },

    EditRecord() {
      let ID = this.$route.params.id;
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
        .get(API_BASE_URL + "/get/card/" + ID, { headers })
        .then((res) => {
          this.form = res.data.response;
          this.card_no = this.form.card_no;
          this.status = this.form.status;
        })
        .catch((error) => {})
        .finally((error) => {
          loader.hide();
        });
    },
  },
};
</script>
