<template>
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header border-0">
                            <h4 class="card-title">Company Cards</h4>
                        </div>
                        <div class="card-body pt-0">
                            <div class="transaction-table">
                            <div class="table-responsive">
                               <table class="table mb-0 table-responsive-sm">
                               <thead>
                                    <tr>
                                        <th>Card Number</th>
                                        <th>Assigned To</th>
                                        <th>Action</th>
                                    </tr>
                               </thead>
                                    <tbody>
                                    <tr v-if="company_cards.length > 0" v-for="card in company_cards">
                                        <td>{{card.card_no}}</td>
                                        <td> {{card.assigned_to}}</td>
                                       <td>
                                            <router-link v-if="card.user_id" :to="'/dashboard/settings/staff/' + card.user_id" class="badge badge-primary"><i class="fa fa-eye"></i></router-link>
                                        </td>
                                    </tr>
                                    
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        </div>
                    </div>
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
    import { API_BASE_URL } from './../../config';
    import 'izitoast/dist/css/iziToast.min.css'
    import iZtoast from 'izitoast'
    import moment from 'moment';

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
                company_cards:{}
            }
        },

        validations: {
            
        },
        mounted() {
            this.companyCards();
        },
        methods: {
            companyCards(){
                let userID = this.$session.get('ref_model_id');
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
                let API_URL = '';
                    API_URL = API_BASE_URL + '/get/company/cards';
                    return axios.get(API_URL,{headers})
                        .then((res) => {
                            this.company_cards = res.data.response;
                            
                        }).catch((error) => {
                                //toast.error(error.response.data.error);
                        }).finally((error) => {
                                loader.hide();
                        }) 
            },
        }
    }
</script>