<template>
    <content-body>
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-xxl-12">
                <div class="card">
                    <div class="card-header border-0 py-0">
                        <h4 class="card-title">Account Management</h4>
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
                                        enabled: false,
                                    }"
                                >
                                <template slot="table-row" slot-scope="row">                                
                                    <span v-if="row.column.field == 'user_type' && row.row.user_type == 'individual'" class="buy-thumb">     
                                        <i class="la la-user"></i>
                                    </span>     
                                    <span v-else-if="row.column.field == 'user_type' && row.row.user_type == 'company'" class="buy-thumb">     
                                        <i class="la la-university"></i>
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
                                        <router-link :to="'/admin/account/report/' + row.row.id" class="badge badge-primary" v-b-tooltip.hover="{placement: 'top'}" title="View Report"><i class="fa fa-eye"></i></router-link> 
                                        <router-link :to="'/admin/account/edit/' + row.row.id" class="badge badge-primary" v-b-tooltip.hover="{placement: 'top'}" title="Card Management"><i class="fa fa-pencil"></i></router-link> 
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
                page: 1, // what page I want to show
                perPage: 10 // how many items I'm showing per page
        },
        offset: 4,
        totalRecords: 0,
        columns: [
            {
                label: 'First Name',
                field: 'first_name',            
                thClass: 'tdwidth',
                filterOptions: {
                enabled: true, // enable filter for this column
                placeholder: 'Search First Name', // placeholder for filter input
                filterValue: '', // initial populated value for this filter
                trigger: 'enter', //only trigger on enter not on keyup 
                },
            },
            {
            label: 'Last Name',
            field: 'last_name',
            thClass: 'tdwidth',
            filterOptions: {
                enabled: true, // enable filter for this column
                placeholder: 'Search Last Name', // placeholder for filter input
                filterValue: '', // initial populated value for this filter
                trigger: 'enter', //only trigger on enter not on keyup 
                },
            },
            {
            label: 'Email',
            field: 'email',
            thClass: 'tdwidth',
            filterOptions: {
                enabled: true, // enable filter for this column
                placeholder: 'Search Email', // placeholder for filter input
                filterValue: '', // initial populated value for this filter
                trigger: 'enter', //only trigger on enter not on keyup 
                },
            },
            {
            label: 'Mobile',
            field: 'phone',
            thClass: 'tdwidth',
            filterOptions: {
                enabled: true, // enable filter for this column
                placeholder: 'Search Mobile', // placeholder for filter input
                filterValue: '', // initial populated value for this filter
                trigger: 'enter', //only trigger on enter not on keyup 
                },
            },
            {
            label: 'Company',
            field: 'company_name',
            thClass: 'tdwidth',
            filterOptions: {
                enabled: true, // enable filter for this column
                placeholder: 'Search Company', // placeholder for filter input
                filterValue: '', // initial populated value for this filter
                trigger: 'enter', //only trigger on enter not on keyup 
                },
            },
            {
                label: 'Number of Cards',
                field: 'card_count',
                thClass: 'tdwidth',
            },
            {
                label: 'Action',
                field: 'action',
                html: true,
                thClass: 'tdwidth',
            }
        ],
        rows: [],      
    };
  },
  computed: {
        axiosParams() {
            const params = new URLSearchParams();
            params.append('first_name', this.filter.columnFilters.first_name);
            params.append('last_name', this.filter.columnFilters.last_name);
            params.append('email', this.filter.columnFilters.email);
            params.append('phone', this.filter.columnFilters.phone);
            params.append('company_name', this.filter.columnFilters.company_name);
            //params.append('card_count', this.filter.columnFilters.card_count);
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
                return axios.get(API_BASE_URL + '/get/account/list?'+this.axiosParams,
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
                //console.log(this.users);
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