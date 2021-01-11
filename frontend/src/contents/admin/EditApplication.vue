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
                                    <span class="badge badge-success" v-if="data.status=='success'">  Approved </span>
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
                                    <span class="badge badge-info" v-if="data.meeting_status=='pending'">  Pending </span>
                                    <span class="badge badge-warning" v-if="data.meeting_status=='confirm'">  Confirmed </span>
                                    <span class="badge badge-success" v-if="data.meeting_status=='done'">  Completed </span>
                                    <span class="badge badge-danger" v-if="data.meeting_status=='cancelled'">  Rejected </span>
                                    </span> 
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6">
                   <div class="card profile_card">
                   <div class="card-header" style=" border: none;">
                            <h4 class="card-title1">Other Informations</h4>
                        </div>
                        <div class="card-body">
                            <div class="media">                                
                                <div class="media-body">
                                </div>
                            </div>
                            <ul class="card-profile__info"> 
                                <li>
                                    <h5 class="mr-4">Dob :</h5>
                                    <span class="text-muted">{{data.birth_date}}</span>
                                </li>  
                                <li>
                                    <h5 class="mr-4">Gender :</h5>
                                    <span class="text-muted">{{data.gender}}</span>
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
                                    <span class="text-muted">{{data.present_address}}</span>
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
                        <div class="card-body">
                            <div class="media">                                
                                <div class="media-body">
                                </div>
                            </div>
                        <ul class="card-profile__info" v-if="docs.length >0"> 
                            <li v-for="doc in docs">
                                <h5 class="mr-4">{{doc.title}} :</h5>
                                <span class="text-muted"><a target="_blank" :href="doc.url" class="badge badge-info">Download</a></span>
                            </li> 
                        </ul>
                               
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <div class="row">
                    <div class="col-xl-6 col-lg-6 col-md-6">
                        <form @submit.prevent="submit" name="myform" class="personal_validate"  style="width:100%;">
                        <div class="form-row card-body">
                                <validate-field title="Video Meeting Status" ref="meeting_status" field="meeting_status" :validations.sync="$v.data.meeting_status" class="col-xl-6">
                                    <select
                                        v-model="$v.data.meeting_status.$model"
                                        id="meeting_status"
                                        class="form-control"
                                        name="meeting_status"
                                    >
                                        <option value="pending">Pending</option>
                                        <option value="confirm">Confirmed</option>
                                        <option value="done">Completed</option>
                                        <option value="cancelled">Rejected</option>
                                    </select>
                                </validate-field>
                                <validate-field title="Application Status" ref="status" field="status" :validations.sync="$v.data.status" class="col-xl-6">
                                    <select
                                        v-model="$v.data.status.$model"
                                        id="status"
                                        class="form-control"
                                        name="status"
                                    >
                                        <option value="submitted">Submitted</option>
                                        <option value="inprogress">In Progress</option>
                                        <option value="success" :disabled="data.meeting_status!='done'">Approved</option>
                                        <option value="reject">Rejected</option>
                                    </select>
                                </validate-field>                                
                                <div class="form-group col-xl-12" v-if="data.meeting_status=='confirm'">
                                 <label style="color:#5eaa3b;"><strong>Note:</strong> Please add the video meeting link</label>
                                </div>
                                <validate-field type="textarea" title="Remarks" ref="remarks" field="remarks" :validations.sync="$v.data.remarks" class="col-xl-4">
                                </validate-field>
                                <validate-field type="textarea" title="Notes" ref="notes" field="notes" :validations.sync="$v.data.notes" class="col-xl-4">
                                </validate-field>
                                <validate-field type="textarea" title="Video Meeting Link" ref="video_meeting_link" field="video_meeting_link" :validations.sync="$v.data.video_meeting_link" class="col-xl-4">
                                </validate-field>
                                <div class="btn-group mb-3">
                                <button class="btn btn-success btn-block">Update Now</button>
                                </div>
                                </div>
                            </form>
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
    import app from '@app/App.vue';
    import validateField from '@app/components/ValidateField.vue';
    import {required, email, minLength} from 'vuelidate/lib/validators';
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
        components: {validateField},

        data() {
            
            return {
                 data: {},
                 docs:{},
            }
        },

        validations: {
            data:{
                status: {required},
                meeting_status: {required},
                remarks: {},
                notes: {},
                video_meeting_link: {},
            }
        },
        mounted() {
            this.getRecords()
        },
        methods: {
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
                    this.docs = res.data.media;
                    console.log(this.docs);
                }).catch((error) => {

                }).finally((error) => {
                        loader.hide();
                    }) 
            },  
            submit() {
                this.$v.$touch();
                if (!this.$v.$invalid) {
                    if(this.data.meeting_status=='confirm' && this.data.video_meeting_link==''){
                        toast.error("Please add the video meeting link");
                        return false;
                    }
                    if(this.data.status=='success' && this.data.meeting_status!='done'){
                        toast.error("Video meeting status is not completed!");
                        return false;
                    }
                     let ID = this.$route.params.id;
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
                let API_URL = API_BASE_URL + '/update/card/application/status/'+ID;
                return axios.post(API_URL, this.data,{headers})
                .then((res) => {
                    toast.success(res.data.message);
                   this.$router.push('/admin/card-applications');
                }).catch((error) => {
                    // toast.error(error.response.data.error);
                }).finally((error) => {
                    loader.hide();
                })
                    
                }
            },
            
        }
    }
</script>
