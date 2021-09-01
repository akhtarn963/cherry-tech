<template>
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="card profile_card">
                        <div class="card-body">
                            <div class="media">
                                <img class="mr-3 rounded-circle mr-0 mr-sm-3" src="/images/profile/3.png" width="60"
                                     height="60" alt="">
                                <div class="media-body">
                                    <h4 class="mb-2">{{data.company_name}}</h4>
                                    <p class="mb-1"> <span><i class="fa fa-phone mr-2 text-primary"></i></span> {{data.company_phone}}</p>
                                    <p class="mb-1"> <span><i class="fa fa-envelope mr-2 text-primary"></i></span>
                                       {{data.company_email}}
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
                               <!-- <li>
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
                                </li> -->
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6">
                   <div class="card profile_card">
                   <div class="card-header" style=" border: none;">
                            <h4 class="card-title1">Person In Charge</h4>
                        </div>
                        <div class="card-body">
                            <div class="media">                                
                                <div class="media-body">
                                </div>
                            </div>
                            <ul class="card-profile__info"> 
                                <li>
                                    <h5 class="mr-4">Name :</h5>
                                    <span class="text-muted">{{data.first_name}} {{data.last_name}}</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Email :</h5>
                                    <span class="text-muted">{{data.email}}</span>
                                </li> 
                                <li>
                                    <h5 class="mr-4">Phone :</h5>
                                    <span class="text-muted">{{data.phone}}</span>
                                </li> 
                                <li>
                                    <h5 class="mr-4">Dob :</h5>
                                    <span class="text-muted">{{data.birth_date}}</span>
                                </li>  
                                <li>
                                    <h5 class="mr-4">Gender :</h5>
                                    <span class="text-muted">{{data.gender.charAt(0).toUpperCase() + data.gender.slice(1)}}</span>
                                </li>                              
                                <li>
                                    <h5 class="mr-4">Permanent Country :</h5>
                                    <span class="text-muted">{{data.perm_country}}</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Resident Country :</h5>
                                    <span class="text-muted">{{data.present_country}}</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Present Address :</h5>
                                    <span class="text-muted">{{data.present_address}}, {{data.present_post_code}}, {{data.present_city}}, {{data.present_country}}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
               <div class="col-xl-4 col-lg-4 col-md-6">
                   <div class="card profile_card">
                   <div class="card-header" style=" border: none;">
                            <h4 class="card-title1">Attachments</h4>
                        </div>
                        <div class="card-body" style="padding-top: 0px;">
                            <div class="media">                                
                                <div class="media-body text-right">
                                    <a target="_blank" @click="download()" class="btn btn-success px-4 waves-effect" style="color:#FFF;"><i class="fa fa-download"></i> Download Details</a>
                                </div>
                            </div>
                            <ul class="card-profile__info" v-if="docs.length >0"> 
                                <li v-for="doc in docs" v-bind:key="doc">
                                    <h5 class="mr-4">{{doc.title}} :</h5>
                                    <span class="text-muted"><a target="_blank" :href="doc.url" class="badge badge-info">Download</a></span>
                                </li> 
                            </ul>
                               
                        </div>
                    </div>
                </div>

            </div>
            <div class="row" v-if="data.status!='success' && data.status!='reject'">
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="btn-group mb-3">
                            <router-link :to="'/admin/verification/edit/' + data.id" class="mt-5"><button class="btn btn-success btn-block">Edit Application</button></router-link>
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
                docs:{},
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
                return axios.get(API_BASE_URL + '/view/company/card/application/'+ID,{headers})
                .then((res) => {
                    this.data = res.data.response;
                    this.docs = res.data.media;
                    console.log( this.data);
                }).catch((error) => {

                }).finally((error) => {
                    loader.hide();
                }) 
            },
            download () {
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
                let ID = this.$route.params.id;
                
                return axios.get(API_BASE_URL + '/download-profile/' + ID, {headers})
                .then((res) => {
                    console.log(res.data.response);
                    // toast.success(res.data.response);
                    if(res.data.success == 1){
                        toast.success(res.data.response);
                        window.open(res.data.zip_url, "_blank");
                    }
                    else{
                        toast.error("Error while generating zip!");
                    }
                    // console.log("downloaded")
                }).catch((error) => {
                    // toast.error(error.response.data.error);
                }).finally((error) => {
                    // toast.error(error.response.data.error);
                    loader.hide();
                }) 
            }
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
    float: left;
    width: 50%;
}
.card-profile__info h5{
    width:40%;
    float: left;
}
</style>
<style scoped>
.content-body {
    margin-left: 350px !important;
}
</style>