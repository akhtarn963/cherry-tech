<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
 */

/* Route::middleware('auth:api')->get('/user', function (Request $request) {
return $request->user();
}); */
// cronjob
Route::get('get-cron-job', 'CronJobController@run_cron_job');
////////
Route::post('admin/login', 'API\UserController@admin_login');
Route::post('login', 'API\UserController@login');
//Route::post('logout', 'API\UserController@logout');
Route::post('resend-code', 'API\UserController@resend_code');
Route::post('verify-code', 'API\UserController@code_verification');
//Route::post('register/super-admin', 'API\UserController@super_admin');
Route::post('register', 'API\UserController@register');
Route::post('register/company', 'API\UserController@register_company');
Route::get('mail/test', 'API\UserController@test_mail');
Route::get('download-profile/{id}', 'API\CardApplicationController@generatefiles');
Route::post('verify/user/email', 'API\UserController@verify_user');
Route::post('search-user', 'API\UserController@search_user');
Route::post('forgot-password', 'API\UserController@forgot_password');
Route::post('resetpassword-code-verification', 'API\UserController@resetpassword_code_verification');
Route::post('reset/password', 'API\UserController@reset_password');
Route::post('change/password', 'API\UserController@change_password');
Route::post('email_already_exists', 'API\UserController@email_already_exists');
Route::post('phone_already_exists', 'API\UserController@phone_already_exists');

