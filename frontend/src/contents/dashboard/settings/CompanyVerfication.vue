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
                verification:{is_completed:0},
            }
        },
        mounted() {
            this.get_application();
        },
        methods: {
            updateFileName1($e) {              
                this.form.fileName1 = $e.target.value.replace(/.*(\/|\\)/, '');
                const file = $e.target.files[0];
                this.url_1 = "";
                this.fileName1_changed = true;
                if (file && file.type == "application/pdf" && file.size < 52428800) {
                    this.url_1 = URL.createObjectURL(file);
                }
                else{
                    toast.error("Please upload a pdf file less than 50mb for Company Registration / Official Statment");
                }
            },
            updateFileName2($e) {
                this.form.fileName2 = $e.target.value.replace(/.*(\/|\\)/, '');
                const file = $e.target.files[0];
                this.url_2 = "";
                this.fileName2_changed = true;
                if (file && validImageTypes.includes(file.type) && file.size < 61440) {
                    this.url_2 = URL.createObjectURL(file);
                }
                else{
                    toast.error("Please upload file type 'image/jpeg', 'image/png' less than 60kb for Utility bills");
                }
            },
            updateFileName3($e) {
                this.form.fileName3 = $e.target.value.replace(/.*(\/|\\)/, '');
                const file = $e.target.files[0];
                this.url_3 = "";
                if (file && validImageTypes.includes(file.type) && file.size < 61440) {
                    this.url_3 = URL.createObjectURL(file);
                }
                else{
                    toast.error("Please upload file type 'image/jpeg', 'image/png' less than 60kb for Employment proof");
                }
            },
            companyVerificationTab: function(){
                this.errors = {};
                const company_verification = this.$refs.company_verification.files[0];
                if (!company_verification) {
                    this.errors.company_verification = "Please upload Company Registration / Official Statment";
                    toast.error('Please upload Company Registration / Official Statment');
                    return false;
                }
                if(company_verification && (company_verification.type != "application/pdf" || company_verification.size > 52428800)){
                    this.errors.company_verification = "Please upload a PDF file less than 50mb for Company Registration / Official Statment";
                    toast.error("Please upload a PDF file less than 50mb for Company Registration / Official Statment");
                    return false;
                }
                if(company_verification){
                    let formData = new FormData();
                    formData.append('company_verification', this.$refs.company_verification.files[0]);
                    formData.append('application_id', this.application_id);
                    console.log(formData);
                    if(this.fileName1_changed){
                        this.fileName1_changed = false;
                        return this.saveMedia(formData);
                    }
                    else{
                        return true; //already uploaded
                    }
                }
                else{
                    return true;
                }
            },
            addressVerificationTab: function(){
                this.errors = {};
                const address_verification = this.$refs.address_verification.files[0];

                if (!address_verification) {
                    this.errors.address_verification = "Please upload Utility bills for address verification";
                    toast.error('Please upload Utility bills for address verification');
                    return false;
                }
                if(address_verification && (!validImageTypes.includes(address_verification.type) || address_verification.size > 61440)){
                    this.errors.address_verification = "Please upload file type 'image/jpeg', 'image/png' less than 60kb for Utility bills";
                    toast.error("Please upload file type 'image/jpeg', 'image/png' less than 60kb for Utility bills");
                    return false;
                }

                if(address_verification){
                    let formData = new FormData();
                    formData.append('address_verification', this.$refs.address_verification.files[0]);
                    formData.append('application_id', this.application_id);
                    console.log(formData);
                    if(this.fileName2_changed){
                        this.fileName2_changed = false;
                        return this.saveMedia(formData);
                    }
                    else{
                        return true; //already uploaded
                    }
                }
                else{
                    return true;
                }
            },
            checkCompanyDocs(){
                let userID = this.$session.get('ref_model_id');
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

                return axios.get(API_BASE_URL + '/check/company/docs', {headers}).then((res) => { 
                    if(res.data.response!=0){
                        this.verification =   res.data.response;  
                        this.verification.message =   res.data.message;  
                        if(this.verification.is_completed==0){  
                            console.log(this.verification.id); 
                            if(this.verification.id){
                                this.$router.push('/dashboard/settings/company/verification/'+this.verification.id); 
                            }
                            else{
                                this.companyData();
                            }  
                        }                  
                    }
                    else{      
                        this.verification.is_completed=0;
                        this.verification.message =   res.data.message;  
                        //console.log(this.verification);
                        this.companyData();
                    }
                }).catch((error) => {
                    //toast.error(error.response.data.error);
                }).finally((error) => {
                    loader.hide();
                }) 
            },
            companyData(){
                let userID = this.$session.get('ref_model_id');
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
                    this.$router.push('/dashboard/settings/company/application/'+this.verification.id); 
                }).catch((error) => {
                    toast.error(error.response.data.error);
                }).finally((error) => {
                    loader.hide();
                }) 
            },
        }
    }
</script>
