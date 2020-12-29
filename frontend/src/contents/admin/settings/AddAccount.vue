<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Add User</h4>
                </div>
                <div class="card-body">
                    <form @submit.prevent="submit" method="post" name="myform" class="personal_validate">
                        <div class="form-row">
                            <validate-field title="First Name" field="first_name" :validations.sync="$v.form.first_name" class="col-xl-6" placeholder="John"/> 
                            <validate-field title="Last Name" field="last_name" :validations.sync="$v.form.last_name" class="col-xl-6" placeholder="Doe"/>
                            <validate-field title="Email" field="email" :validations.sync="$v.form.email" class="col-xl-6" placeholder="john@test.com"/>
                            <validate-field title="Phone" field="phone" :validations.sync="$v.form.phone" class="col-xl-6" :custom-errors="customErrors.phone">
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
                        </div>
                            <validate-field
                                title="Choose User Type"
                                field="user_type"
                                :validations.sync="$v.form.user_type"
                                class="col-xl-6"
                            >
                                <select
                                    v-model="$v.form.user_type.$model"
                                    id="user_type"
                                    class="form-control"
                                    name="user_type"
                                    @change="getCompanyUsers"
                                >
                                    <option value="">Select</option>
                                    <option value="individual">Individual</option>
                                    <option value="company">Company</option>
                                </select>
                            </validate-field>

                                <validate-field v-if="is_staff"
                                    title="Company"
                                    field="user_id"
                                    :validations.sync="$v.form.user_id"
                                    class="col-xl-6"
                                    :custom-errors="customErrors.phone"
                                >
                                    <v-select
                                        v-model="$v.form.user_id.$model"
                                        label="first_name"
                                        :options="users"
                                        class="form-control "
                                    ></v-select>
                                </validate-field>

                            <div class="form-group col-12">
                                <button class="btn btn-success pl-5 pr-5">Save</button>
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
    import {required, email, minLength, requiredIf} from 'vuelidate/lib/validators';
    import axios from 'axios';
    import { API_BASE_URL } from './../../../config';
    import 'izitoast/dist/css/iziToast.min.css'
    import iZtoast from 'izitoast'

    const valid_phone = () => {
        let result1 = JSON.parse(this.results);
        return result1.formatInternational;
    };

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

    // const valid_phone = false;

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
                    phone:'',
                    user_type:'',
                    user_id:'',
                },
                customErrors: {
                    phone: {valid_phone: 'Please enter a valid phone number'},
                },
                is_staff:false,
                users:[]
            }
        },
        
        validations: {
            form:{
                first_name: {required},
                last_name: {required},
                email: {required,email},
                phone: {required},
                user_type:{required},
                user_id: {
                    required: requiredIf(function(model) {
                        console.log("model", model);
                        if(model.user_type == 'company'){
                            return true;
                        }
                        else{
                            return false;
                        }
                    })
                }
            }
        },
        mounted() {
            this.getCompanyUsers();
        },
        methods: {
            getCompanyUsers() {
                this.is_staff = false;
                if(this.form.user_type == 'individual' || this.form.user_type == ''){
                    return;
                }
                this.is_staff = true;
                let loader = this.$loading.show({
                    // Optional parameters
                    container: this.fullPage ? null : this.$refs.formContainer,
                    canCancel: false,
                    onCancel: this.onCancel,
                    color: "#342C58",
                });
                let headers = {
                    Authorization: "Bearer " + this.$session.get("authtoken"),
                    Accept: "application/json",
                };
                //console.log(headers);
                return axios.get(API_BASE_URL + '/get/users/dropdownmenu?user_type=company', {headers})
                .then((res) => {
                    this.users = res.data.response;
                    //(this.options).push({id: 212, card_no: "5432 8765 9876 1232", new: 1});
                })
                .catch((error) => {})
                .finally((error) => {
                    loader.hide();
                });
            },
            submit() {
                this.$v.$touch();
                console.log(this.form);
                let result1 = JSON.parse(this.results);
            
                if(!result1.formatInternational){
                    toast.error("Invalid phone number");
                    this.$v.$invalid = true;
                }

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

                    axios.post(API_BASE_URL + '/create/company-staff', this.form,{headers})
                    .then((res) => {
                        toast.success(res.data.response);
                        this.$router.push('/admin/settings');
                    })
                    .catch((error) => {
                        console.log(error.response.data.error['confirm_password']);
                        if(error.response.data.error['confirm_password'])
                            toast.error(error.response.data.error['confirm_password']);
                        elseif(error.response.data.error['email'])
                            toast.error(error.response.data.error['email']);
                        elseif(error.response.data.error['user_name'])
                            toast.error(error.response.data.error['user_name']);
                    })
                    .finally((error) => {
                        loader.hide();
                    })
                    //this.$router.push('/admin/settings/user-added');
                }
            }
        }
    }
</script>