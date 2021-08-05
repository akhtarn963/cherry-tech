<template>
    <content-body>

        <!--For the logo row-->
        <div class="row">
            <div class="col-xl-5 col-lg-5 col-md-12">
                <div class="card">
                    <div class="card-body">
                    </div>
                </div>
            </div>
        </div>

        <!--For the Help Centre row-->
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 center">
                <h1>Help Centre</h1>
            </div>
        </div>
    
        <!--For the first row-->
        <div class="row">
            <div class="col-xl-4 col-lg-4 col-xxl-4">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <div class="round-box round-box-yellow">
                                <router-link to="/dashboard/signup-guide" class="nav-link side">
                                    <h3 class="mb-1">Sign-Up</h3>
                                </router-link>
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
                                <router-link to="/dashboard/manageacct-guide" class="nav-link side">
                                    <h3 class="mb-1">Manage My Account</h3>
                                </router-link>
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
                                <router-link to="/dashboard/cardapply-guide" class="nav-link side">
                                    <h3 class="mb-1">Card Application</h3>
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--For the second row-->
        <div class="row">
            <div class="col-xl-4 col-lg-4 col-xxl-4">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <div class="round-box round-box-blue">
                                <router-link to="/dashboard/fees-guide" class="nav-link side">
                                    <h3 class="mb-1">Fees</h3>
                                </router-link>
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
                                <router-link to="/dashboard/security-guide" class="nav-link side">
                                    <h3 class="mb-1">Security</h3>
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-4 col-xxl-4">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <div class="round-box round-box-lightyellow">
                                <router-link to="/dashboard/transactions-guide" class="nav-link side">
                                    <h3 class="mb-1">Transactions</h3>
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--For the third row-->
        <div class="row">
            <div class="col-xl-4 col-lg-4 col-xxl-4">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <div class="round-box round-box-pink">
                                <router-link to="/dashboard/topup-guide" class="nav-link side">
                                    <h3 class="mb-1">Top Up</h3>
                                </router-link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-4 col-lg-4 col-xxl-4">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <div class="round-box round-box-purple">
                                <router-link to="/dashboard/contact-us" class="nav-link side">
                                    <h3 class="mb-1">Contact Us</h3>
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
    import contentBody from '@app/components/dashboard/ContentBody.vue';
    import currencyForm from "@app/components/CurrencyForm.vue";
    import app from '@app/App.vue';

    export default {
        extends: app,
        components: {currencyForm, contentBody},
    }
</script>

<style scoped>
.round-box {
    border-radius: 15px;
    padding: 20px 20px;
    margin-bottom: 15px;
}
.round-box h3 {
    color: black;
    padding-bottom: 5px;
    text-align: center;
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
.round-box-green {
    background: #70AD47;
    border: 10px solid #507E32;
}
.round-box-blue {
    background: #5B9BD5;
    border: 10px solid #41719C;
}
.round-box-grey {
    background: #A5A5A5;
    border: 10px solid #787878;
}
.round-box-lightyellow{
    background: #FFF44F;
    border: 10px solid #B4B000;
}
.round-box-purple{
    background: #FF99FF;
    border: 10px solid #7030A0;
}
.round-box-pink{
    background: #FF9999;
    border: 10px solid #FF6161;
}
.center{
    text-align: center;
    padding-bottom: 30px;
}
.answers{
    color: black;
    line-height:2.0;
    font-size: large;
}
</style>