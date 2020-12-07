<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Edit Card</h4>
                </div>
                <div class="card-body">
                    <form @submit.prevent="submit" method="post" name="myform" class="personal_validate">
                        <div class="form-row">
                            <div class="form-group col-xl-6">
                                <label class="mr-sm-2">Card Number</label> 
                                <input-mask id="card_no" type="text" name="card_no" v-model="form.card_no" placeholder="16 digitMmaster Card" mask="9999 9999 9999 9999" class="form-control" required></input-mask>
                            </div> 
                            <!--<validate-field title="Card Number" field="card_no" :validations.sync="$v.form.card_no" type="number" class="col-xl-6" placeholder="16 digitMmaster Card"/> 
                            <validate-field title="CVV Number" field="cvv_no" :validations.sync="$v.form.cvv_no" type="number" class="col-xl-6" placeholder="4 digit number"/> -->
                            <!--<validate-field title="Expiry Date" field="expiry_date" :validations.sync="$v.form.expiry_date" type="date" class="col-xl-6" placeholder="Expiry Date"/> -->
                            <div class="form-group col-xl-4">
                                    <label class="mr-sm-2">Expiry Date</label>
                                    <datepicker v-model="form.expiry_date" name="expiry_date" format="yyyy-MM-dd" input-class="form-control" placeholder="Expiry Date"></datepicker>
                                </div> 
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
                                    <option value="freezed">Freezed</option>
                                    <option value="blocked">Blocked</option>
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
                form: {}
            }
        },

        validations: {
             form: {
                card_no: {required, minLength: minLength(16)},
                //cvv_no:{required, minLength: minLength(4)},
                expiry_date:{required},
                status:{required},
             }
        },

        mounted() {
            this.EditRecord()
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

                return axios.post(API_BASE_URL + '/update/card/'+this.form.id,
                        this.form,
                        {headers}
                        ).then((res) => {
                            console.log(res.data.response);
                            toast.success(res.data.response);
                            this.$router.push('/admin/settings/cards');
                        }).catch((error) => {
                               // toast.error(error.response.data.error);
                        }).finally((error) => {
                                loader.hide();
                            }) 

                }
            },
            EditRecord(){
                let ID = this.$route.params.id;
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
                return axios.get(API_BASE_URL + '/get/card/'+ID,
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
