<template>
    <verification-body>
        <form @submit.prevent="$router.push('/sign-in')" class="identity-upload">
            <div class="identity-content" v-if="!verification_message">
                <span class="icon"><i class="fa fa-check"></i></span>
                <h4>Wait</h4>
                <p><b>Your email is being verified!</b></p>                
            </div>
            <div class="identity-content" v-if="verification_message">
                <span class="icon"><i class="fa fa-check"></i></span>
                <h4>Verification</h4>
                <p style="color: beige;"><b>Congrats!</b> Your email is verified. Please proceed back to our application and login to your account.</p>                
            </div>

            <!--<div class="text-center mb-4" v-if="verification_message">
                <button type="submit" class="btn btn-success pl-5 pr-5">Continue</button>
            </div> -->
        </form>
    </verification-body>
</template>

<script>
    import verificationBody from '@app/components/dashboard/VerificationBody.vue';
    import axios from 'axios';
    import { API_BASE_URL } from './../config';

    export default {
        components: {verificationBody},

        data() {
            return {
                verification_message: false,
            }
        },
        mounted() {
            this.userverification()
        },
        methods: {
            userverification(){
                let link = this.$route.params.link;

                let API_URL = '';
                API_URL = API_BASE_URL + '/verify/user/email';
                    return axios.post(API_URL,{'link':link})
                        .then((res) => {
                            this.verification_message = true;
                            console.log(this.form);
                        }).catch((error) => {
                                this.verification_message = error.response.data.error;
                        }).finally((error) => {
                               // loader.hide();
                        }) 
            }
        }
    }
</script>