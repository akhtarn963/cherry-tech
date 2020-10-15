<template>
    <verification-body>
        <form @submit.prevent="$router.push('/admin/settings')" class="identity-upload">
            <div class="identity-content" v-if=" this.$route.path=='/admin/settings/user-added'">
                <span class="icon"><i class="fa fa-check"></i></span>
                <h4>Added</h4>
                <p>Congrats! User added successfully.</p>
            </div>
            <div class="identity-content" v-if=" this.$route.path=='/admin/settings/user-updated'">
                <span class="icon"><i class="fa fa-check"></i></span>
                <h4>Updated</h4>
                <p>Congrats! User updated successfully.</p>
            </div>
            <div class="identity-content" v-if=" this.$route.path=='/admin/settings/user-deleted'">
                <span class="icon"><i class="fa fa-check"></i></span>
                <h4>Deleted</h4>
                <p>Congrats! User deleted successfully.</p>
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