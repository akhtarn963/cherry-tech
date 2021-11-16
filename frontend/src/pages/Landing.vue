<template>
    <main-wrapper :is-loading="isLoading">
        <landing-header/>

        <!-- MAIN -->
        <router-view name="landingIntro"/>
        <!-- <router-view name="market"/> -->
        <router-view name="features"/>
        <router-view name="portfolio"/>
        <router-view name="testimonial"/>
        <router-view name="contact"/>

        <!-- <div>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Author</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <template v-for="player in books">
                    <tr v-bind:key="player.id">
                        <td>{{ player.id }}</td>
                        <td>{{ player.name }}</td>
                        <td>{{ player.author }}</td>
                        <td>Action buttons</td>
                    </tr>
                </template>
            </tbody>
        </table>
        <a class="button is-primary">Add Book</a>
    </div> -->

        <!-- OTHER -->
        <router-view name="pageTitle"/>
        <router-view name="about"/>
        <router-view name="termCondition"/>
        <router-view name="privacyPolicy"/>
        <router-view name="cardapplySteps"/> 
        <router-view name="contactUsPage"/>
        <router-view name="SignUp_Guide"/>
        <router-view name="ManageAcct_Guide"/>
        <router-view name="CardApply_Guide"/>
        <router-view name="Fees_Guide"/>
        <router-view name="Security_Guide"/>
        <router-view name="Transactions_Guide"/>
        <router-view name="Topup_Guide"/>
        <landing-footer/>
    </main-wrapper>
</template>

<script>
    import mainWrapper from '@app/components/MainWrapper.vue';
    import landingHeader from "@app/components/landing/Header.vue";
    import landingFooter from '@app/components/landing/Footer.vue';
    import app from '@app/App.vue';
    import axios from 'axios';
    //import { API_BASE_URL } from '../config';

    export default {
        extends: app,
        components: { mainWrapper, landingHeader, landingFooter },
        data() {
                return {
                    books: {}
                }
            },
        /*async created () {
            console.log('here');
            console.log(API_BASE_URL + '/books');
            const response = await axios.get(API_BASE_URL + '/books');           
            this.books = response.data;         
    }, */
    }
</script>