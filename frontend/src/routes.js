import demo from '@app/pages/Demo.vue';
import landing from '@app/pages/Landing.vue';
import dashboard from '@app/pages/Dashboard.vue';
import signIn from '@app/pages/SignIn.vue';
import signUp from '@app/pages/SignUp.vue';
import UserVerification from '@app/pages/UserVerification.vue';
import ResetPassword from '@app/pages/ResetPassword.vue';
import reset from '@app/pages/Reset.vue';
import lock from '@app/pages/Lock.vue';
import oneTimePassword1 from '@app/pages/OneTimePassword1.vue';
import oneTimePassword2 from '@app/pages/OneTimePassword2.vue';
import TopUpDash from '@app/contents/dashboard/TopUp.vue';
import home from '@app/contents/dashboard/Home.vue';
import dashboardPageTitle from '@app/components/dashboard/PageTitle.vue';
import addBankAcc from '@app/contents/dashboard/AddBankAcc.vue';
import accounts from '@app/contents/dashboard/Accounts.vue';
import history from '@app/contents/dashboard/History.vue';
import termCondition from '@app/contents/landing/TermCondition.vue';
import privacyPolicy from '@app/contents/landing/PrivacyPolicy.vue';
import cardapplySteps from '@app/contents/landing/CardApplySteps.vue';
import landingIntro from '@app/contents/landing/Intro.vue';
import market from '@app/contents/landing/Market.vue';
import features from '@app/contents/landing/Features.vue';
import portfolio from '@app/contents/landing/Portfolio.vue';
import testimonial from '@app/contents/landing/Testimonial.vue';
import contact from '@app/contents/landing/Contact.vue';
import contactUsPage from '@app/contents/landing/contact-us.vue';
import SignUp_Guide from '@app/contents/landing/SignUpGuide.vue';
import ManageAcct_Guide from '@app/contents/landing/ManageAcctGuide.vue';
import CardApply_Guide from '@app/contents/landing/CardApplyGuide.vue';
import Fees_Guide from '@app/contents/landing/FeesGuide.vue';
import Security_Guide from '@app/contents/landing/SecurityGuide.vue';
import Transactions_Guide from '@app/contents/landing/TransactionsGuide.vue';
import Topup_Guide from '@app/contents/landing/TopupGuide.vue';
import landingPageTitle from '@app/components/landing/PageTitle.vue';
import about from '@app/contents/landing/About.vue';
import settings from '@app/contents/dashboard/settings/Settings.vue';
import profile from '@app/contents/dashboard/settings/Profile.vue';
import preferences from '@app/contents/dashboard/settings/Preferences.vue';
import AccountSetting from '@app/contents/dashboard/settings/AccountSetting.vue';
import linkedAccount from '@app/contents/dashboard/settings/LinkedAccount.vue';
import verifyStep1 from '@app/contents/dashboard/VerifyStep1.vue';
import verifyStep2 from '@app/contents/dashboard/VerifyStep2.vue';
import verifyStep3 from '@app/contents/dashboard/VerifyStep3.vue';
import verifyStep4 from '@app/contents/dashboard/VerifyStep4.vue';
import verifyStep5 from '@app/contents/dashboard/VerifyStep5.vue';
import verifyStep6 from '@app/contents/dashboard/VerifyStep6.vue';
import addDebitCard from '@app/contents/dashboard/AddDebitCard.vue';
/* import demoIntro from '@app/contents/demo/Intro.vue';
import pages from '@app/contents/demo/Pages.vue';
import support from '@app/contents/demo/Support.vue'; */
import signUpUser from '@app/pages/SignUpUser.vue';
import SignUpCompany from '@app/pages/SignUpCompany.vue';
import SignUpMsg from '@app/pages/SignUpMsg.vue';
import Cards from '@app/contents/dashboard/settings/Cards.vue';
import CardApplication from '@app/contents/dashboard/settings/CardApplication.vue';
import CompanyCardApplication from '@app/contents/dashboard/settings/CompanyCardApplication.vue';
import CompanyStaff from '@app/contents/dashboard/settings/CompanyStaff.vue';
import AddCompanyStaff from '@app/contents/dashboard/settings/AddCompanyStaff.vue';
import EditCompanyStaff from '@app/contents/dashboard/settings/EditCompanyStaff.vue';
import CompanyVerfication from '@app/contents/dashboard/settings/CompanyVerfication.vue';
import CardSuccessMsg from '@app/contents/dashboard/settings/CardSuccessMsg.vue';
import VerificationSuccessMsg from '@app/contents/dashboard/settings/VerificationSuccessMsg.vue';
import MyApplications from '@app/contents/dashboard/settings/MyApplications.vue';
import ResumeApplication from '@app/contents/dashboard/settings/ResumeApplication.vue';
import ResumeCompanyApplication from '@app/contents/dashboard/settings/ResumeCompanyApplication.vue';
import Staff from '@app/contents/dashboard/settings/Staff.vue';
import UserGuide from '@app/contents/dashboard/UserGuide.vue';
import SignUpGuide from '@app/contents/dashboard/SignUpGuide.vue';
import ManageAcctGuide from '@app/contents/dashboard/ManageAcctGuide.vue';
import CardApplyGuide from '@app/contents/dashboard/CardApplyGuide.vue';
import FeesGuide from '@app/contents/dashboard/FeesGuide.vue';
import SecurityGuide from '@app/contents/dashboard/SecurityGuide.vue';
import TransactionsGuide from '@app/contents/dashboard/TransactionsGuide.vue';
import TopupGuide from '@app/contents/dashboard/TopupGuide.vue';
import ContactUs from '@app/contents/dashboard/ContactUs.vue';
import TicketSubmitMsg from '@app/contents/dashboard/TicketSubmitMsg.vue';
///////////////////////////////
//import Reports from '@app/contents/dashboard/Reports.vue';
import Reports from '@app/contents/dashboard/reports/Reports.vue';
import TopUpFiat from '@app/contents/dashboard/reports/TopUpFiat.vue';
import TopUpCrypto from '@app/contents/dashboard/reports/TopUpCrypto.vue';
import Spendings from '@app/contents/dashboard/reports/Spendings.vue';
///////////////////////
import CompanyAccount from '@app/contents/dashboard/CompanyAccount.vue';
import AccountsCompanyUser from '@app/contents/dashboard/AccountsCompanyUser.vue';

