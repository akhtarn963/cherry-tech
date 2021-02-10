<template>
    <form-page>
        <template #header>
            <h4 class="card-title">Sign up your company account</h4>
        </template>

        <form @submit.prevent="submit" name="myform" class="signup_validate p-3">
            <validate-field
                title="First Name"
                field="first_name"
                :validations="$v.first_name"
                placeholder="John"
            />

            <validate-field
                title="Last Name"
                field="last_name"
                :validations="$v.last_name"
                placeholder="Doe"
            />

            <validate-field
                title="Company Name"
                field="company_name"
                :validations="$v.company_name"
                placeholder="Company Name"
            />

            <!--<validate-field
                title="Company Registration No."
                field="company_reg_no"
                :validations="$v.company_reg_no"
                placeholder="Company Registration No."
            /> -->
            <validate-field
                title="Phone"
                field="phone"
                :custom-errors="customErrors.phone"
                :validations="$v.phone"
            >
                <vue-phone-number-input  
                    v-model="$v.phone.$model" 
                    name="phone" 
                    id="phone" 
                    :no-flags="true" 
                    :show-code-on-list="true"
                    size="lg"
                    :default-country-code="national_number"
                    :border-radius="15"
                    @update="phone_json = $event"
                />
            </validate-field>

            <validate-field
                title="Email"
                field="email"
                :validations="$v.email"
                :custom-errors="customErrors.email"
                placeholder="hello@example.com"
            />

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
                <button type="submit" class="btn btn-success btn-block">Sign up</button>
            </div>
        </form>
        <div class="new-account p-3">
            <p>Already have an account? <router-link class="text-primary" to="sign-in">Sign in</router-link>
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

    const validEmail = email => {
        if (!email.match(/^(([^<>()\]\\.,;:\s@"]+(\.[^<>()\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,24}))$/)) {
            return false;
        }
        return true;
    };
    export default {
        components: {validateField, formPage,toast},

        data() {
            return {
                phone_json: null,
                fullPage: false,
                first_name: '',
                last_name: '',
                company_name: '',
                //company_reg_no: '',
                phone: '',
                email: '',
                password: '',
                c_password: '',
                show_phone_error : false,
                customErrors: {
                    first_name: {required: 'Please enter your first name'},
                    last_name: {required: 'Please enter your last name'},
                    company_name: {required: 'Please enter company name'},
                    //company_reg_no: {required: 'Please enter company registration number'},
                    phone: {
                        valid_phone: 'Please enter a valid phone number',
                        already_exists: 'This phone number already exists'
                    },
                    email: {already_exists: 'This email already exists'},
                    password: {required: 'Please provide a password'},
                    password: {valid: 'Minimum of 8 characters, 1 Uppercase, 1 Lowercase, 1 Symbol, 1 Numeral'},
                    c_password: {sameAsPassword: 'Confirm Password is not same as password'}
                },
                national_number:'SG',
            }
        },

        validations: {
            first_name: {required},
            last_name: {required},
            company_name: {required},
            // company_reg_no: {required},
            phone: {
                required,
                valid_phone:function(model) {
                    if(this.phone_json){
                        return this.phone_json.isValid
                    }
                    else{
                        return false;
                    }
                },
                already_exists:function(value) {
                    return true; // will remove this line after testing is completed
                    if(this.phone_json == null || !this.phone_json.isValid){
                        return false;
                    }
                    return axios.post(API_BASE_URL + '/phone_already_exists', {phone : this.phone_json.formatInternational})
                    .then((res) => {
                        return res.data.success;
                    })
                    .catch((error) => {
                    }).finally((error) => {
                        console.log(error);
                        return false;
                    })
                }
            },
            email: {
                required, 
                email:function(value) {
                    return validEmail(value);
                },
                already_exists:function(value) {
                    console.log(this.email);
                    if(!validEmail(value)){
                        return false;
                    }

                    return axios.post(API_BASE_URL + '/email_already_exists', {email : value})
                    .then((res) => {
                        return res.data.success;
                    })
                    .catch((error) => {
                    }).finally((error) => {
                        console.log(error);
                        return false;
                    })
                }
            },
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
                        first_name: this.first_name,
                        last_name: this.last_name,
                        company_name: this.company_name,
                        // reg_no: this.company_reg_no,
                        phone: this.phone_json.formatInternational,
                        country_code: this.phone_json.countryCode,
                        email: this.email,
                        password: this.password,
                        confirm_password: this.c_password,
                    }
                    axios.post(API_BASE_URL + '/register/company', formData)
                    .then((res) => {
                        if(res.data.success== 1){
                            toast.success('Company Registered Successfully, Please check you email.');
                            this.$router.push('sign-up-msg');
                        }
                        else{
                            toast.error(res.data.message);
                        }
                    })
                    .catch((error) => {
                        if(error.response.data.error['confirm_password']){
                            console.log(error.response.data.error['confirm_password']);
                            toast.error(error.response.data.error['confirm_password']);
                        }
                        else if(error.response.data.error['email']){
                            console.log(error.response.data.error['email']);
                            toast.error(error.response.data.error['email']);
                        }
                        else{
                            toast.error(error.response.data.error);
                        }
                    }).finally((error) => {
                    loader.hide();
                    })
                }
            }
        }
    }
</script>