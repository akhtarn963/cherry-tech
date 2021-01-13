<template>
    <div class="card"  v-if="verification.is_completed == '1'">
        <div class="card-header">
            <h4 class="card-title">Company Verification</h4>
        </div>
        <div class="card-body">
            <div class="form">
                <ul class="linked_account">
                    <li>
                    <div class="row">
                    <h4 class="col-9">{{verification.message}}</h4>
                    </div>
                        <div class="row"> 
                            <div class="col-9">
                                <div class="media">
                                    <span class="mr-3"><i class="fa fa-file"></i></span>
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-1">{{verification.ref_no}}</h5>
                                        <p v-if="verification.status =='success'">{{verification.completion_date}}</p>
                                        <p v-else>{{verification.application_date}}</p>
                                    </div>                                    
                                </div>
                            </div>
                           <div class="col-3">
                                <div class="verify">
                                    <div class="verified" v-if="verification.is_completed == '1' && verification.status =='success'">
                                        <span><i class="la la-check"></i></span>
                                        <a href="#">Success</a>
                                    </div>
                                    <div v-else-if="verification.status =='rejected'" class="not-verify">
                                        <span><i class="la la-times"></i></span>
                                        <a href="#">Rejected</a>
                                    </div>
                                    <div v-else-if="verification.status =='inprogress'" class="inprogress">
                                        <span><i class="la la-tasks"></i></span>
                                        <a href="#">In Progress</a>
                                    </div>
                                    <div v-else-if="verification.status =='submitted'" class="submitted">
                                        <span><i class="la la-bars"></i></span>
                                        <a href="#">Submitted</a>
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </li>                  
                </ul>
            </div>
        </div>
    </div>

</template>

<script>
    import app from '@app/App.vue';
    import validateField from '@app/components/ValidateField.vue';
    import {required, email, minLength} from 'vuelidate/lib/validators';
    import {FormWizard, TabContent} from 'vue-form-wizard';
    import axios from 'axios';
    import { API_BASE_URL } from './../../../config';
    import 'izitoast/dist/css/iziToast.min.css'
    import iZtoast from 'izitoast';
    import moment from 'moment';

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
        components: {validateField,FormWizard, TabContent},
        
        data() {
            return {
                verification:{is_completed:0,message:''},
            }
        },
        mounted() {
            this.get_application();
        },
        methods: {
            get_application(){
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
                return axios.post(API_BASE_URL + '/card/application/get_application/', {}, {headers})
                .then((res) => {
                    this.verification =   res.data.response;
                    this.verification.message =   res.data.message
                    if(this.verification.is_completed == 0){  
                        this.$router.push('/dashboard/settings/company/verification/'+this.verification.id); 
                    }
                }).catch((error) => {
                    toast.error(error.response.data.error);
                }).finally((error) => {
                    loader.hide();
                }) 
            },
        }
    }
</script>
