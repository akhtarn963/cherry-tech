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
                                        enabled: false,
                                    }"
                                >
                                <template slot="table-row" slot-scope="row">                                 
                                                            
                                    <span v-if="row.column.field == 'action'">
                                        <router-link :to="'/admin/settings/edit-time/' + row.row.id" class="badge badge-primary"><i class="fa fa-pencil"></i></router-link> 
                                        <a href="javascript:;" v-on:click="deleteSlot(row.row.id)" class="badge badge-danger"><i class="fa fa-trash"></i></a>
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
                perPage: 5 // how many items I'm showing per page
        },
        offset: 4,
        totalRecords: 0,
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
      rows: [],
    };
  },
  mounted() {
            this.getRecords()
        },
  methods:{
            deleteSlot:function(id){
                if(confirm("Do you really want to delete?")){
                   
                    let headers = {
                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                            Accept: 'application/json',
                        }
                    //console.log(headers);
                    return axios.get(API_BASE_URL + '/delete/timeslot/'+id,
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
                return axios.get(API_BASE_URL + '/get/timeslots/list?perPage='+this.filter.perPage+'&page='+this.filter.page,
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
      },
};
</script>

<style>
th.tdwidth{
    width: 15% !important;
    min-width: 15% !important;
}
</style>