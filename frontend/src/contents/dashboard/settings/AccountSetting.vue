<template>
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Account Settings</h4>
        </div>
        <div class="card-body">
        <div class="row">
                <div class="col-xl-12">
                    <div class="phone_verify1">
                        <h4 class="card-title mb-3">OTP</h4>
                            <div class="form-row align-items-center">
                                <div class="form-group col-xl-8">
                                   <input v-on:change="otp_code()" type="checkbox" name="is_otp" id="is_otp" v-model="is_otp" value="1"> <label class="otp_label" for="is_otp"> 2 Factor authentication for login</label>     
                                    <p style="font-size:14px;">This field will be auto save.</p>
                                     <p style="font-size:14px;">By Checking the above you will get a code on mobile and email to verify on every login.</p>
                                </div>
                            </div>
                    </div>
                </div>
               
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="phone_verify">
                        <h4 class="card-title mb-3">Email Address</h4>
                        <form @submit.prevent="submit" name="myform" class="email_validate">
                            <div class="form-row align-items-center">
                                <div class="form-group col-xl-6">
                                    <validate-field title="" field="email" :validations.sync="$v.email" />       
                                    <button class="btn btn-success mt-4">Reset</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-xl-12">
                    <div class="phone_verified">
                        <h5> <span><i class="fa fa-envelope"></i></span> {{emailData.email}}</h5>
                        <div class="verify">
                            <div v-if="emailData.is_email_verified == '1'" class="verified">
                                <span><i class="la la-check"></i></span>
                                <a href="#">Verified</a>
                            </div>
                            <div v-if="emailData.is_email_verified == '0'" class="not-verify">
                                <span><i class="la la-times"></i></span>
                                <a href="#">Not Verified</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="phone_verify">
                        <h4 class="card-title mb-3">Phone Number</h4>
                         <form @submit.prevent="submit1" name="myform1" class="pphone_validate">
                            <div class="form-row align-items-center">
                                <div class="form-group col-xl-6">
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
                                    <button class="btn btn-success mt-4">Reset</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-xl-12">
                    <div class="phone_verified">
                        <h5> <span><i class="fa fa-phone"></i></span> {{phoneData.phone}}</h5>
                        <div class="verify">
                            <div v-if="phoneData.is_phone_verified == '1'" class="verified">
                                <span><i class="la la-check"></i></span>
                                <a href="#">Verified</a>
                            </div>
                            <div v-if="phoneData.is_phone_verified == '0'" class="not-verify">
                                <span><i class="la la-times"></i></span>
                                <a href="#">Not Verified</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="phone_verify">
                        <h4 class="card-title mb-3">Change Password</h4>
                         <form @submit.prevent="submit2" name="myform2" class="password_validate">
                            <div class="form-row align-items-center">
                                <div class="form-group col-xl-6">
                                    <validate-field
                                        type="password"
                                        title="Old Password"
                                        field="old_password"
                                        :validations="$v.old_password"
                                        placeholder="Old Password"
                                    />
                                    <validate-field
                                        type="password"
                                        title="New Password"
                                        field="password"
                                        :validations="$v.password"
                                        :custom-errors="customErrors.password"
                                        placeholder="New Password"
                                    />
                                    <validate-field
                                        type="password"
                                        title="Confirm Password"
                                        field="c_password"
                                        :validations="$v.c_password"
                                        :custom-errors="customErrors.c_password"
                                        placeholder="Confirm Password"
                                    />
                                    <button class="btn btn-success mt-4">Reset</button>
                                </div>
                            </div>
                        </form>
                      
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</template>

