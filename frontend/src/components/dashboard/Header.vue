<template>
  <div class="header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-xl-12">
          <nav
            class="
              navbar navbar-expand-lg navbar-light
              px-0
              justify-content-between
            "
          >
            <h1 class="navbar-brand">
              <span
                >{{
                  this.$session.get("user_type").charAt(0).toUpperCase() +
                  this.$session.get("user_type").slice(1)
                }}
                Dashboard</span
              >
            </h1>
            <div class="dashboard_log my-2">
              <div class="d-flex align-items-center">
                <div class="account_money">
                  <ul class="d-flex" v-if="holidays.length > 0">
                    <li>
                      <span
                        >Note: we will not process any top-ups during weekends
                        and following Hong Kong Public Holiday.</span
                      >
                    </li>
                    <li class="usd" v-for="hd in holidays" :key="hd.id">
                      <span>{{ hd.holiday_title }} {{ hd.holiday_date }}</span>
                    </li>
                  </ul>
                  <ul class="d-flex" v-else>
                    <li>
                      <span
                        >Note: We will not process any top-ups during
                        weekends.</span
                      >
                    </li>
                  </ul>
                </div>
                <div class="profile_log dropdown">
                  <div class="user" @click="show = !show">
                    <span class="thumb"><i class="la la-user"></i></span>
                    <span class="name">{{ this.$session.get("name") }}</span>
                    <span class="arrow"><i class="la la-angle-down"></i></span>
                  </div>
                  <div
                    class="dropdown-menu dropdown-menu-right"
                    :class="{ show: show }"
                    @click.capture="show = !show"
                  >
                    <router-link to="/dashboard/accounts" class="dropdown-item">
                      <i class="la la-user"></i> Account
                    </router-link>
                    <!--<router-link to="/dashboard/history" class="dropdown-item">
                                            <i class="la la-book"></i> History
                                        </router-link>-->
                    <router-link to="/dashboard/settings" class="dropdown-item">
                      <i class="la la-cog"></i> Setting
                    </router-link>
                    <a
                      href="javascript:;"
                      v-on:click="logout()"
                      class="dropdown-item logout"
                    >
                      <i class="la la-sign-out"></i> Logout
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </nav>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { API_BASE_URL } from "./../../config";
import axios from "axios";
export default {
  data() {
    return {
      show: false,
      holidays: {},
    };
  },
  beforeCreate: function () {
    if (!this.$session.exists()) {
      this.$router.push("/sign-in");
    }
  },
  mounted() {
    this.getHolidays();
  },
  methods: {
    logout: function () {
      let headers = {
        Authorization: "Bearer " + this.$session.get("authtoken"),
        Accept: "application/json",
      };
      //console.log(headers);
      let API_URL = API_BASE_URL + "/logout";
      return axios
        .post(API_URL, this.form_individual, { headers })
        .then((res) => {
          this.$session.destroy();
          this.$router.push("/");
        })
        .catch((error) => {
          // toast.error(error.response.data.error);
        })
        .finally((error) => {});
    },
    getHolidays() {
      let headers = {
        Authorization: "Bearer " + this.$session.get("authtoken"),
        Accept: "application/json",
      };
      //console.log(headers);
      return axios
        .get(API_BASE_URL + "/get/monthly/public/holidays", { headers })
        .then((res) => {
          this.holidays = res.data.response;
        })
        .catch((error) => {})
        .finally((error) => {
          //loader.hide();
        });
    },
  },
};
</script>