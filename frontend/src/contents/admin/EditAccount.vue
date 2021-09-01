<template>
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="card profile_card">
                        <div class="card-body">
                            <div class="media">
                                <img class="mr-3 rounded-circle mr-0 mr-sm-3" src="/images/profile/3.png" width="60"
                                     height="60" alt="">
                                <div class="media-body" v-if="user.user_type=='individual' || user.user_type=='staff'">
                                    <h4 class="mb-2">{{user.first_name}} {{user.last_name}}</h4>
                                    <p class="mb-1"> <span><i class="fa fa-phone mr-2 text-primary"></i></span> {{user.phone}}</p>
                                    <p class="mb-1"> <span><i class="fa fa-envelope mr-2 text-primary"></i></span> {{user.email}}</p>
                                </div>
                                <div class="media-body" v-if="user.user_type=='company'">
                                    <h4 class="mb-2">{{other_info.company_name}}</h4>
                                    <p class="mb-1"> <span><i class="fa fa-phone mr-2 text-primary"></i></span> {{other_info.company_phone}}</p>
                                    <p class="mb-1"> <span><i class="fa fa-envelope mr-2 text-primary"></i></span> {{user.email}}</p>
                                </div>
                            </div>

                            <ul class="card-profile__info" v-if="user.user_type=='individual' || user.user_type=='staff'">
                                <li>
                                    <h5 class="mr-4">Dob :</h5>
                                    <span class="text-muted">{{other_info.birth_date}}</span>
                                </li>  
                                <li>
                                    <h5 class="mr-4">Gender :</h5>
                                    <span class="text-muted">{{other_info.gender}}</span>
                                </li>                              
                                <li>
                                    <h5 class="mr-4">Permanent Country :</h5>
                                    <span class="text-muted">{{other_info.perm_country}}</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Resident Country :</h5>
                                    <span class="text-muted">{{other_info.present_country}}</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Present Address :</h5>
                                    <span class="text-muted">{{other_info.present_address}}</span>
                                </li>                                                              
                            </ul>

                            <ul class="card-profile__info" v-if="user.user_type=='company'">
                                <li>
                                    <h5 class="mr-4">Registration No. :</h5>
                                    <span class="text-muted">{{other_info.reg_no}}</span>
                                </li> 
                                <li>
                                    <h5 class="mr-4">Address :</h5>
                                    <span class="text-muted">{{other_info.address}}</span>
                                </li>   
                                <li>
                                    <h5 class="mr-4">City :</h5>
                                    <span class="text-muted">{{other_info.city}}</span>
                                </li>  
                                <li>
                                    <h5 class="mr-4">Post Code :</h5>
                                    <span class="text-muted">{{other_info.post_code}}</span>
                                </li>  
                                <li>
                                    <h5 class="mr-4">Country :</h5>
                                    <span class="text-muted">{{other_info.country}}</span>
                                </li>                               
                            </ul>
                            
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-6">
                   <div class="card">
                        <div class="card-header border-0">
                            <h4 class="card-title">Assigned Cards</h4>
                        </div>
                        <div class="card-body pt-0">
                            <div class="form">
                            <ul class="linked_account" v-if="cards.length > '0'">
                                <li  v-for="item in cards" :key="item.card_id">                                
                                    <div class="row">                                    
                                        <div class="col-9">
                                                <div class="media">
                                                    <span class="mr-3"><i class="fa fa-credit-card"></i></span>
                                                    <div class="media-body">
                                                        <h5 class="mt-0 mb-1">Amex Card</h5>
                                                        <p>Prepaid Card {{item.card_no}}</p>                                                           
                                                    </div>
                                                    <div class="mr-3">
                                                        <router-link :to="'/admin/topup/card/' + item.card_id"><i class="fa fa-pencil"></i></router-link>
                                                    </div>
                                                </div>
                                        </div>
                                    <div class="col-3">
                                            <div class="verify">
                                                <div class="verified" v-if="item.status =='active'">
                                                    <span><i class="la la-check"></i></span>
                                                    <a href="#">Active</a>
                                                </div>
                                                <div v-else-if="item.status =='inactive'" class="not-verify">
                                                    <span><i class="la la-times"></i></span>
                                                    <a href="#">Inactive</a>
                                                </div>
                                                <div v-else-if="item.status =='blocked'" class="not-verify">
                                                    <span><i class="la la-ban"></i></span>
                                                    <a href="#">Blocked</a>
                                                </div>
                                                 <div v-else-if="item.status =='freezed'" class="not-verify">
                                                <span><i class="la la-times"></i></span>
                                                Freezed
                                            </div>
                                            </div>
                                        </div>
                                    </div>                                    
                                </li>    
                                <li v-if="cards.length=='0'">
                                    <div class="row">
                                        <div class="col-9">
                                            <div class="media">
                                                <span class="mr-3"><i class="fa fa-credit-card"></i></span>
                                                <div class="media-body">
                                                    <h5 class="mt-0 mb-1">No Card Assigned!</h5>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="verify">
                                            
                                            </div>
                                        </div>
                                    </div>
                                </li>          
                            </ul>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import contentBody from '@app/components/dashboard/ContentBody.vue';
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
        components: {contentBody,validateField},

        data() {
            return {
                user:{},
                cards:{},
                other_info:{}
            }
        },

        validations: {
            user:{
                first_name: {},
                last_name: {},
                email: {},
                phone: {},
                status: {},
            }
        },
        mounted() {
            this.EditRecord()
        },
        beforeCreate: function () {
            if (!this.$session.exists()) {
            this.$router.push('/admin/sign-in');
            }
        },
        methods: {
            EditRecord(){
                let userID = this.$route.params.id;
                
                let headers = {
                            Authorization: 'Bearer '+this.$session.get('authtoken'),
                            Accept: 'application/json',
                        }
                //console.log(headers);
                return axios.get(API_BASE_URL + '/get/user/'+userID,
                {headers}).then((res) => {
                    this.user = res.data.response;
                    this.cards = res.data.cards;
                    this.other_info = res.data.other_info;
                }).catch((error) => {
                        //toast.error(error.response.data.error);
                }).finally((error) => {
                       //loader.hide();
                    }) 
            }
        }
    }
</script>
<style scoped>
.content-body {
    margin-left: 350px !important;
}
</style>