<template>
    <content-body>
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-xxl-12">
                <div class="card">
                    <div class="card-header border-0 py-0">
                        <h4 class="card-title">Top Up by Fiat Management</h4>
                    </div>
                    <div class="mt-2 mr-4 text-right">
                    <button @click="export_topup_data()" class="btn btn-secondary px-4"><i class="fa fa-download"></i> Export</button>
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
                                    <span v-if="row.column.field == 'status' && row.row.status == 'submitted'" class="badge badge-info">     
                                        Submitted
                                    </span>  
                                    <span v-else-if="row.column.field == 'status' && row.row.status == 'inprogress'" class="badge badge-warning">     
                                        In Progress
                                    </span>  
                                     <span v-else-if="row.column.field == 'status' && row.row.status == 'success'" class="badge badge-success">     
                                        Approved
                                  </span>  
                                    <span v-else-if="row.column.field == 'status' && row.row.status == 'failed'" class="badge badge-danger">     
                                        Rejected
                                    </span>             
                                    <span v-else-if="row.column.field == 'transaction_snap' && row.row.transaction_snap != ''">
                                        <a target="_blank" :href="row.row.transaction_snap" class="badge badge-info">Download</a>
                                    </span>
                                    <span v-else-if="row.column.field == 'action' && row.row.status != 'success'">
                                        <select
                                        :key="row.index"
                                        id="status"
                                        class="form-control"
                                        name="updateStatus"
                                       @change="changeStatus(row.row.id,$event,row.row)"
                                    >
                                        <option value="submitted" :selected="row.row.status=='submitted'">Submitted</option>
                                        <option value="inprogress" :selected="row.row.status=='inprogress'">In Progress</option>
                                        <option value="success" :selected="row.row.status=='success'">Approved</option>
                                        <option value="failed" :selected="row.row.status=='failed'">Rejected</option>
                                    </select>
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
                        label: 'Card No.',
                        field: 'card_no',
                        sortable: false,
                    },
                    {
                        label: 'Amount Send [USD]',
                        field: 'amount',
                        type: 'number',
                        sortable: false,
                    },
                    {
                        label: 'Service Charges 3% [USD]',
                        field: 'service_charges_value',
                        type: 'number',
                        sortable: false,
                    },
                    {
                        label: 'Amount Received [USD]',
                        field: 'amount_received',
                        type: 'number',
                        sortable: false,
                    },
                    {
                        label: 'Amount Received [HKD]',
                        field: 'amounthkd',
                        type: 'number',
                        sortable: false,
                    },
                    {
                        label: 'Request Date',
                        field: 'request_date',
                        type: 'date',
                        dateInputFormat: 'yyyy-MM-dd',
                        dateOutputFormat: 'MMM do, yy',
                        sortable: true,
                        firstSortType: 'desc',
                    },
                    {
                        label: 'Status',
                        field: 'status',
                        html: false,
                        filterOptions: {
                            enabled: true, // enable filter for this column
                            placeholder: 'Filter by Status', // placeholder for filter input
                            filterValue: '', // initial populated value for this filter
                            filterDropdownItems: [], // dropdown (with selected values) instead of text input
                            filterFn: this.columnFilterFn, //custom filter function that
                            trigger: '', //only trigger on enter not on keyup ,
                            filterDropdownItems: [  
                                { value: 'submitted', text: 'Submitted' },
                                { value: 'inprogress', text: 'In Progress' },
                                { value: 'success', text: 'Approved' },  
                                { value: 'failed', text: 'Rejected' } 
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
            };
        },
        validations: {
            updateStatus:{}
        },
        computed: {
            axiosParams() {
                this.filter.columnFilters.status= (this.filter.columnFilters.status) ? this.filter.columnFilters.status : 'submitted';
                const params = new URLSearchParams();
                params.append('status', this.filter.columnFilters.status);
                params.append('sort', JSON.stringify(this.filter.sort));
                params.append('perPage', this.filter.perPage);
                params.append('page', this.filter.page);
                return params;
            }
        },
        mounted() {
            this.filter.columnFilters.status='submitted'; 
            this.getRecords();
        },
        methods:{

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
                return axios.get(API_BASE_URL + '/get/top-up/list?'+this.axiosParams,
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
            changeStatus(id,event,row) {
                let loader = this.$loading.show({
                    // Optional parameters
                    container: this.fullPage ? null : this.$refs.formContainer,
                    canCancel: false,
                    onCancel: this.onCancel,
                    color: '#342C58',
                });
                console.log(row);
                row.status = event.target.value;
             //console.log(event.target.value); return false;
              this.$v.$touch();
                let ID = id;
                 let headers = {
                                Authorization: 'Bearer '+this.$session.get('authtoken'),
                                Accept: 'application/json',
                            }                                
                    axios.post(API_BASE_URL + '/top-up-update/'+ID, {status:event.target.value},{headers})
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
            export_topup_data(){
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
                        url: API_BASE_URL + '/topup/data/export',
                        method: 'GET',
                        responseType: 'blob',
                        headers: headers,
                        }).then((res) => {
                            fileDownload(res.data, 'topup_fiat_data.csv');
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
</style>