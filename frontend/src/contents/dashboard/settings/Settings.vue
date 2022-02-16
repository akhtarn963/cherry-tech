<template>
  <div class="content-body">
    <div class="container-fluid">
      <div class="row">
        <div
          class="col-xl-3 col-md-4"
          v-if="this.$session.get('ref_model_id') == '1'"
        >
          <div class="card settings_menu">
            <div class="card-header">
              <h4 class="card-title">Settings</h4>
            </div>
            <div class="card-body">
              <ul>
                <li class="nav-item">
                  <router-link to="/dashboard/settings" class="nav-link side">
                    <i class="la la-user"></i>
                    <span>Edit Profile</span>
                  </router-link>
                </li>
                <li class="nav-item">
                  <router-link
                    to="/dashboard/settings/account-setting"
                    class="nav-link side"
                  >
                    <i class="la la-lock"></i>
                    <span>Account Settings</span>
                  </router-link>
                </li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-md-4" v-else>
          <div class="card settings_menu">
            <div class="card-header">
              <h4 class="card-title">Settings</h4>
            </div>
            <div class="card-body">
              <ul>
                <li class="nav-item">
                  <router-link to="/dashboard/settings" class="nav-link side">
                    <i class="la la-user"></i>
                    <span>Edit Profile</span>
                  </router-link>
                </li>
                <li class="nav-item">
                  <router-link
                    to="/dashboard/settings/account-setting"
                    class="nav-link side"
                  >
                    <i class="la la-lock"></i>
                    <span>Account Settings</span>
                  </router-link>
                </li>
                <li
                  class="nav-item"
                  v-if="this.$session.get('user_type') == 'company'"
                >
                  <router-link
                    to="/dashboard/settings/company-verification"
                    class="nav-link side"
                  >
                    <i class="la la-file"></i>
                    <span>Company Verification</span>
                  </router-link>
                </li>
                <li class="nav-item">
                  <router-link
                    to="/dashboard/settings/cards"
                    class="nav-link side"
                  >
                    <i class="las la-credit-card"></i>
                    <span>My Card(s)</span>
                  </router-link>
                </li>
                <li class="nav-item">
                  <router-link
                    to="/dashboard/settings/applications"
                    class="nav-link side"
                  >
                    <i class="la la-file"></i>
                    <span>My Applications</span>
                  </router-link>
                </li>
                <li
                  class="nav-item"
                  v-if="this.$session.get('user_type') == 'company'"
                >
                  <router-link
                    to="/dashboard/settings/company-staff"
                    class="nav-link side"
                  >
                    <i class="la la-users"></i>
                    <span>Company Card Holders</span>
                  </router-link>
                </li>
                <!--<li class="nav-item">
                                    <router-link to="/dashboard/settings/preferences" class="nav-link side">
                                        <i class="la la-cog"></i>
                                        <span>Preferences</span>
                                    </router-link>
                                </li>                                
                                <li class="nav-item">
                                    <router-link to="/dashboard/settings/linked-account" class="nav-link side">
                                        <i class="la la-university"></i>
                                        <span>Linked Account</span>
                                    </router-link>
                                </li>-->
              </ul>
            </div>
          </div>
        </div>
        <div class="col-xl-9 col-md-8">
          <router-view />
        </div>
      </div>
    </div>
  </div>
</template>