<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Add Time Slot</h4>
                </div>
                <div class="card-body">
                    <form @submit.prevent="submit" method="post" name="myform" class="personal_validate">
                        <div class="form-row">
                            <validate-field title="Time From" field="time_from" :validations.sync="$v.form.time_from" type="time" class="col-xl-6" placeholder="Time From"/> 
                            <validate-field title="Time To" field="time_to" :validations.sync="$v.form.time_to" type="time" class="col-xl-6" placeholder="Time To"/> 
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
                 fullPage:false,             
                form: {                    
                    time_from: '',
                    time_to:'',
                }
            }
        },

        validations: {
             form: {
                time_from: {required},
                time_to: {required},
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
                                axios.post(API_BASE_URL + '/add/timeslot', this.form,{headers})
                                .then((res) => {
                                    toast.success(res.data.response);
                                    this.$router.push('/admin/settings/time-slot');
                                })
                                .catch((error) => {
                                    console.log(error.response.data.error);
                                    if(error.response.data.error['time_from'])
                                        toast.error(error.response.data.error['time_from']);
                                    elseif(error.response.data.error['time_to'])
                                        toast.error(error.response.data.error['time_to']);
                                }).finally((error) => {
                                loader.hide();
                                })
                }
            }
        }
    }
</script>
