<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Sub-admin User Management</h4>
                </div>
                <div class="mt-2 mr-4 text-right">
                    <router-link to="/admin/settings/add-user" class="btn btn-success px-4"><i class="fa fa-plus"></i> Add User</router-link>
                </div>
                 <div class="card-body">
                        <div class="transaction-table">
                            <div class="table-responsive">
                                <vue-good-table
                                :columns="columns"
                                :rows="rows"
                                theme="black-rhino"
                                styleClass="vgt-table striped"
                                :pagination-options="{
                                    enabled: true,
                                    perPage:5,
                                }"
                                >
                                <template slot="table-row" slot-scope="row">                                  
                                    <span v-if="row.column.field == 'status' && row.row.status == '0'" class="badge badge-danger">     
                                        Inactive
                                    </span>     
                                    <span v-else-if="row.column.field == 'status' && row.row.status == '1'" class="badge badge-success">     
                                        Active
                                    </span> 
                                                            
                                    <span v-else-if="row.column.field == 'action'">
                                        <router-link :to="'/admin/settings/edit-user/' + row.row.id" class="badge badge-primary"><i class="fa fa-pencil"></i></router-link> 
                                        <a href="javascript:;" v-on:click="deleteUser(row.row.id)" class="badge badge-danger"><i class="fa fa-trash"></i></a>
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
    import contentBody from '@app/components/admin/ContentBody.vue';
    import 'vue-good-table/dist/vue-good-table.css'
    import { VueGoodTable } from 'vue-good-table';
    import app from '@app/App.vue';

    export default {
        extends: app,
        components: {contentBody,VueGoodTable},

       data(){
    return {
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
            label: 'Username',
            field: 'username',
            html: false,
            thClass: 'tdwidth',
        },
        {
            label: 'Status',
            field: 'status',
            html: true,
            thClass: 'tdwidth',
        },
        {
            label: 'Action',
            field: 'action',
            html: true,
            thClass: 'tdwidth',
        },
      ],
      rows: [
                { 
                    id: 1, 
                    first_name: 'Fred', 
                    last_name: 'Flintstone',
                    email: 'abc@test.com',
                    username:'admin_user_1',
                    status:'1',
                    action:'' 
                },
                { 
                    id: 2, 
                    first_name: 'Fred', 
                    last_name: 'Flintstone',
                    email: 'abc@test.com',
                    username:'admin_user_2',
                    status:'1',
                    action:'' 
                },
                { 
                    id: 3, 
                    first_name: 'Fred', 
                    last_name: 'Flintstone',
                    email: 'abc@test.com',
                    username:'admin_user_3',
                    status:'1',
                    action:'' 
                },
                { 
                    id: 4, 
                    first_name: 'Fred', 
                    last_name: 'Flintstone',
                    email: 'abc@test.com',
                    username:'admin_user_4',
                    status:'1',
                    action:'' 
                },
                { 
                    id: 5, 
                    first_name: 'Fred', 
                    last_name: 'Flintstone',
                    email: 'abc@test.com',
                    username:'admin_user_5',
                    status:'0',
                    action:'' 
                },
                { 
                    id: 6, 
                    first_name: 'Fred', 
                    last_name: 'Flintstone',
                    email: 'abc@test.com',
                    username:'admin_user_6',
                    status:'1',
                    action:'' 
                },
      ],
    };
  },
  methods:{

          deleteUser:function(id){
             if(confirm("Do you really want to delete?")){
               this.$router.push('/admin/settings/user-deleted');
             }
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