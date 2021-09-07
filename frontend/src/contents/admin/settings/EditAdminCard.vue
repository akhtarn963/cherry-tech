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
                            <div class="form-group col-xl-6">
                                    <label class="mr-sm-2">Expiry Date</label>
                                   <datepicker 
                                        v-model="expiry_date" 
                                        name="birth_date"
                                        input-class="form-control"
                                        :disabled="!is_expiry_date" 
                                        >
                                    </datepicker>
                            </div>              
                           <!-- <validate-field
                                title="Expiry Date"
                                field="expiry_date"
                                :validations="$v.expiry_date"
                                class="col-xl-6"
                                :disabled="!expiry_date" 
                            >
                                <datepicker v-model="expiry_date" name="expiry_date" format="yyyy-MM-dd" input-class="form-control" placeholder="Expiry Date"></datepicker>
                             </validate-field> -->
                           <validate-field title="Status" field="status" :validations.sync="$v.status" class="col-xl-6">
                                <select
                                    v-model="$v.status.$model"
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
                                <button class="btn btn-success pl-5 pr-5 waves-effect">Update</button>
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
                card_no: '',
                expiry_date:'',
                status:'',
                is_expiry_date:true,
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
                                return axios.post(API_BASE_URL + '/card/exist', {card_no : this.card_no,card_id:this.form.id},{headers})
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
                expiry_date:{required},
                status:{required},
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
                let formData = {
                        card_no: this.card_no,
                        expiry_date: this.expiry_date,
                        status: this.status
                    }
                return axios.post(API_BASE_URL + '/update/card/'+this.form.id,
                        formData,
                        {headers}
                        ).then((res) => {
                            console.log(res.data.response);
                            toast.success(res.data.message);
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
                    this.card_no = this.form.card_no; 
                    this.expiry_date = this.form.expiry_date; 
                    this.is_expiry_date = (this.form.expiry_date) ? false : true;
                    this.status = this.form.status;
                }).catch((error) => {
                        //toast.error(error.response.data.error);
                }).finally((error) => {
                        loader.hide();
                    }) 
            }
        }
    }
</script>