<script>
    import app from '@app/App.vue';
    import validateField from '@app/components/ValidateField.vue';
    import {required, email, minLength, sameAs} from 'vuelidate/lib/validators';
    import axios from 'axios';
    import { API_BASE_URL } from './../../../config';
    import 'izitoast/dist/css/iziToast.min.css'
    import iZtoast from 'izitoast'

    const toast = {
        error: (message, title = 'Error') => {
            return iZtoast.error({
                title: title,
                message: message,
                position: 'topRight',
                backgroundColor: '#FF788E',
                messageColor: '#FFF',
            });
        },
        success: (message, title = 'Success') => {
            return iZtoast.success({
                title: title,
                message: message,
                position: 'topRight',
                backgroundColor: '#63b43e',
                messageColor: '#FFF',
            });
        }
    };

    export default {
        extends: app,
        components: {validateField},

        data() {
            return {
                is_otp:true,
                emailData:{
                },
                phoneData:{
                },
                email: this.$session.get('email'),
                phone: this.$session.get('phone'),
                national_number: this.$session.get('country_code'),
                old_password: '',
                password: '',
                c_password: '',
                phone_json: null,
                customErrors: {
                    phone: {
                        valid_phone: 'Please enter a valid phone number',
                        already_exists: 'This phone number already exists'
                    },
                    password: {valid: 'Minimum of 8 characters, 1 Uppercase, 1 Lowercase, 1 Symbol, 1 Numeral'},
                    c_password: {sameAsPassword: 'Confirm Password is not same as password'}
                }
               
            }
        },

        validations: {
            is_otp:{},
            email: {},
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
                    return axios.post(API_BASE_URL + '/phone_already_exists', {phone : this.phone_json.formatInternational, user_id:this.$session.get('user_id')})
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
            old_password: {required},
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
        mounted() {
            this.EditRecord()
        },
        methods: {   

             EditRecord(){
                let userID = this.$session.get('ref_model_id');               
                let headers = {
                    Authorization: 'Bearer '+this.$session.get('authtoken'),
                    Accept: 'application/json',
                }
                //console.log(headers);
                let API_URL = '';
                if(this.$session.get('user_type')=='company'){
                    API_URL = API_BASE_URL + '/get/company/customer/profile';
                }else{
                    API_URL = API_BASE_URL + '/get/individual/customer/profile';
                }
                return axios.get(API_URL,{headers})
                .then((res) => {
                    this.emailData = {
                        email: res.data.response.email,
                        is_email_verified: res.data.response.is_verified
                    };
                    this.phoneData = {
                        phone: (this.$session.get('user_type')=='company') ? res.data.response.company_phone : res.data.response.phone,
                        is_phone_verified: res.data.response.is_phone_verified
                    };      
                    this.is_otp = (res.data.response.is_otp == 1) ? true : false;   
                    console.log(this.is_otp);              
                }).catch((error) => {

                }).finally((error) => {
                    // loader.hide();
                }) 
            },    

            submit() {
                this.$v.$touch();
                console.log("update email");
                console.log(this.$v.email.$invalid);
                if (!this.$v.email.$invalid) {
                     let userID = this.$session.get('ref_model_id');
                    let loader = this.$loading.show({
                        // Optional parameters
                        container: this.fullPage ? null : this.$refs.formContainer,
                        canCancel: false,
                        onCancel: this.onCancel,
                         color: '#342C58',
                        });
                let headers = {
                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                            Accept: 'application/json',
                        }
                //console.log(headers);
                return axios.post(API_BASE_URL + '/reset/customer/email',
                        {email:this.email},
                        {headers}
                        ).then((res) => {
                            console.log(res.data.response);
                            this.$session.set('email', this.email);
                            toast.success(res.data.message);
                        }).catch((error) => {
                               toast.error(error.response.data.error['email']);
                        }).finally((error) => {
                                loader.hide();
                            }) 
                }
            },
            submit1() {
                this.$v.phone.$touch();
               
                if (!this.$v.phone.$invalid) {
                    let userID = this.$session.get('ref_model_id');
                    let loader = this.$loading.show({
                        // Optional parameters
                        container: this.fullPage ? null : this.$refs.formContainer,
                        canCancel: false,
                        onCancel: this.onCancel,
                        color: '#342C58',
                    });
                    let headers = {
                        Authorization: 'Bearer '+this.$session.get('authtoken'),
                        Accept: 'application/json',
                    }
                
                
                    return axios.post(API_BASE_URL + '/reset/customer/phone',
                    {phone:this.phone_json.formatInternational,country_code:this.phone_json.countryCode},
                    {headers}
                    ).then((res) => {
                        console.log(res.data.response);
                        this.$session.set('phone', this.phone_json.formattedNumber);
                        this.$session.set('country_code', this.phone_json.countryCode);
                        toast.success(res.data.message);
                        this.$router.push('/otp-2');
                    }).catch((error) => {
                        toast.error(error.response.data.error['phone']);
                    }).finally((error) => {
                        loader.hide();
                    })
                }
            },
            submit2() {
                this.$v.$touch();
                console.log(this.$v);
                if (!this.$v.old_password.$invalid && !this.$v.password.$invalid) {
                    let userID = this.$session.get('ref_model_id');
                    let loader = this.$loading.show({
                        // Optional parameters
                        container: this.fullPage ? null : this.$refs.formContainer,
                        canCancel: false,
                        onCancel: this.onCancel,
                        color: '#342C58',
                    });
                    let headers = {
                        Authorization: 'Bearer '+this.$session.get('authtoken'),
                        Accept: 'application/json',
                    }
                    //console.log(headers);
                    return axios.post(API_BASE_URL + '/reset/customer/password',
                    {
                        old_password:this.old_password,
                        password:this.password,
                        confirm_password:this.c_password,
                    },
                    {headers}
                    ).then((res) => {
                        console.log(res.data.response);
                        toast.success(res.data.message);
                        this.$session.destroy();
                        this.$router.push('/');
                    }).catch((error) => {
                        if(error.response.data.error['confirm_password'])
                            toast.error(error.response.data.error['confirm_password']);
                        else if(error.response.data.error['password'])
                            toast.error(error.response.data.error['password']);
                        else
                            toast.error(error.response.data.error);
                    }).finally((error) => {
                        loader.hide();
                    }) 
                }
            },
            otp_code(){

                let userID = this.$session.get('ref_model_id');
                let headers = {
                    Authorization: 'Bearer '+this.$session.get('authtoken'),
                    Accept: 'application/json',
                }
                let otp_data = (this.is_otp) ? 1 : 0;
                return axios.post(API_BASE_URL + '/reset/user/otp',
                {is_otp:otp_data},
                {headers}
                ).then((res) => {
                    console.log(res.data.response);
                    toast.success(res.data.response);
                }).catch((error) => {
                    toast.error(error.response.data.error);
                }).finally((error) => {
                    //loader.hide();
                }) 
            }
        }
    }
</script>
<style>
#is_otp{
    width:20px;
    min-height:20px;
    float:left;
}
.otp_label{
    margin-left: 10px;
}
</style>
