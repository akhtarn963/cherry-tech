<template>
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Add Card</h4>
                </div>
                <div class="card-body">
                    <form @submit.prevent="submit" method="post" name="myform" class="personal_validate">
                        <div class="form-row"> 
                            <div class="form-group col-xl-6">
                                <label class="mr-sm-2">Card Number</label> 
                                <input-mask id="card_no" type="text" name="card_no" v-model="form.card_no" placeholder="16 digitMmaster Card" mask="9999 9999 9999 9999" class="form-control" required></input-mask>
                            </div>                      
                            <!--<validate-field title="Card Number" field="card_no" :validations.sync="$v.form.card_no" class="col-xl-6" placeholder="16 digit card number"/> -->
                            <!-- <validate-field title="CVV Number" field="cvv_no" :validations.sync="$v.form.cvv_no" type="number" class="col-xl-6" placeholder="4 digit number"/> -->
                            <!--<validate-field title="Expiry Date" field="expiry_date" :validations.sync="$v.form.expiry_date" type="date" class="col-xl-6" placeholder="Expiry Date"/> -->
                            <div class="form-group col-xl-4">
                                    <label class="mr-sm-2">Expiry Date</label>
                                    <datepicker v-model="form.expiry_date" name="expiry_date" format="yyyy-MM-dd" input-class="form-control" placeholder="Expiry Date"></datepicker>
                                </div>   
                            <!--<validate-field title="Status" field="status" :validations.sync="$v.form.status" class="col-xl-6">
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
                            </validate-field> -->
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
                    card_no: '',
                    //cvv_no:'',
                    expiry_date:'',
                    //status:'',
                }
            }
        },

        validations: {
             form: {
                card_no: {required, minLength: minLength(16)},
                //cvv_no: {required, minLength: minLength(4)},
                expiry_date: {required},
                //status: {required},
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
                                axios.post(API_BASE_URL + '/add/card', this.form,{headers})
                                .then((res) => {
                                    toast.success(res.data.response);
                                    this.$router.push('/admin/settings/cards');
                                })
                                .catch((error) => {
                                    console.log(error.response.data.error);
                                    if(error.response.data.error['card_no'])
                                        toast.error(error.response.data.error['card_no']);
                                    elseif(error.response.data.error['cvv_no'])
                                        toast.error(error.response.data.error['cvv_no']);
                                    elseif(error.response.data.error['expiry_date'])
                                        toast.error(error.response.data.error['expiry_date']);
                                }).finally((error) => {
                                loader.hide();
                                })
                }
            }
        }
    }
</script>
