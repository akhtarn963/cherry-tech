<template>
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Company Staff</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6" v-if=" company_staff.length > 0" v-for="(staff, index) in company_staff" :key="index">
                    <div class="card profile_card box-arround-staff">
                        <div class="card-body">
                            <div class="media">
                                <img class="mr-3 rounded-circle mr-0 mr-sm-3" src="/images/profile/3.png" width="60"
                                     height="60" alt="">
                                <div class="media-body">
                                    <h4 class="mb-2">{{staff.first_name}} {{staff.last_name}}</h4>
                                    <p class="mb-1"> <span><i class="fa fa-briefcase mr-2 text-primary"></i></span> {{staff.designation}}</p>
                                    <p class="mb-1"> <span><i class="fa fa-phone mr-2 text-primary"></i></span> {{staff.phone}}</p>
                                    <p class="mb-1"> <span><i class="fa fa-envelope mr-2 text-primary"></i></span>{{staff.email}}</p>
                                </div>
                            </div>

                            <ul class="card-profile__info">
                            <li>
                                    <h5 class="mr-4">Status :</h5>
                                    <span class="text-muted">
                                    <span class="badge badge-warning" v-if="staff.status=='inactive'">  InActive </span>
                                    <span class="badge badge-success" v-if="staff.status=='active'">  Active </span>
                                    <span class="badge badge-danger" v-if="staff.status=='blocked'">  Blocked </span>
                                    </span>
                                </li> 
                                <li>
                                    <h5 class="mr-4">Address</h5>
                                    <span class="text-muted">{{staff.present_address}},{{staff.present_city}}, {{staff.present_country}}</span>
                                </li>
                                <!--<li class="mb-1">
                                    <h5 class="mr-4">Total Log</h5>
                                    <span>103 Time (Today 5 Times)</span>
                                </li>
                                <li>
                                    <h5 class="text-danger mr-4">Last Log</h5>
                                    <span class="text-danger">3 February, 2019, 10:00 PM</span>
                                </li> -->
                            </ul>
                            <div class="social-icons">
                            <router-link :to="'/dashboard/settings/staff/' + staff.user_id" v-b-tooltip.hover="{placement: 'right'}" class="facebook text-center" title="View">
                               <span><i class="fa fa-eye"></i></span>
                            </router-link>                            
                            <router-link to="#" v-b-tooltip.hover="{placement: 'right'}" class="twitter text-center" title="Block" v-if="staff.status !='blocked'">
                                <span @click="blockStaff(staff.user_id)"><i class="fa fa-ban"></i></span>
                            </router-link>                                                             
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
                company_staff:{}
            }
        },

        validations: {
            
        },
        mounted() {
            this.getStaff()
        },
        methods: {
            blockStaff:function(id){
             if(confirm("Do you really want to block this user?")){
                let headers = {
                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                            Accept: 'application/json',
                        }
                //console.log(headers);
                return axios.get(API_BASE_URL + '/block/company-staff/'+id,
                {headers}).then((res) => {
                    toast.success(res.data.response);
                }).catch((error) => {
                        //console.log(error.response.data.error['confirm_password']);
                        //toast.error(error.response.data.error['confirm_password']);
                }).finally((error) => {
                        getStaff();
                    }) 
             }
          },
            getStaff(){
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
                 API_URL = API_BASE_URL + '/get/company/staff';
                    return axios.get(API_URL,{headers})
                        .then((res) => {
                            this.company_staff = res.data.response;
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
<style>
.linked_account li .verify .inprogress span {
    background: #FE9431;
}
</style>