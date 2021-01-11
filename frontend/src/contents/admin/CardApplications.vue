<template>
    <content-body>
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-xxl-12">
                <div class="card">
                    <div class="card-header border-0 py-0">
                        <h4 class="card-title">Card Applications Management</h4>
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
                                    initialSortBy: {field: 'application_date', type: 'desc'}
                                }"
                                @on-sort-change="onSortChange"
                                >
                                <template slot="table-row" slot-scope="row">                                
                                    <span v-if="row.column.field == 'application_type' && row.row.application_type == 'individual'" class="buy-thumb">     
                                        <i class="la la-user"></i>
                                    </span>     
                                    <span v-else-if="row.column.field == 'application_type' && row.row.application_type == 'company'" class="buy-thumb">     
                                        <i class="la la-university"></i>
                                    </span> 
                                    <span v-else-if="row.column.field == 'status' && row.row.status == 'submitted'" class="badge badge-info">     
                                        Submitted
                                    </span>  
                                    <span v-else-if="row.column.field == 'status' && row.row.status == 'inprogress'" class="badge badge-warning">     
                                        In Progress
                                    </span>  
                                     <span v-else-if="row.column.field == 'status' && row.row.status == 'success'" class="badge badge-success">     
                                        Approved
                                    </span>  
                                    <span v-else-if="row.column.field == 'status' && row.row.status == 'reject'" class="badge badge-danger">     
                                        Rejected
                                    </span>   
                                    <span v-else-if="row.column.field == 'meeting_status' && row.row.meeting_status == 'pending'" class="badge badge-info">     
                                        Pending
                                    </span>  
                                    <span v-else-if="row.column.field == 'meeting_status' && row.row.meeting_status == 'confirm'" class="badge badge-warning">     
                                        Confirmed
                                    </span> 
                                     <span v-else-if="row.column.field == 'meeting_status' && row.row.meeting_status == 'done'" class="badge badge-success">     
                                        Completed
                                    </span>   
                                    <span v-else-if="row.column.field == 'meeting_status' && row.row.meeting_status == 'cancelled'" class="badge badge-danger">     
                                        Rejected
                                    </span>     
                                                       
                                    <span v-else-if="row.column.field == 'action'">
                                        <router-link :to="'/admin/application/view/' + row.row.id" class="badge badge-info"><i class="fa fa-eye"></i></router-link> 
                                        <router-link v-if="row.row.status != 'success' && row.row.status != 'reject' && row.row.meeting_status != 'done'"  :to="'/admin/application/edit/' + row.row.id" class="badge badge-primary"><i class="fa fa-pencil"></i></router-link>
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
                type: 'email',
                sortable: false,
            },
            {
                label: 'Phone',
                field: 'phone',
                type: 'string',
                sortable: false,
            },
            {
                label: 'Type',
                field: 'application_type',
                html: true,
                /*filterOptions: {
                    enabled: true, // enable filter for this column
                    placeholder: 'Filter by Type', // placeholder for filter input
                    filterValue: '', // initial populated value for this filter
                    filterDropdownItems: [], // dropdown (with selected values) instead of text input
                    filterFn: this.columnFilterFn, //custom filter function that
                    trigger: '', //only trigger on enter not on keyup ,
                    filterDropdownItems: [  
                            { value: 'individual', text: 'Individual' },  
                            { value: 'company', text: 'Company' } 
                        ],
                },*/
                sortable: false,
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
                            { value: 'reject', text: 'Rejected' } 
                        ],
                },
                sortable: false,
            },
            {
            label: 'Application Date',
            field: 'application_date',
            type: 'date',
            dateInputFormat: 'yyyy-MM-dd',
            dateOutputFormat: 'MMM do, yy',
            sortable: true,
            firstSortType: 'desc',
            },
            {
            label: 'Meeting Date',
            field: 'meeting_date',
            type: 'date',
            dateInputFormat: 'yyyy-MM-dd',
            dateOutputFormat: 'MMM do, yy',
            sortable: false,
            },
            {
            label: 'Meeting Time',
            field: 'meeting_time',
            sortable: false,
            },
            {
            label: 'Meeting Status',
            field: 'meeting_status',
            filterOptions: {
                    enabled: true, // enable filter for this column
                    placeholder: 'Filter by Status', // placeholder for filter input
                    filterValue: '', // initial populated value for this filter
                    filterDropdownItems: [], // dropdown (with selected values) instead of text input
                    filterFn: this.columnFilterFn, //custom filter function that
                    trigger: '', //only trigger on enter not on keyup ,
                    filterDropdownItems: [  
                            { value: 'pending', text: 'Pending' },  
                            { value: 'confirm', text: 'Confirmed' },  
                            { value: 'done', text: 'Completed' },
                            { value: 'cancelled', text: 'Rejected' } 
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
  computed: {
        axiosParams() {
            this.filter.columnFilters.status= (this.filter.columnFilters.status) ? this.filter.columnFilters.status : 'submitted';
            const params = new URLSearchParams();
            params.append('status', this.filter.columnFilters.status);
            params.append('meeting_status', this.filter.columnFilters.meeting_status);
            params.append('application_type', 'individual'); //this.filter.columnFilters.application_type
            params.append('sort', JSON.stringify(this.filter.sort));
            params.append('perPage', this.filter.perPage);
            params.append('page', this.filter.page);
            return params;
        }
    },
  mounted() {
            this.filter.columnFilters.status='submitted'; 
            this.getRecords()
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
                //console.log(headers);
                //return axios.get(API_BASE_URL + '/get/card/applications/list?status='+this.filter.columnFilters.status+'&meeting_status='+this.filter.columnFilters.meeting_status+'&application_type='+this.filter.columnFilters.application_type+'&perPage='+this.filter.perPage+'&page='+this.filter.page,
                return axios.get(API_BASE_URL + '/get/card/applications/list?'+this.axiosParams,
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
                console.log(params);
                this.updateParams({perPage: params.currentPerPage});
                this.getRecords();
            },
            updateParams(newProps) {
                this.filter = Object.assign({}, this.filter, newProps);
                console.log(this.filter);
            },
      },
};
</script>

<style>
th.tdwidth{
    width: 15% !important;
    min-width: 15% !important;
}
</style>