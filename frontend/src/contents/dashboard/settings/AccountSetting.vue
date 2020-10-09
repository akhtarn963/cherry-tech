<template>
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">Account Settings</h4>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-xl-12">
                    <div class="phone_verify">
                        <h4 class="card-title mb-3">Email Address</h4>
                        <form @submit.prevent="submit" name="myform" class="email_validate">
                            <div class="form-row align-items-center">
                                <div class="form-group col-xl-6">
                                    <validate-field title="" field="email" :validations.sync="$v.email" />       
                                    <button class="btn btn-success mt-4">Reset</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-xl-12">
                    <div class="phone_verified">
                        <h5> <span><i class="fa fa-envelope"></i></span> hello@example.com</h5>
                        <div class="verify">
                            <div class="verified">
                                <span><i class="la la-check"></i></span>
                                <a href="#">Verified</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="phone_verify">
                        <h4 class="card-title mb-3">Phone Number</h4>
                         <form @submit.prevent="submit1" name="myform1" class="pphone_validate">
                            <div class="form-row align-items-center">
                                <div class="form-group col-xl-6">
                                    <validate-field title="" field="phone" :validations.sync="$v.phone" placeholder="+1 2335 2458 "/>
                                    <button class="btn btn-success mt-4">Reset</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-xl-12">
                    <div class="phone_verified">
                        <h5> <span><i class="fa fa-phone"></i></span> +1 23584 2659</h5>
                        <div class="verify">
                            <div class="verified">
                                <span><i class="la la-check"></i></span>
                                <a href="#">Verified</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12">
                    <div class="phone_verify">
                        <h4 class="card-title mb-3">Change Password</h4>
                         <form @submit.prevent="submit2" name="myform2" class="password_validate">
                            <div class="form-row align-items-center">
                                <div class="form-group col-xl-6">
                                    <validate-field
                                        type="password"
                                        title="Old Password"
                                        field="old_password"
                                        :validations="$v.old_password"
                                        placeholder="Old Password"
                                    />
                                    <validate-field
                                        type="password"
                                        title="New Password"
                                        field="password"
                                        :validations="$v.password"
                                        placeholder="New Password"
                                    />
                                    <!-- <validate-field
                                        type="password"
                                        title="Confirm Password"
                                        field="cpassword"
                                        :validations="$v.cpassword"
                                        :custom-errors="customErrors.cpassword.sameAs"
                                        placeholder="Confirm Password"
                                    /> -->
                                    <button class="btn btn-success mt-4">Reset</button>
                                </div>
                            </div>
                        </form>
                      
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</template>

<script>
    import app from '@app/App.vue';
    import validateField from '@app/components/ValidateField.vue';
    import {required, email, minLength,sameAs} from 'vuelidate/lib/validators';

    export default {
        extends: app,
        components: {validateField},

        data() {
            return {
                email: 'hello@example.com',
                phone: '+1 23584 2659',
                old_password: '',
                password: '',
                //cpassword: '',
                /*customErrors: {
                     cpassword: {sameAs: 'password and confirm password does not match'}
                }*/
            }
        },

        validations: {
            email: {required, email},
            phone: {required},
            old_password: {required},
            password: {required},
           // cpassword: {required, sameAsPassword: sameAs('password') },
            
        },

        methods: {            

            submit() {
                this.$v.$touch();
                
                if (!this.$v.email.$invalid) {
                  this.$router.push('/otp-2');
                }
            },
            submit1() {
                this.$v.$touch();
               
                if (!this.$v.phone.$invalid) {
                   this.$router.push('/otp-2');
                }
            },
            submit2() {
                this.$v.$touch();
                console.log(this.$v);
                if (!this.$v.old_password.$invalid && !this.$v.password.$invalid) {
                   this.$router.push('/otp-2')
                }
            }
        }
    }
</script>
