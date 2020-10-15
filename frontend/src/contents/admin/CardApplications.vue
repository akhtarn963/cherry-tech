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
                                    <span v-if="row.column.field == 'type' && row.row.type == '0'" class="buy-thumb">     
                                        <i class="la la-user"></i>
                                    </span>     
                                    <span v-else-if="row.column.field == 'type' && row.row.type == '1'" class="buy-thumb">     
                                        <i class="la la-university"></i>
                                    </span>  
                                     <span v-else-if="row.column.field == 'status' && row.row.status == '0'" class="badge badge-primary">     
                                        Submitted
                                    </span>     
                                    <span v-else-if="row.column.field == 'status' && row.row.status == '1'" class="badge badge-warning">     
                                        In Progress
                                    </span>  
                                     <span v-else-if="row.column.field == 'status' && row.row.status == '2'" class="badge badge-success">     
                                        Success
                                    </span>  
                                    <span v-else-if="row.column.field == 'status' && row.row.status == '3'" class="badge badge-danger">     
                                        Rejected
                                    </span>                       
                                    <span v-else-if="row.column.field == 'action'">
                                        <router-link :to="'/admin/application/view/' + row.row.id" class="badge badge-info"><i class="fa fa-eye"></i></router-link> 
                                        <router-link :to="'/admin/application/edit/' + row.row.id" class="badge badge-primary"><i class="fa fa-pencil"></i></router-link>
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
            label: 'Phone',
            field: 'phone',
            type: 'string',
            thClass: 'tdwidth',
        },
        {
            label: 'Address',
            field: 'address',
            type: 'text',
            thClass: 'tdwidth',
        },
        {
            label: 'Type',
            field: 'type',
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
                        { value: '0', text: 'Individual User' },  
                        { value: '1', text: 'Company' } 
                    ],
            },
        },
        {
            label: 'Status',
            field: 'status',
            html: false,
            thClass: 'tdwidth',
            filterOptions: {
                enabled: true, // enable filter for this column
                placeholder: 'Filter by Status', // placeholder for filter input
                filterValue: '', // initial populated value for this filter
                filterDropdownItems: [], // dropdown (with selected values) instead of text input
                filterFn: this.columnFilterFn, //custom filter function that
                trigger: '', //only trigger on enter not on keyup ,
                filterDropdownItems: [  
                        { value: '0', text: 'Submitted' },  
                        { value: '1', text: 'In Progress' },
                        { value: '2', text: 'Success' },  
                        { value: '3', text: 'Rejected' } 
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
      rows: [
                { 
                    id: 1, 
                    first_name: 'Fred', 
                    last_name: 'Flintstone',
                    email: 'abc@test.com',
                    phone:'+92123456789',
                    address:'123, Central Square, Singapore', 
                    type:'0',
                    status:'0',
                    action:'' 
                },
                { 
                    id: 2, 
                    first_name: 'Fred', 
                    last_name: 'Flintstone',
                    email: 'abc@test.com',
                    phone:'+92123456789',
                    address:'123, Central Square, Singapore', 
                    type:'0',
                    status:'1',
                    action:'' 
                },
                { 
                    id: 3, 
                    first_name: 'Fred', 
                    last_name: 'Flintstone',
                    email: 'abc@test.com',
                    phone:'+92123456789',
                    address:'123, Central Square, Singapore', 
                    type:'1',
                    status:'1',
                    action:'' 
                },
                { 
                    id: 4, 
                    first_name: 'Fred', 
                    last_name: 'Flintstone',
                    email: 'abc@test.com',
                    phone:'+92123456789',
                    address:'123, Central Square, Singapore', 
                    type:'0',
                    status:'2',
                    action:'' 
                },
                { 
                    id: 5, 
                    first_name: 'Fred', 
                    last_name: 'Flintstone',
                    email: 'abc@test.com',
                    phone:'+92123456789',
                    address:'123, Central Square, Singapore', 
                    type:'0',
                    status:'3',
                    action:'' 
                },
                { 
                    id: 6, 
                    first_name: 'Fred', 
                    last_name: 'Flintstone',
                    email: 'abc@test.com',
                    phone:'+92123456789',
                    address:'123, Central Square, Singapore', 
                    type:'0',
                    status:'3',
                    action:'' 
                },
      ],
    };
  },
};
</script>

<style>
th.tdwidth{
    width: 15% !important;
    min-width: 15% !important;
}
</style>