<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">HKD To USD</h4>
                </div>
                <div class="card-body">
                    <form @submit.prevent="submit" method="post" name="myform" class="personal_validate">
                        <!-- <div class="form-row">
                            <label class="label01 col-4">1</label>
                            <label class="label01 col-4">Hong Kong Dollar</label>

                        </div> -->

                        <div class="form-row">
                            <label class="label02">1 HKD = </label>
                            <validate-field field="hkdvalue" :validations.sync="$v.form.hkdvalue" class="form-group col-3" placeholder="Enter USD rate"/>  
                            <label class="label02">USD</label>
                        </div>

                        <div class="form-row">

                            <div class="form-group">
                                <button class="btn btn-success pl-5 pr-5">Save</button>
                            </div>

                        </div>


                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">USD To HKD</h4>
                </div>
                <div class="card-body">
                    <form @submit.prevent="submit_1" method="post" name="myform_1" class="personal_validate">
                        <!-- <div class="form-row">
                            <label class="label01 col-4">1</label>
                            <label class="label01 col-4">United States Dollar</label>
                        </div> -->

                        <div class="form-row">
                            <label class="label02">1 USD = </label>
                            <validate-field field="hkdvalue1" :validations.sync="$v.form1.hkdvalue1" class="form-group col-3" placeholder="Enter HKD rate"/>  
                            <label class="label02">HKD</label>
                        </div>

                        <div class="form-row">

                            <div class="form-group">
                                <button class="btn btn-success pl-5 pr-5">Save</button>
                            </div>

                        </div>


                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">USDT To USD</h4>
                </div>
                <div class="card-body">
                    <form @submit.prevent="submit_2" method="post" name="myform_2" class="personal_validate">
                       <!--  <div class="form-row">
                            <label class="label01 col-4">1</label>
                            <label class="label01 col-4">USDT</label>
                        </div> -->

                        <div class="form-row">
                             <label class="label02">1 USDT = </label>
                            <validate-field field="hkdvalue2" :validations.sync="$v.form2.hkdvalue2" class="form-group col-3" placeholder="Enter USD rate"/>  
                            <label class="label02">USD</label>
                        </div>

                        <div class="form-row">

                            <div class="form-group">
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
    import iZtoast from 'izitoast';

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
                    hkdvalue:'',
                },
                form1: {                    
                    hkdvalue1:'',
                },
                form2: {                    
                    hkdvalue2:'',
                },
            }
        },

        validations: {
             form: {
                hkdvalue: {required},
             },
             form1: {
                hkdvalue1: {required},
             },
             form2: {
                hkdvalue2: {required},
             }
        },
        mounted() {
            this.getHkdToUsd();
            this.getUsdToHkd();
             this.getUsdtToUsd();
        },
        methods: {
             submit() {
                this.$v.$touch();
                console.log(this.form);
                if (!this.$v.$invalid) {
                                let headers = {
                                        Authorization: 'Bearer '+this.$session.get('authtoken'),
                                        Accept: 'application/json',
                                    }
                                axios.post(API_BASE_URL + '/update/exchange/rate', this.form,{headers})
                                .then((res) => {
                                    toast.success(res.data.message);
                                    this.getHkdToUsd();
                                })
                                .catch((error) => {
                                    console.log(error.response.data.error);                                     
                                }).finally((error) => {
                                        //loader.hide();
                                })
                }
            },
            getHkdToUsd() {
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
                return axios.get(API_BASE_URL + '/get/exchange/hkd-to-usd',
                {headers}).then((res) => {
                    this.form = res.data.response;
                }).catch((error) => {

                }).finally((error) => {
                        loader.hide();
                    }) 
            },
            getUsdToHkd() {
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
                return axios.get(API_BASE_URL + '/get/exchange/usd-to-hkd',
                {headers}).then((res) => {
                    this.form1 = res.data.response;
                    this.form1.hkdvalue1 = this.form1.hkdvalue;
                }).catch((error) => {

                }).finally((error) => {
                        loader.hide();
                    }) 
            },
            submit_1() {
                this.$v.$touch();
                console.log(this.form1);
                if (!this.$v.$invalid) {
                                let headers = {
                                        Authorization: 'Bearer '+this.$session.get('authtoken'),
                                        Accept: 'application/json',
                                    }
                                axios.post(API_BASE_URL + '/update/exchange/usd-to-hkd', this.form1,{headers})
                                .then((res) => {
                                    toast.success(res.data.message);
                                    this.getUsdToHkd();
                                })
                                .catch((error) => {
                                    console.log(error.response.data.error);                                     
                                }).finally((error) => {
                                        //loader.hide();
                                })
                }
            },
            getUsdtToUsd() {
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
                return axios.get(API_BASE_URL + '/get/exchange/usdt-to-usd',
                {headers}).then((res) => {
                    this.form2 = res.data.response;
                    this.form2.hkdvalue2 = this.form2.hkdvalue;
                }).catch((error) => {

                }).finally((error) => {
                        loader.hide();
                    }) 
            },
            submit_2() {
                this.$v.$touch();
                console.log(this.form2);
                if (!this.$v.$invalid) {
                                let headers = {
                                        Authorization: 'Bearer '+this.$session.get('authtoken'),
                                        Accept: 'application/json',
                                    }
                                axios.post(API_BASE_URL + '/update/exchange/usdt-to-usd', this.form2,{headers})
                                .then((res) => {
                                    toast.success(res.data.message);
                                    this.getUsdtToUsd();
                                })
                                .catch((error) => {
                                    console.log(error.response.data.error);                                     
                                }).finally((error) => {
                                        //loader.hide();
                                })
                }
            },
        }
    }
</script>

<style scoped>

.label01{
    padding-top: 10px;
    padding-left: 50px;
    color: white;
    font-size: x-large;
}

.label02{
    padding-top: 37px;
    /* padding-left: 50px; */
    font-size: x-large;
    color: white;
}

input#hkdvalue{
    background: white;
    color: black;
}

</style>
