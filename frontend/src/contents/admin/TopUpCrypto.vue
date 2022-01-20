<template>
    <content-body>
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-xxl-12">
                <div class="card">
                    <div class="card-header border-0 py-0">
                        <h4 class="card-title">Crypto Top Up Management</h4>
                        <!-- <b-button @click="showmodal()">Open Modal</b-button> -->
                    </div>
                    <div class="mt-2 mr-4 text-right">
                    <button @click="export_crypto_data()" class="btn btn-secondary px-4"><i class="fa fa-download"></i> Export</button>
                </div>
                    <div class="card-body">
                        <div class="transaction-table">
                            <div class="table-responsive">
                                <vue-good-table
                                mode="remote"
                                :columns="columns"
                                :rows="rows"
                                :totalRows="totalRecords"
                                :total="totalRecords"
                                @on-column-filter="onColumnFilter"
                                @on-per-page-change="onPerPageChange"
                                @on-page-change="onPageChange"
                                theme="black-rhino"
                                styleClass="vgt-table striped"
                                :pagination-options="{
                                    enabled: true,
                                    mode: 'records',
                                    perPage: 10,                                    
                                }"
                                :sort-options="{
                                    enabled: true,
                                    initialSortBy: {field: 'request_date', type: 'desc'}
                                }"
                                @on-sort-change="onSortChange"
                                >
                                <template slot="table-row" slot-scope="row">                                
                                    <span v-if="row.column.field == 'verification_status' && row.row.verification_status == 'new'" class="badge badge-info">     
                                        New
                                    </span>
                                    <span v-else-if="row.column.field == 'verification_status' && row.row.verification_status == 'verified'" class="badge badge-warning">     
                                        Verified
                                    </span>   
                                    <span v-else-if="row.column.field == 'verification_status' && row.row.verification_status == 'rejected'" class="badge badge-danger" v-b-tooltip.hover="{ placement: 'right' }" :title="row.row.reason">     
                                        Rejected
                                    </span>             
                                    <span v-else-if="row.column.field == 'v_action' && row.row.status != 'verified'">
                                        <select
                                        :key="row.index"
                                        id="verification_status"
                                        class="form-control"
                                        name="updateStatus"
                                       @change="changeStatus(row.row.id,'verification_status',$event,row.row)"
                                    >  <option value="">Select</option>
                                        <!-- <option value="new" :selected="row.row.verification_status=='new'">New</option> -->
                                        <option value="verified" :selected="row.row.verification_status=='verified'">Verified</option>
                                        <option value="rejected" :selected="row.row.verification_status=='rejected'">Rejected</option>
                                    </select>
                                    </span>
                                    <span v-else-if="row.column.field == 'top_up_status' && row.row.top_up_status == 'Wait for Process'" class="badge badge-info">     
                                        Wait for Process
                                    </span>  
                                    <span v-else-if="row.column.field == 'top_up_status' && row.row.top_up_status == 'To Process'" class="badge badge-warning">     
                                        To Process
                                    </span>   
                                    <span v-else-if="row.column.field == 'top_up_status' && row.row.top_up_status == 'Completed'" class="badge badge-success">     
                                        Completed
                                    </span>             
                                    <span v-else-if="row.column.field == 'action' && row.row.status != 'Completed'">
                                        <select
                                        :key="row.index"
                                        id="top_up_status"
                                        class="form-control"
                                        name="updateStatus"
                                       @change="changeStatus(row.row.id,'top_up_status',$event,row.row)"
                                    >
                                    <option value="">Select</option>
                                        <!-- <option value="Wait for Process" :selected="row.row.top_up_status=='Wait for Process'">Wait for Process</option> 
                                        <option value="To Process" :selected="row.row.top_up_status=='To Process'">To Process</option>-->
                                        <option value="Completed" :selected="row.row.top_up_status=='Completed'">Completed</option>
                                    </select>
                                    </span>
                                    <span style="width:150px;word-wrap: break-word;" v-else-if="row.column.field == 'transaction_hash'">
                                        {{ row.formattedRow[row.column.field] }}
                                        <span class="btn1 btn-info text-white copy-btn ml-auto" @click.stop.prevent="copyReceivingAddress">
                                            Copy
                                            </span>
                                        <input type="hidden" id="transaction_hash" name="transaction_hash" :value="row.formattedRow[row.column.field]">
                                    </span>
                                    <span v-else>
                                        {{ row.formattedRow[row.column.field] }}
                                    </span>
                                </template>
                                </vue-good-table>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
