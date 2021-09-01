<template>
    <div class="page_title">
        <div class="container-fluid">
            <div class="row">
                <div class="col-xl-12">
                    <div class="page_title-content">
                        <p>
                            Welcome Back,<span> {{this.$session.get('name')}}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<style scoped>
.page_title{
    margin-left: 350px !important;
}
</style>