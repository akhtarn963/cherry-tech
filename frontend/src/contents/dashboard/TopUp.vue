<template>
    <content-body>
        <div class="row">
            <div class="col-xl-5 col-lg-5 col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="buy-sell-widget">
                            <b-tabs>
                                <b-tab :active="selected_tab_name === 'topup'" title="TopUp By Fiat" v-on:click="selected_tab_name = 'topup'"><currency-form2/></b-tab>
                                <b-tab :active="selected_tab_name === 'topupcrypto'" title="TopUp By Crypto" v-on:click="selected_tab_name = 'topupcrypto'"><topupcrypto-form/></b-tab>
                            </b-tabs>
                        </div>

                    </div>
                </div> 
                <div v-if="selected_tab_name == 'topupcrypto'">
                     <p class="p-4" style="color: #e46868;margin-left: 13px;padding-bottom: 0px !important;padding-top: 0px !important;">Notes:</p>
                    <p class="p-4" style="margin-left: 35px;margin-top: 10px;color: #e46868;padding: 0px !important;" v-if="selected_tab_name == 'topupcrypto'">
                        Payment made before 1PM SGT will process within the same day, otherwise, it will process the next working day.
                    </p>
                    <p class="p-4" style="margin-left: 35px;margin-top: 10px;color: #e46868;padding: 0px !important;" v-if="selected_tab_name == 'topupcrypto'">
                        You will need to undertake the gas fee yourself. Ensure that the receiving amount to our receiving address wallet is the exact same amount sateted in the Fiat amount received. 
                    </p>
                    <p class="p-4" style="margin-left: 35px;margin-top: 10px;color: #e46868;padding: 0px !important;" v-if="selected_tab_name == 'topupcrypto'">
                        By using ERC20 newtwork you will be charged for higher gas fee. Therefore we recommend TRC20 network.
                    </p>
                </div>
               
            </div>
            <div class="col-xl-7 col-lg-7 col-md-12">
                <div class="card">
                   <div class="card-body">
                        <div class="transaction-table">
                            <div class="table-responsive">
                                <table class="table mb-0 table-responsive-sm" v-if="selected_tab_name == 'topup'">
                                    <tbody v-if="topups.length > 0" >
                                    <tr v-for="top in topups" :key="top.id">
                                        <td><span class="buy-thumb"><i class="la la-arrow-up"></i></span>
                                        </td>
                                        <td>
                                            Using - {{top.payment_method}}
                                        </td>
                                        <td>
                                            {{top.card_no}}
                                        </td>
                                        <td class="text-success">{{top.amount}} USD</td>
                                        <td class="text-success">{{top.amount_received}} USD</td>
                                       <td>
                                            <span v-if="top.status== 'submitted'" class="badge badge-info">Submitted</span>
                                            <span v-else-if="top.status== 'inprogress'" class="badge badge-warning">In Progress</span>
                                            <span v-else-if="top.status== 'success'" class="badge badge-success">Success</span>
                                            <span v-else-if="top.status== 'failed'" class="badge badge-danger">Failed</span>
                                        </td>
                                    </tr>
                                    <tr v-if="topups.length == 0">
                                        <td colspan="5" class="text-center">No Top Up found</td>
                                    </tr>
                                    
                                    </tbody>
                                </table>
                                 <table class="table mb-0 table-responsive-sm" v-if="selected_tab_name == 'topupcrypto'">
                                    <tbody v-if="crypto_topups.length > 0" >
                                    <tr v-for="top in crypto_topups" :key="top.id">
                                        <!-- <td><span class="buy-thumb"><i class="la la-arrow-up"></i></span>
                                        </td> -->
                                        <td width="10%"> 
                                            Using - {{top.crypto_network}}
                                        </td>
                                        <td width="10%">
                                            {{top.card_no}}
                                        </td>
                                        <td width="10%" class="text-success">{{top.amount}} USDT</td>
                                        <td width="10%" class="text-success">{{top.amount_received}} USD</td>
                                        <td width="20%" style="max-width:150px;">{{top.transaction_hash}}</td>
                                        <td width="20%" style="max-width:150px;">{{top.sending_wallet_address}}</td>
                                       <td width="10%">
                                            <span v-if="top.status== 'new'" class="badge badge-info">New</span>
                                            <span v-else-if="top.status== 'processing'" class="badge badge-warning">processing</span>
                                            <span v-else-if="top.status== 'verified'" class="badge badge-success">Verified</span>
                                            <span v-else-if="top.status== 'rejected'" class="badge badge-danger">Rejected</span>
                                            <span v-else-if="top.status== 'completed'" class="badge badge-success">Completed</span>
                                        </td>
                                    </tr>                                 
                                    </tbody>
                                    <tbody v-else>                                    
                                    <tr>
                                        <td colspan="7" class="text-center">No Top Up Crypto found</td>
                                    </tr>
                                    
                                    </tbody>
                                </table>
                                <table class="table mb-0 table-responsive-sm" v-if="selected_tab_name == 'transfer'">
                                    <tbody>
                                    <!--<tr v-if="topups.length > 0" v-for="top in topups">
                                        <td><span class="buy-thumb"><i class="la la-arrow-up"></i></span>
                                        </td>
                                        <td>
                                            Using - {{top.payment_method}}
                                        </td>
                                        <td>
                                            {{top.card_no}}
                                        </td>
                                        <td class="text-success">{{top.amount}} USD</td>
                                       <td>
                                            <span v-if="top.status== 'submitted'" class="badge badge-info">Submitted</span>
                                            <span v-else-if="top.status== 'inprogress'" class="badge badge-warning">In Progress</span>
                                            <span v-else-if="top.status== 'success'" class="badge badge-success">Success</span>
                                            <span v-else-if="top.status== 'failed'" class="badge badge-danger">Failed</span>
                                        </td>
                                    </tr> -->
                                    <tr>
                                        <td colspan="5" class="text-center">No Transfer found</td>
                                    </tr>
                                    
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
       
    </content-body>
</template>

<script>
    import contentBody from '@app/components/dashboard/ContentBody.vue';
    import currencyForm from "@app/components/CurrencyForm.vue";
    import currencyForm2 from "@app/components/TopupForm.vue";
    import topupcryptoForm from "@app/components/TopupCryptoForm.vue";
    import app from '@app/App.vue';
    import axios from 'axios';
    import { API_BASE_URL } from './../../config';

    export default {
        extends: app,
        components: {currencyForm2,currencyForm,topupcryptoForm, contentBody},

    data() {
            return {
            topups:{},
            crypto_topups:{},
            selected_tab_name:'topup',
            }
        },
        mounted() {
             this.selected_tab_name = (this.$route.params.tab) ? this.$route.params.tab : 'topup';
                this.topUps();
                this.cryptoTopUps();
        },
        methods: {
        topUps() {
                let headers = {
                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                            Accept: 'application/json',
                        }
                //console.log(headers);
                return axios.get(API_BASE_URL + '/get/top-ups',
                {headers}).then((res) => {
                    this.topups = res.data.response;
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
        }
    }
</script>
<style scoped>
.table-responsive-sm {
    min-width: 47rem;
}
.transaction-table .badge {
    color: #000;
}
</style>