<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Email Templates</h4>
                </div>
                <div class="mt-2 mr-4 text-right">
                    <router-link to="/admin/settings/add-template" class="btn btn-success px-4"><i class="fa fa-plus"></i> Add New Template</router-link>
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
                                                            
                                    <span v-if="row.column.field == 'action'">
                                        <router-link :to="'/admin/settings/edit-template/' + row.row.id" class="badge badge-primary"><i class="fa fa-pencil"></i></router-link> 
                                        <a href="javascript:;" v-on:click="deleteTemplate(row.row.id)" class="badge badge-danger"><i class="fa fa-trash"></i></a>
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
            label: 'Template Name',
            field: 'temp_name',            
            thClass: 'col-xl-4',
        },
        {
          label: 'Email Subject',
          field: 'subject',
            thClass: 'col-xl-4',
        },
        {
            label: 'Action',
            field: 'action',
            html: true,
            thClass: 'col-xl-4',
        },
      ],
      rows: [
                { 
                    id: 1, 
                    temp_name: 'Template for User Signup Notification', 
                    subject: 'Signed Up for Cherry Technology',
                    action:'' 
                },
                { 
                    id: 2, 
                    temp_name: 'Template for Sign Up Email Comfirmation', 
                    subject: 'Confirmation Email For Signup',
                    action:'' 
                },
                { 
                    id: 3, 
                    temp_name: 'Template for Card Application Notification', 
                    subject: 'Applied for master Card on Cherry Technology',
                    action:'' 
                },
                { 
                    id: 4, 
                    temp_name: 'Template for Card Application Status', 
                    subject: 'Cherry Technology Master Card Application Status Updated.',
                    action:'' 
                },
                { 
                    id: 5, 
                    temp_name: 'Template for Card Assign', 
                    subject: 'Cherry Technology Master Card Assigned.',
                    action:'' 
                },
                { 
                    id: 6, 
                    temp_name: 'Template for TopUp', 
                    subject: 'Cherry Technology Master Card TopUp.',
                    action:'' 
                },
      ],
    };
  },
  methods:{

          deleteTemplate:function(id){
             if(confirm("Do you really want to delete?")){
               this.$router.push('/admin/settings/template-deleted');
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