<template>
  <div class="content-body">
    <div class="container-fluid">
      <div class="row">
        <div class="col-xl-3 col-md-4">
          <div class="card settings_menu">
            <div class="card-header">
              <h4 class="card-title">Account Type</h4>
            </div>
            <div class="card-body">
              <ul class="side">
                <li class="nav-item">
                  <router-link to="/admin/account" class="nav-link side">
                    <i class="la la-users"></i>
                    <span>User Management</span>
                  </router-link>
                </li>
                <li class="nav-item">
                  <router-link
                    to="/admin/account/company"
                    class="nav-link side"
                  >
                    <i class="la la-university"></i>
                    <span>Create Company Account</span>
                  </router-link>
                </li>
                <li class="nav-item">
                  <router-link
                    to="/admin/account/individual"
                    class="nav-link side"
                  >
                    <i class="la la-user"></i>
                    <span>Create Individual Account</span>
                  </router-link>
                </li>
                <li class="nav-item">
                  <router-link
                    to="/admin/account/pending-topups"
                    class="nav-link side"
                  >
                    <i class="las la-credit-card"></i>
                    <span>Pending Top Ups</span>
                  </router-link>
                </li>
                <!-- <li class="nav-item">
                  <router-link
                    to="/admin/account/card-list"
                    class="nav-link side"
                  >
                    <i class="las la-credit-card"></i>
                    <span>Cards List</span>
                  </router-link>
                </li> -->
                <li class="nav-item">
                  <router-link
                    to="/admin/account/assign-cards"
                    class="nav-link side"
                  >
                    <i class="las la-credit-card"></i>
                    <span>Assign Cards</span>
                  </router-link>
                </li>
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

<style>
.table thead th {
  font-size: 19px;
}
</style>
<style scoped>
.content-body {
  margin-left: 260px !important;
}
</style>