Route::group(['middleware' => 'auth:api'], function () {
    Route::post('logout', 'API\UserController@logout');
    // Users/company data apis
    Route::post('details', 'API\UserController@details');
    Route::get('get/users/list', 'API\UserController@getRecords');
    Route::get('get/users/dropdownmenu', 'API\UserController@getUsersDropDownMenu');
    Route::get('get/account/list', 'API\UserController@getAccountRecords');
    Route::get('get/user/{id}', 'API\UserController@getUser');
    Route::post('update/user/{id}', 'API\UserController@updateUser');
    Route::get('delete/user/{id}', 'API\UserController@deleteUser');
    Route::post('reset/customer/email', 'API\UserController@resetEmail');
    Route::post('reset/customer/phone', 'API\UserController@resetPhone');
    Route::post('reset/customer/password', 'API\UserController@resetPassword');
    Route::post('reset/user/otp', 'API\UserController@update_otp');

    //admin panel
    Route::get('get/admin/data', 'API\AdminController@get_admin_data');
    Route::post('reset/admin/password', 'API\UserController@resetAdminPassword');

    // sub-admin user data apis
    Route::post('add/sub-admin/user', 'API\UserController@addSubAdminUser');
    Route::get('get/sub-admin/users/list', 'API\UserController@getSubAdminUsers');

    // Cards data apis
    Route::post('card/exist', 'API\CardController@card_already_exists');
    Route::post('add/card', 'API\CardController@addCard');
    Route::get('get/cards/list', 'API\CardController@getRecords');
    Route::get('get/card/{id}', 'API\CardController@getCard');
    Route::post('update/card/{id}', 'API\CardController@updateCard');
    Route::get('delete/card/{id}', 'API\CardController@deleteCard');

    // TimeSlot data apis
    Route::post('add/timeslot', 'API\TimeSlotController@addTimeslot');
    Route::get('get/timeslots/list', 'API\TimeSlotController@getRecords');
    Route::get('get/timeslot/{id}', 'API\TimeSlotController@getTimeslot');
    Route::post('update/timeslot/{id}', 'API\TimeSlotController@updateTimeslot');
    Route::get('delete/timeslot/{id}', 'API\TimeSlotController@deleteTimeslot');

    // EmailTemplate data apis
    Route::post('add/email-template', 'API\EmailTemplateController@addEmailTemplate');
    Route::get('get/email-templates/list', 'API\EmailTemplateController@getRecords');
    Route::get('get/email-template/{id}', 'API\EmailTemplateController@getEmailTemplate');
    Route::post('update/email-template/{id}', 'API\EmailTemplateController@updateEmailTemplate');
    Route::get('delete/email-template/{id}', 'API\EmailTemplateController@deleteEmailTemplate');

    /*
     * Individual customer data apis
     */
    // Individual customer data apis
    Route::get('get/individual/customer/profile', 'API\CustIndividualController@editProfile');
    Route::post('update/individual/customer/profile', 'API\CustIndividualController@updateProfile');
    Route::get('get/individual/account/detail', 'API\CustIndividualController@account_detail');
    Route::post('admin/update/customer/profile', 'API\CustIndividualController@updateProfileByAdmin');
    // Card Applications
    Route::get('get/card/application/customer', 'API\CardApplicationController@get_user_applications');
    //Assigned cards
    Route::get('get/card/assigned/customer', 'API\AssignedCardsController@get_assigned_cards');
    Route::get('get/company/cards', 'API\CompanyAssignedCardsController@get_company_cards');
    Route::post('assign/company/card', 'API\CompanyAssignedCardsController@assign_company_card');
    /*
     * company customer data apis
     */
    // company data apis
    Route::get('get/company/user/data', 'API\CustCompanyController@get_company_user_data');
    Route::get('check/company/docs', 'API\CustCompanyController@checkVerifiedCompanyDocs');
    Route::get('get/company/customer/profile', 'API\CustCompanyController@editProfile');
    Route::post('update/company/customer/profile', 'API\CustCompanyController@updateProfile');
    Route::get('card/application/get_application', 'API\CardApplicationController@get_application');
    Route::post('company/verification/{id}', 'API\CardApplicationController@company_verification');
    Route::post('company/card/request', 'API\CardApplicationController@company_card_request');
    Route::get('get/company/staff', 'API\CompanyStaffController@get_staff');
    Route::get('get/company-staff/{id}', 'API\CompanyStaffController@get_staff_by_id');
    Route::get('block/company-staff/{id}', 'API\CompanyStaffController@block_staff');

    Route::post('create/company-staff/', 'API\CompanyStaffController@createStaff');
    Route::post('update/company-staff/{id}', 'API\CompanyStaffController@updateStaff');

    // applications list fo admin
    Route::get('get/time/slots/{date}', 'API\CardApplicationController@get_time_slots');
    // for app only
    Route::post('get/available/time/slots', 'API\CardApplicationController@get_available_time_slots');
    //
    Route::get('get/card/applications/list', 'API\CardApplicationController@card_applications_list');
    Route::get('view/card/application/{id}', 'API\CardApplicationController@view_application');
    Route::get('view/company/card/application/{id}', 'API\CardApplicationController@view_company_application');
    Route::post('update/card/application/status/{id}', 'API\CardApplicationController@update_application_status');
    Route::post('update/card/application/{id}', 'API\CardApplicationController@update_application');
    Route::get('resume/application/{id}', 'API\CardApplicationController@resume_application');
    // get user and cards to assign card
    Route::get('get/cards/users/list', 'API\AssignedCardsController@users_cards_list');
    Route::post('assign/card', 'API\AssignedCardsController@assign_card');

    //Rules
    Route::get('get/rules', 'API\RulesController@gettAllRules');
    Route::post('add/rule', 'API\RulesController@addRule');
    Route::get('edit/rule/{id}', 'API\RulesController@editRule');
    Route::post('update/rule', 'API\RulesController@updateRule');

    //exports
    Route::get('card/export', 'API\CardController@export');

    //imports
    Route::post('card/import', 'API\CardController@import');
    Route::get('add/expiry/dates/cards', 'API\CardController@addExpiryDates');
    Route::post('update/expiry/date', 'API\CardController@update_expiry');
    // top up
    Route::get('get/user-cards', 'API\TopUpController@customer_cards');
    Route::post('top-up-request', 'API\TopUpController@topup_request');
    Route::get('get/top-ups', 'API\TopUpController@get_top_ups');
    Route::get('get/top-up/list', 'API\TopUpController@top_up_list');
    Route::get('edit/top-up/{id}', 'API\TopUpController@edit_top_up');
    Route::get('card/top-up/{id}', 'API\TopUpController@card_top_up');
    Route::post('top-up-update/{id}', 'API\TopUpController@topup_update');
    Route::get('topups/has-trans-media/{id}', 'API\TopUpController@hasTransMedia');
    Route::post('status/update/card/{id}', 'API\CardController@updateCardStatus');
    Route::get('topup/data/export', 'API\TopUpController@export_topup_data');
    // top crypto
    Route::get('get/crypto-top-ups', 'API\TopUpCryptoController@get_crypto_top_ups');
    Route::post('crypto-top-up-request', 'API\TopUpCryptoController@crypto_topup_request');
    Route::get('get/saved-addresses', 'API\TopUpCryptoController@get_saved_addresses');
    Route::get('get/crypto-top-up/list', 'API\TopUpCryptoController@crypto_top_up_list');
    Route::post('crypto-top-up-update/{id}', 'API\TopUpCryptoController@topup_update');
    Route::get('crypto/data/export', 'API\TopUpCryptoController@export_crypto_data');
    // reports
    Route::get('get/all/cards', 'API\AssignedCardsController@get_all_assigned_cards');
    Route::post('get-reports', 'API\ReportController@get_reports');
    Route::post('get/top/up/reports', 'API\ReportController@get_top_up_report');
    Route::post('get/crypto/reports', 'API\ReportController@get_crypto_top_up_report');
    Route::post('get/spendings/reports', 'API\ReportController@get_spending_report');
    Route::post('export/excel/report', 'API\ReportController@export_excel');
    Route::post('export/topup/report', 'API\ReportController@export_topUp');
    Route::post('export/crypto/report', 'API\ReportController@export_cryptotopUp');
    Route::post('get/individual/transaction/history', 'API\ReportController@get_reports');
    Route::post('get-summary-reports', 'API\ReportController@get_summary_reports');
    Route::post('export/summary/report', 'API\ReportController@export_summary_report');
    Route::post('get/pending/topup/reports', 'API\ReportController@pending_topUp_report');
    Route::post('export/pendin/topup/report', 'API\ReportController@export_pending_topUp');
    Route::post('get/company/top/up/reports', 'API\ReportController@get_company_top_up_report');

    // Support Ticket data apis
    Route::post('add/ticket', 'API\SupportTicketController@addSupportTicket');
    Route::get('get/ticket', 'API\SupportTicketController@getSupportTicket');
    Route::get('view/ticket/{id}', 'API\SupportTicketController@viewSupportTicket');
    Route::post('update/ticket/{id}', 'API\SupportTicketController@updateSupportTicket');

    Route::get('get/report/filter/data', 'API\ReportController@report_filter_data');
    Route::post('get/app/reports', 'API\ReportController@get_app_reports');
    // Exchnage rate
    Route::get('get/exchange/hkd-to-usd', 'API\ExchangerateController@getExchangeRate');
    Route::post('update/exchange/rate', 'API\ExchangerateController@updateRate');
    Route::get('get/exchange/usd-to-hkd', 'API\ExchangerateController@getUsdToHkd');
    Route::post('update/exchange/usd-to-hkd', 'API\ExchangerateController@updateUsdToHkd');
    Route::get('get/exchange/usdt-to-usd', 'API\ExchangerateController@getUsdtToUsd');
    Route::post('update/exchange/usdt-to-usd', 'API\ExchangerateController@updateUsdtToUsd');
    //graphs data
    Route::get('get/graph/data/{filter}', 'API\ReportController@get_graphs_data');

    // 33 financial APis calling
    Route::post('get/card/transaction', 'API\FinancialApis@get_card_transactions');
    Route::post('get/card/single/transaction', 'API\FinancialApis@get_card_single_transactions');
    Route::post('modify/card/pin', 'API\FinancialApis@modifyPinCode');
    Route::post('add/verify/card', 'API\FinancialApis@addVerifyCard');
    Route::get('get/card/assigned/app/customer', 'API\FinancialApis@get_assigned_cards_app');
    Route::get('user/report/loss/card/{id}', 'API\AssignedCardsController@report_lost_card_app');

    // source fund, idustries and positions api
    Route::get('get/data/source/industry/position', 'API\SourceIndustryOccupationController@get_all_data');
    Route::get('get/web/source/industry/position', 'API\SourceIndustryOccupationController@get_all_data_web');
    Route::post('add/item/fund/source', 'API\SourceIndustryOccupationController@add_source_fund');
    Route::post('add/item/occupation/industry', 'API\SourceIndustryOccupationController@add_industry');
    Route::post('add/item/occupation/position', 'API\SourceIndustryOccupationController@add_position');
    Route::post('remove/item/source/industry/position', 'API\SourceIndustryOccupationController@remove_data');
    // Public Holidays Module
    Route::get('get/public/holidays', 'API\PublicHolidayController@get_public_holidays');
    Route::post('add/public/holiday', 'API\PublicHolidayController@add_holiday');
    Route::get('delete/holiday/{id}', 'API\PublicHolidayController@deleteHoliday');
    Route::get('edit/holiday/{id}', 'API\PublicHolidayController@getHoliday');
    Route::post('update/public/holiday', 'API\PublicHolidayController@update_holiday');
    Route::get('get/monthly/public/holidays', 'API\PublicHolidayController@get_monthly_holiday');

    ///// accounts created by admin
    Route::post('admin/register/company', 'API\UserController@admin_register_company');
    Route::post('admin/register/individual', 'API\UserController@admin_register_individual');
    Route::get('get/pending/topups', 'API\PendingTopUpController@get_pending_topups');
    Route::post('add/pending/top/up', 'API\PendingTopUpController@add_pending_topup');
    Route::post('update/pending/top/up', 'API\PendingTopUpController@update_pending_topup');
    /* offline user and cards list */
    Route::get('get/offline/users/list', 'API\AssignedOfflineCardsController@users_cards_list');
    Route::get('get/offline/company/staff', 'API\AssignedOfflineCardsController@get_staff');
    Route::post('assign/offline/card', 'API\AssignedOfflineCardsController@assign_card');

});
