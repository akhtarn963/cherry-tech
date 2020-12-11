<template>
    <div class="sidebar">
        <div class="menu">
            <ul>
                <li>
                    <router-link to="/dashboard/home" v-b-tooltip.hover="{placement: 'right'}" title="Home">
                        <span><i class="la la-igloo"></i></span>
                    </router-link>
                </li>
                <li>
                    <router-link to="/dashboard/top-up" v-b-tooltip.hover="{placement: 'right'}" title="TopUp">
                        <span><i class="la la-exchange-alt"></i></span>
                    </router-link>
                </li>
                <li v-if="this.$session.get('user_type') == 'individual'">
                    <router-link to="/dashboard/accounts" v-b-tooltip.hover="{placement: 'right'}" title="Account">
                        <span><i class="la la-user"></i></span>
                    </router-link>
                </li>
                <li v-if="this.$session.get('user_type') == 'company'">
                    <router-link to="/dashboard/company-account" v-b-tooltip.hover="{placement: 'right'}" title="Account">
                        <span><i class="la la-user"></i></span>
                    </router-link>
                </li>
                <li v-if="this.$session.get('user_type') == 'company'">
                    <router-link to="/dashboard/company-staff" v-b-tooltip.hover="{placement: 'right'}" title="Company Staff">
                        <span><i class="la la-users"></i></span>
                    </router-link>
                </li>
                <li>
                    <router-link to="/dashboard/settings" v-b-tooltip.hover="{placement: 'right'}" title="Setting">
                        <span><i class="la la-tools"></i></span>
                    </router-link>
                </li>
                <li>
                    <router-link to="/dashboard/reports" v-b-tooltip.hover="{placement: 'right'}" title="Reports">
                        <span><i class="la la-file"></i></span>
                    </router-link>
                </li>
                <li>
                    <router-link to="/dashboard/user-guide" v-b-tooltip.hover="{placement: 'right'}" title="User Guide">
                        <span><i class="las la-question-circle"></i></span>
                    </router-link>
                </li>
            </ul>
        </div>
    </div>
</template>