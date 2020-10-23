<template>
    <content-body>
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-xxl-12">
                <div class="card">
                    <div class="card-header border-0 py-0">
                        <h4 class="card-title">Edit User</h4>
                    </div>
                   <div class="card-body">
                    <form @submit.prevent="submit" name="myform" class="personal_validate">
                        <div class="form-row">
                            <validate-field title="First Name" field="first_name" :validations.sync="$v.user.first_name" class="col-xl-6"/> 
                             <validate-field title="Last Name" field="last_name" :validations.sync="$v.user.last_name" class="col-xl-6"/>
                            <validate-field title="Email" field="email" :validations.sync="$v.user.email" type="email" class="col-xl-6"/>
                            <validate-field title="Phone" field="phone" :validations.sync="$v.user.phone" class="col-xl-6"/>
                            <validate-field title="Status" field="status" :validations.sync="$v.user.status" class="col-xl-6">
                                <select
                                    v-model="$v.user.status.$model"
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
                                <button class="btn btn-success pl-5 pr-5">Update</button>
                            </div>
                        </div>
                    </form>
                </div>
                </div>
            </div>
        </div>
    </content-body>
</template>

<script>
    import contentBody from '@app/components/dashboard/ContentBody.vue';
    import app from '@app/App.vue';
    import validateField from '@app/components/ValidateField.vue';
    import {required, email, minLength} from 'vuelidate/lib/validators';
    import axios from 'axios';
    import { API_BASE_URL } from './../../config';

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
        components: {contentBody,validateField},

        data() {
            return {
                user:{}
            }
        },

        validations: {
            user:{
                first_name: {required, minLength: minLength(4)},
                last_name: {required, minLength: minLength(4)},
                email: {required, email},
                phone: {required},
                status: {required},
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
                //console.log(headers);
                return axios.post(API_BASE_URL + '/update/user/'+this.user.id,
                        this.user,
                        {headers}
                        ).then((res) => {
                            console.log(res.data.response);
                            toast.success(res.data.response);
                            this.$router.push('/admin/accounts');
                        }).catch((error) => {
                               // toast.error(error.response.data.error);
                        }).finally((error) => {
                                loader.hide();
                            }) 
                    //this.$router.push('/admin/account-updated');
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
                    this.user = res.data.response;
                }).catch((error) => {
                        //toast.error(error.response.data.error);
                }).finally((error) => {
                        loader.hide();
                    }) 
            }
        }
    }
</script>
<style>

</style>