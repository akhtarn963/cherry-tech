<template>
    <div class="footer">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-xl-6 col-md-6">
                    <div class="copy_right">
                        Copyright © {{ year }} TSW. All Rights Reserved.
                    </div>
                </div>
                <div class="col-xl-6 col-md-6 text-lg-right text-center">
                    <div class="social">
                        <a href="#"><i class="fa fa-youtube-play"></i></a>
                        <a href="#"><i class="fa fa-instagram"></i></a>
                        <a href="#"><i class="fa fa-twitter"></i></a>
                        <a href="#"><i class="fa fa-facebook"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import app from '@app/App.vue';

    export default {
        extends: app
    }
</script>

<style>
/* This is a css loader. It's not related to vue-form-wizard */
.loader,
.loader:after {
    border-radius: 50%;
    width: 10em;
    height: 10em;
}

.loader {
    margin: 60px auto;
    font-size: 10px;
    position: relative;
    text-indent: -9999em;
    border-top: 1.1em solid rgba(255, 255, 255, 0.2);
    border-right: 1.1em solid rgba(255, 255, 255, 0.2);
    border-bottom: 1.1em solid rgba(255, 255, 255, 0.2);
    border-left: 1.1em solid #77C454;
    -webkit-transform: translateZ(0);
    -ms-transform: translateZ(0);
    transform: translateZ(0);
    -webkit-animation: load8 1.1s infinite linear;
    animation: load8 1.1s infinite linear;
}

@-webkit-keyframes load8 {
    0% {
        -webkit-transform: rotate(0deg);
        transform: rotate(0deg);
    }

    100% {
        -webkit-transform: rotate(360deg);
        transform: rotate(360deg);
    }
}

@keyframes load8 {
    0% {
        -webkit-transform: rotate(0deg);
        transform: rotate(0deg);
    }

    100% {
        -webkit-transform: rotate(360deg);
        transform: rotate(360deg);
    }
}

.vue-form-wizard {
    width: 100%;
}

.vue-form-wizard .wizard-header {
    display: none;
}

.chart-stat-app h5 {
    padding-top: 5px;
    padding-bottom: 5px;
    margin-bottom: 0px;
    text-align: center;
}

.chart-stat-app label {
    margin-bottom: 0px;
}

.chart-stat-app {
    background: #3e3177;
    padding: 18px 15px;
    margin-bottom: 15px;
    border: 1px solid grey;
    border-radius: 0px;
}

.box-arround {
    border: 1px solid #423a6f;
    padding: 40px !important;
}

.vdp-datepicker__calendar {
    position: absolute;
    z-index: 100;
    background: #3e3177 !important;
    width: 300px;
    border: 1px solid #ccc;
    color: #FFF !important;
}

.vdp-datepicker__calendar header .prev:not(.disabled):hover,
.vdp-datepicker__calendar header .next:not(.disabled):hover,
.vdp-datepicker__calendar header .up:not(.disabled):hover {
    background: #342c58 !important;
}

.vdp-datepicker__calendar .cell.selected {
    background: #342c58 !important;
}

.day:hover {
    border: 1px solid #342c58 !important;
}
.vdp-datepicker__calendar .disabled {
    color: #342c58 !important;
    background: #a09c9c  !important;
}

.vdp-datepicker__calendar .blank {
    background: #a09c9c !important;
}

.vdp-datepicker__calendar .day-header {
    background: grey !important;
}

.vdp-datepicker__calendar .day__month_btn {
    background: grey !important;
}

.radio_btn{ 
    width:1px; 
    height:1px; 
    visibility:hidden;
}
.selected {
    background-color: #342c58;
}
.vdp-datepicker__calendar .cell.selected.disabled {
    background: #342c58 !important;
    color: #fff !important;
}
.error{color:red;}
.booked{ text-decoration:line-through; }
.box-arround-staff {
    border: 1px solid #423a6f;
}
.content-body {
    margin-bottom: 75px;
}
.footer{
    position: fixed;
    width: 100%;
    text-align: center;
    bottom: 0;
    background: #3e3767;
    z-index:999;
}
.country-selector__input[data-v-46e105de],
.input-tel__input[data-v-e59be3b4]{
    background-color: #423a6f;
    color: #fff !important;
    border-color: #423a6f !important;
}
.input-tel__input[data-v-e59be3b4]{
border-left-color: #3a3361 !important;
}
:disabled {
    background:#a09c9c !important;
    cursor: pointer;
}
.card-title{
    font-size:20px;
}
</style>
