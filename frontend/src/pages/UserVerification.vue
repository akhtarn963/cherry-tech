<template>
    <verification-body>
        <form @submit.prevent="$router.push('/sign-in')" class="identity-upload">
            <div class="identity-content">
                <span class="icon"><i class="fa fa-check"></i></span>
                <h4>Verification</h4>
                <p>{{verification_message}}</p>
            </div>

            <div class="text-center mb-4">
                <button type="submit" class="btn btn-success pl-5 pr-5">Continue</button>
            </div>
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
                verification_message: '',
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
                            //this.verification_message = res.data.response;
                            console.log(this.form);
                        }).catch((error) => {
                               // this.verification_message = error.response.data.error;
                        }).finally((error) => {
                               // loader.hide();
                        }) 
            }
        }
    }
</script>