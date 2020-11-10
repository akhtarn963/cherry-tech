<template>
    <form-page>
        <template #header>
            <h4 class="card-title">Reset password</h4>
        </template>

        <form @submit.prevent="submit">
            <validate-field
                title="Enter your registered email to send reset password link."
                field="email"
                :validations="$v.email"
                placeholder="hello@example.com"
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
                email: '',                
            }
        },

        validations: {
            email: {required, email},            
        },

        methods: {
            submit() {
                this.$v.$touch();
                 if (!this.$v.$invalid) {
                    let formData = {
                            email: this.email
                        }
                        axios.post(API_BASE_URL + '/forgot-password', formData)
                        .then((res) => {
                            toast.success('reset link sent to your email, Please check you email.');
                            this.$router.push('sign-in');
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
            }
        }
    }
</script>