// Admin panel
import AdminDashboard from '@app/pages/AdminDashboard.vue';
import AdminsignIn from '@app/contents/admin/SignIn.vue';
import AdminCardApplications from '@app/contents/admin/CardApplications.vue';
import ViewApplication from '@app/contents/admin/ViewApplication.vue';
import EditApplication from '@app/contents/admin/EditApplication.vue';
import Adminhome from '@app/contents/admin/Home.vue';
import TopUp from '@app/contents/admin/TopUp.vue';
import EditTopUp from '@app/contents/admin/EditTopUp.vue';
import CryptoTopUp from '@app/contents/admin/TopUpCrypto.vue';
import SupportTicket from '@app/contents/admin/SupportTicket.vue';
import ViewSupportTicket from '@app/contents/admin/ViewSupportTicket.vue';
import EditSupportTicket from '@app/contents/admin/EditSupportTicket.vue';
import AdminPageTitle from '@app/components/admin/PageTitle.vue';
import Adminaccounts from '@app/contents/admin/Accounts.vue';
import EditAccount from '@app/contents/admin/EditAccount.vue';
import AccountReport from '@app/contents/admin/AccountReport.vue';
import Add_Account from '@app/contents/admin/AddAccount.vue';
import ApplicationStatusMsg from '@app/contents/admin/ApplicationStatusMsg.vue';
//import AccountMsg from '@app/contents/admin/AccountMsg.vue';
import Adminsettings from '@app/contents/admin/settings/Settings.vue';
import SubAdminUserList from '@app/contents/admin/settings/SubAdminUserList.vue';
import AddAdminUser from '@app/contents/admin/settings/AddAdminUser.vue';
import EditAdminUser from '@app/contents/admin/settings/EditAdminUser.vue';
import settings_account from '@app/contents/admin/settings/Accounts.vue';
//import AddUserMsg from '@app/contents/admin/settings/UserMsg.vue';
import CardsList from '@app/contents/admin/settings/CardsList.vue';
import AddAdminCard from '@app/contents/admin/settings/AddAdminCard.vue';
import EditAdminCard from '@app/contents/admin/settings/EditAdminCard.vue';
import AssignCards from '@app/contents/admin/settings/AssignCards.vue';
//import CardMsg from '@app/contents/admin/settings/CardMsg.vue';
import TimeSlot from '@app/contents/admin/settings/TimeSlot.vue';
import AddTimeSlot from '@app/contents/admin/settings/AddTimeSlot.vue';
import EditTimeSlot from '@app/contents/admin/settings/EditTimeSlot.vue';
//import TimeMsg from '@app/contents/admin/settings/TimeMsg.vue';
import EmailTemplates from '@app/contents/admin/settings/EmailTemplates.vue';
import AddEmailTemplate from '@app/contents/admin/settings/AddEmailTemplate.vue';
import EditEmailTemplate from '@app/contents/admin/settings/EditEmailTemplate.vue';
import Rules from '@app/contents/admin/settings/Rules.vue';
import Currency from '@app/contents/admin/settings/Currency.vue';
import GetRule from '@app/contents/admin/settings/EditRule.vue';
import Company_verification from '@app/contents/admin/Company_verification.vue';
import ViewVerification from '@app/contents/admin/ViewVerification.vue';
import EditVerification from '@app/contents/admin/EditVerification.vue';
//import CurrencyRate from '@app/contents/admin/settings/CurrencyRate.vue';
import ChangePassword from '@app/contents/admin/ChangePassword.vue';
import AddTopUp from '@app/contents/admin/settings/AddTopUp.vue';
import Holidays from '@app/contents/admin/settings/Holidays.vue';
import EditHoliday from '@app/contents/admin/settings/EditHoliday.vue';
/////////// reports ////////////
import Admin_Reports from '@app/contents/admin/Reports.vue';
/* **************** Create account ************************ */
import Create_account from '@app/contents/admin/accounts/Accounts.vue';
import AccountList from '@app/contents/admin/accounts/AccountList.vue';
import Create_company_account from '@app/contents/admin/accounts/company_account.vue';
import Create_individual_account from '@app/contents/admin/accounts/individual_account.vue';
import AccountEditAccount from '@app/contents/admin/accounts/EditAccount.vue';
import account_pending_topups from '@app/contents/admin/accounts/pending_topups.vue';
import account_AssignCards from '@app/contents/admin/accounts/AssignCards.vue';

