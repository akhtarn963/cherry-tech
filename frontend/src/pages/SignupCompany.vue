<template>
    <form-page>
        <template #header>
            <h4 class="card-title">Sign up your company account</h4>
        </template>

        <form @submit.prevent="submit" name="myform" class="signup_validate">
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
            <div class="form-group">
            <label class="mr-sm-2">Phone</label>
             <vue-phone-number-input 
                v-model="phone" 
                name="phone" 
                id="phone" 
                :no-flags="true" 
                :show-code-on-list="true"
                size="lg"
                :default-country-code="national_number"
                :border-radius="15"
                @update="results = JSON.stringify($event)"
                />   
                <label for="phone" class="error" v-if="show_phone_error" >This field is required </label>    
        </div>

            <validate-field
                title="Email"
                field="email"
                :validations="$v.email"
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
        <div class="new-account mt-3">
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

    export default {
        components: {validateField, formPage,toast},

        data() {
            return {
                results: null,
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
                    password: {required: 'Please provide a password'},
                    password: {valid: 'Minimum of 8 characters, 1 Uppercase, 1 Lowercase, 1 Special, 1 Numeral'},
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
            phone: {required},
            email: {required, email},
            password: {
                required, 
                // minLength: minLength(5),
                valid: function(value) {
                    const containsUppercase = /[A-Z]/.test(value)
                    const containsLowercase = /[a-z]/.test(value)
                    const containsNumber = /[0-9]/.test(value)
                    const containsSpecial = /[#?!@$%^&*-]/.test(value)
                    return containsUppercase && containsLowercase && containsNumber && containsSpecial
                }
            },
            c_password: {required, sameAsPassword: sameAs('password')},
        },

        methods: {
            submit() {
                let result1 = JSON.parse(this.results);
            
                if(result1.formatInternational){
                    this.show_phone_error = false;
                }
                else{
                    this.show_phone_error = true;
                }
                this.$v.$touch();
                if (!this.$v.$invalid) {
                    let loader = this.$loading.show({
                        // Optional parameters
                        container: this.fullPage ? null : this.$refs.formContainer,
                        canCancel: false,
                        onCancel: this.onCancel,
                        color: '#342C58',
                    });
                    if(!result1.isValid){
                        toast.error("Invalid phone number");
                        loader.hide();
                        return false;
                    }
                    let formData = {
                            first_name: this.first_name,
                            last_name: this.last_name,
                            company_name: this.company_name,
                            // reg_no: this.company_reg_no,
                            phone: result1.formatInternational,
                            country_code:result1.countryCode,
                            email: this.email,
                            password: this.password,
                            confirm_password: this.c_password,
                        }
                        axios.post(API_BASE_URL + '/register/company', formData)
                        .then((res) => {
                            toast.success('Company Registered Successfully, Please check you email.');
                            this.$router.push('sign-up-msg');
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