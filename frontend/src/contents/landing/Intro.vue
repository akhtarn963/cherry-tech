<template>
    <div class="intro section-padding position-relative" id="intro">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-xl-7 col-md-6">
                    <div class="intro-content">
                        <h2>TopUp and transfers <br>Services</h2>
                        <p>Start enjoying cashless transactions worldwide</p>
                        <div class="mt-4">
                            <a href="#" class="btn my-1 waves-effect">
                                <img src="/images/android.svg" alt="">
                            </a>
                            <a href="#" class="btn my-1 waves-effect">
                                <img src="/images/apple.svg" alt="">
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-xl-5 col-md-6 py-md-5">
                    <div class="card">
                        <div class="card-body px-0">
                            <div class="buy-sell-widget">
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import currencyForm from "@app/components/CurrencyForm.vue";

    export default {
        components: {currencyForm},
    }
</script>