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
                <h1>Security</h1>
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
                                    <h3 class="mb-1">How do I know if the email I have received from Cherry Payroll is genuine?</h3>
                                    <p class="answers">
                                        Depending on the purpose of the enquiry, our Support team will only reach out to you via email using our 
                                        official email addresses for help centre. Check the email address of any email you had received to ensure 
                                        it's from the following:<br/>
                                        [INSERT SUPPORT TEAM EMAIL]<br/>
                                        If you are still unsure about the authenticity of the email you had received, don't share any personal 
                                        or account information, give us a call or drop us an email immediately instead, our Support team will assist you as soon as possible.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!--For the second row-->
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-xxl-12">
                    <div class="card balance-widget">
                        <div class="card-body pt-0">
                            <div class="balance-widget">
                                <div class="round-box round-box-blue">
                                    <h3 class="mb-1">Is my data protected with Cherry Payroll?</h3>
                                    <p class="answers">
                                        In Cherry Payroll, the security of your personal data is definitely our top priority.<br/>
                                        To understand more about our policy on personal data and others, you can also review our Privacy Policy on the link 
                                        below:<br/>
                                        <a href="https://cherrypay.cherrytech.sg/privacy-policy">https://cherrypay.cherrytech.sg/privacy-policy</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!--For the third row-->
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-xxl-12">
                    <div class="card balance-widget">
                        <div class="card-body pt-0">
                            <div class="balance-widget">
                                <div class="round-box round-box-pink">
                                    <h3 class="mb-1">What should I do if I lose my card?</h3>
                                    <p class="answers">
                                        Do not panic, login to your Cherry Payroll app now and lock your card immediately.<br/>
                                        You may then order a replacement card through Cherry Payroll app immediately. Our Support team will 
                                        take care the rest of the procedure and suspend any activities on the lost card. If you need any 
                                        further assistance, drop us an email at [INSERT SUPPORT TEAM EMAIL] or call us 
                                        at [INSERT SUPPORT TEAM NUMBER].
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