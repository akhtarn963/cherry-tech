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
                <h1>Sign-Up</h1>
            </div>
        </div>

        <!--For the first row-->
        <form @submit.prevent="$router.push('/dashboard/user-guide')">
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-xxl-12">
                    <div class="card balance-widget">
                        <div class="card-body pt-0">
                            <div class="balance-widget">
                                <div class="round-box round-box-yellow">
                                    <h3 class="mb-1">How do I sign up for a CherryPay account?</h3>
                                    <p class="answers">
                                        You can apply for an account through the Cherry Payroll application, available on the App Store. 
                                        Alternatively, you may follow the steps below on completing your sign-up process through the Cherry Payroll website:<br/>

                                        1. Click on the “Sign Up” button to create an account with CherryPayroll.<br/>
                                        2. Upon successful sign up, you will need to verify your email address first before able to use CherryPayroll.<br/>
                                        3. Click on the “Sign In” button to login to CherryPayroll.<br/>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!--For the back button row-->
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-xxl-12">
                    <div class="card balance-widget">
                        <div class="card-body pt-0">
                            <div class="balance-widget">
                                <button class="btn btn-success pl-5 pr-5">Back</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </form>

        <!--For the second row
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-xxl-12">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <router-link to="/dashboard/reports">
                                <div class="round-box round-box-blue">
                                    <h3 class="mb-1">How long does it take for my card to be delivered to me?</h3>
                                    <p>Answer</p>
                                </div>
                            </router-link>
                        </div>
                    </div>
                </div>
            </div>
        </div>-->

        <!--For the third row
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-xxl-12">
                <div class="card balance-widget">
                    <div class="card-body pt-0">
                        <div class="balance-widget">
                            <router-link to="/dashboard/reports">
                                <div class="round-box round-box-pink">
                                    <h3 class="mb-1">Why is my card application not approve yet?</h3>
                                    <p>Answer</p>
                                </div>
                            </router-link>
                        </div>
                    </div>
                </div>
            </div>
        </div>-->
    </content-body>
</template>

<script>
    import contentBody from '@app/components/dashboard/ContentBody.vue';
    import currencyForm from '@app/components/CurrencyForm.vue';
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
    text-align: left;
    text-decoration: underline;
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