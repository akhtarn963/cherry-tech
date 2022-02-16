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
        <p class="text-center">Your OTP Code will expire in 10 minutes.</p>
        <form @submit.prevent="VerifyCode" class="signin_validate p-3">
            <div class="form-group">
                <!--<label>Your OTP Code</label>
                <input type="text" class="form-control text-center font-weight-bold" name="code" id="code" v-model="code" placeholder="Your OTP Code">-->
                <validate-field
                title=""
                field="code"
                :validations="$v.code"
                placeholder="Your OTP Code"
            >
            <input type="text" class="form-control text-center font-weight-bold" name="code" id="code" v-model="$v.code.$model"  placeholder="Your OTP Code">
            </validate-field>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-success btn-block">Verify</button>
            </div>
        </form>
        <!--<div class="new-account p-3">
            <p class="mb-1">Not Received? </p>
            <a class="text-primary" href="#" @click="$router.go()">Resend</a>
        </div> -->
    </form-page>
    <form-page v-else>
        <template #header>
            <h4 class="card-title">Reset Your Password</h4>
        </template>
        <form @submit.prevent="send" class="p-3">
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
                <label for="phone_code">Via Phone Number</label>
            </h5>
            </div>
            <validate-field v-if="this.reset_link ==1"
                field="email"
                :validations="$v.email"
                placeholder="Enter Email address"
            />
            <!--<validate-field v-if="this.reset_link ==2"
                field="phone"
                :validations="$v.phone"
                placeholder="Enter Phone number"
            /> -->
            <validate-field 
            v-if="this.reset_link ==2"
                title=""
                field="phone"               
                :validations="$v.phone"
                :custom-errors="customErrors.phone"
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
                    @update="phone_json_str = JSON.stringify($event)"
                />
            </validate-field>
            <div class="text-center">
               <button type="submit" :disabled="ClickSend" class="btn btn-success btn-block">Send</button>
            </div>
        </form>
        <!--<div class="new-account p-3">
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
                ClickSend:false,
                addCode:false,
                code:'',
                email: '',
                phone: '',     
                reset_link: '',   
                user:{},    
                national_number:'SG',   
                customErrors: {
                    phone: {valid_phone: 'Please enter a valid phone number'},
                },      
            }
        },

        validations: {
            email: {required,email},   
            phone: {
                required,
                valid_phone:function(model) {
                    if(this.phone_json_str){
                        let phone_json = JSON.parse(this.phone_json_str);
                        return phone_json.isValid
                    }
                    else{
                        return false;
                    }
                }
            },
             code: {required},
        },

        methods: {
            send() {
                this.$v.$touch();
                let vaildate_data = (this.reset_link==1) ? this.$v.email.$invalid : this.$v.phone.$invalid;
                if(this.reset_link==2){
                    let phone_json = JSON.parse(this.phone_json_str);
                    this.phone = phone_json.formatInternational;
                }
                if (!vaildate_data) {
                    this.ClickSend = true;
                    let formData = {
                        data: (this.reset_link==1) ? this.email : this.phone,
                        reset_link: this.reset_link,
                    }
                    axios.post(API_BASE_URL + '/forgot-password', formData)
                    .then((res) => {                            
                         this.user = res.data.response;
                        this.isValidUser = false;
                        toast.success(res.data.message);
                        if(this.reset_link==1)
                            this.$router.push('sign-in');
                        else
                            this.addCode = true;
                    })
                    .catch((error) => {
                        console.log(error.response.data.error['data']);
                        if(error.response.data.error['data']){
                            toast.error(error.response.data.error['data']);
                        }else{
                            toast.error(error.response.data.message);
                        }

                        // console.log(error.response.data.error['email']);
                        // if(error.response.data.error['email'])
                        //     toast.error(error.response.data.error['email']);
                        // else
                        //     toast.error(error.response.data.error);
                    }).finally((error) => {
                        this.ClickSend=false;
                        //loader.hide();
                    })
                }
            },
            VerifyCode() {
                this.$v.$touch();
                if (!this.$v.code.$invalid) {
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