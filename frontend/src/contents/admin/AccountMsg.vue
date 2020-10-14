<template>
    <verification-body>
        <form @submit.prevent="$router.push('/admin/accounts')" class="identity-upload">
            <div class="identity-content" v-if=" this.$route.path=='/admin/account-updated'">
                <span class="icon"><i class="fa fa-check"></i></span>
                <h4>Account Updated</h4>
                <p>Account has been updated successfully.</p>
            </div>
            <div class="identity-content" v-else-if=" this.$route.path=='/admin/account-deleted'">
                <span class="icon"><i class="fa fa-check"></i></span>
                <h4>Account Deleted</h4>
                <p>Account has been deleted successfully.</p>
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