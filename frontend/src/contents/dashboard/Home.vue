<template>
    <content-body v-if="this.$session.get('user_type')!='company'">
        <div class="row">
            <div class="col-xl-4 col-lg-4 col-xxl-4">
                <div class="card balance-widget">
                    <div class="card-body pt-2">
                        <div class="balance-widget">
                           <div class="round-box round-box-green">
                                <h3 class="mb-1">Available Balance</h3>
                                <div class="media-body" style="float: left;">
                                    <h4 class="m-0">{{total_balance}} USD</h4>
                                </div>
                                <div class="text-right">
                                    <h4></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-4 col-xxl-4">
                <div class="card balance-widget">
                    <div class="card-body pt-2">
                        <div class="balance-widget">
                           <div class="round-box round-box-yellow">
                                <h3 class="mb-1">Pending Transaction Amount</h3>
                                <div class="media-body" style="float: left;">
                                    <h4 class="m-0">{{pending_balance}} USD</h4>
                                </div>
                                <div class="text-right">
                                    <h4></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12 col-lg-11 col-xxl-11">
                <div class="card">
                    <div class="card-header border-0 py-0">
                        <h4 class="card-title">Pending Settlement Transactions</h4>
                        <!--<a href="#">View More </a>-->
                    </div>
                    <div class="card-body">
                        <div class="transaction-table">
                            <div class="table-responsive">
                                <table class="table mb-0 table-responsive-sm">
                                    <tbody v-if="pending_trans.length > 0">
                                    <tr v-for="(dt,index) in pending_trans" :key="index">
                                        <td> 
                                        <span class="sold-thumb" v-if="dt.billAmount < 0"><i class="la la-arrow-down"></i></span>
                                        <span class="buy-thumb" v-if="dt.billAmount > 0"><i class="la la-arrow-up"></i></span>
                                        </td>                                        
                                        <td>{{dt.acctNumber}}</td>
                                        <td :class="dt.billAmountusd > 0 ? 'text-success' : 'text-danger'">{{dt.billAmountusd}} USD</td>
                                        <td :class="dt.billAmount > 0 ? 'text-success' : 'text-danger'">{{dt.billAmount}} HKD</td>
                                        <td>{{dt.merchantName}}</td>
                                        <td>{{dt.transDate}}</td>
                                    </tr>
                                    <tr v-if="trans_data.length == 0">
                                            <td colspan="6" class="text-center">No Data found!</td>
                                        </tr>                                       
                                    </tbody>
                                </table>
                                <div class="col-xl-3" style="height:250px;">
                                </div>
                                
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12 col-lg-11 col-xxl-11">
                <div class="card">
                    <div class="card-header border-0 py-0">
                        <h4 class="card-title">Transactions History</h4>
                        <!--<a href="#">View More </a>-->
                    </div>
                    <div class="card-body">
                        <form @submit.prevent="transactionData" name="myform" class="personal_validate"  style="width:100%;">
                            <div class="form-row reports">
                                <validate-field title="Cards" ref="card_id" field="card_id" :validations.sync="$v.data.card_id" class="col-xl-3">
                                    <select
                                        v-model="$v.data.card_id.$model"
                                        id="card_id"
                                        class="form-control"
                                        name="card_id"
                                    >
                                        <option v-for="card in userCards" :value="card.card_id" :key="card.card_id">{{card.card_no}}</option>
                                    </select>
                                </validate-field>
                                <validate-field title="From Date" ref="from_date" field="from" :validations.sync="$v.data.from_date" class="col-xl-3">
                                    <datepicker 
                                         v-model="$v.data.from_date.$model"
                                        name="from_date"
                                        input-class="form-control"
                                        >
                                    </datepicker>
                                </validate-field>
                                <validate-field title="To Date" ref="to_date" field="from" :validations.sync="$v.data.to_date" class="col-xl-3">
                                    <datepicker 
                                         v-model="$v.data.to_date.$model"
                                        name="to_date"
                                        input-class="form-control"
                                        >
                                    </datepicker>
                                </validate-field>
                                                               
                                <div class="btn-group1" style="margin-top:37px;">
                                <button class="btn btn-success btn-block">Submit</button>
                                </div>
                                </div>
                            </form>
                        <div class="transaction-table">
                            <div class="table-responsive">
                                <table class="table mb-0 table-responsive-sm">
                                 <!--<thead>
                                        <tr>
                                            <th></th>                                            
                                            <th>Account Number</th>
                                            <th>Amount in USD</th>
                                            <th>Amount in HKD</th>
                                            <th>Merchant Name</th>
                                            <th>Transaction Date</th>
                                        </tr>
                                    </thead>-->
                                    <tbody v-if="trans_data.length > 0">
                                    <tr v-for="(dt,index) in trans_data" :key="index">
                                        <td> 
                                        <span class="sold-thumb" v-if="dt.billAmount < 0"><i class="la la-arrow-down"></i></span>
                                        <span class="buy-thumb" v-if="dt.billAmount > 0"><i class="la la-arrow-up"></i></span>
                                        </td>                                        
                                        <td>{{dt.acctNumber}}</td>
                                        <td :class="dt.billAmountusd > 0 ? 'text-success' : 'text-danger'">{{dt.billAmountusd}} USD</td>
                                        <td :class="dt.billAmount > 0 ? 'text-success' : 'text-danger'">{{dt.billAmount}} HKD</td>
                                        <td>{{dt.merchantName}}</td>
                                        <td>{{dt.transDate}}</td>
                                    </tr>
                                    <tr v-if="trans_data.length == 0">
                                            <td colspan="6" class="text-center">No Data found!</td>
                                        </tr>                                       
                                    </tbody>
                                </table>
                                <div class="col-xl-3" style="height:250px;">
                                </div>
                                
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </content-body>
    <content-body v-else-if="this.$session.get('user_type')=='company'">
        <div class="row">
            <div class="col-xl-4 col-lg-4 col-xxl-4">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <div class="round-box round-box-green">
                                <h3 class="mb-1">Total Users</h3>
                                <div class="media-body" style="float: left;">
                                    <h4 class="m-0">Individual</h4>
                                </div>
                                <div class="text-right">
                                    <h4>{{total_user}}</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12 col-lg-11 col-xxl-11">
                <div class="card">
                    <div class="card-header border-0 py-0">
                        <h4 class="card-title">Balance</h4>
                    </div>
                    <div class="card-body">
                        <div class="transaction-table">
                            <div class="table-responsive">
                                <table class="table mb-0 table-responsive-sm">
                                    <tbody>
                                        <tr>
                                            <td>Banana Ben</td>
                                            <td class="text-success">100 USD</td>
                                            <td class="text-danger">775.88 HKD</td>
                                        </tr>
                                        <tr>                                            
                                            <td>Carrot Chan</td>
                                            <td class="text-success">80 USD</td>
                                            <td class="text-danger">620.70 HKD</td>
                                        </tr>
                                        <tr>
                                            <td>Dorry Don</td>
                                            <td class="text-success">120 USD</td>
                                            <td class="text-danger">931.06 HKD</td>
                                        </tr>                                    
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12 col-lg-11 col-xxl-11">
                <div class="card">
                    <div class="card-header border-0 py-0">
                        <h4 class="card-title">Top Up</h4>
                    </div>
                    <div class="card-body">
                        <div class="transaction-table">
                            <div class="table-responsive">
                                <table class="table mb-0 table-responsive-sm">
                                    <tbody v-if="topups.length >0">
                                        <tr v-for = "tp in topups" :key="tp.id">
                                            <td>{{tp.user_name}}</td>
                                            <td>{{tp.topup_date}}</td>
                                            <td class="text-success">{{tp.amount}} USD</td>
                                            <td class="text-danger">{{tp.hkd_amount}} HKD</td>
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
    import currencyForm from '@app/components/CurrencyForm.vue';
    import validateField from '@app/components/ValidateField.vue';
    import {required, email, minLength} from 'vuelidate/lib/validators';
    import app from '@app/App.vue';
    import axios from 'axios';
    import { API_BASE_URL } from './../../config';
    import 'izitoast/dist/css/iziToast.min.css'
    import iZtoast from 'izitoast'
    import moment from 'moment';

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
        extends: app,
        components: {contentBody, currencyForm,validateField},

        data() {
            return {
                activeDurationOption: 'one_month',

                durationOptions: {
                    'all': 'ALL',
                    'one_month': '1M',
                    'six_months': '6M',
                    'one_year': '1Y'
                },
                user_data:{},
                cards:{},
                topups:{},
                balances:{},
                topUp_month:0,
                spending_month:0,
                transfer_month:0,
                total_balance:0,
                pending_balance:0,
                pending_trans:[],
                values:[],
                start_date:'',
                total_user:0,
                userCards:{},
                trans_data:{},
                data:{
                    card_id: '',
                    from_date: '',
                    to_date: '',
                    report_type: 'all',
                    report_by:'',
                    filter_by:'',
                    amount:'',
                    search:'',
                },
            }
        },
        validations: {
            data:{
                card_id: {required},
                from_date: {required},
                to_date: {required},
                report_type: {},
                report_by: {},
                filter_by: {},
                amount: {},
                search: {},
            }
        },

        mounted() {
             if(this.$session.get('user_type')!='company'){           
                this.userData();
                this.getCards();
             }
             if(this.$session.get('user_type')=='company'){          
                this.companyUserData();
             }
        },

        methods: {
            companyUserData(){
                let userID = this.$session.get('ref_model_id');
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
                let API_URL = '';
                    API_URL = API_BASE_URL + '/get/company/user/data';
                    return axios.get(API_URL,{headers})
                        .then((res) => {
                            this.user_data = res.data.response;
                            this.topups = res.data.topUps;
                            this.total_user = res.data.countRecords;
                            
                        }).catch((error) => {
                                //toast.error(error.response.data.error);
                        }).finally((error) => {
                                loader.hide();
                        }) 
            },
            userData(){
                let userID = this.$session.get('ref_model_id');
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
                let API_URL = '';
                if(this.$session.get('user_type')=='company'){
                    API_URL = API_BASE_URL + '/get/company/customer/profile';
                }else{
                    API_URL = API_BASE_URL + '/get/individual/customer/profile';
                }
                    return axios.get(API_URL,{headers})
                        .then((res) => {
                            this.user_data = res.data.response;
                            this.cards = res.data.cards;
                            this.totalBalance();
                        }).catch((error) => {
                                //toast.error(error.response.data.error);
                        }).finally((error) => {
                                loader.hide();
                        }) 
            },
            totalBalance(){
                this.total_balance=0;
                this.pending_balance=0;
                this.pending_trans=[];
                this.cards.forEach((value, index) => {
                       this.total_balance = (parseFloat(this.total_balance) + parseFloat(value.balance_usd)).toFixed(2);
                       this.pending_balance = (parseFloat(this.pending_balance) + parseFloat(value.balance_pending_usd)).toFixed(2);
                });
                this.cards.forEach((value, index) => {
                       value.pending_transaction.forEach((val, ind) => {
                            this.pending_trans.push(val);                
                        });
                });
                console.log('pending trans',this.pending_trans);
            },

            getCards(){
                    let headers = {
                                Authorization: 'Bearer '+this.$session.get('authtoken'),
                                Accept: 'application/json',
                            }
                    let API_URL = '';
                    return axios.get(API_BASE_URL + '/get/card/assigned/customer',
                    {headers}).then((res) => {
                        this.userCards = res.data.response;
                    }).catch((error) => {

                    }).finally((error) => {
                        }) 
            },
            transactionData(){
                let userID = this.$session.get('ref_model_id');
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
               let API_URL = '';
                API_URL = API_BASE_URL + '/get/individual/transaction/history';
                return axios.post(API_URL,this.data,{headers})
                .then((res) => {
                    this.trans_data = res.data.response;
                }).catch((error) => {
                }).finally((error) => {
                    loader.hide();
                    })
            },
        }
    }
</script>

<style scoped>
.round-box {
    border-radius: 15px;
    padding: 15px 15px;
    margin-bottom: 15px;
}
.round-box h3 {
    color: black;
    border-bottom: 1px dashed black;
    padding-bottom: 5px;
}
.round-box h4 {
    color: black;
    padding-bottom: 5px;
}
.round-box-green {
    background: #70AD47;
    border: 10px solid #507E32;
}
.round-box-yellow {
    background: #FFC000;
    border: 10px solid #BC8C00;
}
</style>