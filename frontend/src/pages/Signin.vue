<template>
    <form-page>
        <template #header>
            <h4 class="card-title">Sign in</h4>
        </template>

        <form @submit.prevent="submit" class="signin_validate p-3">
            <validate-field
                title="Email or Mobile No."
                field="email"
                :validations="$v.email"
                placeholder="Email or Mobile No."
            />

            <validate-field
                type="password"
                title="Password"
                field="password"
                :custom-errors="customErrors.password"
                :validations="$v.password"
                placeholder="Password"
            />

            <div class="form-row d-flex justify-content-between mt-4 mb-2">
                <div class="form-group mb-0">
                    <label class="toggle">
                        <input class="toggle-checkbox" type="checkbox">
                        <div class="toggle-switch"></div>
                        <span class="toggle-label">Remember me</span>
                    </label>
                </div>
                <div class="form-group mb-0">
                    <router-link to="reset">Forgot Password?</router-link>
                </div>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-success btn-block">Sign in</button>
            </div>
        </form>
        <div class="new-account p-3">
            <p>Don't have an account? <router-link class="text-primary" to="sign-up">Sign
                up</router-link></p>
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
                email: '',
                password: '',
                customErrors: {
                    password: {required: 'Please provide a password'}
                }
            }
        },

        validations: {
            email: {required},
            password: {required},
        },
        beforeCreate: function () {
            console.log(this.$session.get('phone_verified'));
           if (this.$session.exists() && this.$session.get('phone_verified')==1 && (this.$session.get('user_type')== 'individual' || this.$session.get('user_type')== 'staff' || this.$session.get('user_type')== 'company')) {
                this.$router.push('/dashboard/settings');
            }           
        },
        methods: {
            submit() {
                this.$v.$touch();

                if (!this.$v.$invalid) {
                    let loader = this.$loading.show({
                        // Optional parameters
                        container: this.fullPage ? null : this.$refs.formContainer,
                        canCancel: false,
                        onCancel: this.onCancel,
                          color: '#342C58',
                        });
                     let formData = {
                            email: this.email,
                            password: this.password,
                        }
                        axios.post(API_BASE_URL + '/login', formData)
                        .then((res) => {
                            if(res.data.status==1){
                                this.$session.start();
                                this.$session.set('user_type', res.data.response.data.user_type);
                                this.$session.set('authtoken', res.data.response.token);
                                if(res.data.response.data.user_type=='individual'){
                                    this.$session.set('phone', res.data.response.data.phone);
                                }else{
                                    this.$session.set('phone', res.data.response.data.company_phone);
                                }                                
                                this.$session.set('user_id', res.data.response.data.id);
                                this.$session.set('country_code', res.data.response.data.country_code);
                                this.$session.set('phone_verified', res.data.response.data.is_phone_verified); 
                                this.$session.set('name', res.data.response.data.first_name);
                                this.$session.set('email', res.data.response.data.email);
                                this.$session.set('is_otp', res.data.response.data.is_otp);
                                
                                if(res.data.response.data.is_otp==1){
                                    this.$router.push('otp-2'); 
                                }else{                                                                                                
                                    this.$router.push('/dashboard/settings'); 
                                }
                            }else{
                                toast.error(res.data.message);
                            }                             
                        })
                        .catch((error) => {
                           toast.error(error.response.data.message);
                        }).finally((error) => {
                           loader.hide();
                        })    
                   
                }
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