<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Cards List</h4>
                </div>
                <div class="mt-2 mr-4 text-right">
                    <router-link to="#" class="btn btn-primary px-4"><i class="fa fa-upload"></i> Import</router-link>
                    <router-link to="#" class="btn btn-secondary px-4"><i class="fa fa-download"></i> Export</router-link>
                    <router-link to="/admin/settings/add-card" class="btn btn-success px-4"><i class="fa fa-plus"></i> Add New Card</router-link>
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
                                        <router-link :to="'/admin/settings/edit-card/' + row.row.id" class="badge badge-primary"><i class="fa fa-pencil"></i></router-link> 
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
            label: 'Card Number',
            field: 'card_no',            
            thClass: 'col-xl-4',
        },
        {
            label: 'CVV',
            field: 'cvv_no',            
            thClass: 'col-xl-4',
        },
        {
            label: 'Expiry Date',
            field: 'expiry_date',    
            type: 'date',
            dateInputFormat: 'yyyy-MM-dd',
            dateOutputFormat: 'MMM do, yy',        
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
                    card_no: '5412751234123456', 
                    cvv_no: '1234',
                    expiry_date: '2023-12-30',
                    action:'' 
                },
                { 
                    id: 2, 
                    card_no: '5412751234123456',
                    cvv_no: '1234',
                    expiry_date: '2023-12-30',
                    action:'' 
                },
                { 
                    id: 3, 
                     card_no: '5412751234123456',
                     cvv_no: '1234',
                    expiry_date: '2023-12-30',
                    action:'' 
                },
                { 
                    id: 4, 
                     card_no: '5412751234123456',
                     cvv_no: '1234',
                    expiry_date: '2023-12-30',
                    action:'' 
                },
                { 
                    id: 5, 
                     card_no: '5412751234123456',
                     cvv_no: '1234',
                    expiry_date: '2023-12-30',
                    action:'' 
                },
                { 
                    id: 6, 
                    card_no: '5412751234123456',
                    cvv_no: '1234',
                    expiry_date: '2023-12-30',
                    action:'' 
                },
      ],
    };
  },
  methods:{

          deleteTemplate:function(id){
             if(confirm("Do you really want to delete?")){
               this.$router.push('/admin/settings/card-deleted');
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