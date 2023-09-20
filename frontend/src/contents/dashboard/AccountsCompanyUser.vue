<template>
  <div class="content-body">
    <div class="container-fluid">
      <div class="row">
        <div class="col-xl-4 col-lg-4 col-md-6">
          <div class="card profile_card">
            <div class="card-body">
              <div class="media">
                <img
                  class="mr-3 rounded-circle mr-0 mr-sm-3"
                  src="/images/profile/3.png"
                  width="60"
                  height="60"
                  alt=""
                />
                <div class="media-body">
                  <h4 class="mb-2">
                    {{ staff.first_name }} {{ staff.last_name }}
                  </h4>
                  <!-- <p class="mb-1">
                    <span
                      ><i class="fa fa-briefcase mr-2 text-primary"></i
                    ></span>
                    {{ staff.designation }}
                  </p> -->
                  <p class="mb-1">
                    <span><i class="fa fa-phone mr-2 text-primary"></i></span>
                    {{ staff.phone }}
                  </p>
                  <p class="mb-1">
                    <span><i class="fa fa-envelope mr-2 text-primary"></i></span
                    >{{ staff.email }}
                  </p>
                </div>
              </div>

              <ul class="card-profile__info">
                <li>
                  <h5 class="mr-4">Status :</h5>
                  <span class="text-muted">
                    <span
                      class="badge badge-warning"
                      v-if="staff.status == 'inactive'"
                    >
                      InActive
                    </span>
                    <span
                      class="badge badge-success"
                      v-if="staff.status == 'active'"
                    >
                      Active
                    </span>
                    <span
                      class="badge badge-danger"
                      v-if="staff.status == 'blocked'"
                    >
                      Blocked
                    </span>
                  </span>
                </li>
                <li>
                  <h5 class="mr-4">Address</h5>
                  <span class="text-muted">{{ staff.address }}</span>
                </li>
                <li class="mb-1">
                  <h5 class="mr-4">Total Log :</h5>
                  <span v-if="logs.total_log"
                    >{{ logs.total_log }} Time (Today
                    {{ logs.today_logs }} Times)</span
                  >
                </li>
                <li>
                  <h5 class="text-danger mr-4">Last Log :</h5>
                  <span class="text-danger">{{ logs.last_login }}</span>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div
          class="col-xl-4 col-lg-4 col-md-6"
          v-for="card in cards"
          :key="card.card_no"
        >
          <div class="card acc_balance" v-if="card.card_no">
            <div class="card-header">
              <h4 class="card-title">Prepaid Card - {{ card.card_no }}</h4>
            </div>
            <div class="card-body">
              <span>Available Balance</span>
              <h3>{{ card.balance_usd }} USD [ {{ card.balance_hkd }} HKD ]</h3>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import app from "@app/App.vue";
import validateField from "@app/components/ValidateField.vue";
import { required, email, minLength } from "vuelidate/lib/validators";
import axios from "axios";
import { API_BASE_URL } from "./../../config";
import "izitoast/dist/css/iziToast.min.css";
import iZtoast from "izitoast";
import moment from "moment";

const toast = {
  error: (message, title = "Error") => {
    return iZtoast.error({
      title: title,
      message: message,
      position: "topRight",
      backgroundColor: "#FF788E",
      messageColor: "#FFF",
    });
  },
  success: (message, title = "Success") => {
    return iZtoast.success({
      title: title,
      message: message,
      position: "topRight",
      backgroundColor: "#63b43e",
      messageColor: "#FFF",
    });
  },
};

export default {
  extends: app,
  components: { validateField },

  data() {
    return {
      staff: {},
      cards: {},
      topups: {},
      logs: {},
      hello: "Hello",
    };
  },

  validations: {},
  mounted() {
    this.userData();
  },
  methods: {
    userData() {
      let staffID = this.$route.params.id;
      let loader = this.$loading.show({
        // Optional parameters
        container: this.fullPage ? null : this.$refs.formContainer,
        canCancel: false,
        onCancel: this.onCancel,
        color: "#342C58",
      });
      let headers = {
        Authorization: "Bearer " + this.$session.get("authtoken"),
        Accept: "application/json",
      };
      let API_URL = "";
      API_URL = API_BASE_URL + "/get/company-staff/" + staffID;
      return axios
        .get(API_URL, { headers })
        .then((res) => {
          this.staff = res.data.response;
          this.cards = res.data.cards;
          this.logs = res.data.logs;
          this.cards.ref_model_id = this.$session.get("ref_model_id");
        })
        .catch((error) => {
          //toast.error(error.response.data.error);
        })
        .finally((error) => {
          loader.hide();
        });
    },
  },
};
</script>
<style>
.linked_account li .verify .inprogress span {
  background: #fe9431;
}
</style>
<style scoped>
.address {
  float: left;
  width: 50% !important;
}
.text-muted {
  float: left;
  width: 46%;
}
.text-danger {
  float: left;
  width: 47%;
}
li {
  list-style: none;
  float: left;
  width: 100%;
}
</style> 