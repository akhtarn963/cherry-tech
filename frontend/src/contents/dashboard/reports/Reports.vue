<template>
  <div class="content-body">
    <div class="container-fluid">
      <div class="row">
        <div class="col-xl-2 col-md-3">
          <div class="card settings_menu">
            <div class="card-header">
              <h4 class="card-title">Reports</h4>
            </div>
            <div class="card-body">
              <ul>
                <li class="nav-item">
                  <router-link to="/dashboard/reports" class="nav-link side">
                    <i class="fa fa-usd"></i>
                    <span>Top Up By Fiat</span>
                  </router-link>
                </li>
                <li
                  class="nav-item"
                  v-if="this.$session.get('ref_model_id') != '1'"
                >
                  <router-link
                    to="/dashboard/reports/top-up-crypto"
                    class="nav-link side"
                  >
                    <i class="fa fa-btc"></i>
                    <span>Top Up By Crypto</span>
                  </router-link>
                </li>
                <li class="nav-item">
                  <router-link
                    to="/dashboard/reports/spendings"
                    class="nav-link side"
                  >
                    <i class="fa fa-money"></i>
                    <span>Spendings</span>
                  </router-link>
                </li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col-xl-10 col-md-9">
          <router-view />
        </div>
      </div>
    </div>
  </div>
</template>