<!-- Modal -->
<b-modal
      id="modal-prevent-closing"
      ref="modal"
      title="Reason for Rejection"
      @show="resetModal"
      @hidden="resetModal"
      @ok="handleOk"
    >
      <form ref="form" @submit.stop.prevent="handleSubmit">
        <b-form-group
          label="Reason"
          label-for="reason"
          invalid-feedback="Reason is required"
        >
          <b-form-textarea
            id="reason"
            v-model="reason"
            rows="5"
            required
          ></b-form-textarea>
        </b-form-group>
      </form>
    </b-modal>
<!-- Modal end -->
    </content-body>
</template>

<script>
    import contentBody from '@app/components/admin/ContentBody.vue';
    import 'vue-good-table/dist/vue-good-table.css'
    import { VueGoodTable } from 'vue-good-table';
    import app from '@app/App.vue';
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
        components: {contentBody,VueGoodTable},

        data(){
            return {
                updateStatus:'',
                fullPage: false,
                filter: {
                        columnFilters: {
                        },
                        sort: [
                                {
                                field: '', // example: 'name'
                                type: '' // 'asc' or 'desc'
                                }
                            ],
                        page: 1, // what page I want to show
                        perPage: 10 // how many items I'm showing per page
                },
                offset: 4,
                totalRecords: 0,
                columns: [
                    {
                        label: 'First Name',
                        field: 'first_name',
                        sortable: false,            
                    },
                    {
                    label: 'Last Name',
                    field: 'last_name',
                    sortable: false,
                    },
                    {
                    label: 'Network',
                    field: 'crypto_network',
                    sortable: false,
                    html: false,
                        filterOptions: {
                            enabled: true, // enable filter for this column
                            placeholder: 'Filter by Network', // placeholder for filter input
                            filterValue: '', // initial populated value for this filter
                            filterDropdownItems: [], // dropdown (with selected values) instead of text input
                            filterFn: this.columnFilterFn, //custom filter function that
                            trigger: '', //only trigger on enter not on keyup ,
                            filterDropdownItems: [  
                                { value: 'ERC20', text: 'ERC20' },
                                { value: 'TRC20', text: 'TRC20' },
                                { value: 'SOL', text: 'SOL' }
                            ],
                        },
                    },
                    {
                        label: 'Card No.',
                        field: 'card_no',
                        sortable: false,
                    },
                    {
                        label: 'Crypto Amount Send [USDT]',
                        field: 'amount',
                        type: 'number',
                        sortable: false,
                    },
                    {
                        label: 'Service Charges [1.5%]',
                        field: 'service_charges_value',
                        type: 'number',
                        sortable: false,
                    },
                    {
                        label: 'Fiat Amount Received [USD]',
                        field: 'amount_received_usd',
                        type: 'number',
                        sortable: false,
                    },
                    {
                        label: 'Fiat Amount Received [HKD]',
                        field: 'amount_received_hkd',
                        type: 'number',
                        sortable: false,
                    },
                    {
                        label: 'Transaction Hash',
                        field: 'transaction_hash',
                        sortable: false,
                    },
                    {
                        label: 'Sending Wallet Address',
                        field: 'sending_wallet_address',
                        sortable: false,
                    },
                    {
                        label: 'Request Date and Time',
                        field: 'sgt_time',
                        type: 'datetime',
                        dateInputFormat: 'yyyy-MM-dd',
                        dateOutputFormat: 'MMM do, yy',
                        sortable: true,
                        firstSortType: 'desc',
                    },
                    {
                        label: 'Verification Status',
                        field: 'verification_status',
                        html: false,
                        filterOptions: {
                            enabled: true, // enable filter for this column
                            placeholder: 'Filter by verification status', // placeholder for filter input
                            filterValue: '', // initial populated value for this filter
                            filterDropdownItems: [], // dropdown (with selected values) instead of text input
                            filterFn: this.columnFilterFn, //custom filter function that
                            trigger: '', //only trigger on enter not on keyup ,
                            filterDropdownItems: [  
                                { value: 'new', text: 'New' },
                                { value: 'verified', text: 'Verified' },
                                { value: 'rejected', text: 'Rejetced' }
                            ],
                        },
                        sortable: false,
                    },
                    {
                        label: 'Action',
                        field: 'v_action',
                        html: true,
                        sortable: false,
                    },
                    {
                        label: 'Top-Up Status',
                        field: 'top_up_status',
                        html: false,
                        filterOptions: {
                            enabled: true, // enable filter for this column
                            placeholder: 'Filter by TopUp status', // placeholder for filter input
                            filterValue: '', // initial populated value for this filter
                            filterDropdownItems: [], // dropdown (with selected values) instead of text input
                            filterFn: this.columnFilterFn, //custom filter function that
                            trigger: '', //only trigger on enter not on keyup ,
                            filterDropdownItems: [  
                                { value: 'Wait for Process', text: 'Wait for Process' },
                                { value: 'To Process', text: 'To Process' },
                                { value: 'Completed', text: 'Completed' }
                            ],
                        },
                        sortable: false,
                    },
                    {
                        label: 'Action',
                        field: 'action',
                        html: true,
                        sortable: false,
                    }
                ],
                rows: [],  
                reason: '',    
                hidden_data: {}, 
            };
        },
        validations: {
            updateStatus:{}
        },
        computed: {
            axiosParams() {
                this.filter.columnFilters.verification_status= (this.filter.columnFilters.verification_status) ? this.filter.columnFilters.verification_status : 'new';
                const params = new URLSearchParams();
                params.append('verification_status', this.filter.columnFilters.verification_status);
                params.append('top_up_status', this.filter.columnFilters.top_up_status);
                params.append('crypto_network', this.filter.columnFilters.crypto_network);
                params.append('sort', JSON.stringify(this.filter.sort));
                params.append('perPage', this.filter.perPage);
                params.append('page', this.filter.page);
                return params;
            }
        },
        mounted() {
            this.filter.columnFilters.status='new'; 
            this.getRecords();
        },
        methods:{

            copyReceivingAddress () {
                let receivingAddToCopy = document.querySelector('#transaction_hash');
                receivingAddToCopy.setAttribute('type', 'text');
                receivingAddToCopy.select();

                try {
                    var successful = document.execCommand('copy');
                    var msg = successful ? 'successful' : 'unsuccessful';
                    alert('Transaction hash was copied ' + msg);
                } catch (err) {
                    alert('Oops, unable to copy');
                }

                /* unselect the range */
                receivingAddToCopy.setAttribute('type', 'hidden')
                window.getSelection().removeAllRanges()
            },
            getRecords() { 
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
                console.log(JSON.stringify(this.filter.sort));
                let sorting = JSON.stringify(this.filter.sort);
                return axios.get(API_BASE_URL + '/get/crypto-top-up/list?'+this.axiosParams,
                {headers}).then((res) => {
                    this.rows = res.data.response;
                    this.totalRecords = res.data.countRecords;
                    this.total = res.data.countRecords;
                }).catch((error) => {

                }).finally((error) => {
                    loader.hide();
                }) 
            },
            onColumnFilter: function (params) {
                this.updateParams(params);
                this.getRecords();
                return false;
            },
            onSortChange(params) {
                /*this.updateParams({
                    sort: [{
                    type: params.sortType,
                    field: this.columns[params.columnIndex].field,
                    }],
                }); */
                this.updateParams({
                    sort: [{
                    type: params[0].type,
                    field: params[0].field,
                    }],
                });
               this.getRecords();
            },
            onPageChange(params) {
                this.updateParams({page: params.currentPage});
                this.getRecords();
            },
            onPerPageChange(params) {
                //console.log(params);
                this.updateParams({perPage: params.currentPerPage});
                this.getRecords();
            },
            updateParams(newProps) {
                this.filter = Object.assign({}, this.filter, newProps);
                console.log(this.filter);
            },
            changeStatus(id,field,event,row ,direct = true) {                
                console.log('field',field);
                console.log('direct',direct);
                let formData = new FormData();
                formData.append('reason', this.reason);
            if(direct){
                this.hidden_data = {};
                if(field=='verification_status'){
                    row.verification_status = event.target.value;
                    formData.append('verification_status', event.target.value);
                    if(event.target.value =='rejected' && direct){
                        this.showmodal(); 
                        this.hidden_data = JSON.stringify({id:id,field:field,event:event.target.value,row:row});
                        return;
                    }
                }                    
                if(field=='top_up_status'){
                    row.top_up_status = event.target.value;
                    formData.append('top_up_status', event.target.value);
                    }
            }else{
                if(field=='verification_status'){
                    row.verification_status = event;
                    formData.append('verification_status', event);
                }                    
                if(field=='top_up_status'){
                    row.top_up_status = event;
                    formData.append('top_up_status', event);
                    }
            }
             console.log('reason',this.reason);
              this.$v.$touch();
                let ID = id;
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
                    axios.post(API_BASE_URL + '/crypto-top-up-update/'+ID, formData,{headers})
                    .then((res) => {
                        //event.target.value = 'submitted';
                        toast.success(res.data.message);
                        this.getRecords();
                    })
                    .catch((error) => {   
                        toast.error(error.response.data.error);                              
                    }).finally((error) => {
                        loader.hide();
                    })
            },
            showmodal() {
                this.$bvModal.show('modal-prevent-closing')
            },
            checkFormValidity() {
                const valid = this.$refs.form.checkValidity()
                return valid
            },
            resetModal() {
                this.reason = ''
            },
            handleOk(bvModalEvt) {
                // Prevent modal from closing
                bvModalEvt.preventDefault()
                // Trigger submit handler
                this.handleSubmit()
            },
            handleSubmit() {
                // Exit when the form isn't valid
                if (!this.checkFormValidity()) {
                return
                }
                var hidden_data = JSON.parse(this.hidden_data);
                console.log(hidden_data.event);
                 var id = hidden_data.id;
                var field = hidden_data.field;
                var event = hidden_data.event;
                var row = hidden_data.row;
                this.changeStatus(id,field,event,row, false);
                // Push the name to submitted names
                //this.submittedNames.push(this.reason)
                // Hide the modal manually
                this.$nextTick(() => {
                this.$bvModal.hide('modal-prevent-closing')
                })
            },
            export_crypto_data(){
                    var fileDownload = require('js-file-download');
                    let loader = this.$loading.show({
                        // Optional parameters
                        container: this.fullPage ? null : this.$refs.formContainer,
                        canCancel: false,
                        onCancel: this.onCancel,
                         color: '#342C58',
                        });
                let headers = {
                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                            'Accept': 'application/vnd.ms-excel'
                        }

                    axios({
                        url: API_BASE_URL + '/crypto/data/export',
                        method: 'GET',
                        responseType: 'blob',
                        headers: headers,
                        }).then((res) => {
                            fileDownload(res.data, 'crypto_data.csv');
                        }).catch((error) => {

                        }).finally((error) => {
                                loader.hide();
                        })
            }
        },
    };
</script>

<style>
th.tdwidth{
    width: 15% !important;
    min-width: 15% !important;
}
.vgt-table.black-rhino td{
    word-break: break-all;
    word-wrap: break-word;
}
.modal-title{
    color: #49515e;
    font-size: 18px;
}
.d-block{
    color: #49515e !important;
}
</style>
<style scoped>
.btn1 {
    padding: 5px;
    border-radius: 15px;
    font-size: 13px;
    display: inline-block;
    width: 50%;
    text-align: center;
    cursor: pointer;
}
</style>