/* ********************************************* */
import UserAccountSetting from '@app/contents/dashboard/UserAccountSetting.vue';
import change_password from '@app/pages/change_password.vue';
import CompanyReports from '@app/contents/dashboard/Company_reports.vue';

export default [
    { path: '*', redirect: '/' },

    {
        path: '/', component: landing, children: [
            { path: '', components: { landingIntro, market, features, portfolio, testimonial, contact } },
            { path: 'about', meta: { title: 'About Us' }, components: { pageTitle: landingPageTitle, about } },
            { path: 'terms-of-service', meta: { title: 'Terms & Condition' }, components: { pageTitle: landingPageTitle, termCondition } },
            { path: 'privacy-policy', meta: { title: 'Privacy Policy' }, components: { pageTitle: landingPageTitle, privacyPolicy } },
            { path: 'cardapply-steps', meta: { title: 'Card Apply Steps' }, components: { pageTitle: landingPageTitle, cardapplySteps } },
            { path: 'contact-us', meta: { title: 'Contact Us' }, components: { pageTitle: landingPageTitle, contactUsPage } },
            { path: 'signup-guide', meta: { title: 'Sign Up Guide' }, components: { pageTitle: landingPageTitle, SignUp_Guide } },
            { path: 'manageacct-guide', meta: { title: 'Manage Account Guide' }, components: { pageTitle: landingPageTitle, ManageAcct_Guide } },
            { path: 'cardapply-guide', meta: { title: 'Card Apply Guide' }, components: { pageTitle: landingPageTitle, CardApply_Guide } },
            { path: 'fees-guide', meta: { title: 'Fees Guide' }, components: { pageTitle: landingPageTitle, Fees_Guide } },
            { path: 'security-guide', meta: { title: 'Security Guide' }, components: { pageTitle: landingPageTitle, Security_Guide } },
            { path: 'transactions-guide', meta: { title: 'Transactions Guide' }, components: { pageTitle: landingPageTitle, Transactions_Guide } },
            { path: 'topup-guide', meta: { title: 'Top Up Guide' }, components: { pageTitle: landingPageTitle, Topup_Guide } },
        ]
    },
    { path: '/sign-in', meta: { title: 'Sign-In' }, component: signIn },
    { path: '/sign-up', meta: { title: 'Sign-Up' }, component: signUp },
    { path: '/email-verification/:link', meta: { title: 'verification' }, component: UserVerification },
    { path: '/reset-password/:link', meta: { title: 'Reset Password' }, component: ResetPassword },
    { path: '/sign-up-user', meta: { title: 'Sign-Up-User' }, component: signUpUser },
    { path: '/sign-up-company', meta: { title: 'Sign-Up-Company' }, component: SignUpCompany },
    { path: '/sign-up-msg', meta: { title: 'Sign-Up-Message' }, component: SignUpMsg },
    { path: '/reset', meta: { title: 'Reset Password' }, component: reset },
    { path: '/otp-1', meta: { title: 'OTP Number' }, component: oneTimePassword1 },
    { path: '/otp-2', meta: { title: 'OTP Code' }, component: oneTimePassword2 },
    { path: '/lock', meta: { title: 'Locked' }, component: lock },
    { path: '/admin/sign-in', meta: { title: 'Sign-In' }, component: AdminsignIn },
    { path: '/change-password', meta: { title: 'Change Password' }, component: change_password },

    {
        path: '/dashboard', component: dashboard, children: [
            { path: '', redirect: 'home' },
            { path: 'home', meta: { title: 'Dashboard' }, components: { default: home, dashboardPageTitle } },
            { path: 'top-up', meta: { title: 'Top UP' }, components: { default: TopUpDash, dashboardPageTitle } },
            { path: 'top-up/:tab', meta: { title: 'Top UP' }, components: { default: TopUpDash, dashboardPageTitle } },
            { path: 'accounts', meta: { title: 'Accounts' }, components: { default: accounts, dashboardPageTitle } },
            { path: 'history', meta: { title: 'History' }, components: { default: history, dashboardPageTitle } },
            { path: 'add-bank-acc', meta: { title: 'Add Bank Account' }, component: addBankAcc },
            { path: 'add-debit-card', meta: { title: 'Add Debit Card' }, component: addDebitCard },
            { path: 'verify-step-1', meta: { title: 'Verify ID' }, component: verifyStep1 },
            { path: 'verify-step-2', meta: { title: 'Upload ID' }, component: verifyStep2 },
            { path: 'verify-step-3', meta: { title: 'ID Verifying...' }, component: verifyStep3 },
            { path: 'verify-step-4', meta: { title: 'ID Verified' }, component: verifyStep4 },
            { path: 'verify-step-5', meta: { title: 'Recommendation' }, component: verifyStep5 },
            { path: 'verify-step-6', meta: { title: 'Success' }, component: verifyStep6 },
            { path: 'card-success', meta: { title: 'Company Card Application' }, component: CardSuccessMsg },
            { path: 'verification-success', meta: { title: 'Company Verification Application' }, component: VerificationSuccessMsg },
            { path: 'user-guide', meta: { title: 'Help Centre' }, component: UserGuide },
            { path: 'signup-guide', meta: { title: 'Sign Up Guide' }, component: SignUpGuide },
            { path: 'manageacct-guide', meta: { title: 'Manage Account Guide' }, component: ManageAcctGuide },
            { path: 'cardapply-guide', meta: { title: 'Card Apply Guide' }, component: CardApplyGuide },
            { path: 'fees-guide', meta: { title: 'Fees Guide' }, component: FeesGuide },
            { path: 'security-guide', meta: { title: 'Security Guide' }, component: SecurityGuide },
            { path: 'transactions-guide', meta: { title: 'Transactions Guide' }, component: TransactionsGuide },
            { path: 'topup-guide', meta: { title: 'Top Up Guide' }, component: TopupGuide },
            { path: 'contact-us', meta: { title: 'Contact Us' }, component: ContactUs },
            { path: 'ticket-submit-msg', meta: { title: 'Ticket-Submit-Message' }, component: TicketSubmitMsg },
            { path: 'user-account-setting', meta: { title: 'User Account Setting' }, component: UserAccountSetting },
            { path: 'company-account', meta: { title: 'Company Account' }, components: { default: CompanyAccount, dashboardPageTitle } },
            { path: 'company-user-account/:id', meta: { title: 'Company user Account' }, components: { default: AccountsCompanyUser, dashboardPageTitle } },
            { path: 'company-reports', meta: { title: 'Company Reports' }, components: { default: CompanyReports, dashboardPageTitle } },


            {
                path: '/dashboard/settings', components: { default: settings, dashboardPageTitle }, children: [
                    { path: '', meta: { title: 'Edit Profile' }, component: profile },
                    { path: 'preferences', meta: { title: 'Preferences' }, component: preferences },
                    { path: 'account-setting', meta: { title: 'Account Settings' }, component: AccountSetting },
                    { path: 'linked-account', meta: { title: 'Linked Account' }, component: linkedAccount },
                    { path: 'cards', meta: { title: 'My Cards' }, component: Cards },
                    { path: 'apply-card', meta: { title: 'Card Application' }, component: CardApplication },
                    { path: 'apply-company-card', meta: { title: 'Company Card Application' }, component: CompanyCardApplication },
                    { path: 'company-staff', meta: { title: 'Company Card User' }, component: CompanyStaff },
                    { path: 'add-company-staff', meta: { title: 'Add Company Staff' }, component: AddCompanyStaff },
                    { path: 'edit-company-staff/:id', meta: { title: 'Edit Company Staff' }, component: EditCompanyStaff },
                    { path: 'company-verification', meta: { title: 'Company Card Application' }, component: CompanyVerfication },
                    { path: 'applications', meta: { title: 'My Applications' }, component: MyApplications },
                    { path: 'application/:id', meta: { title: 'Resume Applications' }, component: ResumeApplication },
                    { path: 'company/verification/:id', meta: { title: 'Company Verification' }, component: ResumeCompanyApplication },
                    { path: 'staff/:id', meta: { title: 'Staff Account' }, component: Staff },

                ]
            },
            {
                path: '/dashboard/reports', components: { default: Reports, dashboardPageTitle }, children: [
                    { path: '', meta: { title: 'Top Up By Fiat Report' }, component: TopUpFiat },
                    { path: 'top-up-crypto', meta: { title: 'Top Up By Crypto' }, component: TopUpCrypto },
                    { path: 'spendings', meta: { title: 'Spendings Report' }, component: Spendings },
                ]
            },
        ]
    },
    {
        path: '/admin', component: AdminDashboard, children: [
            { path: '', redirect: 'home' },
            { path: 'home', meta: { title: 'Dashboard' }, components: { default: Adminhome, AdminPageTitle } },
            { path: 'card-applications', meta: { title: 'Card Applications List' }, components: { default: AdminCardApplications, AdminPageTitle } },
            { path: 'application/view/:id', meta: { title: 'View Application' }, components: { default: ViewApplication, AdminPageTitle } },
            { path: 'application/edit/:id', meta: { title: 'Edit Application' }, components: { default: EditApplication, AdminPageTitle } },
            { path: 'company-verification', meta: { title: 'Company Verification List' }, components: { default: Company_verification, AdminPageTitle } },
            { path: 'verification/view/:id', meta: { title: 'View Verfication' }, components: { default: ViewVerification, AdminPageTitle } },
            { path: 'verification/edit/:id', meta: { title: 'Edit Verfication' }, components: { default: EditVerification, AdminPageTitle } },
            { path: 'top-up', meta: { title: 'Top Up Management' }, components: { default: TopUp, AdminPageTitle } },
            { path: 'crypto-top-up', meta: { title: 'CryptoTop Up Management' }, components: { default: CryptoTopUp, AdminPageTitle } },
            //{ path: 'topup/edit/:id', meta: {title: 'Edit Top Up'}, components: {default: EditTopUp, AdminPageTitle} },
            { path: 'topup/card/:id', meta: { title: 'Card Top Up' }, components: { default: EditTopUp, AdminPageTitle } },
            { path: 'support-ticket', meta: { title: 'Support Ticket Management' }, components: { default: SupportTicket, AdminPageTitle } },
            { path: 'view-support-ticket/:id', meta: { title: 'View Support Ticket' }, components: { default: ViewSupportTicket, AdminPageTitle } },
            { path: 'edit-support-ticket/:id', meta: { title: 'Edit Support Ticket' }, components: { default: EditSupportTicket, AdminPageTitle } },
            { path: 'accounts', meta: { title: 'Accounts' }, components: { default: Adminaccounts, AdminPageTitle } },
            { path: 'account/edit/:id', meta: { title: 'Edit Accounts' }, components: { default: EditAccount, AdminPageTitle } },
            { path: 'account/report/:id', meta: { title: 'Report Accounts' }, components: { default: AccountReport, AdminPageTitle } },
            { path: 'application-status', meta: { title: 'Application Status' }, component: ApplicationStatusMsg },
            //{ path: 'account-updated', meta: {title: 'Account Updated'}, component: AccountMsg },
            //{ path: 'account-deleted', meta: {title: 'Account Updated'}, component: AccountMsg },
            { path: 'change-password', meta: { title: 'Change Password' }, components: { default: ChangePassword, AdminPageTitle } },
            { path: 'reports', meta: { title: 'TopUp Reports' }, components: { default: Admin_Reports, AdminPageTitle } },
            { path: 'create-account', meta: { title: 'Create Accounts' }, components: { default: Create_account, AdminPageTitle } },
            { path: 'add-account', meta: { title: 'Add Account' }, components: { default: Add_Account, AdminPageTitle } },
            //{ path: 'account/edit/:id', meta: { title: 'Edit Accounts' }, components: { default: SettingEditAccount, AdminPageTitle } },
            {
                path: 'settings', components: { default: Adminsettings, AdminPageTitle }, children: [
                    { path: '', meta: { title: 'Sub-admin List' }, component: SubAdminUserList },
                    { path: 'add-user', meta: { title: 'Add Sub-admin' }, component: AddAdminUser },
                    { path: 'edit-user/:id', meta: { title: 'Edit Sub-admin' }, component: EditAdminUser },
                    { path: 'accounts', meta: { title: 'accounts' }, component: settings_account },
                    { path: 'cards', meta: { title: 'Cards Management' }, component: CardsList },
                    { path: 'add-card', meta: { title: 'Cards Management' }, component: AddAdminCard },
                    { path: 'edit-card/:id', meta: { title: 'Cards Management' }, component: EditAdminCard },
                    { path: 'assign/cards', meta: { title: 'Assign Cards' }, component: AssignCards },
                    { path: 'time-slot', meta: { title: 'Timeslot Settings' }, component: TimeSlot },
                    { path: 'add-time', meta: { title: 'Timeslot Settings' }, component: AddTimeSlot },
                    { path: 'edit-time/:id', meta: { title: 'Timeslot Settings' }, component: EditTimeSlot },
                    { path: 'email-templates', meta: { title: 'Email Templates' }, component: EmailTemplates },
                    { path: 'add-template', meta: { title: 'Email Templates' }, component: AddEmailTemplate },
                    { path: 'edit-template/:id', meta: { title: 'Email Templates' }, component: EditEmailTemplate },
                    { path: 'rules', meta: { title: 'Rules' }, component: Rules },
                    { path: 'edit-rule/:id', meta: { title: 'Edit Rule' }, component: GetRule },
                    { path: 'currency', meta: { title: 'Currency Exchange Rate' }, component: Currency },
                    //{ path: 'add-top-up', meta: {title: 'Add Top Up'}, component: AddTopUp },
                    { path: 'add-top-up/:id', meta: { title: 'Add Top Up' }, component: AddTopUp },
                    { path: 'public-holidays', meta: { title: 'Public Holidays in HK' }, component: Holidays },
                    { path: 'edit-holiday/:id', meta: { title: 'Public Holidays in HK' }, component: EditHoliday },

                ]
            },
            {
                path: '/admin/account', components: { default: Create_account, AdminPageTitle }, children: [
                    { path: '', meta: { title: 'Create Company Account' }, component: AccountList },
                    { path: 'company', meta: { title: 'Create Company Account' }, component: Create_company_account },
                    { path: 'individual', meta: { title: 'Top Up By Crypto' }, component: Create_individual_account },
                    { path: 'edit_account/:id', meta: { title: 'Edit account' }, component: AccountEditAccount },
                    { path: 'pending-topups', meta: { title: 'Spendings Report' }, component: account_pending_topups },
                    { path: 'card-list', meta: { title: 'My Cards' }, component: CardsList },
                    { path: 'assign-cards', meta: { title: 'Assign Cards' }, component: account_AssignCards },
                ]
            },

        ]
    }
];