<template>
    <!--<form-page v-if="isValidUser">
    <template #header>
            <h4 class="card-title">Find Your Account</h4>
        </template>

        <form @submit.prevent="finduser">
            <validate-field
                title="Please enter your registered email address or phone number to search for your account."
                field="email"
                :validations="$v.email"
                placeholder="Phone number or email address"
            />
            <div class="text-center">
               <button type="submit" class="btn btn-success btn-block">Search</button>
            </div>
        </form>
    </form-page> -->
    <form-page v-if="addCode">
        <h3 class="text-center">Enter Code</h3>
        <form @submit.prevent="VerifyCode" class="signin_validate">
            <div class="form-group">
                <label>Your OTP Code</label>
                <input type="text" class="form-control text-center font-weight-bold" name="code" id="code" v-model="code">
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-success btn-block">Verify</button>
            </div>
        </form>
        </form>
        <!--<div class="new-account mt-3">
            <p class="mb-1">Not Received? </p>
            <a class="text-primary" href="#" @click="$router.go()">Resend</a>
        </div> -->
    </form-page>
    <form-page v-else>
        <template #header>
            <h4 class="card-title">Reset Your Password</h4>
        </template>
        <form @submit.prevent="finduser">
            <div class="form-group">
            <label class="mr-sm-2">How do you want to reset your password?</label> 
            <h5>
            <input
                    type="radio"
                    value="1"
                    name="reset_link"
                    id="email_link"
                    v-model="reset_link"                    
                />
                <label for="email_link">Via Email Link</label>
            </h5>
            <h5>
            <input
                    type="radio"
                    value="2"
                    name="reset_link"
                    id="phone_code"
                    v-model="reset_link"                    
                />
                <label for="phone_code">Via Phone Code</label>
            </h5>
            </div>
            <validate-field v-if="this.reset_link ==1"
                title="Please enter your registered email address."
                field="email"
                :validations="$v.email"
                placeholder="Enter Email address"
            />
            <validate-field v-if="this.reset_link ==2"
                title="Please enter your registered Phone."
                field="phone"
                :validations="$v.phone"
                placeholder="Enter Phone number"
            />
            <div class="text-center">
               <button type="submit" class="btn btn-success btn-block">Send</button>
            </div>
        </form>
        <!--<div class="new-account mt-3">
            <p class="mb-1">Not Received? </p>
            <a class="text-primary" href="#" @click="$router.go()">Resend</a>
        </div> -->
    </form-page>
</template>

<script>
    import formPage from '@app/components/FormPage.vue';
    import {required, email, minLength} from 'vuelidate/lib/validators';
    import validateField from '@app/components/ValidateField.vue';
    import axios from 'axios';
    import { API_BASE_URL } from './../config';

    import 'izitoast/dist/css/iziToast.min.css'
    import iZtoast from 'izitoast'

    const toast = {
        error: (message, title = 'Error') => {
            return iZtoast.error({
                title: title,
                message: message,
                position: 'bottomCenter'
            });
        },
        success: (message, title = 'Success') => {
            return iZtoast.success({
                title: title,
                message: message,
                position: 'bottomCenter'
            });
        }
    };

    export default {
       components: {validateField, formPage,toast},

        data() {
            return {
                isValidUser:false,
                addCode:false,
                email: '',
                phone: '',     
                reset_link: '',   
                user:{},             
            }
        },

        validations: {
            email: {required,email},   
            phone: {required},
        },

        methods: {
        chooseOption() {     
            },
        finduser() {
                this.$v.$touch();
                let vaildate_data = (this.reset_link==1) ? this.$v.email.$invalid : this.$v.phone.$invalid;
                 if (!vaildate_data) {
                    let formData = {
                            data: (this.reset_link==1) ? this.email : this.phone,
                            reset_link: this.reset_link,
                        }
                        axios.post(API_BASE_URL + '/search-user', formData)
                        .then((res) => {                            
                            this.user = res.data.response;
                            this.submit();
                        })
                        .catch((error) => {
                            console.log(error.response.data.error['data']);
                            if(error.response.data.error['data'])
                           toast.error(error.response.data.error['data']);
                           else
                           toast.error(error.response.data.message);
                        }).finally((error) => {
                           //loader.hide();
                        })               
                }
            },
            submit() {
                this.$v.$touch();
                console.log(this.user);
                 if (!this.$v.$invalid) {
                         let formData = {
                            reset_link: this.reset_link,
                           phone: this.user.phone,
                            email: this.user.email,
                        }
                        axios.post(API_BASE_URL + '/forgot-password', formData)
                        .then((res) => {
                            this.isValidUser = false;
                            toast.success(res.data.message);
                            if(this.reset_link==1)
                            this.$router.push('sign-in');
                           else
                            this.addCode = true;
                        })
                        .catch((error) => {
                            console.log(error.response.data.error['email']);
                            if(error.response.data.error['email'])
                           toast.error(error.response.data.error['email']);
                           else
                           toast.error(error.response.data.error);
                        }).finally((error) => {
                           //loader.hide();
                        })               
                }
            },
            VerifyCode() {
                this.$v.$touch();
                 if (!this.$v.$invalid) {
                    let formData = {
                            code: this.code,
                            phone: this.user.phone,
                            email: this.user.email,
                        }
                        axios.post(API_BASE_URL + '/resetpassword-code-verification', formData)
                        .then((res) => {
                            this.$router.push('reset-password/'+res.data.response);
                        })
                        .catch((error) => {
                            console.log(error.response.data.error['email']);
                            if(error.response.data.error['email'])
                           toast.error(error.response.data.error['email']);
                           else
                           toast.error(error.response.data.error);
                        }).finally((error) => {
                           loader.hide();
                        })               
                }
            },
        }
    }
</script>