/* <template>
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
                  <!--<span>Hello</span>-->
                  <h4 class="mb-2">
                    {{ user_data.first_name }} {{ user_data.last_name }}
                  </h4>
                  <p
                    class="mb-1"
                    v-if="
                      this.$session.get('user_type') == 'individual' ||
                      this.$session.get('user_type') == 'staff'
                    "
                  >
                    <span><i class="fa fa-phone mr-2 text-primary"></i></span>
                    {{ user_data.phone }}
                  </p>
                  <p
                    class="mb-1"
                    v-if="this.$session.get('user_type') == 'company'"
                  >
                    <span><i class="fa fa-phone mr-2 text-primary"></i></span>
                    {{ user_data.company_phone }}
                  </p>
                  <p class="mb-1">
                    <span
                      ><i class="fa fa-envelope mr-2 text-primary"></i
                    ></span>
                    {{ user_data.email }}
                  </p>
                </div>
              </div>

              <ul class="card-profile__info">
                <li>
                  <h5 class="mr-2">Mailing Address:</h5>
                  <span
                    class="text-muted address"
                    v-if="
                      (this.$session.get('user_type') == 'individual' ||
                        this.$session.get('user_type') == 'staff') &&
                      this.$session.get('ref_model_id') == 0
                    "
                    >{{ user_data.present_address }},{{
                      user_data.present_post_code
                    }},{{ user_data.present_city }},
                    {{ user_data.present_country }}</span
                  >
                  <span
                    class="text-muted address"
                    v-if="
                      (this.$session.get('user_type') == 'individual' ||
                        this.$session.get('user_type') == 'staff') &&
                      this.$session.get('ref_model_id') == 1
                    "
                    >{{ user_data.perm_address }},{{user_data.perm_post_code}},{{ user_data.perm_city }},
                    {{ user_data.perm_country }}</span
                  >
                  <span
                    class="text-muted"
                    v-if="this.$session.get('user_type') == 'company'"
                    >{{ user_data.address }},{{ user_data.city }},
                    {{ user_data.country }}</span
                  >
                </li>
                <li class="mb-1">
                  <h5 class="mr-2">Total Log :</h5>
                  <span class="text-muted address" v-if="logs.total_log"
                    >{{ logs.total_log }} Time (Today
                    {{ logs.today_logs }} Times)</span
                  >
                </li>
                <li>
                  <h5 class="text-danger mr-2">Last Log :</h5>
                  <span class="text-danger address">{{ logs.last_login }}</span>
                </li>
              </ul>
              <!--<div class="social-icons">
                                <a class="facebook text-center" href="javascript:void(0)"><span><i
                                        class="fa fa-facebook"></i></span></a>
                                <a class="twitter text-center" href="javascript:void(0)"><span><i
                                        class="fa fa-twitter"></i></span></a>
                                <a class="youtube text-center" href="javascript:void(0)"><span><i
                                        class="fa fa-youtube"></i></span></a>
                                <a class="googlePlus text-center" href="javascript:void(0)"><span><i
                                        class="fa fa-google"></i></span></a>
                            </div> -->
            </div>
          </div>
        </div>
      </div>
      <div class="row" v-if="this.$session.get('ref_model_id') == '1'">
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
        <div class="row" v-else>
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

              <div class="d-flex justify-content-between my-4">
                <div>
                  <p class="mb-1">TopUp this month</p>
                  <h4>
                    {{ card.top_up_month }} USD [
                    {{ card.top_up_month_hkd }} HKD ]
                  </h4>
                </div>
                <!-- <div>
                  <p class="mb-1">Transfer this month</p>
                  <h4>
                    {{ card.transfer_month }} USD [
                    {{ card.transfer_month_hkd }} HKD ]
                  </h4>
                </div> -->
              </div>

              <div class="btn-group mb-3">
                <router-link
                  to="/dashboard/top-up/topupcrypto"
                  class="btn btn-primary"
                  >Crypto TopUp</router-link
                >
                <router-link
                  to="/dashboard/top-up/topup"
                  class="btn btn-success"
                  >TopUp by Fiat</router-link
                >
                <!--<button class="btn btn-primary">Transfer</button>
                                <button class="btn btn-success">TopUp</button> -->
              </div>
            </div>
          </div>
        </div>
        </div>
      </div>
      <div class="row" v-if="this.$session.get('ref_model_id') != '1'">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-header border-0">
              <h4 class="card-title">All Activities</h4>
            </div>
            <div class="card-body pt-0">
              <div class="transaction-table">
                <div class="table-responsive">
                  <table class="table mb-0 table-responsive-sm">
                    <thead>
                      <tr>
                        <th>Type</th>
                        <th>Payment Type</th>
                        <th>Card Number</th>
                        <th>Amount Send</th>
                        <th>Amount Received</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody v-if="topups.length > 0">
                      <tr v-for="top in topups" :key="top.id">
                        <td>
                          <span class="buy-thumb"
                            ><i class="la la-arrow-up"></i
                          ></span>
                        </td>
                        <td>
                          {{
                            top.payment_method.charAt(0).toUpperCase() +
                            top.payment_method.slice(1)
                          }}
                        </td>
                        <td>
                          {{ top.card_no }}
                        </td>
                        <td class="text-success">{{ top.amount }} USD</td>
                        <td class="text-success">
                          {{ top.amount_received }} USD
                        </td>
                        <td>
                          <span
                            v-if="top.status == 'submitted'"
                            class="badge badge-info"
                            >Submitted</span
                          >
                          <span
                            v-else-if="top.status == 'inprogress'"
                            class="badge badge-warning"
                            >In Progress</span
                          >
                          <span
                            v-else-if="top.status == 'success'"
                            class="badge badge-success"
                            >Success</span
                          >
                          <span
                            v-else-if="top.status == 'failed'"
                            class="badge badge-danger"
                            >Failed</span
                          >
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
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
      user_data: {},
      cards: {},
      topups: {},
      topups: {},
      logs: {},
      exchangeRate: "",
    };
  },

  validations: {},
  mounted() {
    this.userData();
    this.topUps();
  },
  methods: {
    userData() {
      let userID = this.$session.get("ref_model_id");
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
      if (this.$session.get("user_type") == "company") {
        API_URL = API_BASE_URL + "/get/company/customer/profile";
      } else {
        API_URL = API_BASE_URL + "/get/individual/account/detail";
      }
      return axios
        .get(API_URL, { headers })
        .then((res) => {
          this.user_data = res.data.response;
          this.cards = res.data.cards;
          this.logs = res.data.logs;
          this.exchangeRate = res.data.exchangeRate;
          var theTime = moment.utc(res.data.logs.last_login).toDate(); // moment date object in local time
          this.logs.last_login = moment(theTime).format("DD MMMM, YYYY HH:mm"); //format the moment time object to string
        })
        .catch((error) => {
          //toast.error(error.response.data.error);
        })
        .finally((error) => {
          loader.hide();
        });
    },
    topUps() {
      let headers = {
        Authorization: "Bearer " + this.$session.get("authtoken"),
        Accept: "application/json",
      };
      //console.log(headers);
      return axios
        .get(API_BASE_URL + "/get/top-ups", { headers })
        .then((res) => {
          this.topups = res.data.response;
        })
        .catch((error) => {})
        .finally((error) => {});
    },
  },
};
</script>
<style scoped>
.address {
  float: left;
  width: 50% !important;
}
.text-muted {
  float: left;
  width: 50%;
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
</style> */