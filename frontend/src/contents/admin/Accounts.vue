<template>
    <content-body>
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-xxl-12">
                <div class="card">
                    <div class="card-header border-0 py-0">
                        <h4 class="card-title">User Management</h4>
                    </div>
                    <div class="card-body">
                        <div class="transaction-table">
                            <div class="table-responsive">
                                <vue-good-table
                                 mode="remote"
                                :columns="columns"
                                :rows="rows"
                                @on-column-filter="onColumnFilter"
                                theme="black-rhino"
                                styleClass="vgt-table striped"
                                :pagination-options="{
                                    enabled: true,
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
                                                            
                                    <span v-else-if="row.column.field == 'action'">
                                        <router-link :to="'/admin/account/edit/' + row.row.id" class="badge badge-primary"><i class="fa fa-pencil"></i></router-link> 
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
    </content-body>
</template>

<script>
    import contentBody from '@app/components/admin/ContentBody.vue';
    import 'vue-good-table/dist/vue-good-table.css'
    import { VueGoodTable } from 'vue-good-table';
    import app from '@app/App.vue';
    import axios from 'axios';
    import { API_BASE_URL } from './../../config';
    import lodash from 'lodash';

    export default {
        extends: app,
        components: {contentBody,VueGoodTable},

       data(){
    return {
         fullPage: false,
        users: {
                searchTerm: '',
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1
                },
                total: 0,
                per_page: 2,
                from: 1,
                to: 0,
                current_page: 1,
        offset: 4,
        columns: [
            {
                label: 'First Name',
                field: 'first_name',            
                thClass: 'tdwidth',
            },
            {
            label: 'Last Name',
            field: 'last_name',
                thClass: 'tdwidth',
            },
            {
                label: 'Email',
                field: 'email',
                type: 'email',
                thClass: 'tdwidth',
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
                            { value: 'company', text: 'Company' } 
                        ],
                },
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
                            { value: 'inactive', text: 'InActive' },  
                            { value: 'active', text: 'Active' } 
                        ],
                },
            },
            {
                label: 'Action',
                field: 'action',
                html: true,
                thClass: 'tdwidth',
            },
            /*{
            label: 'Created On',
            field: 'createdAt',
            type: 'date',
            dateInputFormat: 'yyyy-MM-dd',
            dateOutputFormat: 'MMM do yy',
            thClass: 'tdwidth',
            } */
        ],
        rows: [],      
    };
  },
  mounted() {
            this.getRecords()
        },
    beforeCreate: function () {
            if (!this.$session.exists()) {
            this.$router.push('/admin/sign-in');
            }
        },
    methods:{

          deleteAccount:function(id){
             if(confirm("Do you really want to delete?")){
               this.$router.push('/admin/account-deleted');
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
                return axios.get(API_BASE_URL + '/get/users/list?filterstatus='+this.users.columnFilters.status+'&filteruser_type='+this.users.columnFilters.user_type,{headers}).then((res) => {
                    this.rows = res.data.response;
                    this.users.total = res.data.countRecords;
                }).catch((error) => {
                        //console.log(error.response.data.error['confirm_password']);
                        //toast.error(error.response.data.error['confirm_password']);
                }).finally((error) => {
                        loader.hide();
                    }) 
            },
            onColumnFilter: function (params) {
                this.updateParams(params);
                this.getRecords();
                return false;
            },
            updateParams(newProps) {
                this.users = Object.assign({}, this.users, newProps);
                console.log(this.users);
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