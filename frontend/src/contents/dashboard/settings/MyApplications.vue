<template>
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">My Application(s)</h4>
        </div>
        <div class="card-body">
            <div class="form">
                <ul class="linked_account" v-if="user_data.length > '0'" >
                    <li v-for="item in user_data" v-bind:key="item.ref_no">
                        <div class="row">
                            <div class="col-9">
                                <div class="media">
                                    <span class="mr-3"><i class="fa fa-file"></i></span>
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-1">{{item.ref_no}}</h5>
                                        <p>{{item.application_date}}</p>
                                    </div>
                                    <div class="edit-option" v-if="item.is_completed == '0' && item.status != 'reject' && item.application_type =='individual'">
                                        <router-link :to="'/dashboard/settings/application/' + item.id" class="btn btn-primary px-4 mr-3">Resume</router-link>
                                    </div>
                                     <div class="edit-option" v-if="item.is_completed == '0' && item.status != 'reject' && item.application_type =='company'">
                                        <router-link :to="'/dashboard/settings/company/verification/' + item.id" class="btn btn-primary px-4 mr-3">Resume</router-link>
                                    </div>
                                    
                                </div>
                            </div>
                           <div class="col-3">
                                <div class="verify">
                                    <div class="verified" v-if="item.is_completed == '1' && item.status =='success'">
                                        <span><i class="la la-check"></i></span>
                                        Approved
                                    </div>
                                    <div v-else-if="item.status =='reject'" class="not-verify">
                                        <span><i class="la la-times"></i></span>
                                        Rejected
                                    </div>
                                    <div v-else-if="item.status =='inprogress'" class="inprogress">
                                        <span><i class="la la-tasks"></i></span>
                                        In Progress
                                    </div>
                                    <div v-else-if="item.status =='submitted' && item.is_completed == '1'" class="submitted">
                                        <span><i class="la la-bars"></i></span>
                                        Submitted
                                    </div>
                                    <div v-else-if="item.is_completed == '0'" class="submitted">
                                        <span><i class="la la-bars"></i></span>
                                        Incomplete
                                    </div>
                                </div>
                            </div> 
                        </div>
                    </li>                   
                    <li v-if="user_data.length=='0'">
                        <div class="row">
                            <div class="col-9">
                                <div class="media">
                                    <span class="mr-3"><i class="fa fa-file"></i></span>
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-1">No Application found!</h5>
                                        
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

                <!-- <div class="mt-5">
                    <router-link to="/dashboard/verify-step-5" class="btn btn-primary px-4 mr-3">Add Bank
                        Account</router-link>
                    <router-link to="/dashboard/verify-step-1" class="btn btn-success px-4">Add Debit
                        Account</router-link>
                </div> -->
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
                user_data:{}
            }
        },

        validations: {
            
        },
        mounted() {
            this.getpApplications()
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

                return axios.get(API_BASE_URL + '/get/card/application/customer',
                {headers}).then((res) => {
                    this.user_data = res.data.response;
                    console.log(this.form);
                }).catch((error) => {
                        //toast.error(error.response.data.error);
                }).finally((error) => {
                        loader.hide();
                    }) 
            }
        }
    }
</script>
<style>
.linked_account li .verify .submitted, .linked_account li .verify .inprogress {
    display: flex;
    align-items: center;
    font-weight: 500;
}
.linked_account li .verify .submitted span {
    background: #50e3c2;
    color: #212529;
    padding: 10px;
    border-radius: 50px;
    height: 40px;
    width: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 5px;
    margin-right: 15px;
    font-weight: bold;
}
.linked_account li .verify .inprogress span {
    background: #FE9431;
    color: #fff;
    padding: 10px;
    border-radius: 50px;
    height: 40px;
    width: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 5px;
    margin-right: 15px;
    font-weight: bold;
}

</style>