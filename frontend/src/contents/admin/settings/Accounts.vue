<template>
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-xxl-12">
                <div class="card">
                    <div class="card-header border-0 py-0">
                        <h4 class="card-title">User Management</h4>
                    </div>
                    <div class="mt-2 mr-5 text-right">
                        <router-link to="/admin/settings/add-account" class="btn btn-success px-4">Add User</router-link>  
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
                                    initialSortBy: {field: 'first_name', type: 'asc'}
                                }"
                                @on-sort-change="onSortChange"
                                >
                                <template slot="table-row" slot-scope="row">                                
                                    <span v-if="row.column.field == 'user_type' && row.row.user_type == 'individual'" class="buy-thumb">     
                                        <i class="la la-user"></i>
                                    </span>     
                                    <span v-else-if="row.column.field == 'user_type' && row.row.user_type == 'company'" class="buy-thumb">     
                                        <i class="la la-university"></i>
                                    </span>  
                                    <span v-else-if="row.column.field == 'user_type' && row.row.user_type == 'staff'" class="buy-thumb">     
                                        <i class="la la-users"></i>
                                    </span>  
                                    <span v-else-if="row.column.field == 'status' && row.row.status == 'inactive'" class="badge badge-danger">     
                                        Inactive
                                    </span>     
                                    <span v-else-if="row.column.field == 'status' && row.row.status == 'active'" class="badge badge-success">     
                                        Active
                                    </span> 
                                    <span v-else-if="row.column.field == 'status' && row.row.status == 'blocked'" class="badge badge-danger">     
                                        Blocked
                                    </span> 
                                                            
                                    <span v-else-if="row.column.field == 'action'">
                                        <router-link :to="'/admin/settings/account/edit/' + row.row.id" class="badge badge-primary"><i class="fa fa-pencil"></i></router-link> 
                                        <a href="javascript:;" v-on:click="deleteAccount(row.row.id)" class="badge badge-danger"><i class="fa fa-trash"></i></a>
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
</template>

<script>
    import 'vue-good-table/dist/vue-good-table.css'
    import { VueGoodTable } from 'vue-good-table';
    import app from '@app/App.vue';
    import axios from 'axios';
    import { API_BASE_URL } from './../../../config';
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
        components: {VueGoodTable},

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
                perPage:10 // how many items I'm showing per page
        },
        offset: 4,
        totalRecords: 0,
        columns: [
            {
                label: 'First Name',
                field: 'first_name',            
                thClass: 'tdwidth',
                 sortable: true,
            },
            {
                label: 'Last Name',
                field: 'last_name',
                thClass: 'tdwidth',
                 sortable: true,
            },
            {
                label: 'Email',
                field: 'email',
                type: 'email',
                thClass: 'tdwidth',
                 sortable: false,
            },
            {
                label: 'Phone',
                field: 'phone',
                thClass: 'tdwidth',
                 sortable: false,
            },
            {
                label: 'User Type',
                field: 'user_type',
                html: true,
                thClass: 'tdwidth',
                filterOptions: {
                    enabled: true, // enable filter for this column
                    placeholder: 'Filter by Type', // placeholder for filter input
                    filterValue: '', // initial populated value for this filter
                    filterDropdownItems: [], // dropdown (with selected values) instead of text input
                    filterFn: this.columnFilterFn, //custom filter function that
                    trigger: '', //only trigger on enter not on keyup ,
                    filterDropdownItems: [  
                            { value: 'individual', text: 'Individual User' },  
                            { value: 'company', text: 'Company' }, 
                            { value: 'staff', text: 'Staff' } 
                        ],
                },
                 sortable: false,
            },
            {
                label: 'Status',
                field: 'status',
                html: true,
                thClass: 'tdwidth',
                filterOptions: {
                    enabled: true, // enable filter for this column
                    placeholder: 'Filter by Status', // placeholder for filter input
                    filterValue: '', // initial populated value for this filter
                    filterDropdownItems: [], // dropdown (with selected values) instead of text input
                    filterFn: this.columnFilterFn, //custom filter function that
                    trigger: '', //only trigger on enter not on keyup ,
                    filterDropdownItems: [                              
                            { value: 'active', text: 'Active' },
                            { value: 'inactive', text: 'InActive' },  
                            { value: 'blocked', text: 'Blocked' }
                        ],
                },
                 sortable: false,
            },
            {
                label: 'Action',
                field: 'action',
                html: true,
                thClass: 'tdwidth',
                 sortable: false,
            },
        ],
        rows: [],      
    };
  },
  computed: {
        axiosParams() {

            const params = new URLSearchParams();
            params.append('status', this.filter.columnFilters.status);
            params.append('user_type', this.filter.columnFilters.user_type);
            params.append('sort', JSON.stringify(this.filter.sort));
            params.append('perPage', this.filter.perPage);
            params.append('page', this.filter.page);
            return params;
        }
    },
  mounted() {
            this.getRecords()
        },
    methods:{

          deleteAccount:function(id){
             if(confirm("Do you really want to delete?")){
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
                return axios.get(API_BASE_URL + '/delete/user/'+id,
                {headers}).then((res) => {
                    toast.success(res.data.response);
                }).catch((error) => {
                        //console.log(error.response.data.error['confirm_password']);
                        //toast.error(error.response.data.error['confirm_password']);
                }).finally((error) => {
                        this.getRecords();
                    }) 
             }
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
                //console.log(headers);
                //return axios.get(API_BASE_URL + '/get/users/list?status='+this.users.columnFilters.status+'&user_type='+this.users.columnFilters.user_type+'&perPage='+this.users.perPage+'&page='+this.users.page,
                return axios.get(API_BASE_URL + '/get/users/list?'+this.axiosParams,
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