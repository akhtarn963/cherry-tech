<template>
    <verification-body>
        <form @submit.prevent="$router.push('/sign-in')" class="identity-upload">
            <div class="identity-content">
                <span class="icon"><i class="fa fa-check"></i></span>
                <h4>Email sent</h4>
                <p><b>Congrats! you have been signed up successfully.</b></p> 
                <p>A confirmation email have been sent to you on your registered email address, please verify your email to login.</p>
            </div>

            <div class="text-center mb-4">
                <button type="submit" class="btn btn-success pl-5 pr-5">Continue</button>
            </div>
        </form>
    </verification-body>
</template>

<script>
    import verificationBody from '@app/components/dashboard/VerificationBody.vue';

    export default {
        components: {verificationBody}
    }
</script>