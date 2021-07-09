<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Currency Exchange Rate</h4>
                </div>
                <div class="card-body">
                    <form @submit.prevent="submit" method="post" name="myform" class="personal_validate">
                        <div class="form-row">
                            <!--<validate-field title="Field Name" field="name" :validations.sync="$v.form.name" class="form-group col-4" placeholder="Field Name"/>-->
                            <label class="label01 col-4">1</label>
                            <label class="label01 col-4">United States Dollar</label>

                        </div>

                        <div class="form-row">

                            <validate-field field="hkdvalue" :validations.sync="$v.form.hkdvalue" class="form-group col-4" placeholder="Enter HKD rate"/>  
                            <!--<label class="label01 form-group col-4">0.77</label>

                            <label class="label01 col-xl-4 col-lg-4 col-xxl-4">Hong Kong Dollar</label>-->
                            <label class="label02">Hong Kong Dollar</label>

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
                 rules:{},
                form: {                    
                    usdvalue:'',
                    usd:'',
                    hkdvalue:'',
                    hkd:'',
                }
            }
        },

        validations: {
             form: {
                usdvalue: {required},
                usd: {required},
                hkdvalue: {required},
                hkd: {required},
             }
        },
        mounted() {
            this.getRules()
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
                                axios.post(API_BASE_URL + '/add/rule', this.form,{headers})
                                .then((res) => {
                                    toast.success(res.data.response);
                                    //this.$router.push('/admin/settings/cards');
                                    this.getRules();
                                })
                                .catch((error) => {
                                    console.log(error.response.data.error);                                     
                                }).finally((error) => {
                                        //loader.hide();
                                })
                }
            },
            getRules() {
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
                return axios.get(API_BASE_URL + '/get/rules',
                {headers}).then((res) => {
                    this.rules = res.data.response;
                }).catch((error) => {

                }).finally((error) => {
                        loader.hide();
                    }) 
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
    padding-top: 50px;
    padding-left: 50px;
    font-size: x-large;
    color: white;
}

input#hkdvalue{
    background: white;
    color: black;
}

</style>
