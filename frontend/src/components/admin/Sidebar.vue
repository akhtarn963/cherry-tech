<template>
    <div class="sidebar">
        <div class="menu">
            <ul>
                <li>
                    <router-link to="/admin/home" v-b-tooltip.hover="{placement: 'right'}" title="Home">
                        <span><i class="la la-igloo"></i></span>
                    </router-link>
                </li>
                <li>
                    <router-link to="/admin/card-applications" v-b-tooltip.hover="{placement: 'right'}" title="Card Application Management">
                        <span> <img src="/images/card.png" alt="" style="width:72%;"></span>
                    </router-link>
                </li>
                <li>
                    <router-link to="/admin/company-verification" v-b-tooltip.hover="{placement: 'right'}" title="Company Verification Management">
                        <span><img src="/images/verification.png" alt="" style="width:72%;"></span>
                    </router-link>
                </li>
                <li>
                    <router-link to="/admin/top-up" v-b-tooltip.hover="{placement: 'right'}" title="Top Up Management">
                        <span><i class="la la-exchange-alt"></i></span>
                    </router-link>
                </li>
                <li>
                    <router-link to="/admin/accounts" v-b-tooltip.hover="{placement: 'right'}" title="Account Management">
                        <span><i class="la la-user"></i></span>
                    </router-link>
                </li>
                <li>
                    <router-link to="/admin/settings" v-b-tooltip.hover="{placement: 'right'}" title="Setting">
                        <span><i class="la la-tools"></i></span>
                    </router-link>
                </li>
                <li>
                    <router-link to="/admin/support-ticket" v-b-tooltip.hover="{placement: 'right'}" title="Support Tickets">
                        <span><i class="la la-comments"></i></span>
                    </router-link>
                </li>
               
            </ul>
        </div>
    </div>
</template>