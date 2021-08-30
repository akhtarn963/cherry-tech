<template>
    <div class="header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <nav class="navbar navbar-expand-lg navbar-light px-0 justify-content-between">
                        <router-link  to="/admin" class="navbar-brand"><img src="/images/w_logo.png" alt="">
                            <span>CherryPayroll</span></router-link>
                        <div class="admin_log my-2">
                            <div class="d-flex align-items-center">
                                <div class="account_money">
                                    <ul class="d-flex">
                                       <!-- <li class="crypto">
                                            <span>0.0025</span>
                                            <i class="cc BTC-alt"></i>
                                        </li> -->
                                        <!--<li class="usd">
                                            <span>19.93 USD</span>
                                        </li>-->
                                    </ul>
                                </div>
                                <div class="profile_log dropdown">
                                    <div class="user" @click="show = !show">
                                        <span class="thumb"><i class="la la-user"></i></span>
                                        <span class="name">{{this.$session.get('name')}}</span>
                                        <span class="arrow"><i class="la la-angle-down"></i></span>
                                    </div>
                                    <div
                                        class="dropdown-menu dropdown-menu-right"
                                        :class="{show: show}"
                                        @click.capture="show = !show"
                                    >
                                        <router-link to="/admin/change-password" class="dropdown-item">
                                            <i class="la la-cog"></i> Change Password
                                        </router-link>
                                        <!-- <router-link to="/admin/history" class="dropdown-item">
                                            <i class="la la-book"></i> History
                                        </router-link>
                                        <router-link to="/admin/settings" class="dropdown-item">
                                            <i class="la la-cog"></i> Setting
                                        </router-link>
                                        <router-link to="/lock" class="dropdown-item">
                                            <i class="la la-lock"></i> Lock
                                        </router-link> -->
                                        <a href="javascript:;" v-on:click="logout()" class="dropdown-item logout">
                                            <i class="la la-sign-out"></i> Logout
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { API_BASE_URL } from './../../config';
 import axios from 'axios';
    export default {
        data() {
            return {
                show: false
            }
        },
        beforeCreate: function () {
            if (!this.$session.exists()) {
             this.$router.push('/admin/sign-in');
            }
        },
        methods: {
            logout: function () {
            let headers = {
                        Authorization: 'Bearer '+this.$session.get('authtoken'),
                        Accept: 'application/json',
                    }
                    //console.log(headers);
                    let API_URL = API_BASE_URL + '/logout';
                    return axios.post(API_URL, this.form_individual,{headers})
                    .then((res) => {
                        this.$session.destroy();
                        this.$router.push('/');
                    }).catch((error) => {
                        // toast.error(error.response.data.error);
                    }).finally((error) => {
                        
                    })
            }
        }
    }
</script>