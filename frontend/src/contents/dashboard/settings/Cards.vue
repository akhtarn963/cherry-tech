<template>
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">My Cards</h4>
        </div>
        <div class="mt-2 mr-5 text-right">   
            <a v-if="(this.$session.get('user_type') == 'individual' || this.$session.get('user_type') == 'staff') && aplication_count < 2 && assigned_cards < 2" href="javascript:;" v-on:click="createApplication()" class="btn btn-success px-4">Apply For Card</a>     
            <!--<router-link v-if="(this.$session.get('user_type') == 'individual' || this.$session.get('user_type') == 'staff') && aplication_count < 2 && assigned_cards < 2" to="/dashboard/settings/apply-card" class="btn btn-success px-4">Apply For Card</router-link>-->
            <router-link v-if="this.$session.get('user_type') == 'company'" to="/dashboard/settings/apply-company-card" class="btn btn-success px-4">Apply For Card</router-link>  
        </div>
        <div class="card-body">
            <div class="form">
                <ul class="linked_account" v-if="user_data.length > '0'">
                    <li  v-for="item in user_data" :key="item.card_no">
                        <div class="row">
                            <div class="col-9">
                                <div class="media">
                                    <span class="mr-3"><i class="fa fa-credit-card"></i></span>
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-1">Amex Card</h5>
                                        <p>Prepaid Card {{item.card_no}}</p>
                                        <p>Expiry Date:  {{item.expiry_date}}</p>
                                    </div>
                                    <div class="mr-3">
                                        <!--<select
                                        :key="item.id"
                                        id="user_id"
                                        class="form-control"
                                        name="user_id"
                                       @change="assignCard(item.id,$event)"
                                       v-if="staff.length >0 && !item.user_id"
                                    >
                                        <option value="">Not Assigned</option>
                                        <option v-for="st in staff" :key="st.user_id" v-if="st.count < '2'"  :value="st.user_id" :selected="item.user_id==st.user_id">{{st.first_name}} {{st.last_name}}</option>
                                    </select>-->
                                    <span v-if="staff.length >0 && item.user_id">Assigned To: <span class="text-success">{{item.assigned_to}}</span></span>
                                    </div>
                                </div>
                            </div>
                           <div class="col-3">
                                <div class="verify">
                                    <div class="verified" v-if="item.status =='active'">
                                        <span><i class="la la-check"></i></span>
                                        Active
                                    </div>
                                    <div v-else-if="item.status =='inactive'" class="not-verify">
                                        <span><i class="la la-times"></i></span>
                                        Inactive
                                    </div>
                                    <div v-else-if="item.status =='blocked'" class="not-verify">
                                        <span><i class="la la-ban"></i></span>
                                        Blocked
                                    </div>
                                    <div v-else-if="item.status =='freezed'" class="not-verify">
                                        <span><i class="la la-times"></i></span>
                                        Freezed
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>    
                </ul>
                 <ul class="linked_account" v-else>
                    <li>
                        <div class="row">
                            <div class="col-9">
                                <div class="media">
                                    <span class="mr-3"><i class="fa fa-credit-card"></i></span>
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-1">No Card Assigned!</h5>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="verify">
                                   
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
    import axios from 'axios';
    import { API_BASE_URL } from './../../../config';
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
                aplication_count:0,
                assigned_cards:0,
                user_data:{},
                staff:{}
            }
        },

        validations: {
            
        },
        mounted() {
            this.getpApplications();
            if(this.$session.get('user_type')=='company'){
                this.getCompanyUser();
            }
        },
        methods: {
            getpApplications(){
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

                return axios.get(API_BASE_URL + '/get/card/assigned/customer',
                {headers}).then((res) => {
                    this.user_data = res.data.response;
                    this.aplication_count = res.data.aplication_count;
                    this.assigned_cards = res.data.assigned_cards;
                    console.log(this.user_data);
                }).catch((error) => {
                        //toast.error(error.response.data.error);
                }).finally((error) => {
                        loader.hide();
                    }) 
            },
            getCompanyUser(){                
                let headers = {
                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                            Accept: 'application/json',
                        }

                return axios.get(API_BASE_URL + '/get/company/staff',
                {headers}).then((res) => {
                    this.staff = res.data.response;
                    console.log(this.staff);
                }).catch((error) => {
                        //toast.error(error.response.data.error);
                }).finally((error) => {
                        //loader.hide();
                    }) 
            },
            assignCard(card_id,event) {
             console.log(card_id+' '+event.target.value)
              this.$v.$touch();
                 let headers = {
                                Authorization: 'Bearer '+this.$session.get('authtoken'),
                                Accept: 'application/json',
                            }                                
                    axios.post(API_BASE_URL + '/assign/company/card', {user_id:event.target.value,card_id:card_id},{headers})
                    .then((res) => {
                        toast.success(res.data.message);
                        this.getpApplications();
                        this.getCompanyUser();
                    })
                    .catch((error) => {   
                        toast.error(error.response.data.error);                              
                    }).finally((error) => {
                    })
            },
            createApplication(){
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
                return axios.get(API_BASE_URL + '/card/application/get_application', {headers})
                .then((res) => {
                    this.verification =   res.data.response;
                    this.verification.message =   res.data.message
                    this.$router.push('/dashboard/settings/application/'+this.verification.id); 
                }).catch((error) => {
                    toast.error(error.response.data.error);
                }).finally((error) => {
                    loader.hide();
                }) 
            },
        }
    }
</script>
<style>
.linked_account li .verify .inprogress span {
    background: #FE9431;
}
</style>