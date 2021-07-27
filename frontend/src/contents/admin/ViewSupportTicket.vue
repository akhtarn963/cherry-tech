<template>
    <content-body>
        <div class="row">
            <div class="col-xl-5 col-lg-5 col-md-12">
                <div class="card">
                    <div class="card-body">
                    </div>
                </div>
            </div>
        </div>

        <!--For the Help Centre row-->
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 center">
                <div class="media">
                    <img class="mr-3 rounded-circle mr-0 mr-sm-3" src="/images/profile/3.png" width="60" height="60" alt="">
                    <div class="media-body" v-if="user.user_type=='individual' || user.user_type=='staff'">
                        <h4 class="mb-2">{{user.first_name}} {{user.last_name}}</h4>
                        <p class="mb-1"> <span><i class="fa fa-envelope mr-2 text-primary"></i></span> {{user.email}}</p>
                    </div>
                    <div class="media-body" v-if="user.user_type=='company'">
                        <h4 class="mb-2">{{other_info.company_name}}</h4>
                        <p class="mb-1"> <span><i class="fa fa-envelope mr-2 text-primary"></i></span> {{user.email}}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <form @submit.prevent="submit" method="post">

            <!--<validate-field title="First Name" field="first_name" :validations="$v.form_individual.first_name" class="col-xl-6" disable_validate="1"/>

            Submit Button-->
            <button class="btn btn-success pl-5 pr-5">Send</button>
            
        </form>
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
                user:{},
            },
                
        },
        validations: {
           user:{
                first_name: {},
                last_name: {},
                email: {},
            },
        },

        mounted() {
            this.filter.columnFilters.status='open'; 
            this.getRecords();
        },
        methods:{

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
                console.log(JSON.stringify(this.filter.sort));
                let sorting = JSON.stringify(this.filter.sort);
                return axios.get(API_BASE_URL + '/get/ticket?'+this.axiosParams,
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
                //console.log(params);
                this.updateParams({perPage: params.currentPerPage});
                this.getRecords();
            },
            updateParams(newProps) {
                this.filter = Object.assign({}, this.filter, newProps);
                console.log(this.filter);
            },
            // changeStatus(id,event,row) {
            //     let loader = this.$loading.show({
            //         // Optional parameters
            //         container: this.fullPage ? null : this.$refs.formContainer,
            //         canCancel: false,
            //         onCancel: this.onCancel,
            //         color: '#342C58',
            //     });
            //     console.log(row);
            //     row.status = event.target.value;
            //  //console.log(event.target.value); return false;
            //   this.$v.$touch();
            //     let ID = id;
            //      let headers = {
            //                     Authorization: 'Bearer '+this.$session.get('authtoken'),
            //                     Accept: 'application/json',
            //                 }                                
            //         axios.post(API_BASE_URL + '/top-up-update/'+ID, {status:event.target.value},{headers})
            //         .then((res) => {
            //             //event.target.value = 'close';
            //             toast.success(res.data.message);
            //             this.getRecords();
            //         })
            //         .catch((error) => {   
            //             toast.error(error.response.data.error);                              
            //         }).finally((error) => {
            //             loader.hide();
            //         })
            // }
        },
    };
</script>

<style>
th.tdwidth{
    width: 15% !important;
    min-width: 15% !important;
}
</style>