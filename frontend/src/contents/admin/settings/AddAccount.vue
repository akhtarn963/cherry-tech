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
                            <div class="col-xl-6">
                                <input type="checkbox" name="is_staff" id="is_staff" class="form-control" v-model="is_staff">
                                <label class="is_staff_label" for="is_staff"> Is Company Card Holder ?</label>
                            </div>
                            <div v-if="is_staff">
                                <validate-field
                                    title="Company"
                                    field="user_id"
                                    :validations.sync="$v.form.user_id"
                                    class="col-xl-6"
                                >
                                    <v-select
                                        v-model="$v.form.user_id.$model"
                                        label="first_name"
                                        :options="users"
                                        class="form-control "
                                    ></v-select>
                                </validate-field>
                            </div>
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
    import {required, email, minLength} from 'vuelidate/lib/validators';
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
                    user_id:''
                },
                customErrors: {
                    phone: {valid: 'Please enter a valid phone number'},
                },
                is_staff:false,
                users:[]
            }
        },

        validations: {
            form:{
                first_name: {required},
                last_name: {required},
                email: {required},
                phone: {required,
                    valid : false
                },
                user_id: {required},
            }
        },
        mounted() {
            this.getCompanyUsers();
        },
        methods: {
            // valid_phone() {
            //     let result1 = JSON.parse(this.results);
            //     return result1.formatInternational;
            // },
            getCompanyUsers() {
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
                // let result1 = JSON.parse(this.results);
            
                // if(result1.formatInternational){
                //     this.$v.$invalid = true;
                //     this.customErrors.phone;
                // }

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