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
                <h1>Card Application</h1>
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
                                    <h3 class="mb-1">What can I do if I do not receive my card?</h3>
                                    <p class="answers">
                                        Please proceed to "Contact Us" under Help Centre to let 
                                        us know about it if you've not received your Cherry Payroll card 
                                        after 3 to 5 days of card application approval.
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
                                    <h3 class="mb-1">How long does it take for my card to be delivered to me?</h3>
                                    <p class="answers">
                                        We normally take 3-5 business days to delivery your card to your mailing address upon card application 
                                        approval. However, given the current high number of card delivery required, we kindly seek for your 
                                        understanding to expect a delay up to 1 week in receiving your card. Thank you very much for your patience.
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
                                    <h3 class="mb-1">Why is my card application not approve yet?</h3>
                                    <p class="answers">
                                        We normally take 3-5 business days to process your card application. 
                                        However, given the current high number of applications, we kindly seek for your understanding to expect 
                                        a delay up to 1 week in processing your application. Please be assured that we are now processing your 
                                        application as soon as possible and we will notify you by email once we have processed your application. 
                                        Thank you very much for your patience.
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