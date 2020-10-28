<template>
    <form-page>
        <template #header>
            <h4 class="card-title">Sign in</h4>
        </template>

        <form @submit.prevent="submit" class="signin_validate">
            <validate-field
                title="User Name"
                field="username"
                :validations="$v.username"
                placeholder="admin"
            />

            <validate-field
                type="password"
                title="Password"
                field="password"
                :custom-errors="customErrors.password"
                :validations="$v.password"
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
    </form-page>
</template>

<script>
    import formPage from '@app/components/FormPage.vue';
    import {required, email, minLength} from 'vuelidate/lib/validators';
    import validateField from '@app/components/ValidateField.vue';
    import axios from 'axios';
    import { API_BASE_URL } from './../../config';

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
                fullPage: false,
                username: '',
                password: '',
                customErrors: {
                    password: {required: 'Please provide a password'}
                }
            }
        },     
        validations: {
            username: {required},
            password: {required, minLength: minLength(5)},
        },
        beforeCreate: function () {
            console.log(this.$session.get('user_type'));
            if (this.$session.exists() && (this.$session.get('user_type')== 'super-admin' || this.$session.get('user_type')== 'admin')) {
                this.$router.push('/admin/home');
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
                            username: this.username,
                            password: this.password,
                        }
                        axios.post(API_BASE_URL + '/admin/login', formData)
                        .then((res) => {
                            this.$session.start();
                            this.$session.set('authtoken', res.data.response.token);
                            this.$session.set('name', res.data.response.data.first_name);
                            this.$session.set('user_type', res.data.response.data.user_type);
                            this.$router.push('/admin/home');
                        })
                        .catch((error) => {
                           toast.error(error.response.data.error);
                        }).finally((error) => {
                           loader.hide();
                        })               
                }
            },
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
