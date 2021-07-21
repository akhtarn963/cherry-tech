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
                <h1>Transactions</h1>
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
                                    <h3 class="mb-1">How do I check my transaction history?</h3>
                                    <p class="answers">
                                        You can login to your Cherry Payroll account, navigate to <i class="la la-igloo"></i> Home, and you can see your live 
                                        transactions history at the bottom of the page.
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
                                    <h3 class="mb-1">What should I do if there are unfamiliar transactions in my card?</h3>
                                    <p class="answers">
                                        Firstly, you can do a quick search online on the name of the unfamiliar merchant’s name 
                                        listed on your transaction history. Companies sometimes have a different brand / shop name 
                                        from their registered business name, so doing this allows you to do the fundamental checking 
                                        whether the transaction is legitimate or not. <br/>
                                        Please keep in mind that some transactions might 
                                        take a while to show up in your transaction history, therefore, try to recall the transaction 
                                        you have made over a certain timeframe instead, rather than only consider the last couple of days.<br/> 
                                        If you are sure that you did not make that particular transaction, please contact our Support Team 
                                        under "Contact Us" immediately.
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

            <!--For the third row
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-xxl-12">
                    <div class="card balance-widget">
                        <div class="card-body pt-0">
                            <div class="balance-widget">
                                <div class="round-box round-box-pink">
                                    <h3 class="mb-1">What should I do if there are unfamiliar transactions in my card?</h3>
                                    <p class="answers">
                                        Firstly, you can do a quick search online on the name of the unfamiliar merchant’s name 
                                        listed on your transaction history. Companies sometimes have a different brand / shop name 
                                        from their registered business name, so doing this allows you to do the fundamental checking 
                                        whether the transaction is legitimate or not. <br/>
                                        Please keep in mind that some transactions might 
                                        take a while to show up in your transaction history, therefore, try to recall the transaction 
                                        you have made over a certain timeframe instead, rather than only consider the last couple of days.<br/> 
                                        If you are sure that you did not make that particular transaction, please contact our Support Team 
                                        under "Contact Us" immediately.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>-->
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