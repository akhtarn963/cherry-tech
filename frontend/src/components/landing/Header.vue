<template>
    <div class="header landing_page">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <nav class="navbar navbar-expand-lg navbar-light px-0">
                        <router-link to="/" class="navbar-brand"><img src="/images/w_logo.png" alt="">
                            <span>CherryPayroll</span>
                        </router-link>
                        <button class="navbar-toggler" type="button" data-toggle="collapse"
                                data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul v-if="isLanding" class="navbar-nav">
                                <li class="nav-item">
                                    <a class="nav-link active" href="#" data-scroll-nav="0">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#market" data-scroll-nav="1">Market</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#portfolio" data-scroll-nav="2">Portfolio</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#testimonial" data-scroll-nav="3">Testimonial</a>
                                </li>
                                <!--<li class="nav-item">
                                    <a class="nav-link" href="#contact" data-scroll-nav="4">Contact</a>
                                </li>-->
                            </ul>
                        </div>
                        <div class="dashboard_log">
                            <div class="d-flex align-items-center">
                                <div class="header_auth">
                                    <router-link to="cardapply-steps" class="btn btn-outline-primary">Card Application</router-link>
                                    <router-link to="sign-in" class="btn btn-outline-primary">Sign In</router-link>
                                    <router-link to="sign-up" class="btn btn-outline-primary">Sign Up</router-link>
                                    <router-link v-if="isLocal=='development'" to="/admin/sign-in" class="btn btn-outline-primary">Admin Panel</router-link>
                                </div>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        computed: {
            isLanding() {                
                return this.$route.path === '/';
            },
            isLocal() {                
                return process.env.NODE_ENV;
            },
        },
        
    }
</script>
<style>
.container{
    padding-right:0px !important;
    padding-left:0px !important;
    max-width: 1190px;
}
.btn-outline-primary:hover{
    color:#fff !important;
}
.buy-sell-widget .nav-tabs .nav-item .nav-link.active{
    color:#fff !important;
}
.profile_chart.card .card-header .duration-option a:hover, .profile_chart.card .card-header .duration-option a:focus, .profile_chart.card .card-header .duration-option a.active{
    color:#fff !important;
}
</style>