<template>
    <verification-body>
        <form @submit.prevent="$router.push('/sign-in')" class="identity-upload">
            <div class="identity-content">
                <span class="icon"><i class="fa fa-check"></i></span>
                <h4>Email sent</h4>
                <p><b>Congratulations! Your account has been created successfully.</b></p>
                <p style="color:beige;">You're almost there! We sent an verification email to your registered email address. Just click on the button in that email to complete your signup. </p>
                <p style="color:red;">If you don't see that email, you may need to check your spam/junk folder, if not please kindly wait for 15 minutes before you check again. Thank you!</p>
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