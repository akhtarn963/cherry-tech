<template>
    <div class="card">
        <div class="card-header">
            <h4 class="card-title">My Cards</h4>
        </div>
        <div class="mt-2 ml-4">
            <router-link to="/dashboard/settings/apply-card" class="btn btn-success px-4">Apply For Card</router-link> <router-link to="/dashboard/settings/apply-company-card" class="btn btn-primary px-4">Apply For Company Card</router-link>
        </div>
        <div class="card-body">
            <div class="form">
                <ul class="linked_account">
                    <li>
                        <div class="row">
                            <div class="col-9">
                                <div class="media">
                                    <span class="mr-3"><i class="fa fa-credit-card"></i></span>
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-1">Debit Card</h5>
                                        <p>Prepaid Card XXX-1818</p>
                                    </div>
                                    <!-- <div class="edit-option">
                                        <a href="#"><i class="fa fa-eye"></i></a>
                                        <a href="#"><i class="fa fa-pencil"></i></a>
                                        <a href="#"><i class="fa fa-trash"></i></a>
                                    </div> -->
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="verify">
                                    <div class="verified">
                                        <span><i class="la la-check"></i></span>
                                        <a href="#">Verified</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="row">
                            <div class="col-9">
                                <div class="media my-4">
                                    <span class="mr-3"><i class="fa fa-credit-card"></i></span>
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-1">Debit Card</h5>
                                        <p>Prepaid Card XXX-1818</p>
                                    </div>
                                   <!-- <div class="edit-option">
                                        <a href="#"><i class="fa fa-eye"></i></a>
                                        <a href="#"><i class="fa fa-pencil"></i></a>
                                        <a href="#"><i class="fa fa-trash"></i></a>
                                    </div> -->
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="verify">
                                    <div class="verified">
                                        <span><i class="la la-check"></i></span>
                                        <a href="#">Verified</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        <div class="row">
                            <div class="col-9">
                                <div class="media">
                                    <span class="mr-3"><i class="fa fa-credit-card"></i></span>
                                    <div class="media-body">
                                        <h5 class="mt-0 mb-1">Debit Card</h5>
                                        <p>Prepaid Card XXX-1818</p>
                                    </div>
                                    <!-- <div class="edit-option">
                                        <a href="#"><i class="fa fa-eye"></i></a>
                                        <a href="#"><i class="fa fa-pencil"></i></a>
                                        <a href="#"><i class="fa fa-trash"></i></a>
                                    </div> -->
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="verify">
                                    <div class="not-verify">
                                        <span><i class="la la-times"></i></span>
                                        <a href="#">Not verified</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</template>