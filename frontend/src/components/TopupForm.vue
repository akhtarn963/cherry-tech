<template>
    <form @submit.prevent="submit" name="myform" class="currency_validate">
        <validate-field title="Currency" field="currency" :validations="$v.topup.currency">
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <label class="input-group-text">
                        <i class="fa fa-cc-mastercard"></i>
                    </label>
                </div>
                <select
                    v-model="$v.topup.currency.$model"
                    id="currency"
                    class="form-control"
                    name="currency"
                >
                    <option value="">Select</option>
                    <option value="usd">USD ($)</option>
                </select>
            </div>
        </validate-field>

        <validate-field title="Payment Method" field="payment_method" :validations="$v.topup.payment_method">
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <label class="input-group-text">
                        <i class="fa fa-bank"></i>
                    </label>
                </div>
                <select
                    v-model="$v.topup.payment_method.$model"
                    id="payment_method"
                    class="form-control"
                    name="payment_method"
                >
                    <option value="">Select</option>
                    <option value="bank">Bank Transfer</option>
                </select>
            </div>
        </validate-field>

        <validate-field title="Amex Card" field="card_id" :validations="$v.topup.card_id">
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <label class="input-group-text">
                        <i class="fa fa-credit-card"></i>
                    </label>
                </div>
                <select
                    v-model="$v.topup.card_id.$model"
                    id="card_id"
                    class="form-control"
                    name="card_id"
                    @change="hasMedia(topup.card_id)"
                >
                    <option value="">Select</option>
                    <option v-for = "card in cards" :value="card.id">{{card.card_no}}</option>
                </select>
            </div>
        </validate-field>
        <validate-field type="number" title="Amount Send" field="amount" :validations="$v.topup.amount" placeholder="125.00 USD">
        <input
                    v-model="$v.topup.amount.$model"
                    id="amount"
                    class="form-control"
                    name="amount"
                    @keyup="calcReceived"
                >
                </input>
        </validate-field>
        <validate-field type="number" title="Service Charges (3%)" field="service_charges_value" :validations="$v.topup.service_charges_value" disable_validate="1"></validate-field>
        <validate-field type="number" title="Amount Received" field="amount_received" :validations="$v.topup.amount_received" placeholder="125.00 USD">
            <input
                    v-model="$v.topup.amount_received.$model"
                    id="amount_received"
                    class="form-control"
                    name="amount_received"
                    @keyup="calcSend"
                >
                </input>
        </validate-field>

        <!--<div class="form-group" v-if="has_media == 0">
            <label class="mr-sm-2">
                Transaction Record Screenshot
                <span class="icon" title="Upload your screenshot which consists of your transaction record, account name and account number."><i class="fa fa-info-circle"></i></span>
            </label>
            <div class="file-upload-wrapper" :data-text="topup.fileName">
                <input name="transaction_snap" id="transaction_snap" type="file" :validations="$v.topup.transaction_snap" ref="transaction_snap" accept='image/*' class="file-upload-field" value="" @change="updateFileName">
            </div>
            <label for="file-upload-wrapper" class="error" v-if="!snap_url">Allowed image type 'image/jpeg', 'image/png' less than 60kb</label>
            <div id="preview" class="form-group mt-3">
                <img v-if="snap_url" :src="snap_url" style="width:230px;" />
            </div>
        </div>-->
        <!--<div class="d-flex justify-content-between mb-3">
            <p class="mb-0">Monthly Limit</p>
            <h6 class="mb-0">$49750 remaining</h6>
        </div>-->

        <button type="submit" name="submit" class="btn btn-success btn-block">Send Request</button>
    </form>
</template>

