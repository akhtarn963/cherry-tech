<template>
    <content-body>
        <div class="row">
            <div class="col-xl-1 col-lg-1 col-xxl-1">
            </div>
            <div class="col-xl-8 col-lg-4 col-xxl-8">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <div class="round-box round-box-red">
                                <router-link to="/admin/settings/public-holidays" class="nav-link side">
                                    <h3 class="mb-1">Hong Kong Public Holiday</h3>
                                    <h4 class="m-0">Note: we will not process any top-ups during weekends and following Hong Kong Public Holiday.</h4>
                                    <div v-for="hd in holidays" :key="hd.id">
                                        <div class="media-body">
                                            <h4 class="m-0">{{hd.holiday_title}} {{hd.holiday_date}}</h4>
                                        </div>
                                    </div>
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-5 col-lg-4 col-xxl-5">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <div class="round-box round-box-yellow">
                                <router-link to="/admin/card-applications" class="nav-link side">
                                    <h3 class="mb-1">Card Application</h3>
                                    <div v-for="(value, name, index) in cardApplication" :key="index">
                                        <div class="media-body" style="float: left;">
                                            <h4 class="m-0">{{name}}</h4>
                                        </div>
                                        <div class="text-right">
                                            <h4>{{value}}</h4>
                                        </div>
                                    </div>
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-5 col-lg-4 col-xxl-5">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <div class="round-box round-box-orange">
                                <router-link to="/admin/company-verification" class="nav-link side">
                                    <h3 class="mb-1">KYC Company Verification</h3>
                                    <div v-for="(value, name, index) in companyVerification" :key="index">
                                        <div class="media-body" style="float: left;">
                                            <h4 class="m-0">{{name}}</h4>
                                        </div>
                                        <div class="text-right">
                                            <h4>{{value}}</h4>
                                        </div>
                                    </div>
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-5 col-lg-4 col-xxl-5">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <div class="round-box round-box-green">
                                <router-link to="/admin/top-up" class="nav-link side">
                                    <h3 class="mb-1">Top Up by Fiat Request</h3>
                                    <div v-for="(value, name, index) in topUps" :key="index">
                                        <div class="media-body" style="float: left;">
                                            <h4 class="m-0">{{name}}</h4>
                                        </div>
                                        <div class="text-right">
                                            <h4>{{value}}</h4>
                                        </div>
                                    </div>
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-5 col-lg-4 col-xxl-5">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <div class="round-box round-box-purple">
                                <router-link to="/admin/crypto-top-up" class="nav-link side">
                                    <h3 class="mb-1">Top Up by Crypto Request</h3>
                                    <div v-for="(value, name, index) in cryptoTopUps" :key="index">
                                        <div class="media-body" style="float: left;">
                                            <h4 class="m-0">{{name}}</h4>
                                        </div>
                                        <div class="text-right">
                                            <h4>{{value}}</h4>
                                        </div>
                                    </div>
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-5 col-lg-4 col-xxl-5">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <div class="round-box round-box-grey">
                                <router-link to="/admin/settings/cards" class="nav-link side">
                                    <h3 class="mb-1">No. of Cards</h3>
                                    <div v-for="(value, name, index) in cards" :key="index">
                                        <div class="media-body" style="float: left;">
                                            <h4 class="m-0">{{name}}</h4>
                                        </div>
                                        <div class="text-right">
                                            <h4>{{value}}</h4>
                                        </div>
                                    </div>
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-5 col-lg-4 col-xxl-5">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <div class="round-box round-box-blue">
                                <router-link to="/admin/settings/accounts" class="nav-link side">
                                    <h3 class="mb-1">Total Users</h3>
                                    <div v-for="(value, name, index) in users" :key="index">
                                        <div class="media-body" style="float: left;">
                                            <h4 class="m-0">{{name}}</h4>
                                        </div>
                                        <div class="text-right">
                                            <h4>{{value}}</h4>
                                        </div>
                                    </div>
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </content-body>
</template>

<script>
    import contentBody from '@app/components/admin/ContentBody.vue';
    import currencyForm from '@app/components/CurrencyForm.vue';
   // import ApexCharts from 'apexcharts';
    import app from '@app/App.vue';
    import axios from 'axios';
    import { API_BASE_URL } from './../../config';
    import 'izitoast/dist/css/iziToast.min.css'
    //import iZtoast from 'izitoast'
    //import moment from 'moment';

    export default {
        extends: app,
        components: {contentBody, currencyForm},

        data() {
            return {
                cardApplication: {},
                companyVerification: {},
                topUps: {},
                cryptoTopUps: {},
                users: {},
                cards: {},
                holidays: {},
            }
        },

        mounted() {
            this.adminData();
        },

        methods: {
            adminData(){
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
                    API_URL = API_BASE_URL + '/get/admin/data';
                    return axios.get(API_URL,{headers})
                        .then((res) => {
                            this.cardApplication = res.data.cardApplication;
                            this.companyVerification = res.data.companyVerification;
                            this.topUps = res.data.topUps;
                            this.cryptoTopUps = res.data.cryptoTopUps;
                            this.users = res.data.users;
                            this.cards = res.data.cards;
                            this.holidays = res.data.holidays;
                            console.log(this.holidays);
                        }).catch((error) => {
                                //toast.error(error.response.data.error);
                        }).finally((error) => {
                                loader.hide();
                        }) 
            },
        }
    }
</script>
<style scoped>
.round-box {
    border-radius: 15px;
    padding: 15px 15px;
    margin-bottom: 15px;
}
.round-box h3 {
    color: black;
    border-bottom: 1px dashed black;
    padding-bottom: 10px;
}
.round-box h4 {
    color: black;
    padding-bottom: 5px;
    padding-top: 10px;
}

.round-box-yellow {
    background: #FFC000;
    border: 10px solid #BC8C00;
}
.round-box-orange {
    background: #ED7D31;
    border: 10px solid #AE5A21;
}
.round-box-red {
    background: #ed6262;
    border: 10px solid #f34a4a;
}
.round-box-green {
    background: #70AD47;
    border: 10px solid #507E32;
}
.round-box-blue {
    background: #5B9BD5;
    border: 10px solid #41719C;
}
.round-box-purple {
    background: #9966FF;
    border: 10px solid #7030A0;
}
.round-box-grey {
    background: #A5A5A5;
    border: 10px solid #787878;
}
</style>