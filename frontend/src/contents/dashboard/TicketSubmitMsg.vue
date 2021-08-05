<template>
    <content-body>

        <div class="row">
            <div class="col-xl-5 col-lg-5 col-md-12">
                <div class="card">
                    <div class="card-body">
                    </div>
                </div>
            </div>
        </div>
        <form @submit.prevent="$router.push('/dashboard/user-guide')">
            <div class="row">

                <div class="col-xl-12 col-lg-12 col-md-12 center">

                    <h1 style="padding-top: 100px;">Thank you for your enquiry.</h1>
                    <h1>Our team will respond to you via registered email as soon as possible.</h1>
                    <br/>

                    <h2>Operating Hours:</h2>
                    <h2>Monday to Sunday: 9am to 10pm</h2>
                    <br/>

                    <h2 class="h201">Due to the influx of inquiries, there might be a delay in our response time. 
                    <br/>Kindly refrain from submitting duplicate tickets and we appreciate your kind patience and understanding.</h2>
                    <br/>
                    
                    <button type="submit" class="btn btn-success pl-5 pr-5">OK</button>
                    
                </div>

            </div>
        </form>

    </content-body>
</template>

<script>
    import app from '@app/App.vue';
    import contentBody from '@app/components/dashboard/ContentBody.vue';
    import currencyForm from '@app/components/CurrencyForm.vue';

    export default {
        extends: app,
        components: {contentBody,currencyForm},
    }
</script>

<style scoped>

.h201{
    color: red;
    margin-top: 50px;
}

</style>