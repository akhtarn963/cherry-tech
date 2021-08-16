<template>
    <content-body>
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-xxl-12">
                <div class="card">
                    <div class="card-header border-0 py-0">
                        <h4 class="card-title">Support Ticket Management</h4>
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
                                    perPage: 5,                                    
                                }"
                                :sort-options="{
                                    enabled: true,
                                    initialSortBy: {field: 'request_date', type: 'desc'}
                                }"
                                @on-sort-change="onSortChange"
                                >
                                <template slot="table-row" slot-scope="row">

                                    <span v-if="row.column.field == 'status' && row.row.status == 'open'" class="badge badge-success">     
                                        Open
                                    </span>

                                    <span v-else-if="row.column.field == 'status' && row.row.status == 'inprogress'" class="badge badge-warning">     
                                        In Progress
                                    </span>

                                    <span v-else-if="row.column.field == 'status' && row.row.status == 'onhold'" class="badge badge-info">     
                                        On Hold
                                    </span>

                                    <span v-else-if="row.column.field == 'status' && row.row.status == 'close'" class="badge badge-default">     
                                        Closed
                                    </span>

                                    <span v-else-if="row.column.field == 'category' && row.row.category == 'Sign Up'" class="badge categorybadge">     
                                        Sign Up
                                    </span>

                                    <span v-else-if="row.column.field == 'category' && row.row.category == 'Manage My Account'" class="badge categorybadge">     
                                        Manage My Account
                                    </span>

                                    <span v-else-if="row.column.field == 'category' && row.row.category == 'Card Application'" class="badge categorybadge">     
                                        Card Application
                                    </span>

                                    <span v-else-if="row.column.field == 'category' && row.row.category == 'Fees'" class="badge categorybadge">     
                                        Fees
                                    </span>

                                    <span v-else-if="row.column.field == 'category' && row.row.category == 'Security'" class="badge categorybadge">     
                                        Security
                                    </span>

                                    <span v-else-if="row.column.field == 'category' && row.row.category == 'Transactions'" class="badge categorybadge">     
                                        Transactions
                                    </span>

                                    <span v-else-if="row.column.field == 'category' && row.row.category == 'Top-Up'" class="badge categorybadge">     
                                        Top-Up
                                    </span>

                                    <span v-else-if="row.column.field == 'category' && row.row.category == 'Others'" class="badge categorybadge">     
                                        Others
                                    </span>

                                    <span v-else-if="row.column.field == 'action'">
                                        <router-link :to="'/admin/view-support-ticket/' + row.row.id" class="badge badge-info"><i class="fa fa-eye"></i></router-link> 
                                        <router-link v-if="row.row.status != 'close'"  :to="'/admin/edit-support-ticket/' + row.row.id" class="badge badge-primary"><i class="fa fa-pencil"></i></router-link>
                                    </span>
           
                                    <!--<span v-else-if="row.column.field == 'action' && row.row.status != 'success'">
                                        <select
                                        :key="row.index"
                                        id="status"
                                        class="form-control"
                                        name="updateStatus"
                                       @change="changeStatus(row.row.id,$event,row.row)"
                                    >
                                    
                                    <option value="open" :selected="row.row.status=='open'">Open</option>
                                    <option value="close" :selected="row.row.status=='close'">Close</option>

                                    </select>
                                    </span>-->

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
                        perPage: 5 // how many items I'm showing per page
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
                        label: 'Email',
                        field: 'email',
                        sortable: false,            
                    },
                    {
                        label: 'Ticket ID',
                        field: 'ticket_id',
                        sortable: true,            
                    },
                    {
                        label: 'Category',
                        field: 'category',
                        filterOptions: {
                                enabled: true, // enable filter for this column
                                placeholder: ' ', // placeholder for filter input
                                filterValue: '', // initial populated value for this filter
                                filterDropdownItems: [], // dropdown (with selected values) instead of text input
                                filterFn: this.columnFilterFn, //custom filter function that
                                trigger: '', //only trigger on enter not on keyup ,
                                filterDropdownItems: [  
                                        { value: 'Sign Up', text: 'Sign Up' },  
                                        { value: 'Manage My Account', text: 'Manage My Account' },  
                                        { value: 'Card Application', text: 'Card Application' },
                                        { value: 'Fees', text: 'Fees' }, 
                                        { value: 'Security', text: 'Security' }, 
                                        { value: 'Transactions', text: 'Transactions' }, 
                                        { value: 'Top-Up', text: 'Top-Up' }, 
                                        { value: 'Others', text: 'Others' }, 
                                    ],
                        },
                        sortable: false,
                    },
                    {
                        label: 'Ticket Raised Date',
                        field: 'updated_at',
                        sortable: true,
                    },
                    {
                        label: 'Handled By',
                        field: 'handled_by',
                        sortable: false,
                    },
                    {
                        label: 'Status',
                        field: 'status',
                        html: false,
                        filterOptions: {
                            enabled: true, // enable filter for this column
                            placeholder: ' ', // placeholder for filter input
                            filterValue: ' ', // initial populated value for this filter
                            filterDropdownItems: [], // dropdown (with selected values) instead of text input
                            filterFn: this.columnFilterFn, //custom filter function that
                            trigger: '', //only trigger on enter not on keyup ,
                            filterDropdownItems: [  
                                { value: 'open', text: 'Open' },
                                { value: 'inprogress', text: 'In Progress' },
                                { value: 'onhold', text: 'On Hold' },
                                { value: 'close', text: 'Closed' },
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
                // this.filter.columnFilters.status= (this.filter.columnFilters.status) ? this.filter.columnFilters.status : 'close';
                const params = new URLSearchParams();
                params.append('status', this.filter.columnFilters.status);
                params.append('category', this.filter.columnFilters.category);
                params.append('sort', JSON.stringify(this.filter.sort));
                params.append('perPage', this.filter.perPage);
                params.append('page', this.filter.page);
                return params;
            }
        },
        mounted() {
            // this.filter.columnFilters.status='open'; 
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
                return axios.get(API_BASE_URL + '/get/ticket?'+this.axiosParams,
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
            // changeStatus(id,event,row) {
            //     let loader = this.$loading.show({
            //         // Optional parameters
            //         container: this.fullPage ? null : this.$refs.formContainer,
            //         canCancel: false,
            //         onCancel: this.onCancel,
            //         color: '#342C58',
            //     });
            //     console.log(row);
            //     row.status = event.target.value;
            //  //console.log(event.target.value); return false;
            //   this.$v.$touch();
            //     let ID = id;
            //      let headers = {
            //                     Authorization: 'Bearer '+this.$session.get('authtoken'),
            //                     Accept: 'application/json',
            //                 }                                
            //         axios.post(API_BASE_URL + '/top-up-update/'+ID, {status:event.target.value},{headers})
            //         .then((res) => {
            //             //event.target.value = 'close';
            //             toast.success(res.data.message);
            //             this.getRecords();
            //         })
            //         .catch((error) => {   
            //             toast.error(error.response.data.error);                              
            //         }).finally((error) => {
            //             loader.hide();
            //         })
            // }
        },
    };
</script>

<style>
th.tdwidth{
    width: 15% !important;
    min-width: 15% !important;
}
.badge-default{
    background-color: darkblue;
}

.categorybadge{
    background-color: darkcyan;
}
</style>