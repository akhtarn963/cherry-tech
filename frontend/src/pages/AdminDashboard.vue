<template>
    <main-wrapper :is-loading="isLoading">
        <admin-header/>
        <sidebar/>
        <router-view name="AdminPageTitle"/>
        <router-view/>
        <admin-footer/>
    </main-wrapper>
</template>

<script>
    import mainWrapper from "@app/components/MainWrapper.vue";
    import adminHeader from "@app/components/admin/Header.vue";
    import sidebar from "@app/components/admin/Sidebar.vue";
    import pageTitle from "@app/components/admin/PageTitle.vue";
    import adminFooter from "@app/components/admin/Footer.vue";
    import app from '@app/App.vue';

    export default {
        extends: app,
        components: {adminHeader, sidebar, mainWrapper, pageTitle, adminFooter},
    }
</script>