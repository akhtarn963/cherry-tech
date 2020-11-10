<template>
    <form-page>
        <template #header>
            <h4 class="card-title">Reset your password</h4>
        </template>

        <form @submit.prevent="submit" name="myform" class="signup_validate">
            <validate-field
                type="password"
                title="Password"
                field="password"
                :custom-errors="customErrors.password"
                :validations="$v.password"
            />
            <validate-field
                type="password"
                title="Confirm Password"
                field="c_password"
                :custom-errors="customErrors.c_password"
                :validations="$v.c_password"
            />

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success btn-block">Submit</button>
            </div>
        </form>
        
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
                password: '',
                c_password: '',
            }
        },

        validations: {
            password: {required, minLength: minLength(5)},
            c_password: {required, minLength: minLength(5)},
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
                     let link = this.$route.params.link;
                    let formData = {
                            password: this.password,
                            c_password: this.c_password,
                            link: link,
                        }
                        axios.post(API_BASE_URL + '/reset/password', formData)
                        .then((res) => {
                            toast.success('Your password has been updated.');
                            this.$router.push('sign-in');
                        })
                        .catch((error) => {
                            console.log(error.response.data.error['confirm_password']);
                            if(error.response.data.error['confirm_password'])
                           toast.error(error.response.data.error['confirm_password']);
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