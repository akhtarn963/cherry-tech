<template>
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="card profile_card">
                        <div class="card-body">
                            <div class="media">
                                <img class="mr-3 rounded-circle mr-0 mr-sm-3" src="/images/profile/2.png" width="60"
                                     height="60" alt="">
                                <div class="media-body">
                                    <h4 class="mb-2">{{data.first_name}} {{data.last_name}}</h4>
                                    <p class="mb-1"> <span><i class="fa fa-phone mr-2 text-primary"></i></span> {{data.phone}}</p>
                                    <p class="mb-1"> <span><i class="fa fa-envelope mr-2 text-primary"></i></span>
                                       {{data.email}}
                                    </p>
                                </div>
                            </div>

                            <ul class="card-profile__info"> 
                            <li>
                                    <h5 class="mr-4">Application Ref#</h5>
                                    <span class="text-muted">{{data.ref_no}}</span>
                                </li>  
                            <li>
                                    <h5 class="mr-4">Application Status :</h5>
                                    <span class="text-muted">
                                    <span class="badge badge-info" v-if="data.status=='submitted'">  Submitted </span>
                                    <span class="badge badge-warning" v-if="data.status=='inprogress'">  In progress </span>
                                    <span class="badge badge-success" v-if="data.status=='success'">  Success </span>
                                    <span class="badge badge-danger" v-if="data.status=='reject'">  Rejected </span>
                                    </span>
                                </li>                              
                                <li>
                                    <h5 class="mr-4">Submission Date :</h5>
                                    <span class="text-muted">{{data.application_date}}</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Video Meeting Date :</h5>
                                    <span class="text-muted">{{data.meeting_date}}</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Video Meeting Time :</h5>
                                    <span class="text-muted">{{data.meeting_time}}</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Video Meeting Status :</h5>
                                    <span class="text-muted">
                                    <span class="badge badge-warning" v-if="data.meeting_status=='pending'">  Pending </span>
                                    <span class="badge badge-success" v-if="data.meeting_status=='done'">  Done </span>
                                    <span class="badge badge-danger" v-if="data.meeting_status=='cancelled'">  Cancelled </span>
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="card acc_balance">
                        <div class="card-header">
                            <h4 class="card-title">Identity Proof</h4>
                        </div>
                        <div class="card-body">
                                <img class="mr-3 mr-0 mr-sm-3" src="/images/id.png" alt="" style="width:100%;">
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Address Verification</h4>
                        </div>
                        <div class="card-body">
                            <img class="mr-3 mr-0 mr-sm-3" src="/images/routing.png" alt="" style="width:100%;">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="btn-group mb-3">
                            <router-link :to="'/admin/application/edit/' + data.id" class="mt-5"><button class="btn btn-success btn-block">Edit Application</button></router-link>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6">
                    </div>
                    <div class="col-xl-4 col-lg-4">
                     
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
         data: {},      
    };
  },
  mounted() {
            this.getRecords()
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
                //console.log(headers);
                    let ID = this.$route.params.id;
                return axios.get(API_BASE_URL + '/view/card/application/'+ID,{headers})
                .then((res) => {
                    this.data = res.data.response;
                    console.log( this.data);
                }).catch((error) => {

                }).finally((error) => {
                        loader.hide();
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
h5, .h5 {
    /* font-size: 1rem; */
    font-size: 14px;
}
.text-muted {
    color: #AEAED5 !important;
    font-size: 14px;
}
</style>