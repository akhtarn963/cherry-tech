<template>
    <content-body>
        <div class="row">
            <div class="col-xl-4 col-lg-4 col-xxl-4">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <div class="round-box round-box-yellow">
                                <h3 class="mb-1">Card Application</h3>
                                <div v-for="(value, name, index) in cardApplication">
                                    <div class="media-body" style="float: left;">
                                        <h4 class="m-0">{{name}}</h4>
                                    </div>
                                    <div class="text-right">
                                        <h4>{{value}}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-4 col-xxl-4">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <div class="round-box round-box-orange">
                                <h3 class="mb-1">KYC Company Verification</h3>
                                <div v-for="(value, name, index) in companyVerification">
                                    <div class="media-body" style="float: left;">
                                        <h4 class="m-0">{{name}}</h4>
                                    </div>
                                    <div class="text-right">
                                        <h4>{{value}}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-4 col-xxl-4">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <div class="round-box round-box-green">
                                <h3 class="mb-1">Top Up Request</h3>
                                <div v-for="(value, name, index) in topUps">
                                    <div class="media-body" style="float: left;">
                                        <h4 class="m-0">{{name}}</h4>
                                    </div>
                                    <div class="text-right">
                                        <h4>{{value}}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-4 col-lg-4 col-xxl-4">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <div class="round-box round-box-blue">
                                <h3 class="mb-1">Total Users</h3>
                                <div v-for="(value, name, index) in users">
                                    <div class="media-body" style="float: left;">
                                        <h4 class="m-0">{{name}}</h4>
                                    </div>
                                    <div class="text-right">
                                        <h4>{{value}}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-4 col-xxl-4">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <div class="round-box round-box-grey">
                                <h3 class="mb-1">No. of Cards</h3>
                                <div v-for="(value, name, index) in cards">
                                    <div class="media-body" style="float: left;">
                                        <h4 class="m-0">{{name}}</h4>
                                    </div>
                                    <div class="text-right">
                                        <h4>{{value}}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </content-body>
</template>

<script>
    import contentBody from '@app/components/dashboard/ContentBody.vue';
    import currencyForm from '@app/components/CurrencyForm.vue';
    import ApexCharts from 'apexcharts';
    import app from '@app/App.vue';
    import axios from 'axios';
    import { API_BASE_URL } from './../../config';
    import 'izitoast/dist/css/iziToast.min.css'
    import iZtoast from 'izitoast'
    import moment from 'moment';

    export default {
        extends: app,
        components: {contentBody, currencyForm},

        data() {
            return {
                cardApplication: {},
                companyVerification: {},
                topUps: {},
                users: {},
                cards: {},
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
                            this.users = res.data.users;
                            this.cards = res.data.cards;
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
    padding-bottom: 5px;
}
.round-box h4 {
    color: black;
    padding-bottom: 5px;
}

.round-box-yellow {
    background: #FFC000;
    border: 10px solid #BC8C00;
}
.round-box-orange {
    background: #ED7D31;
    border: 10px solid #AE5A21;
}
.round-box-orange {
    background: #ED7D31;
    border: 10px solid #AE5A21;
}
.round-box-green {
    background: #70AD47;
    border: 10px solid #507E32;
}
.round-box-blue {
    background: #5B9BD5;
    border: 10px solid #41719C;
}.round-box-grey {
    background: #A5A5A5;
    border: 10px solid #787878;
}
</style>