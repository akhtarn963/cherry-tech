<template>
    <verification-body>
       
            <div class="identity-content">
                <span class="icon"><i class="fa fa-shield"></i></span>
                <h4>Please choose you account type</h4>
            </div>

            <div class="text-center">
            <form @submit.prevent="$router.push('/sign-up-user')" class="signin_validate">
                 <button type="submit" class="btn btn-primary btn-block">Personal / Individual</button>
            </form>
            <!-- <form @submit.prevent="$router.push('/sign-up-company')" class="signin_validate mt-3">
                 <button type="submit" class="btn btn-success btn-block">Company / Organization</button>
            </form> -->
            </div>
            
    </verification-body>
</template>

<script>
    import verificationBody from '@app/components/dashboard/VerificationBody.vue';

    export default {
        components: {verificationBody},
        methods: {

        }
    }
</script>