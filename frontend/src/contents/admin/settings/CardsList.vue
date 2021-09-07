<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Cards List</h4>
                </div>
                <div class="mt-2 mr-4 text-right">
                    <!--<button @click="download_sample()" class="btn btn-warning px-4"><i class="fa fa-download"></i> Sample</button>-->
                    <router-link target="_blank" to="/public/Card_Sample.xlsx" class="btn btn-warning px-4"><i class="fa fa-download"></i> Sample</router-link>
                    <button @click="choose_file()" class="btn btn-primary px-4"><i class="fa fa-upload"></i> Import</button>
                    <input id="import_card"  ref="import_card" type="file" hidden  @change="import_data()">
                    <button @click="export_data()" class="btn btn-secondary px-4"><i class="fa fa-download"></i> Export</button>
                    <router-link to="/admin/settings/add-card" class="btn btn-success px-4"><i class="fa fa-plus"></i> Add New Card</router-link>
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
                                   <span v-if="row.column.field == 'assigned_to' && row.row.assigned_to == 'Not Assigned'" class="text-success">     
                                        {{ row.formattedRow[row.column.field] }}
                                    </span> 
                                    <span v-else-if="row.column.field == 'assigned_to' && row.row.assigned_to != 'Not Assigned'" class="text-danger">     
                                        {{ row.formattedRow[row.column.field] }}
                                    </span>                            
                                   <span v-else-if="row.column.field == 'status' && row.row.status == 'active'" class="badge badge-success">     
                                        Active
                                    </span> 
                                    <span v-else-if="row.column.field == 'status' && row.row.status == 'inactive'" class="badge badge-danger">     
                                        Inactive
                                    </span>  
                                    <span v-else-if="row.column.field == 'status' && row.row.status == 'freezed'" class="badge badge-warning">     
                                        Freezed
                                    </span>   
                                    <span v-else-if="row.column.field == 'status' && row.row.status == 'blocked'" class="badge badge-danger">     
                                        Blocked
                                    </span>   
                                    <span v-else-if="row.column.field == 'update'">     
                                        <a href="javascript:;" v-on:click="updateExpiry(row.row.card_no)" class="badge badge-warning">Update Expiry</a>
                                    </span>                                           
                                    <span v-else-if="row.column.field == 'action'">
                                        <router-link :to="'/admin/settings/edit-card/' + row.row.id" class="badge badge-primary" title="Edit Card"><i class="fa fa-pencil"></i></router-link> 
                                        <router-link :to="'/admin/settings/add-top-up/' + row.row.id" class="badge badge-success" title="Add Top Up"><i class="fa fa-plus"></i></router-link> 
                                        <a href="javascript:;" v-on:click="deleteCard(row.row.id)" class="badge badge-danger" title="Delete Card"><i class="fa fa-trash"></i></a>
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
    import axios from 'axios';
    import { API_BASE_URL } from './../../../config';
    import 'izitoast/dist/css/iziToast.min.css';
    import iZtoast from 'izitoast';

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
        },
        info: (message, title = 'Info') => {
            return iZtoast.info({
                title: title,
                message: message,
                position: 'topRight',
                backgroundColor: '#fe9431',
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
        import_card:'',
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
            label: 'Card Number',
            field: 'card_no',            
            thClass: 'col-xl-4',
        },
        {
            label: 'Assigned To',
            field: 'assigned_to',            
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
                            { value: 'active', text: 'Active' } ,
                            { value: 'inactive', text: 'InActive' },
                            { value: 'freezed', text: 'Freezed' },
                            { value: 'blocked', text: 'Blocked' } 
                        ],
                },
        },
        {
            label: '',
            field: 'update',    
            type:'number',        
            thClass: 'col-xl-4',
        },
        {
            label: 'Action',
            field: 'action',    
            type:'number',        
            thClass: 'col-xl-4',
        }
        
      ],
      rows: [],
    };
  },
  mounted() {
            this.getRecords()
        },
  methods:{
            deleteCard:function(id){
                if(confirm("Do you really want to delete?")){
                   
                    let headers = {
                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                            Accept: 'application/json',
                        }
                    //console.log(headers);
                    return axios.get(API_BASE_URL + '/delete/card/'+id,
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
                return axios.get(API_BASE_URL + '/get/cards/list?status='+this.filter.columnFilters.status+'&perPage='+this.filter.perPage+'&page='+this.filter.page,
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
                console.log(params);
                this.updateParams({perPage: params.currentPerPage});
                this.getRecords();
            },
            updateParams(newProps) {
                this.filter = Object.assign({}, this.filter, newProps);
                console.log(this.filter);
            },
            download_sample(){
                    //var fileDownload = require('js-file-download');
                    //fileDownload('/images/sample/Card_Sample.xlsx', 'Card_Sample.xlsx');
                    const url = '/images/sample/Card_Sample.xlsx';
                    window.location.href = url;
            },
            export_data(){
                    var fileDownload = require('js-file-download');
                    let loader = this.$loading.show({
                        // Optional parameters
                        container: this.fullPage ? null : this.$refs.formContainer,
                        canCancel: false,
                        onCancel: this.onCancel,
                         color: '#342C58',
                        });
                let headers = {
                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                            'Accept': 'application/vnd.ms-excel'
                        }

                    axios({
                        url: API_BASE_URL + '/card/export',
                        method: 'GET',
                        responseType: 'blob',
                        headers: headers,
                        }).then((res) => {
                            fileDownload(res.data, 'cards.csv');
                        }).catch((error) => {

                        }).finally((error) => {
                                loader.hide();
                        })
            },
            choose_file() {
                document.getElementById("import_card").click()
            },
            import_data() {
                //this.import_card = this.$refs.import_card.files[0];
                var fileDownload = require('js-file-download');
                    let loader = this.$loading.show({
                        // Optional parameters
                        container: this.fullPage ? null : this.$refs.formContainer,
                        canCancel: false,
                        onCancel: this.onCancel,
                         color: '#342C58',
                        });
                let headers = {
                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                            'Accept': 'application/vnd.ms-excel'
                        }
                let formData = new FormData();
                formData.append('cards', this.$refs.import_card.files[0]);
                    axios({
                        url: API_BASE_URL + '/card/import',
                        method: 'POST',
                        responseType: 'blob',
                        headers: headers,
                        data: formData,
                        }).then((res) => {
                            //console.log(res.data);
                           toast.success(res.data.message);
                           toast.info("Wait! adding expiry dates for imported cards.");
                           this.getExpiryDates();
                           this.getRecords();
                        }).catch((error) => {

                        }).finally((error) => {
                                loader.hide();
                        })
            },
            getExpiryDates() {                
                let headers = {
                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                            'Accept': 'application/vnd.ms-excel'
                        }

                return axios.get(API_BASE_URL + '/add/expiry/dates/cards',
                {headers}).then((res) => {
                    toast.success(res.data.message);
                }).catch((error) => {

                }).finally((error) => {
                        //loader.hide();
                    }) 
            },
          updateExpiry(card_number) {  
              let formData = {
                        card_no: card_number,
                        //expiry_date: this.expiry_date
                    }              
                let headers = {
                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                            'Accept': 'application/vnd.ms-excel'
                        }

                return axios.post(API_BASE_URL + '/update/expiry/date',formData,
                {headers}).then((res) => {
                    toast.success(res.data.message);
                    this.getRecords();
                }).catch((error) => {

                }).finally((error) => {
                        //loader.hide();
                    }) 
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