<script>
    import validateField from '@app/components/ValidateField.vue';
    import {required, requiredIf} from 'vuelidate/lib/validators';
    import axios from 'axios';
    import { API_BASE_URL } from './../config';
    import 'izitoast/dist/css/iziToast.min.css'
    import iZtoast from 'izitoast'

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

    const validImageTypes = ['image/gif', 'image/jpeg', 'image/png'];

    export default {
        components: {validateField},

        data() {
            return {
                cards:{},
                topup:{
                    currency: 'usd',
                    payment_method: 'bank',
                    card_id: '',
                    amount: '',
                    service_charge:'3',
                    service_charges_value:'0',
                    amount_received:'',
                    transaction_snap:null
                },
                snap_url:null,
                has_media:1,
            }
        },

        computed: {
            amount() {
               /* return this.currencyAmount && this.usdAmount ? `${this.currencyAmount} ${this.usdAmount}` : ''; */
            }
        },

        validations: {
            topup:{
                currency: {required},
                payment_method: {required},
                card_id: {required},
                amount: {required},
                service_charge: {},
                service_charges_value: {},
                amount_received: {required},
                transaction_snap: {
                    required: requiredIf(function () {
                        return !this.has_media;
                    })
                },
            }
        },
         mounted() {
            this.getCards();
        },
        methods: {
            calcReceived() {                    
                    this.topup.amount_received = (this.topup.amount * 0.97).toFixed(2);  
                    this.topup.service_charges_value = (parseFloat(this.topup.amount - this.topup.amount_received)).toFixed(2);  
                    return true;                      
            },
            calcSend() {
                this.topup.amount = (this.topup.amount_received / 0.97).toFixed(2);  
                this.topup.service_charges_value = (parseFloat(this.topup.amount - this.topup.amount_received)).toFixed(2);  
                return true;                      
            },        
             updateFileName($e) {
                this.topup.fileName = $e.target.value.replace(/.*(\/|\\)/, '');
                const file = $e.target.files[0];
                this.snap_url = null;
                if (file && validImageTypes.includes(file.type) && file.size < 61440) {
                    this.topup.transaction_snap = file;
                    this.snap_url = URL.createObjectURL(file);
                }
                else{
                    toast.error("Allowed image type 'image/jpeg', 'image/png' less than 60kb for transaction snap");
                    this.topup.transaction_snap = null;
                }
            }, 
            getCards() {

                let headers = {
                    Authorization: 'Bearer '+this.$session.get('authtoken'),
                    Accept: 'application/json',
                }
                //console.log(headers);
                return axios.get(API_BASE_URL + '/get/user-cards',
                {headers}).then((res) => {
                    this.cards = res.data.response;
                }).catch((error) => {

                }).finally((error) => {
                }) 
            },
            hasMedia(card_id) {
                if(card_id == ""){
                    this.has_media = 1;
                    return;
                }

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
                //console.log(headers);
                return axios.get(API_BASE_URL + '/topups/has-trans-media/'+ card_id,
                {headers}).then((res) => {
                    this.has_media = res.data.success;
                }).catch((error) => {

                }).finally((error) => {
                    loader.hide();
                }) 
            },
            submit() {
                this.$v.topup.$touch();
                /*if (this.snap_url == null && !this.has_media) {
                    toast.error("Allowed image type 'image/jpeg', 'image/png' less than 60kb for transaction snap");
                }*/

                if (!this.$v.topup.$invalid) {
                    let headers = {
                        Authorization: 'Bearer '+this.$session.get('authtoken'),
                        Accept: '*/*',
                    }

                    let formData = new FormData();
                    formData.append('currency', this.topup.currency);
                    formData.append('payment_method', this.topup.payment_method);
                    formData.append('card_id', this.topup.card_id);
                    formData.append('amount', this.topup.amount);
                    formData.append('service_charge', this.topup.service_charge);
                    formData.append('service_charges_value', this.topup.service_charges_value);
                    formData.append('amount_received', this.topup.amount_received);
                    formData.append('transaction_snap', this.topup.transaction_snap);

                    axios.post(API_BASE_URL + '/top-up-request', formData,{headers})
                    .then((res) => {
                        toast.success(res.data.response);
                        location.reload();
                    })
                    .catch((error) => {   
                        toast.error(error.response.data.error);
                    }).finally((error) => {
                    })
                }
            }
        }
    }
</script>