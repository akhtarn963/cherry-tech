<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">TimeSlots</h4>
                </div>
                <div class="mt-2 mr-4 text-right">
                    <router-link to="/admin/settings/add-time" class="btn btn-success px-4"><i class="fa fa-plus"></i> Add Slot</router-link>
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
                                        <router-link :to="'/admin/settings/edit-time/' + row.row.id" class="badge badge-primary"><i class="fa fa-pencil"></i></router-link> 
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
            label: 'Days',
            field: 'days',            
            thClass: 'col-xl-4',
        },
        {
            label: 'Time From',
            field: 'time_from',            
            thClass: 'col-xl-4',
        },
        {
            label: 'Time To',
            field: 'time_to',           
            thClass: 'col-xl-4',
        },
        {
            label: 'Action',
            field: 'action',    
            type:'number',        
            thClass: 'col-xl-4',
        }
        
      ],
      rows: [
                { 
                    id: 1, 
                    days: 'Monday - Friday', 
                    time_from: '9:00 AM',
                    time_to: '10:00 AM',
                    action:'' 
                },
                { 
                    id: 2, 
                    days: 'Monday - Friday', 
                    time_from: '10:00 AM',
                    time_to: '11:00 AM',
                    action:'' 
                },
                { 
                    id: 3, 
                    days: 'Monday - Friday', 
                    time_from: '11:00 AM',
                    time_to: '12:00 PM',
                    action:'' 
                },
                { 
                    id: 4, 
                    days: 'Monday - Friday', 
                    time_from: '12:00 PM',
                    time_to: '01:00 PM',
                    action:'' 
                },
                { 
                    id: 5, 
                    days: 'Monday - Friday', 
                    time_from: '01:00 PM',
                    time_to: '02:00 PM',
                    action:'' 
                },
                { 
                    id: 6, 
                    days: 'Monday - Friday', 
                    time_from: '02:00 PM',
                    time_to: '03:00 PM',
                    action:'' 
                },
      ],
    };
  },
  methods:{

          deleteTemplate:function(id){
             if(confirm("Do you really want to delete?")){
               this.$router.push('/admin/settings/time-deleted');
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