<template>
    <form @submit.prevent="submit" name="myform" class="currency_validate">
        <validate-field title="Currency" field="currency" :validations="$v.transfer.currency">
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

        <validate-field title="Transfer To" field="transfer_to" :validations="$v.transfer.transfer_to">
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <label class="input-group-text">
                        <i class="fa fa-bank"></i>
                    </label>
                </div>
                <select
                    v-model="$v.transfer.transfer_to.$model"
                    id="method"
                    class="form-control"
                    name="transfer_to"
                >
                    <option value="">Select</option>
                    <option value="your_other_card">Other Master card under your account</option>
                    <option value="other_cards">Other Master card under same company</option>
                </select>
            </div>
        </validate-field>
        <validate-field type="text" title="Account No." field="card_number" :validations="$v.transfer.card_number" placeholder="Account Number">
        </validate-field>
        <validate-field type="number" title="Enter your amount" field="amount" :validations="$v.transfer.amount" placeholder="125.00 USD">
        </validate-field>

        <div class="d-flex justify-content-between mb-3">
            <p class="mb-0">Monthly Limit</p>
            <h6 class="mb-0">$49750 remaining</h6>
        </div>

        <button type="submit" name="submit" class="btn btn-success btn-block">Transfer Now</button>
    </form>
</template>

<script>
    import validateField from '@app/components/ValidateField.vue';
    import {required, requiredIf} from 'vuelidate/lib/validators';
    import axios from 'axios';
    import { API_BASE_URL } from './../config';
    import 'izitoast/dist/css/iziToast.min.css'
    import iZtoast from 'izitoast'

    export default {
        components: {validateField},

        data() {
            return {
            transfer:{
                currency: '',
                transfer_to: '',
                card_number: '',
                amount: '',
                }
            }
        },

        computed: {
            amount() {
                /*return this.currencyAmount && this.usdAmount
                    ? `${this.currencyAmount} ${this.usdAmount}` : ''; */
            }
        },

        validations: {
        transfer:{
            currency: {required},
            transfer_to: {required},
            card_number: {required},
            amount: {required}
            }
        },

        methods: {
            submit() {
                this.$v.$touch();

                if (!this.$v.$invalid) {
                    //this.$router.go(0);
                }
            }
        }
    }
</script>