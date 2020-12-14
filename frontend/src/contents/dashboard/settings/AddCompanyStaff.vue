<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Add Company Staff</h4>
                </div>
                <div class="card-body">
                    <form @submit.prevent="submit" name="myform" class="personal_validate">
                    <!-- for individal -->
                        <div class="form-row" v-if="this.$session.get('user_type')=='company'">
                            <validate-field title="First Name" field="first_name" :validations.sync="$v.form.first_name" class="col-xl-6"/> 
                            <validate-field title="Last Name" field="last_name" :validations.sync="$v.form.last_name" class="col-xl-6" />
                            <validate-field title="Email" field="email" :validations.sync="$v.form.email" class="col-xl-6"/>
                            <validate-field title="Phone" field="phone" :validations.sync="$v.form.phone" class="col-xl-6">
                               <vue-phone-number-input 
                                    v-model="$v.form.phone.$model"
                                    name="phone" 
                                    id="phone" 
                                    :no-flags="true" 
                                    :show-code-on-list="true"
                                    :default-country-code="national_number"
                                    size="lg"
                                    :preferred-countries="['SG', 'PK']"
                                    :border-radius="15"
                                    @update="results = JSON.stringify($event)"
                                />          
                            </validate-field>
                            <div class="form-group col-12">
                                <button class="btn btn-success pl-5 pr-5">Save</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</template>

<script>
    import app from '@app/App.vue';
    import validateField from '@app/components/ValidateField.vue';
    import {required, email, minLength} from 'vuelidate/lib/validators';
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
                national_number:'',
                form:{
                    first_name:'',
                    last_name:'',
                    email:'',
                    phone:''
                },
            }
        },
        validations: {        
            form:{
                first_name: {required},
                last_name: {required},
                email: {required},
                phone: {required},
            }
        },
        computed: {
            isDisable(val) {
                return (val) ? 1 : 0;
            }
        },
        mounted() {
        },
        methods: {
            submit() {
                this.$v.$touch();
                console.log(this.$v);
                if (!this.$v.$invalid) {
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
                    let API_URL = '';
                    let result1 = JSON.parse(this.results);
                    if(!result1.isValid){
                        toast.error("Invalid phone number");
                        loader.hide();
                        return false;
                    }
                    this.form.country_code = result1.countryCode;
                    this.form.phone = result1.formattedNumber;
                    API_URL = API_BASE_URL + '/create/company-staff';
                    
                    return axios.post(API_URL, this.form,{headers})
                    .then((res) => {
                        toast.success(res.data.response);
                        this.$router.push('/dashboard/settings/company-staff');
                    }).catch((error) => {
                    if(error.response.data.error['first_name'])
                        toast.error(error.response.data.error['first_name']);
                    else if(error.response.data.error['last_name'])
                        toast.error(error.response.data.error['last_name']);
                    else if(error.response.data.error['email'])
                        toast.error(error.response.data.error['email']);
                    else if(error.response.data.error['phone'])
                        toast.error(error.response.data.error['phone']);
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
<style>
.vdp-datepicker__calendar {
    position: absolute;
    z-index: 100;
    background: #3e3177 !important;
    width: 300px;
    border: 1px solid #ccc;
    color: #FFF !important;
}
.vdp-datepicker__calendar header .prev:not(.disabled):hover, .vdp-datepicker__calendar header .next:not(.disabled):hover, .vdp-datepicker__calendar header .up:not(.disabled):hover {
    background: #342c58 !important;
}
.vdp-datepicker__calendar .cell.selected {
    background: #342c58 !important;
}
.day:hover{
     border: 1px solid #342c58 !important;
}
</style>