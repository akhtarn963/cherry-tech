<template>
    <form @submit.prevent="submit" name="myform" class="currency_validate">
        <validate-field title="Crypto Type" field="type" :validations="$v.crypto.type">
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <label class="input-group-text">
                        <i class="fa fa-cc-mastercard"></i>
                    </label>
                </div>
                <select
                    v-model="$v.crypto.type.$model"
                    id="type"
                    class="form-control"
                    name="type"
                >
                    <option value="">Select</option>
                    <option value="usdt">USDT</option>
                </select>
            </div>
        </validate-field>

        <validate-field title="Network" field="crypto_network" :validations="$v.crypto.crypto_network">
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <label class="input-group-text">
                        <i class="fa fa-bank"></i>
                    </label>
                </div>
                <select
                    v-model="$v.crypto.crypto_network.$model"
                    id="crypto_network"
                    class="form-control"
                    name="crypto_network"
                    @change="onNetworkChange($event)"
                >
                    <option value="">Select</option>
                    <option value="ERC20">ERC20</option>
                    <option value="TRC20">TRC20</option>
                    <option value="SOL">SOL</option>
                </select>
            </div>
        </validate-field>
        <div class="form-group" style="margin-bottom:15px;">
            <label class="mr-sm-2" style="margin-bottom:0px;">Receiving Address</label> 
        </div>
        <div class="form-group wizard-form-control d-flex" style="margin-bottom:0px;">
           <span class="form-control d-flex align-items-center">{{crypto.receiving_address}}</span> 
           <span class="btn btn-info text-white copy-btn ml-auto" @click.stop.prevent="copyReceivingAddress" v-if="crypto.crypto_network">
              Copy
            </span>
        <input type="hidden" id="receiving_address" name="receiving_address" :value="crypto.receiving_address">
        </div>
        <div class="form-group" style="margin-bottom:0px;" v-if="crypto.receiving_address">
            <label class="mr-sm-2"></label> 
        </div>
        <div class="form-group wizard-form-control text-center" v-if="crypto.receiving_address">
            <span class="text-white">
              <img :src="'/images/'+crypto.receiving_QR" />
            </span>
        </div>
        <!-- <validate-field title="Receiving Address" field="receiving_address" :validations="$v.crypto.receiving_address">
        <input
                    v-model="$v.crypto.receiving_address.$model"
                    id="receiving_address"
                    class="form-control"
                    name="receiving_address"
                >
        </validate-field> -->

        <validate-field title="Amex Card" field="card_id" :validations="$v.crypto.card_id">
            <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <label class="input-group-text">
                        <i class="fa fa-credit-card"></i>
                    </label>
                </div>
                <select
                    v-model="$v.crypto.card_id.$model"
                    id="card_id"
                    class="form-control"
                    name="card_id"
                >
                    <option value="">Select</option>
                    <option v-for = "card in cards" :value="card.id" :key="card.id">{{card.card_no}}</option>
                </select>
            </div>
        </validate-field>
        <validate-field type="number" title="Crypto Amount Send" field="amount" :validations="$v.crypto.amount" placeholder="125.00 USD">
        <input
                    v-model="$v.crypto.amount.$model"
                    id="amount"
                    class="form-control"
                    name="amount"
                    @keyup="calcReceived"
                >
        </validate-field>
        <validate-field type="number" title="Service Charges (1.5%)" field="service_charges_value" :validations="$v.crypto.service_charges_value" disable_validate="1"></validate-field>
        <validate-field type="number" title="Fiat Amount Received" field="amount_received" :validations="$v.crypto.amount_received" placeholder="125.00 USD">
            <input
                    v-model="$v.crypto.amount_received.$model"
                    id="amount_received"
                    class="form-control"
                    name="amount_received"
                    @keyup="calcSend"
                >
        </validate-field>
        <validate-field title="Transaction Hash" field="transaction_hash" :validations="$v.crypto.transaction_hash">
        <input
                    v-model="$v.crypto.transaction_hash.$model"
                    id="transaction_hash"
                    class="form-control"
                    name="transaction_hash"
                >
        </validate-field>
        <validate-field title="Sending Wallet Address" field="sending_wallet_address" :validations="$v.crypto.sending_wallet_address">
                
                <select
                    v-model="$v.crypto.sending_wallet_address.$model"
                    id="sending_wallet_address"
                    class="form-control"
                    name="sending_wallet_address"
                    v-if="saved_add"
                >
                    <option value="">Select</option>
                    <option v-for = "wa in wallet_addresses" :value="wa.address" :key="wa.address">{{wa.name}} - {{wa.address}}</option>
                </select>
                <input
                    v-model="$v.crypto.sending_wallet_address.$model"
                    id="sending_wallet_address"
                    class="form-control"
                    name="sending_wallet_address"
                    v-else
                >
        </validate-field>
        <div class="form-group wizard-form-control d-flex">
            <button type="button" class="btn btn-info btn-block" style="width:75%; margin-right:30px;">New Address</button>
            <button type="button" class="btn btn-info btn-block" style="width:75%;" @click="getSavedAdd()">Saved Address</button>
        </div>
        <validate-field title="Name/Reference [Optional]" field="name" :validations="$v.crypto.name">
                <input
                            v-model="$v.crypto.name.$model"
                            id="sending_wallet_address"
                            class="form-control"
                            name="name"
                        >                
        </validate-field>
        <div class="form-group col-xl-12" style="margin-bottom:5px;border-bottom: 1px solid #423a6f;"> 
            <input type="checkbox" name="is_saved" id="is_saved" v-model="$v.crypto.is_saved.$model" value="1"> <label class="otp_label" for="is_saved"> Save Address</label>    
        </div>

        <button type="submit" name="submit" class="btn btn-success btn-block">Send Notification</button>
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
                //crypto_topups:{},
                crypto:{
                    type: 'usdt',
                    crypto_network: '',
                    receiving_address:'',
                    receiving_QR:'',
                    card_id: '',
                    amount: '',
                    service_charge:'1.5',
                    service_charges_value:'0',
                    amount_received:'',
                    transaction_hash:'',
                    sending_wallet_address:'',
                    is_saved:'',
                    name:'',
                },
                snap_url:null,
                has_media:1,
                wallet_addresses: {},
                saved_add:false,
            }
        },

        computed: {
            amount() {
               /* return this.currencyAmount && this.usdAmount ? `${this.currencyAmount} ${this.usdAmount}` : ''; */
            }
        },

        validations: {
            crypto:{
                type: {required},
                crypto_network: {required},
                receiving_address: {required},
                card_id: {required},
                amount: {required},
                service_charge: {},
                service_charges_value: {},
                amount_received: {required},
                transaction_hash: {required},
                sending_wallet_address: {required},
                is_saved: {},
                name: {},
            }
        },
         mounted() {
             this.sending_wallet_address_html= '<input id="sending_wallet_address" name="sending_wallet_address" v-model="$v.crypto.sending_wallet_address.$model" class="form-control">';
            this.getCards();
            this.cryptoTopUps();
        },
        methods: {
            calcReceived() {                    
                    this.crypto.amount_received = (this.crypto.amount * 0.985).toFixed(2);  
                    this.crypto.service_charges_value = (parseFloat(this.crypto.amount - this.crypto.amount_received)).toFixed(2);  
                    return true;                      
            },
            calcSend() {
                this.crypto.amount = (this.crypto.amount_received / 0.985).toFixed(2);  
                this.crypto.service_charges_value = (parseFloat(this.crypto.amount - this.crypto.amount_received)).toFixed(2);  
                return true;                      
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
            cryptoTopUps() {
                let headers = {
                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                            Accept: 'application/json',
                        }
                //console.log(headers);
                return axios.get(API_BASE_URL + '/get/crypto-top-ups',
                {headers}).then((res) => {
                    this.crypto_topups = res.data.response;
                }).catch((error) => {

                }).finally((error) => {
                    }) 
            },
            copyReceivingAddress () {
                let receivingAddToCopy = document.querySelector('#receiving_address');
                receivingAddToCopy.setAttribute('type', 'text');
                receivingAddToCopy.select();

                try {
                    var successful = document.execCommand('copy');
                    var msg = successful ? 'successful' : 'unsuccessful';
                    alert('Receiving Address was copied ' + msg);
                } catch (err) {
                    alert('Oops, unable to copy');
                }

                /* unselect the range */
                receivingAddToCopy.setAttribute('type', 'hidden')
                window.getSelection().removeAllRanges()
            },
            onNetworkChange(event) {
                var c_network = event.target.value;
                this.crypto.receiving_address='';
                if(c_network=='ERC20'){
                    this.crypto.receiving_address = '0xC4475DDE8A08C347097AD14A8611E93CA9EE7EFB';
                    this.crypto.receiving_QR = 'ERC20.png';
                }
                if(c_network=='TRC20'){
                    this.crypto.receiving_address = '0x15F7FF9CA18B30219B5AD088D981F6B739E640C5';
                     this.crypto.receiving_QR = 'TRC20.png';
                }
                if(c_network=='SOL'){
                    this.crypto.receiving_address = '0x424F367F8D9D66E101FB6B413A603059B9144C0E';
                     this.crypto.receiving_QR = 'SOL.png';
                }
            },
            getSavedAdd(){
                let headers = {
                    Authorization: 'Bearer '+this.$session.get('authtoken'),
                    Accept: 'application/json',
                }
                //console.log(headers);
                return axios.get(API_BASE_URL + '/get/saved-addresses',
                {headers}).then((res) => {
                    this.saved_add = true;
                    this.wallet_addresses = res.data.response;
                }).catch((error) => {

                }).finally((error) => {
                }) 
            },
            submit() {
                this.$v.crypto.$touch();
                /*if (this.snap_url == null && !this.has_media) {
                    toast.error("Allowed image type 'image/jpeg', 'image/png' less than 60kb for transaction snap");
                }*/

                if (!this.$v.crypto.$invalid) {
                    let headers = {
                        Authorization: 'Bearer '+this.$session.get('authtoken'),
                        Accept: '*/*',
                    }
                    var is_saved = (this.crypto.is_saved) ? 1 : 0;
                    let formData = new FormData();
                    formData.append('type', this.crypto.type);
                    formData.append('crypto_network', this.crypto.crypto_network);
                    formData.append('receiving_address', this.crypto.receiving_address);
                    formData.append('card_id', this.crypto.card_id);
                    formData.append('amount', this.crypto.amount);
                    formData.append('service_charge', this.crypto.service_charge);
                    formData.append('service_charges_value', this.crypto.service_charges_value);
                    formData.append('amount_received', this.crypto.amount_received);
                    formData.append('transaction_hash', this.crypto.transaction_hash);
                    formData.append('sending_wallet_address', this.crypto.sending_wallet_address);
                    formData.append('is_saved', is_saved);
                    formData.append('name', this.crypto.name);

                    axios.post(API_BASE_URL + '/crypto-top-up-request', formData,{headers})
                    .then((res) => {
                        toast.success(res.data.message);
                       location.href = '/dashboard/top-up/topupcrypto';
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