<template>
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-6">
                    <div class="card profile_card">
                    <div class="card-header"><h4 class="card-title">Reports</h4></div>
                        <div class="card-body">
                            <form @submit.prevent="submit" name="myform" class="personal_validate"  style="width:100%;">
                                <div class="form-row reports">
                                    <validate-field title="Report Type" ref="status" field="report_type" :validations.sync="$v.data.report_type" class="col-xl-3">
                                        <select
                                            v-model="$v.data.report_type.$model"
                                            id="report_type"
                                            class="form-control"
                                            name="report_type"
                                        >
                                            <option value="topup">Top Up Transactions</option>
                                            <option value="spending">Spending Transactions</option>
                                            <option value="all">All Transactions</option>
                                        </select>
                                    </validate-field>
                                    <validate-field title="Cards" ref="card_id" field="card_id" :validations.sync="$v.data.card_id" class="col-xl-3">
                                        <select
                                            v-model="$v.data.card_id.$model"
                                            id="card_id"
                                            class="form-control"
                                            name="card_id"
                                        >
                                            <option v-for="card in cards" :value="card.card_id">{{card.card_no}}</option>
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
                                </div>
                                <div class="form-row">   
                                    <div class="col-xl-3">
                                        <input type="checkbox" name="is_summary" id="is_summary" v-model="is_summary" value="1"> <label class="otp_label" for="is_summary"> Show summary report</label>     
                                    </div>
                                </div>
                                <div class="form-row">   
                                <validate-field v-if="is_summary ==1" title="Report By" field="report_by" :validations.sync="$v.data.report_by" class="col-xl-3">
                                    <select
                                        v-model="$v.data.report_by.$model"
                                        id="report_by"
                                        class="form-control"
                                        name="report_by"                                        
                                    >
                                        <option value="weekly">Weekly</option>
                                        <option value="monthly">Monthly</option>
                                        <option value="annually">Annually</option>
                                    </select>
                                </validate-field>
                                <validate-field title="Filter By Amount" field="filter_by" :validations.sync="$v.data.filter_by" class="col-xl-3">
                                    <select
                                        v-model="$v.data.filter_by.$model"
                                        id="filter_by"
                                        class="form-control"
                                        name="filter_by"
                                    >
                                        <option value="==">Equal to</option>
                                        <option value=">=">Greater than or equal to</option>
                                        <option value="<=">Less than or equal to</option>
                                    </select>
                                </validate-field>
                                <validate-field title="Amount [USD]" field="amount" :validations.sync="$v.data.amount" placeholder="Enter amount" class="col-xl-3"></validate-field>
                                    <div style="margin-top:36px;" class="form-group col-xl-1">
                                        <button class="btn btn-success btn-block">Submit</button>
                                    </div>
                                    <div style="margin-top:36px;margin-left:20px;" class="form-group col-xl-1">
                                        <button @click="clearFilter()" type="button" class="btn btn-warning btn-block">Clear Filter</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header border-0">
                            <h4 class="card-title">{{data.report_type.charAt(0).toUpperCase() + data.report_type.slice(1)}} Transaction Data</h4>
                        </div>
                        <div class="card-body pt-0">
                            <div class="transaction-table">
                            <div class="table-responsive">
                            <button v-if="data.report_by =='' && (reports.length > 0 || data.search)" @click="submit()" class="btn btn-success px-4 float-right mt-4"><i class="fa fa-search"></i></button>
                            <validate-field v-if="data.report_by =='' && (reports.length > 0 || data.search)" title="" field="search" :validations.sync="$v.data.search" placeholder="Search by Merchant Name" class="col-xl-4 float-right"></validate-field>
                            <button v-if="reports.length > 0" @click="exportData('pdf')" class="btn btn-secondary px-4 float-right mt-4"><i class="fa fa-file-pdf-o"></i> PDF</button>
                            <button v-if="reports.length > 0" @click="exportData('excel')" class="btn btn-secondary px-4 float-right mt-4 mr-2"><i class="fa fa-file-excel-o"></i> Excel</button>                            
                            <!-- For top up -->
                               <table class="table mb-0 table-responsive-sm" v-if="data.report_type=='topup'">
                                    <thead>
                                            <tr>
                                                <th>Amount Sent[USD]</th>
                                                <th>Service Charges 3% [USD]</th>
                                                <th>Amount Received[USD]</th>
                                                <th>Account Number</th>
                                                <th>Transaction Date</th>
                                            </tr>
                                    </thead>
                                    <tbody v-if="reports.length > 0">
                                        <tr v-for="dt in reports" :key="dt.id">
                                            <td class="text-success">{{dt.amount}}</td>
                                            <td class="text-success">{{dt.service_charges_value}}</td>
                                            <td class="text-success">{{dt.amount_received}}</td>
                                            <td>{{dt.card_no}}</td>    
                                            <td>{{dt.trans_date}}</td>                          
                                        </tr>                                    
                                        <tr v-if="reports.length == 0">
                                            <td colspan="8" class="text-center">No Data found!</td>
                                        </tr>                                    
                                    </tbody>
                                    <!--<tfoot>
                                        <tr v-if="reports.length > 0">
                                            <td></td>
                                            <td class="text-success">Total Top Up Amount:</td>
                                            <td class="text-success">{{ totalTopUp }}</td>
                                            <td>
                                                
                                            </td>
                                            <td>
                                                
                                            </td>                                       
                                        </tr>
                                    </tfoot>-->
                                </table>
                            <!-- For others -->
                               <table class="table mb-0 table-responsive-sm" v-else>
                                    <thead>
                                            <tr>
                                                <th>Account Number</th>
                                                <th>Amount in USD</th>
                                                <th>Amount in HKD</th>
                                                <th v-if="data.report_by ==''">Merchant Name</th>
                                                <th v-if="data.report_by ==''">Reference No.</th>
                                                <th>Transaction Date</th>                                                
                                            </tr>
                                    </thead>
                                    <tbody v-if="reports.length > 0">
                                        <tr v-for="dt in reports" :key="dt.refNumber">                                            
                                            <td>{{dt.acctNumber}}</td>
                                             <td :class="dt.billAmountusd > 0 ? 'text-success' : 'text-danger'">{{dt.billAmountusd}}</td>
                                            <td :class="dt.billAmount > 0 ? 'text-success' : 'text-danger'">{{dt.billAmount}}</td>                                           
                                            <td v-if="data.report_by ==''">{{dt.merchantName}}</td>
                                            <td v-if="data.report_by ==''">{{dt.refNumber}}</td>
                                            <td>{{dt.transDate}}</td>                                   
                                        </tr>                                    
                                        <tr v-if="reports.length == 0">
                                            <td colspan="5" class="text-center">No Data found!</td>
                                        </tr>                                    
                                    </tbody>
                                    <!--<tfoot>
                                        <tr v-if="reports.length > 0">
                                            <td></td>
                                            <td class="text-success">Total Amount:</td>
                                            <td class="text-success">{{ totalTopUp }}</td>
                                            <td class="text-danger">{{ totalTopUp }}</td>                                      
                                        </tr>
                                    </tfoot>-->
                                </table>
                            </div>
                        </div>
                        
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import app from '@app/App.vue';
    import validateField from '@app/components/ValidateField.vue';
    import {required, email, minLength} from 'vuelidate/lib/validators';
    import axios from 'axios';
    import { API_BASE_URL } from './../../config';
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
        extends: app,
        components: {validateField},

        data() {
            return {
                totalTopUp:0,
                data:{
                report_type: '',
                card_id: '',
                from_date: '',
                to_date: '',
                report_by:'',
                filter_by:'',
                amount:'',
                search:'',
            },
            reports:{},
            cards:{},
            is_summary:0
            }
        },

        validations: {
            data:{
                report_type: {required},
                card_id: {required},
                from_date: {required},
                to_date: {required},
                report_by: {},
                filter_by: {},
                amount: {},
                search: {},
            }
        },
        mounted() {
            this.getCards();
        },
        methods: {
            getCards(){
                    let headers = {
                                Authorization: 'Bearer '+this.$session.get('authtoken'),
                                Accept: 'application/json',
                            }
                    let API_URL = '';
                    return axios.get(API_BASE_URL + '/get/card/assigned/customer',
                    {headers}).then((res) => {
                        this.cards = res.data.response;
                        this.total_topUp();
                    }).catch((error) => {

                    }).finally((error) => {
                        }) 
            },
            clearFilter(){
                this.data.report_type='';
                this.data.card_id='';
                this.data.from_date='';
                this.data.to_date='';
                this.data.report_by='';
                this.data.filter_by='';
                this.data.amount='';
                this.data.search='';
            },
            submit(){
                this.$v.$touch();
                console.log(this.$v);
                if (!this.$v.$invalid) {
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
                     this.data.report_by = (this.is_summary==1) ? this.data.report_by : '' ;     
                    return axios.post(API_BASE_URL + '/get-reports',this.data,
                    {headers}).then((res) => {
                        this.reports = res.data.response;
                        this.total_topUp();
                    }).catch((error) => {

                    }).finally((error) => {
                        loader.hide();
                        }) 
                    }
            },
            exportData(data_type){
                var fileDownload = require('js-file-download');
                this.$v.$touch();
                console.log(this.$v);
                if (!this.$v.$invalid) {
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
                    if(this.data.report_type=='topup'){
                        API_URL = API_BASE_URL + '/export/topup/report';
                    }else{
                        API_URL = API_BASE_URL + '/export/excel/report';
                    }   
                    let sm = (this.data.report_by) ? 0 : 1 ;   //show merchant    
                   
                    axios({
                        url: API_URL,
                        method: 'POST',
                        responseType: 'blob',
                        headers: headers,
                        data:{reports:this.reports, export_type:data_type, sm:sm}
                        }).then((res) => {
                            if(data_type=='excel'){
                            fileDownload(res.data, this.data.report_type+'_transactions.xlsx');
                            }else{
                             fileDownload(res.data, this.data.report_type+'_transactions.pdf');
                            }
                        }).catch((error) => {

                        }).finally((error) => {
                                loader.hide();
                        }) 
                    }
            },
            total_topUp(){
                this.reports.forEach((value, index) => {
                if(value.status=='success'){
                       this.totalTopUp = parseInt(this.totalTopUp) + parseInt(value.amount);
                    }
                });
            }
        }
    }
</script>
<style>
.reports .vdp-datepicker__calendar .day__month_btn,.reports .vdp-datepicker__calendar .day-header , .reports .vdp-datepicker__calendar .blank {
    background: none !important;
}
</style>
<style scoped>
.table tr th{
background: #342c58 !important;
}
.rebort_by_label{
    margin-right: 10px;
    font-size:14px;
}
</style>