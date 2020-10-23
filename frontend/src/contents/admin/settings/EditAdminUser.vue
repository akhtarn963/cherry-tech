<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit User</h4>
                </div>
                <div class="card-body">
                    <form @submit.prevent="submit" method="post" name="myform" class="personal_validate">
                        <div class="form-row">
                            <validate-field title="First Name" field="first_name" :validations.sync="$v.form.first_name" class="col-xl-6" placeholder="John"/> 
                            <validate-field title="Last Name" field="last_name" :validations.sync="$v.form.last_name" class="col-xl-6" placeholder="Doe"/>
                            <validate-field title="Email" field="email" :validations.sync="$v.form.email" class="col-xl-6" placeholder="john@test.com"/>
                            <validate-field title="Username" field="user_name" :validations.sync="$v.form.user_name" class="col-xl-6" placeholder="john_123"/>                            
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
                 form: {}
            }
        },

        validations: {
             form: {
                first_name: {required, minLength: minLength(4)},
                last_name: {required, minLength: minLength(4)},
                email: {required, email},
                user_name: {required, minLength: minLength(5)},
                status: {required}
             }
        },
        mounted() {
            this.EditRecord()
        },
        beforeCreate: function () {
            if (!this.$session.exists()) {
            this.$router.push('/admin/sign-in');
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
                let headers = {
                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                            Accept: 'application/json',
                        }

                return axios.post(API_BASE_URL + '/update/user/'+this.form.id,
                        this.form,
                        {headers}
                        ).then((res) => {
                            console.log(res.data.response);
                            toast.success(res.data.response);
                            this.$router.push('/admin/settings');
                        }).catch((error) => {
                               // toast.error(error.response.data.error);
                        }).finally((error) => {
                                loader.hide();
                            }) 

                }
            },
            EditRecord(){
                let userID = this.$route.params.id;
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
                return axios.get(API_BASE_URL + '/get/user/'+userID,
                {headers}).then((res) => {
                    this.form = res.data.response;
                }).catch((error) => {
                        //toast.error(error.response.data.error);
                }).finally((error) => {
                        loader.hide();
                    }) 
            }
        }
    }
</script>