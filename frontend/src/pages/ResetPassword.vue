<template>
    <form-page>
        <template #header>
            <h4 class="card-title" v-if="link_expired">Reset Password</h4>
            <h4 class="card-title" v-else>Choose A New Password</h4>
        </template>
        <div v-if="link_expired">The link you accessed has expired, please request again!</div>
        <form v-else @submit.prevent="submit" name="myform" class="signup_validate">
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
        <div class="new-account mt-3">
            <p>
                Go back to <router-link class="text-primary" to="/sign-in">Sign in</router-link> ?
            </p>
        </div>
    </form-page>
</template>

<script>
    import formPage from '@app/components/FormPage.vue';
    import {required, email, minLength, sameAs} from 'vuelidate/lib/validators';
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
                customErrors: {
                    password: {valid: 'Minimum of 8 characters, 1 Uppercase, 1 Lowercase, 1 Symbol, 1 Numeral'},
                    c_password: {sameAsPassword: 'Confirm Password is not same as password'}
                },
                link_expired: false,
            }
        },

        validations: {
            password: {
                required, 
                valid: function(value) {
                    const minLength = value.toString().length
                    const containsUppercase = /[A-Z]/.test(value)
                    const containsLowercase = /[a-z]/.test(value)
                    const containsNumber = /[0-9]/.test(value)
                    const containsSpecial = /[#?!@$%^&*_`,{[}.()/<>?;'\\:"|+=~-]/.test(value)
                    return (minLength >= 8) && containsUppercase && containsLowercase && containsNumber && containsSpecial
                }
            },
            c_password: {required, sameAsPassword: sameAs('password')},
        },
        mounted(){
            let link = atob(this.$route.params.link);
            // console.log(link);
            var link_parts = link.split('|')
            console.log("diff", Math.floor(Date.now() / 1000) - link_parts[1]);
            if((Math.floor(Date.now() / 1000) - link_parts[1]) > 86400){
                this.link_expired = true;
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
                    let link = this.$route.params.link;
                    let formData = {
                        password: this.password,
                        c_password: this.c_password,
                        link: link,
                    }
                    axios.post(API_BASE_URL + '/reset/password', formData)
                    .then((res) => {
                        toast.success('Your password has been updated.');
                        this.$router.push('/sign-in');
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