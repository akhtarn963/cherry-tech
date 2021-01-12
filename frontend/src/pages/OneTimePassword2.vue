<template>
    <form-page>
       <!-- <router-link to="sign-in" class="page-back text-muted">
            <span><i class="fa fa-angle-left"></i></span> Back
        </router-link> -->
        <h3 class="text-center">OTP Verify by Phone</h3>
        <p class="text-center" style="color:#fff;">We just sent you a verification code by text message to your registered mobile number.</p>
        <p class="text-center">Your OTP will expire in 10 minutes.</p>        
        <form @submit.prevent="submit" class="signin_validate p-3">
            <div class="form-group">                
                <input type="text" class="form-control text-center font-weight-bold" name="code" id="code" v-model="code">
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-success btn-block">Verify</button>
            </div>
        </form>
        <div class="new-account p-3 d-flex justify-content-between">
            <p>Didn't get a code? click <a href="#" class="text-primary" @click="resendCode()">Resend Code</a></p>
        </div>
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
        components: {validateField, formPage},

        data() {
            return {
                fullPage:false,
                code: '',
            }
        },

        validations: {
            code: {required},
        },
        methods: {
            submit() {
                this.$v.$touch();
                console.log(this.$session.get());
                if (!this.$v.$invalid) {
                     let formData = {
                            code: this.code,
                            phone: this.$session.get('phone'),
                            user_id: this.$session.get('user_id'),
                        }
                        console.log(formData);
                        axios.post(API_BASE_URL + '/verify-code', formData)
                        .then((res) => {
                            this.$session.set('phone_verified', 1);
                            this.$router.push('/dashboard/settings'); 
                             
                        })
                        .catch((error) => {
                           toast.error(error.response.data.error);
                        }).finally((error) => {
                           //loader.hide();
                        })    
                   
                }
            },
            resendCode(){
                this.code='';
                let formData = {
                            phone: this.$session.get('phone'),
                            user_id: this.$session.get('user_id'),
                        }
                axios.post(API_BASE_URL + '/resend-code',formData)
                        .then((res) => {
                            console.log(res);
                           toast.success(res.data.message);
                        })
                        .catch((error) => {
                           toast.error(error.response.data.error);
                        }).finally((error) => {
                           //loader.hide();
                        })    
            }
        }
    }
</script>
<style>
.iziToast.iziToast-color-red{
    background:red !important;
}
.iziToast>.iziToast-body .iziToast-message{
    color:#000 !important;
}
</style>