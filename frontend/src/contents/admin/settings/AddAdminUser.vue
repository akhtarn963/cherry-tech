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
                            <validate-field title="user_name" field="user_name" :validations.sync="$v.form.user_name" class="col-xl-6" placeholder="john_123"/>
                            <validate-field type="password" title="Password" field="password" :validations="$v.form.password" :custom-errors="customErrors.password" class="col-xl-6" placeholder="Password"/>
                            <validate-field type="password" title="Confirm Password" field="c_password" :validations="$v.form.c_password" :custom-errors="customErrors.c_password" class="col-xl-6" placeholder="Confirm Password"/>
                            
                            <validate-field title="Status" field="status" :validations.sync="$v.form.status" class="col-xl-6">
                                <select
                                    v-model="$v.form.status.$model"
                                    id="status"
                                    class="form-control"
                                    name="status"
                                >
                                    <option value="">Select</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                    <option value="blocked">Blocked</option>
                                </select>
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
                 fullPage:false,   
                form: {
                    first_name: '',
                    last_name: '',
                    email: '',
                    user_name: '',
                    password:'',
                    c_password:'',
                    status:''
                },
                customErrors: {
                    password: {valid: 'Minimum of 8 characters, 1 Uppercase, 1 Lowercase, 1 Symbol, 1 Numeral'},
                    c_password: {sameAsPassword: 'Confirm Password is not same as password'}
                }
            }
        },

        validations: {
             form: {
                first_name: {required, minLength: minLength(4)},
                last_name: {required, minLength: minLength(4)},
                email: {required, email},
                user_name: {required, minLength: minLength(5)},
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
                status:{required}
             }
        },

        methods: {            
            submit() {
                this.$v.$touch();
                console.log(this.form);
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
                                axios.post(API_BASE_URL + '/add/sub-admin/user', this.form,{headers})
                                .then((res) => {
                                    toast.success(res.data.message);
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
                                }).finally((error) => {
                                loader.hide();
                                })
                    //this.$router.push('/admin/settings/user-added');
                }
            }
        }
    }
</script>