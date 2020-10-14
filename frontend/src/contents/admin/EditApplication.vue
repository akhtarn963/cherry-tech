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
                            </ul>
                            <div class="social-icons">
                                <a class="facebook text-center" href="javascript:void(0)"><span><i
                                        class="fa fa-facebook"></i></span></a>
                                <a class="twitter text-center" href="javascript:void(0)"><span><i
                                        class="fa fa-twitter"></i></span></a>
                                <a class="youtube text-center" href="javascript:void(0)"><span><i
                                        class="fa fa-youtube"></i></span></a>
                                <a class="googlePlus text-center" href="javascript:void(0)"><span><i
                                        class="fa fa-google"></i></span></a>
                            </div>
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
                                <validate-field title="Update Status" ref="status" field="status" :validations.sync="$v.status" class="col-xl-6">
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

    export default {
        extends: app,
        components: {validateField},

        data() {
            
            return {
                status: 0,
            }
        },

        validations: {
            status: {required},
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
