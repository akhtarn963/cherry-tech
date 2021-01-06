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
        <div class="row">
            <div class="col-xl-6 col-xxl-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">User Guide</h4>
                    </div>
                    <div class="card-body">
                        <div id="accordion-faq" class="accordion">
                            <b-card no-body class="mb-1">
                                <b-card-header header-tag="header" role="tab">
                                    <h5 class="mb-0 c-pointer" v-b-toggle.accordion-1>
                                        What are some of the scenarios whereby card application will not be successful??
                                    </h5>
                                </b-card-header>
                                <b-collapse id="accordion-1" visible accordion="my-accordion" role="tabpanel">
                                    <b-card-body>
                                        <ul>
                                        <li>
                                            Alteration of passport
                                            <ul>
                                                <li>
                                                    Required to submit scanned passport with all borders (Camera taken passport will not be accepted.)
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            Distortion of passport selfie
                                            <ul>
                                                <li>
                                                    Passport selfie are required to show till neck border at minimal.
                                                </li>
                                            </ul>
                                        </li>
                                        <li>
                                            Customer not toping up from own bank or not using of own credit card will be rejected
                                        </li>
                                        </ul>
                                    </b-card-body>
                                </b-collapse>
                            </b-card>

                            <b-card no-body class="mb-1">
                                <b-card-header header-tag="header" role="tab">
                                    <h5 class="mb-0 c-pointer" v-b-toggle.accordion-2>
                                        How Long Will it Take To Get My Package?
                                    </h5>
                                </b-card-header>
                                <b-collapse id="accordion-2" accordion="my-accordion" role="tabpanel">
                                    <b-card-body>
                                        Anim pariatur cliche reprehenderit, enim eiusmod high
                                        life accusamus terry richardson ad squid. 3 wolf moon officia aute, non
                                        cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum
                                        eiusmod.
                                    </b-card-body>
                                </b-collapse>
                            </b-card>

                            <b-card no-body class="mb-1">
                                <b-card-header header-tag="header" role="tab">
                                    <h5 class="mb-0 c-pointer" v-b-toggle.accordion-3>
                                        How Do I Track My Order?
                                    </h5>
                                </b-card-header>
                                <b-collapse id="accordion-3" accordion="my-accordion" role="tabpanel">
                                    <b-card-body>
                                        Anim pariatur cliche reprehenderit, enim eiusmod high
                                        life accusamus terry richardson ad squid. 3 wolf moon officia aute, non
                                        cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum
                                        eiusmod.
                                    </b-card-body>
                                </b-collapse>
                            </b-card>

                            <b-card no-body class="mb-1">
                                <b-card-header header-tag="header" role="tab">
                                    <h5 class="mb-0 c-pointer" v-b-toggle.accordion-4>
                                        Do I Need A Account To Place Order?
                                    </h5>
                                </b-card-header>
                                <b-collapse id="accordion-4" accordion="my-accordion" role="tabpanel">
                                    <b-card-body>
                                        Anim pariatur cliche reprehenderit, enim eiusmod high
                                        life accusamus terry richardson ad squid. 3 wolf moon officia aute, non
                                        cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum
                                        eiusmod.
                                    </b-card-body>
                                </b-collapse>
                            </b-card>

                            <b-card no-body class="mb-1">
                                <b-card-header header-tag="header" role="tab">
                                    <h5 class="mb-0 c-pointer" v-b-toggle.accordion-5>
                                        How do I Place an Order?
                                    </h5>
                                </b-card-header>
                                <b-collapse id="accordion-5" accordion="my-accordion" role="tabpanel">
                                    <b-card-body>
                                        Anim pariatur cliche reprehenderit, enim eiusmod high
                                        life accusamus terry richardson ad squid. 3 wolf moon officia aute, non
                                        cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum
                                        eiusmod.
                                    </b-card-body>
                                </b-collapse>
                            </b-card>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="intro-video-play">
                    <div class="play-btn">
                        <a class="popup-youtube" href="https://www.youtube.com/watch?v=IjzUwnqWc5Q">
                            <span><i class="fa fa-play"></i></span></a>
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
ul ul{
    margin-bottom: 0;
    margin-left: 20px;    
}
ul ul li {
    list-style: circle !important;
}
</style>