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

        <validate-field title="Master Card" field="card_id" :validations="$v.topup.card_id">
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
                >
                    <option value="">Select</option>
                    <option v-for = "card in cards" :value="card.id">{{card.card_no}}</option>
                </select>
            </div>
        </validate-field>
        <validate-field type="number" title="Enter your amount" field="amount" :validations="$v.topup.amount" placeholder="125.00 USD">
        </validate-field>

        <div class="d-flex justify-content-between mb-3">
            <p class="mb-0">Monthly Limit</p>
            <h6 class="mb-0">$49750 remaining</h6>
        </div>

        <button type="submit" name="submit" class="btn btn-success btn-block">Send Request</button>
    </form>
</template>

<script>
    import validateField from '@app/components/ValidateField.vue';
    import {required} from 'vuelidate/lib/validators';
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

    export default {
        components: {validateField},

        data() {
            return {
            cards:{},
            topup:{
                    currency: '',
                    payment_method: '',
                    card_id: '',
                    amount: '',
                }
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
            amount: {required}
            }
        },
         mounted() {
            this.getCards()
        },
        methods: {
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
            submit() {
                this.$v.$touch();

                if (!this.$v.$invalid) {
                 let headers = {
                                Authorization: 'Bearer '+this.$session.get('authtoken'),
                                Accept: 'application/json',
                            }                                
                    axios.post(API_BASE_URL + '/top-up-request', this.topup,{headers})
                    .then((res) => {
                        toast.success(res.data.response);
                        this.topup = {};
                        this.$router.push('/dashboard/top-up');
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