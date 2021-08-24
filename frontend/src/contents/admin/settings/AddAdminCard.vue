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
                            <validate-field
                                title="Card Number"
                                field="card_no"
                                :validations.sync="$v.card_no" 
                                :custom-errors="customErrors.card_no"
                                placeholder="15 digit Amex card"
                                class="col-xl-6"
                            >  
                            <input
                                id="card_no"
                                v-model="$v.card_no.$model"
                                :custom-errors="customErrors.card_no"
                                placeholder="15 digit Amex card"
                                class="form-control"
                                v-mask="'9999 9999 9999 999'" 
                            >
                            </validate-field>                
                            <!--<validate-field
                                title="Expiry Date"
                                field="expiry_date"
                                :validations="$v.expiry_date"
                                class="col-xl-6"
                            >
                                    <datepicker v-model="expiry_date" name="expiry_date" format="yyyy-MM-dd" input-class="form-control" placeholder="Expiry Date"></datepicker>
                             </validate-field>-->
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
                card_no: '',
                //expiry_date:'',
                customErrors: {
                    card_no: {
                        already_exists: 'This card number already exists'
                        },
                    
                },
            }
        },

        validations: {
             card_no: {
                        required,
                        already_exists:function(value) {
                            var card = value.replace(/[_ ]/g,'');
                            if(card.length >14){
                                let headers = {
                                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                                            Accept: 'application/json',
                                        }
                                return axios.post(API_BASE_URL + '/card/exist', {card_no : this.card_no},{headers})
                                .then((res) => {
                                    return res.data.success;
                                })
                                .catch((error) => {
                                }).finally((error) => {
                                    console.log(error);
                                    return false;
                                })   
                            }else{
                                return true;
                            }        
                        }
                    },
            //expiry_date: {required},
        },
        methods: {
             submit() {
                this.$v.$touch();
                //console.log(this.form);
                if (!this.$v.$invalid) {
                    let formData = {
                        card_no: this.card_no,
                        //expiry_date: this.expiry_date
                    }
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
                    axios.post(API_BASE_URL + '/add/card', formData,{headers})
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
