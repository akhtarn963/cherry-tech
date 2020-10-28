<template>
    <div class="content-body">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="card profile_card">
                        <div class="card-body">
                            <div class="media">
                                <img class="mr-3 rounded-circle mr-0 mr-sm-3" src="/frontend/public/images/profile/2.png" width="60"
                                     height="60" alt="">
                                <div class="media-body">
                                    <h4 class="mb-2">Maria Pascle</h4>
                                    <p class="mb-1"> <span><i class="fa fa-phone mr-2 text-primary"></i></span> +1
                                        235 5547</p>
                                    <p class="mb-1"> <span><i class="fa fa-envelope mr-2 text-primary"></i></span>
                                        hello@example.com
                                    </p>
                                </div>
                            </div>

                            <ul class="card-profile__info">   
                             <li>
                                    <h5 class="mr-4">Application Status</h5>
                                    <span class="text-muted">
                                    <span class="badge badge-primary">  Submitted </span>
                                    </span>
                                </li>                               
                                <li class="mb-1">
                                    <h5 class="mr-4">Date of birth</h5>
                                    <span>Feb 01, 1988</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Gender</h5>
                                    <span class="">Female</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Country</h5>
                                    <span class="text-muted">Singapore</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Present Address</h5>
                                    <span class="text-muted">House 14, Road 9, Singapore</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Submission Date</h5>
                                    <span class="text-muted">Oct 15, 2020</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Video Meeting Date</h5>
                                    <span class="text-muted">Oct 20, 2020</span>
                                </li>
                                <li>
                                    <h5 class="mr-4">Video Meeting Status</h5>
                                    <span class="text-muted">
                                    <span class="badge badge-warning">  Pending </span>
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-6">
                    <div class="card acc_balance">
                        <div class="card-header">
                            <h4 class="card-title">Identity Proof</h4>
                        </div>
                        <div class="card-body">
                                <img class="mr-3 mr-0 mr-sm-3" src="/frontend/public/images/id.png" alt="" style="width:100%;">
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Address Verification</h4>
                        </div>
                        <div class="card-body">
                            <img class="mr-3 mr-0 mr-sm-3" src="/frontend/public/images/routing.png" alt="" style="width:100%;">
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <form @submit.prevent="submit" name="myform" class="personal_validate"  style="width:100%;">
                                <validate-field title="Application Status" ref="status" field="status" :validations.sync="$v.status" class="col-xl-6">
                                    <select
                                        v-model="$v.status.$model"
                                        id="status"
                                        class="form-control"
                                        name="status"
                                    >
                                        <option value="0">Submitted</option>
                                        <option value="1">Process</option>
                                        <option value="2">Pass</option>
                                        <option value="3">Reject</option>
                                    </select>
                                </validate-field>
                                <validate-field title="Video Meeting Status" ref="meeting_status" field="meeting_status" :validations.sync="$v.meeting_status" class="col-xl-6">
                                    <select
                                        v-model="$v.meeting_status.$model"
                                        id="meeting_status"
                                        class="form-control"
                                        name="meeting_status"
                                    >
                                        <option value="0">Not Set</option>
                                        <option value="1">Pending</option>
                                        <option value="2">Done</option>
                                    </select>
                                </validate-field>
                                <div class="btn-group mb-3">
                                <button class="btn btn-success btn-block">Update Now</button>
                                </div>
                            </form>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6">
                    </div>
                    <div class="col-xl-4 col-lg-4">
                     
                    </div>

            </div>
        </div>
    </div>
</template>

<script>
    import app from '@app/App.vue';
    import validateField from '@app/components/ValidateField.vue';
    import {required, email, minLength} from 'vuelidate/lib/validators';
    import axios from 'axios';
    import { API_BASE_URL } from './../../config';
    import 'izitoast/dist/css/iziToast.min.css'
    import iZtoast from 'izitoast'

    const toast = {
        error: (message, title = 'Error') => {
            return iZtoast.error({
                title: title,
                message: message,
                position: 'topRight',
                backgroundColor: '#FF788E',
                messageColor: '#FFF',
            });
        },
        success: (message, title = 'Success') => {
            return iZtoast.success({
                title: title,
                message: message,
                position: 'topRight',
                backgroundColor: '#63b43e',
                messageColor: '#FFF',
            });
        }
    };

    export default {
        extends: app,
        components: {validateField},

        data() {
            
            return {
                 data: {},
            }
        },

        validations: {
            status: {required},
            meeting_status: {required},
        },
        mounted() {
            this.getRecords()
        },
        methods: {
            
            submit() {
                this.$v.$touch();
                if (!this.$v.$invalid) {
                    this.$router.push('/admin/application-status');
                }
            },
            
        }
    }
</script>
