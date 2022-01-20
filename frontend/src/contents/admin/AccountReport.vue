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
                <div
                  class="media-body"
                  v-if="
                    user.user_type == 'individual' || user.user_type == 'staff'
                  "
                >
                  <h4 class="mb-2">
                    {{ user.first_name }} {{ user.last_name }}
                  </h4>
                  <p class="mb-1">
                    <span><i class="fa fa-phone mr-2 text-primary"></i></span>
                    {{ user.phone }}
                  </p>
                  <p class="mb-1">
                    <span
                      ><i class="fa fa-envelope mr-2 text-primary"></i
                    ></span>
                    {{ user.email }}
                  </p>
                </div>
                <div class="media-body" v-if="user.user_type == 'company'">
                  <h4 class="mb-2">{{ other_info.company_name }}</h4>
                  <p class="mb-1">
                    <span><i class="fa fa-phone mr-2 text-primary"></i></span>
                    {{ other_info.company_phone }}
                  </p>
                  <p class="mb-1">
                    <span
                      ><i class="fa fa-envelope mr-2 text-primary"></i
                    ></span>
                    {{ user.email }}
                  </p>
                </div>
              </div>

              <ul
                class="card-profile__info"
                v-if="
                  user.user_type == 'individual' || user.user_type == 'staff'
                "
              >
                <li>
                  <h5 class="mr-2">Dob :</h5>
                  <span class="text-muted">{{ other_info.birth_date }}</span>
                </li>
                <li>
                  <h5 class="mr-2">Gender :</h5>
                  <span class="text-muted">{{
                    other_info.gender.charAt(0).toUpperCase() +
                    other_info.gender.slice(1)
                  }}</span>
                </li>
                <li>
                  <h5 class="mr-2">Permanent Country :</h5>
                  <span class="text-muted">{{ other_info.perm_country }}</span>
                </li>
                <li>
                  <h5 class="mr-2">Resident Country :</h5>
                  <span class="text-muted">{{
                    other_info.present_country
                  }}</span>
                </li>
                <li>
                  <h5 class="mr-2">Present Address :</h5>
                  <span class="text-muted address"
                    >{{ other_info.present_address }},
                    {{ other_info.present_post_code }},
                    {{ other_info.present_city }},
                    {{ other_info.present_country }}</span
                  >
                </li>
                <li>
                  <h5 class="mr-2">Mailing Address :</h5>
                  <span class="text-muted address"
                    >{{ other_info.perm_address }},
                    {{ other_info.perm_post_code }},
                    {{ other_info.perm_city }},
                    {{ other_info.perm_country }}</span
                  >
                </li>
              </ul>

              <ul class="card-profile__info" v-if="user.user_type == 'company'">
                <li>
                  <h5 class="mr-2">Registration No. :</h5>
                  <span class="text-muted">{{ other_info.reg_no }}</span>
                </li>
                <li>
                  <h5 class="mr-2">Address :</h5>
                  <span class="text-muted">{{ other_info.address }}</span>
                </li>
                <li>
                  <h5 class="mr-2">City :</h5>
                  <span class="text-muted">{{ other_info.city }}</span>
                </li>
                <li>
                  <h5 class="mr-2">Post Code :</h5>
                  <span class="text-muted">{{ other_info.post_code }}</span>
                </li>
                <li>
                  <h5 class="mr-2">Country :</h5>
                  <span class="text-muted">{{ other_info.country }}</span>
                </li>
              </ul>
            </div>
          </div>
        </div>
        <div
          class="col-xl-4 col-lg-4 col-md-6"
          v-if="cards.length > 0"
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
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-xl-12 col-lg-12 col-md-6">
          <div class="card profile_card">
            <div class="card-header"><h4 class="card-title">Reports</h4></div>
            <div class="card-body">
              <form
                @submit.prevent="submit"
                name="myform"
                class="personal_validate"
                style="width: 100%"
              >
                <div class="form-row reports">
                  <validate-field
                    title="Report Type"
                    ref="status"
                    field="report_type"
                    :validations.sync="$v.data.report_type"
                    class="col-xl-3"
                  >
                    <select
                      v-model="$v.data.report_type.$model"
                      id="report_type"
                      class="form-control"
                      name="report_type"
                    >
                      <option value="topup">Top Up by Fiat Transactions</option>
                      <option value="cryptotopup">Top Up by Crypto Transactions</option>
                      <option value="spending">Spending Transactions</option>
                      <option value="all">All Transactions</option>
                    </select>
                  </validate-field>
                  <validate-field
                    title="Cards"
                    ref="card_id"
                    field="card_id"
                    :validations.sync="$v.data.card_id"
                    class="col-xl-3"
                  >
                    <select
                      v-model="$v.data.card_id.$model"
                      id="card_id"
                      class="form-control"
                      name="card_id"
                    >
                      <option
                        v-for="card in cards"
                        :value="card.card_id"
                        :key="card.card_id"
                      >
                        {{ card.card_no }}
                      </option>
                    </select>
                  </validate-field>
                  <validate-field
                    title="From Date"
                    ref="from_date"
                    field="from"
                    :validations.sync="$v.data.from_date"
                    class="col-xl-3"
                  >
                    <datepicker
                      v-model="$v.data.from_date.$model"
                      name="from_date"
                      input-class="form-control"
                    >
                    </datepicker>
                  </validate-field>
                  <validate-field
                    title="To Date"
                    ref="to_date"
                    field="from"
                    :validations.sync="$v.data.to_date"
                    class="col-xl-3"
                  >
                    <datepicker
                      v-model="$v.data.to_date.$model"
                      name="to_date"
                      input-class="form-control"
                    >
                    </datepicker>
                  </validate-field>
                </div>
                <div class="form-row">
                  <div class="col-xl-3">
                    <input
                      type="checkbox"
                      name="is_summary"
                      id="is_summary"
                      v-model="is_summary"
                      value="1"
                    />
                    <label class="otp_label" for="is_summary">
                      Show summary report</label
                    >
                  </div>
                </div>
                <div class="form-row">
                  <validate-field
                    v-if="is_summary == 1"
                    title="Report By"
                    field="report_by"
                    :validations.sync="$v.data.report_by"
                    class="col-xl-3"
                  >
                    <select
                      v-model="$v.data.report_by.$model"
                      id="report_by"
                      class="form-control"
                      name="report_by"
                    >
                      <option value="weekly">Weekly</option>
                      <option value="monthly">Monthly</option>
                      <option value="annually">Annually</option>
                    </select>
                  </validate-field>
                  <validate-field
                    title="Filter By Amount"
                    field="filter_by"
                    :validations.sync="$v.data.filter_by"
                    class="col-xl-3"
                  >
                    <select
                      v-model="$v.data.filter_by.$model"
                      id="filter_by"
                      class="form-control"
                      name="filter_by"
                    >
                      <option value="=">Equal to</option>
                      <option value=">=">Greater than or equal to</option>
                      <option value="<=">Less than or equal to</option>
                    </select>
                  </validate-field>
                  <validate-field
                    title="Amount [USD]"
                    field="amount"
                    :validations.sync="$v.data.amount"
                    placeholder="Enter amount"
                    class="col-xl-3"
                  ></validate-field>
                  <div style="margin-top: 36px" class="form-group col-xl-2">
                    <button class="btn btn-success btn-block">Submit</button>
                  </div>
                  <div
                    style="margin-top: 36px; margin-left: 20px"
                    class="form-group col-xl-2"
                  >
                    <button
                      @click="clearFilter()"
                      type="button"
                      class="btn btn-warning btn-block"
                    >
                      Clear Filter
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-xl-12">
          <div class="card">
            <div class="card-header border-0">
              <h4 class="card-title">
                {{
                  data.report_type.charAt(0).toUpperCase() +
                  data.report_type.slice(1)
                }}
                Transaction Data
              </h4>
            </div>
            <div class="card-body pt-0">
              <div class="transaction-table">
                <div class="table-responsive">
                  <button
                    v-if="
                      data.report_by == '' &&
                      (reports.length > 0 || data.search)
                    "
                    @click="submit()"
                    class="btn btn-success px-4 float-right mt-4"
                  >
                    <i class="fa fa-search"></i>
                  </button>
                  <validate-field
                    v-if="
                      data.report_by == '' &&
                      (reports.length > 0 || data.search)
                    "
                    title=""
                    field="search"
                    :validations.sync="$v.data.search"
                    placeholder="Search by Merchant Name"
                    class="col-xl-4 float-right"
                  ></validate-field>
                  <button
                    v-if="reports.length > 0"
                    @click="exportData('pdf')"
                    class="btn btn-secondary px-4 float-right mt-4"
                  >
                    <i class="fa fa-file-pdf-o"></i> PDF
                  </button>
                  <button
                    v-if="reports.length > 0"
                    @click="exportData('excel')"
                    class="btn btn-secondary px-4 float-right mt-4 mr-2"
                  >
                    <i class="fa fa-file-excel-o"></i> Excel
                  </button>
                  <!-- For top up -->
                  <table
                    class="table mb-0 table-responsive-sm"
                    v-if="data.report_type == 'topup'"
                  >
                    <thead>
                      <tr>
                        <th width="20%">Amount Sent[USD]</th>
                        <th width="20%">Service Charges 3% [USD]</th>
                        <th width="20%">Amount Received[USD]</th>
                        <th width="20%">Account Number</th>
                        <th width="20%">Transaction Date</th>
                      </tr>
                    </thead>
                    <tbody v-if="reports.length > 0">
                      <tr v-for="(dt, index) in reports" :key="index">
                        <td class="text-success">{{ dt.amount }}</td>
                        <td class="text-success">
                          {{ dt.service_charges_value }}
                        </td>
                        <td class="text-success">{{ dt.amount_received }}</td>
                        <td>{{ dt.card_no }}</td>
                        <td>{{ dt.trans_date }}</td>
                      </tr>
                      <tr v-if="reports.length == 0">
                        <td colspan="8" class="text-center">No Data found!</td>
                      </tr>
                    </tbody>
                  </table>
                  <!--  for crypto -->
                  <table
                    class="table mb-0 table-responsive-sm"
                    v-else-if="data.report_type == 'cryptotopup'"
                    >
                    <thead>
                      <tr>
                        <th  width="10%">Network</th>
                        <th  width="10%">Card No.</th>
                        <th  width="10%">Crypto Amount Send[USDT]</th>
                        <th  width="10%">Service Charges 1.5% [USDT]</th>
                        <th  width="10%">Crypto Amount Received[USDT]</th>
                        <th  width="10%">Fiat Amount Received[USD]</th>        
                        <th  width="10%">Fiat Amount Received[HKD]</th>  
                        <th  width="10%">Transaction Hash</th> 
                        <th  width="10%">Sending Wallet Address</th>                                                       
                        <th  width="10%">Transaction Date</th>
                      </tr>
                    </thead>
                    <tbody v-if="reports.length > 0">
                      <tr v-for="dt in reports" :key="dt.id">
                        <td>{{ dt.crypto_network }}</td>
                        <td>{{ dt.card_no }}</td>
                        <td class="text-success">{{ dt.amount }}</td>
                        <td class="text-success">{{ dt.service_charges_value }}</td>
                        <td class="text-success">{{ dt.amount_received }}</td>     
                        <td class="text-success">{{ dt.amount_received_usd }}</td>    
                        <td class="text-success">{{ dt.amount_received_hkd }}</td>     
                        <td style="width:100px;word-break: break-word;">{{ dt.transaction_hash }}</td>      
                        <td>{{ dt.sending_wallet_address }}</td>                            
                        <td>{{ dt.trans_date }}</td>
                      </tr>
                    </tbody>
                    <tbody v-if="reports.length == 0">                      
                      <tr>
                        <td colspan="10" class="text-center">No Data found!</td>
                      </tr>
                    </tbody>
                  </table>
                  <!-- For others -->
                  <table class="table mb-0 table-responsive-sm" v-else>
                    <thead>
                      <tr>
                        <th  width="10%">Account Number</th>
                        <th width="10%">Amount in USD</th>
                        <th width="10%">Amount in HKD</th>
                        <th width="10%" v-if="data.report_by == ''">Merchant Code</th>
                        <th width="10%" v-if="data.report_by == ''">Merchant Name</th>
                        <th width="10%">Local Currency</th>
                        <th width="10%">Spending Amount</th>
                        <th width="10%" v-if="data.report_by == ''">Reference No.</th>
                        <th width="10%">Transaction Date</th>
                        <th width="10%" v-if="data.report_by == ''">Description</th>
                      </tr>
                    </thead>
                    <tbody v-if="reports.length > 0">
                      <tr v-for="dt in reports" :key="dt.refNumber">
                        <td>{{ dt.acctNumber }}</td>
                        <td
                          :class="
                            dt.billAmountusd > 0
                              ? 'text-success'
                              : 'text-danger'
                          "
                        >
                          {{ dt.billAmountusd }}
                        </td>
                        <td
                          :class="
                            dt.billAmount > 0 ? 'text-success' : 'text-danger'
                          "
                        >
                          {{ dt.billAmount }}
                        </td>
                        <td v-if="data.report_by == ''">{{ dt.merchCode }}</td>
                        <td v-if="data.report_by == ''">
                          {{ dt.merchantName }}
                        </td>
                        <td>{{ dt.transCurrency }}</td>
                        <td
                          :class="
                            dt.transAmount > 0 ? 'text-success' : 'text-danger'
                          "
                        >
                          {{ dt.transAmount }}
                        </td>
                        <td v-if="data.report_by == ''">{{ dt.refNumber }}</td>
                        <td>{{ dt.transDate }}</td>
                        <td v-if="data.report_by == ''">
                          {{ dt.transDescription }}
                        </td>
                      </tr>
                      <tr v-if="reports.length == 0">
                        <td colspan="5" class="text-center">No Data found!</td>
                      </tr>
                    </tbody>
                    <!--<tfoot>
                                        <tr v-if="reports.length > 0">
                                            <td></td>
                                            <td class="text-success">Total Amount:</td>
                                            <td class="text-success">{{ totalTopUp }}</td>
                                            <td class="text-danger">{{ totalTopUp }}</td>                                      
                                        </tr>
                                    </tfoot>-->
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
      user: {},
      cards: {},
      other_info: {},
      totalTopUp: 0,
      data: {
        report_type: "",
        card_id: "",
        from_date: "",
        to_date: "",
        report_by: "",
        filter_by: "",
        amount: "",
        search: "",
      },
      reports: {},
      is_summary: 0,
    };
  },

  validations: {
    user: {
      first_name: {},
      last_name: {},
      email: {},
      phone: {},
      status: {},
    },
    data: {
      report_type: { required },
      card_id: { required },
      from_date: { required },
      to_date: { required },
      report_by: {},
      filter_by: {},
      amount: {},
      search: {},
    },
  },
  mounted() {
    this.EditRecord();
  },
  beforeCreate: function () {
    if (!this.$session.exists()) {
      this.$router.push("/admin/sign-in");
    }
  },
  methods: {
    EditRecord() {
      let userID = this.$route.params.id;

      let headers = {
        Authorization: "Bearer " + this.$session.get("authtoken"),
        Accept: "application/json",
      };
      //console.log(headers);
      return axios
        .get(API_BASE_URL + "/get/user/" + userID, { headers })
        .then((res) => {
          this.user = res.data.response;
          this.cards = res.data.cards;
          this.other_info = res.data.other_info;
        })
        .catch((error) => {
          //toast.error(error.response.data.error);
        })
        .finally((error) => {
          //loader.hide();
        });
    },
    clearFilter() {
      this.data.report_type = "";
      this.data.card_id = "";
      this.data.from_date = "";
      this.data.to_date = "";
      this.data.report_by = "";
      this.data.filter_by = "";
      this.data.amount = "";
      this.data.search = "";
    },
    submit() {
      this.data.user_id = this.$route.params.id;
      this.$v.$touch();
      console.log(this.$v);
      if (!this.$v.$invalid) {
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
        this.data.report_by = this.is_summary == 1 ? this.data.report_by : "";
        return axios
          .post(API_BASE_URL + "/get-reports", this.data, { headers })
          .then((res) => {
            this.reports = res.data.response;
            this.total_topUp();
          })
          .catch((error) => {})
          .finally((error) => {
            loader.hide();
          });
      }
    },
    exportData(data_type) {
      var fileDownload = require("js-file-download");
      this.$v.$touch();
      console.log(this.$v);
      if (!this.$v.$invalid) {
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
        let sm = this.data.report_by ? 0 : 1; //show merchant
        if (this.data.report_type == "topup") {
          API_URL = API_BASE_URL + "/export/topup/report";
        } else if (this.data.report_type == "cryptotopup") {
          API_URL = API_BASE_URL + "/export/crypto/report";
        } else {
          API_URL = API_BASE_URL + "/export/excel/report";
        }
        axios({
          url: API_URL,
          method: "POST",
          responseType: "blob",
          headers: headers,
          data: { reports: this.reports, export_type: data_type, sm: sm },
        })
          .then((res) => {
            if (data_type == "excel") {
              fileDownload(
                res.data,
                this.data.report_type + "_transactions.xlsx"
              );
            } else {
              fileDownload(
                res.data,
                this.data.report_type + "_transactions.pdf"
              );
            }
          })
          .catch((error) => {})
          .finally((error) => {
            loader.hide();
          });
      }
    },
    total_topUp() {
      this.totalTopUp = 0;
      this.reports.forEach((value, index) => {
        if (value.status == "success") {
          this.totalTopUp = parseInt(this.totalTopUp) + parseInt(value.amount);
        }
      });
    },
  },
};
</script>
<style scoped>
.content-body {
  margin-left: 260px !important;
}
li {
    list-style: none;
    float: left;
    width: 100%;
}
</style>