<template>
    <verification-body>
        <form @submit.prevent="$router.push('/dashboard/verify-step-2')" class="identity-upload">
            <div class="identity-content">
                <span class="icon"><i class="fa fa-shield"></i></span>
                <h4>Please choose you account type</h4>
            </div>

            <div class="text-center">
            <form @submit.prevent="submit_user" class="signin_validate">
                 <button type="submit" class="btn btn-primary btn-block">Personal / Indvidual</button>
            </form>
            <form @submit.prevent="submit_company" class="signin_validate mt-3">
                 <button type="submit" class="btn btn-success btn-block">Company / Organization</button>
            </form>
            </div>
            
        </form>
    </verification-body>
</template>

<script>
    import verificationBody from '@app/components/dashboard/VerificationBody.vue';

    export default {
        components: {verificationBody},
        methods: {
            submit_user() {
                this.$router.push('sign-up-user');
            },
            submit_company() {
                this.$router.push('sign-up-company');
            }
        }
    }
</script>