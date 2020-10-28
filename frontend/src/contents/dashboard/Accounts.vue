<template>
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="card profile_card">
                        <div class="card-body">
                            <div class="media">
                                <img class="mr-3 rounded-circle mr-0 mr-sm-3" src="/images/profile/2.png" width="60"
                                     height="60" alt="">
                                <div class="media-body">
                                    <span>Hello</span>
                                    <h4 class="mb-2">{{user_data.first_name}} {{user_data.last_name}}</h4>
                                    <p class="mb-1" v-if="this.$session.get('user_type')=='individual'"> <span><i class="fa fa-phone mr-2 text-primary"></i></span> {{user_data.phone}}</p>
                                    <p class="mb-1" v-if="this.$session.get('user_type')=='company'"> <span><i class="fa fa-phone mr-2 text-primary"></i></span> {{user_data.company_phone}}</p>
                                    <p class="mb-1"> <span><i class="fa fa-envelope mr-2 text-primary"></i></span>
                                        {{user_data.email}}
                                    </p>
                                </div>
                            </div>

                            <ul class="card-profile__info">
                                <li>
                                    <h5 class="mr-4">Address</h5>
                                    <span class="text-muted" v-if="this.$session.get('user_type')=='individual'">{{user_data.present_address}},{{user_data.present_city}}, {{user_data.present_country}}</span>
                                    <span class="text-muted" v-if="this.$session.get('user_type')=='company'">{{user_data.address}},{{user_data.city}}, {{user_data.country}}</span>
                                </li>
                                <li class="mb-1">
                                    <h5 class="mr-4">Total Log</h5>
                                    <span>103 Time (Today 5 Times)</span>
                                </li>
                                <li>
                                    <h5 class="text-danger mr-4">Last Log</h5>
                                    <span class="text-danger">3 February, 2019, 10:00 PM</span>
                                </li>
                            </ul>
                            <div class="social-icons">
                                <a class="facebook text-center" href="javascript:void(0)"><span><i
                                        class="fa fa-facebook"></i></span></a>
                                <a class="twitter text-center" href="javascript:void(0)"><span><i
                                        class="fa fa-twitter"></i></span></a>
                                <a class="youtube text-center" href="javascript:void(0)"><span><i
                                        class="fa fa-youtube"></i></span></a>
                                <a class="googlePlus text-center" href="javascript:void(0)"><span><i
                                        class="fa fa-google"></i></span></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="card acc_balance">
                        <div class="card-header">
                            <h4 class="card-title">Prepaid Card - XXX-1818</h4>
                        </div>
                        <div class="card-body">
                            <span>Available USD</span>
                            <h3>500 USD</h3>

                            <div class="d-flex justify-content-between my-4">
                                <div>
                                    <p class="mb-1">TopUp this month</p>
                                    <h4>300 USD</h4>
                                </div>
                                <div>
                                    <p class="mb-1">Withdraw this month</p>
                                    <h4>200 USD</h4>
                                </div>
                            </div>

                            <div class="btn-group mb-3">
                                <button class="btn btn-primary">Withdraw</button>
                                <button class="btn btn-success">TopUp</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Withdraw</h4>
                        </div>
                        <div class="card-body">
                            <form action="">
                                <div class="form-group">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <label class="input-group-text"><i class="fa fa-money"></i></label>
                                        </div>
                                        <input type="text" class="form-control" placeholder="5000 USD">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <label class="input-group-text"><i class="fa fa-bank"></i></label>
                                        </div>
                                        <select class="form-control">
                                            <option>Bank of America ********45845</option>
                                            <option>Master Card ***********5458</option>
                                        </select>
                                    </div>
                                </div>

                                <button class="btn btn-primary btn-block">Withdraw Now</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header border-0">
                            <h4 class="card-title">All Activities</h4>
                        </div>
                        <div class="card-body pt-0">
                            <div class="transaction-table">
                            <div class="table-responsive">
                                <table class="table mb-0 table-responsive-sm">
                                    <tbody>
                                    <tr>
                                        <td><span class="sold-thumb"><i class="la la-arrow-down"></i></span>
                                        </td>

                                        <td>
                                            <span class="badge badge-danger">Paid</span>
                                        </td>
                                        <td>
                                            Payment at McDonalds
                                        </td>
                                        <td>
                                            Using - Bank *******5264
                                        </td>
                                        <td class="text-danger">-20.5 USD</td>
                                        <td>-20.5 USD</td>
                                    </tr>
                                    <tr>
                                        <td><span class="buy-thumb"><i class="la la-arrow-up"></i></span>
                                        </td>
                                        <td>
                                            <span class="badge badge-success">TopUp</span>
                                        </td>
                                        <td>
                                            SG Corporate load
                                        </td>
                                        <td>
                                            Using - Card *******8475
                                        </td>
                                        <td class="text-success">50 USD</td>
                                        <td>-0.125 USD</td>
                                    </tr>
                                    <tr>
                                        <td><span class="sold-thumb"><i class="la la-arrow-down"></i></span>
                                        </td>

                                        <td>
                                            <span class="badge badge-danger">Paid</span>
                                        </td>
                                        <td>
                                            Payment at McDonalds
                                        </td>
                                        <td>
                                            Using - Bank *******5264
                                        </td>
                                        <td class="text-danger">-20.5 USD</td>
                                        <td>-20.5 USD</td>
                                    </tr>
                                    <tr>
                                        <td><span class="buy-thumb"><i class="la la-arrow-up"></i></span>
                                        </td>
                                        <td>
                                            <span class="badge badge-success">TopUp</span>
                                        </td>
                                        <td>
                                            SG Corporate load
                                        </td>
                                        <td>
                                            Using - Card *******8475
                                        </td>
                                        <td class="text-success">50 USD</td>
                                        <td>-0.125 USD</td>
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
                user_data:{}
            }
        },

        validations: {
            
        },
        mounted() {
            this.userData()
        },
        methods: {
            userData(){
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
                if(this.$session.get('user_type')=='company'){
                    API_URL = API_BASE_URL + '/get/company/customer/profile';
                }else{
                    API_URL = API_BASE_URL + '/get/individual/customer/profile';
                }
                    return axios.get(API_URL,{headers})
                        .then((res) => {
                            this.user_data = res.data.response;
                            console.log(this.form);
                        }).catch((error) => {
                                //toast.error(error.response.data.error);
                        }).finally((error) => {
                                loader.hide();
                        }) 
            }
        }
    }
</script>