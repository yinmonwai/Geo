<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminIssueController;
use App\Http\Controllers\AdminManagementController;
use App\Http\Controllers\AuthTrickController;
use App\Http\Controllers\BudgetPeriodController;
use App\Http\Controllers\CapitalController;
use App\Http\Controllers\CapitalTypeController;
use App\Http\Controllers\CompanydetailController;
use App\Http\Controllers\ContributionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\deleteaccountController;
use App\Http\Controllers\ExportDatabaseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Profile\AvatarController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserdataController;
use App\Http\Controllers\GeolocationController;
use App\Http\Controllers\InvestorprofileController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\RemarkStatusController;
use App\Http\Controllers\SectorController;
use App\Http\Controllers\UserRemarkShowController;
use Illuminate\Support\Facades\Route;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::post('/localization', [LocalizationController::class, 'locale'])->name('localization');
Route::middleware(['auth', 'user'])->group(function () {
    //Remark Status
    Route::post('/remarkStatus',[RemarkStatusController::class,'index'])->name('remarkStatus');

    //Company Profile
    Route::get('/dashboard',[DashboardController::class,'index'])->middleware(['auth', 'verified'])->name('dashboard');
    Route::patch('/dashboard',[DashboardController::class, 'update'])->name('dashboard.update');

        //investorname
    Route::get('/investorname-paginate',[DashboardController::class, 'investorname_paginate'])->name('investornames.paginate');
    Route::post('/investorname-create',[DashboardController::class, 'investorname_create']);
    Route::get('/investorname/{investorname}',[DashboardController::class, 'investorname_edit']);
    Route::post('/investorname-update/{investorname}', [DashboardController::class, 'investorname_update'])->name('investorname.update');
    Route::get('/fetch-investornames',[DashboardController::class, 'investorname_fetch']);
    Route::delete('/investorname-delete/{investorname}',[DashboardController::class, 'investorname_destroy'])->name('investorname.destroy');
    Route::get('/investorname_search',[DashboardController::class, 'investorname_search']);
        //businessdetail
    Route::get('/businessdetail-paginate',[DashboardController::class, 'businessdetail_paginate'])->name('businessdetails.paginate');
    Route::post('/businessdetail-create',[DashboardController::class, 'businessdetail_create']);
    Route::get('/businessdetail/{businessdetail}',[DashboardController::class, 'businessdetail_edit']);
    Route::post('/businessdetail-update/{businessdetail}', [DashboardController::class, 'businessdetail_update'])->name('businessdetail.update');
    Route::get('/fetch-businessdetails',[DashboardController::class, 'businessdetail_fetch']);
    Route::delete('/businessdetail-delete/{businessdetail}',[DashboardController::class, 'businessdetail_destroy'])->name('businessdetail.destroy');
    Route::get('/businessdetail_search',[DashboardController::class, 'businessdetail_search']);
        //companyname
    Route::get('/companyname-paginate',[DashboardController::class, 'companyname_paginate'])->name('companynames.paginate');
    Route::post('/companyname-create',[DashboardController::class, 'companyname_create']);
    Route::get('/companyname/{companyname}',[DashboardController::class, 'companyname_edit']);
    Route::post('/companyname-update/{companyname}', [DashboardController::class, 'companyname_update']);
    Route::get('/fetch-companynames',[DashboardController::class, 'companyname_fetch']);
    Route::delete('/companyname-delete/{companyname}',[DashboardController::class, 'companyname_destroy'])->name('companyname.destroy');
    Route::get('/companyname_search',[DashboardController::class, 'com_search']);
        //hrmanager
    Route::get('/hrmanager-paginate',[DashboardController::class, 'hrmanager_paginate'])->name('hrmanagers.paginate');
    Route::post('/hrmanager-create',[DashboardController::class, 'hrmanager_create']);
    Route::get('/hrmanager/{hrmanager}',[DashboardController::class, 'hrmanager_edit']);
    Route::post('/hrmanager-update/{hrmanager}', [DashboardController::class, 'hrmanager_update']);
    Route::get('/fetch-hrmanagers',[DashboardController::class, 'hrmanager_fetch']);
    Route::delete('/hrmanager-delete/{hrmanager}',[DashboardController::class, 'hrmanager_destroy'])->name('hrmanager.destroy');
    Route::get('/hrmanager_search',[DashboardController::class, 'hr_search']);
        //director
    Route::get('/director-paginate',[DashboardController::class, 'director_paginate'])->name('directors.paginate');
    Route::post('/director-create',[DashboardController::class, 'director_create']);
    Route::get('/director/{director}',[DashboardController::class, 'director_edit']);
    Route::post('/director-update/{director}', [DashboardController::class, 'director_update']);
    Route::get('/fetch-directors',[DashboardController::class, 'director_fetch']);
    Route::delete('/director-delete/{director}',[DashboardController::class, 'director_destroy'])->name('director.destroy');
    Route::get('/director_search',[DashboardController::class, 'dir_search']);
        //shareholder
    Route::get('/shareholder-paginate',[DashboardController::class, 'shareholder_paginate'])->name('shareholders.paginate');
    Route::post('/shareholder-create',[DashboardController::class, 'shareholder_create']);
    Route::get('/shareholder/{shareholder}',[DashboardController::class, 'shareholder_edit']);
    Route::post('/shareholder-update/{shareholder}', [DashboardController::class, 'shareholder_update']);
    Route::get('/fetch-shareholders',[DashboardController::class, 'shareholder_fetch']);
    Route::delete('/shareholder-delete/{shareholder}',[DashboardController::class, 'shareholder_destroy'])->name('shareholder.destroy');
    Route::get('/shareholder_search',[DashboardController::class, 'share_search']);
        //endorsement_validity
    Route::get('/fetch-endorsement', [DashboardController::class, 'fetchEndorsement']);
    Route::post('/endorsementSave', [DashboardController::class, 'saveEndorsement']);
    Route::get('/endorsementTable', [DashboardController::class, 'endorsementTable']);
    Route::get('/endorsement-paginate', [DashboardController::class, 'endorsementPaginate']);
    Route::get('/endorsement-edit/{endorsement_id}', [DashboardController::class, 'endorsement_edit']);
    Route::post('/endorsement-update/{endorsementValidity}', [DashboardController::class, 'endorsement_update']);
    Route::get('/endorsement_search', [DashboardController::class, 'endorsement_search']);
    Route::post('/endorsement-delete', [DashboardController::class, 'endorsement_delete']);
        // company construction
    Route::get('/fetch-construction', [DashboardController::class, 'fetchConstruction']);
    Route::post('/constructionSave', [DashboardController::class, 'saveContruction']);
    Route::get('/constructionTable', [DashboardController::class, 'constructionTable']);
    Route::get('/construction-paginate', [DashboardController::class, 'constructionPaginate']);
    Route::get('/construction-edit/{construction_id}', [DashboardController::class, 'construction_edit']);
    Route::post('/construction-update/{constructionPeriod}', [DashboardController::class, 'construction_update']);
    Route::get('/construction_search', [DashboardController::class, 'construction_search']);
    Route::post('/construction-delete', [DashboardController::class, 'construction_delete']);

    // investment
    Route::post('/investmentCreate', [DashboardController::class, 'investmentCreate']);
    Route::get('/investmentRender', [DashboardController::class, 'investmentRender']);
    Route::get('/investmentPagination', [DashboardController::class, 'investmentPagination']);
    Route::get('/investmentSearch', [DashboardController::class, 'investmentSearch']);
    Route::get('/investFormEdit/{investmentForm_id}', [DashboardController::class, 'investmentEdit']);
    Route::post('/investmentFormUpdate/{investmentFormId}', [DashboardController::class, 'investmentUpdate']);
    Route::post('/investmentFormDelete/{investmentForm}', [DashboardController::class, 'investmentDelete']);

    //geolocation
    Route::get('/geolocation',[GeolocationController::class, 'index'])->name('geolocation');
    Route::patch('/geolocation', [GeolocationController::class, 'update'])->name('geolocation.update');
    Route::get('/district_businesszone/{region_id}', [GeolocationController::class, 'district_businesszone']);
    Route::get('/township/{district_id}', [GeolocationController::class, 'township']);
        //land area
    Route::get('/landarea-paginate',[GeolocationController::class, 'landarea_paginate'])->name('landareas.paginate');
    Route::post('/landarea-create',[GeolocationController::class, 'landarea_create']);
    Route::get('/landarea/{landarea}',[GeolocationController::class, 'landarea_edit']);
    Route::post('/landarea-update/{landarea}', [GeolocationController::class, 'landarea_update'])->name('landarea.update');
    Route::get('/fetch-landareas',[GeolocationController::class, 'landarea_fetch']);
    Route::delete('/landarea-delete/{landarea}',[GeolocationController::class, 'landarea_destroy'])->name('landarea.destroy');
    Route::get('/landarea_search',[GeolocationController::class, 'landarea_search']);

    // place of investment
    Route::post('/placeOfInvestmentCreate', [GeolocationController::class, 'create']);
    Route::get('/fetch-ivestmentPlaceRender', [GeolocationController::class, 'investmentPlaceRender']);
    Route::get('/investmentPlacePagination', [GeolocationController::class, 'investmentPlacePagination']);
    Route::get('/investmentPlaceSearch', [GeolocationController::class, 'search']);
    Route::get('/investmentPlaceEdit/{investmentPlace}', [GeolocationController::class, 'edit']);
    Route::post('/updateInvestmentPlace/{investmentPlace}', [GeolocationController::class, 'investmentPlaceUpdate']);
    Route::post('/investmentPlaceDelete/{investmentPlace}', [GeolocationController::class, 'investmentPlaceDelete']);
    Route::get('/districtBusinesszone/{region_id}', [GeolocationController::class, 'districtBusinesszone']);
    Route::get('/townShip/{district_id}', [GeolocationController::class, 'townships']);

    //Company Detail
    Route::get('/detail', [CompanydetailController::class, 'index'])->name('detail');
    Route::patch('/detail',[CompanydetailController::class, 'update'])->name('detail.update');
    Route::patch('/detail/test', [CompanydetailController::class, 'test'])->name('detail.test');
    Route::post('/generalAmendCreate', [CompanydetailController::class, 'generalAmendCreate']);
    Route::get('/generalAmendRender', [CompanydetailController::class, 'generalAmendRender']);
    Route::get('/generalAmendPagination', [CompanydetailController::class, 'generalAmendPagination']);
    Route::post('/generalAmendSearch', [CompanydetailController::class, 'generalAmendSearch']);
    Route::get('/generalAmendEdit/{generalAmend}', [CompanydetailController::class, 'generalAmendEdit']);
    Route::post('/generalAmend/{generalAmend}', [CompanydetailController::class, 'generalAmendUpdate']);
    Route::post('/generalAmendDelete/{generalAmend}', [CompanydetailController::class, 'generalAmendDelete']);
        //employeelist
    Route::get('/appointedlabour-paginate',[CompanydetailController::class, 'appointedlabour_paginate'])->name('appointedlabours.paginate');
    Route::post('/appointedlabour-create',[CompanydetailController::class, 'appointedlabour_create']);
    Route::get('/appointedlabour/{appointedlabour}',[CompanydetailController::class, 'appointedlabour_edit']);
    Route::post('/appointedlabour-update/{appointedlabour}', [CompanydetailController::class, 'appointedlabour_update'])->name('appointedlabour.update');
    Route::get('/fetch-appointedlabours',[CompanydetailController::class, 'appointedlabour_fetch']);
    Route::delete('/appointedlabour-delete/{appointedlabour}',[CompanydetailController::class, 'appointedlabour_destroy'])->name('appointedlabour.destroy');
    Route::get('/appointedlabour_search',[CompanydetailController::class, 'appointedlabour_search']);
        //Raw Material
    Route::get('/raw-paginate',[CompanydetailController::class, 'raw_paginate'])->name('raws.paginate');
    Route::post('/raw-create',[CompanydetailController::class, 'raw_create']);
    Route::get('/raw/{raw}',[CompanydetailController::class, 'raw_edit']);
    Route::post('/raw-update/{raw}', [CompanydetailController::class, 'raw_update']);
    Route::get('/fetch-raws',[CompanydetailController::class, 'raw_fetch']);
    Route::delete('/raw-delete/{raw}',[CompanydetailController::class, 'raw_destroy'])->name('raw.destroy');
    Route::get('/raw_search',[CompanydetailController::class, 'raw_search']);
        //Product List
    Route::get('/product-paginate',[CompanydetailController::class, 'product_paginate'])->name('products.paginate');
    Route::post('/product-create',[CompanydetailController::class, 'product_create']);
    Route::get('/product/{product}',[CompanydetailController::class, 'product_edit']);
    Route::post('/product-update/{product}', [CompanydetailController::class, 'product_update']);
    Route::get('/fetch-products',[CompanydetailController::class, 'product_fetch']);
    Route::delete('/product-delete/{product}',[CompanydetailController::class, 'product_destroy'])->name('product.destroy');
    Route::get('/product_search',[CompanydetailController::class, 'product_search']);

    //Capital
    Route::get('/contribution', [ContributionController::class, 'index'])->name('contribution');
    Route::post('/contribution', [ContributionController::class, 'store'])->name('contribution.store');
    Route::resource('budget_period', BudgetPeriodController::class)->only(['store', 'destroy']);
    Route::resource('capital_type', CapitalTypeController::class)->only(['store', 'destroy']);

        //Capital Attach
    Route::post('/contribution_attach_create', [ContributionController::class, 'create_attach'])->name('contribution_attach_create');
    Route::get('/fetch-capital_attach', [ContributionController::class, 'fetch_attach'])->name('fetch_attach');

    //Issue
    Route::get('/issue', [IssueController::class, 'index'])->name('issue');
    Route::get('/issue-paginate',[IssueController::class, 'issue_paginate'])->name('issues.paginate');
    Route::post('/issue-create',[IssueController::class, 'issue_create']);
    Route::get('/issue_edit/{issue}',[IssueController::class, 'issue_edit']);
    Route::post('/issue-update/{issue}', [IssueController::class, 'issue_update'])->name('issue.update');
    Route::delete('/issue-delete/{issue}',[IssueController::class, 'issue_destroy'])->name('issue.destroy');
    Route::post('/issue_search',[IssueController::class, 'issue_search']);
    Route::get('/fetch-issues',[IssueController::class, 'issue_fetch']);
    Route::get('/fetch_reply', [IssueController::class, 'fetch_reply']);
    Route::get('/fetch_inprocess', [IssueController::class, 'fetch_inprocess']);
    Route::get('/fetch_approve', [IssueController::class, 'fetch_approve']);
    Route::get('/fetch_delete', [IssueController::class, 'fetch_delete']);
    Route::get('/fetch_issues_count', [IssueController::class, 'fetch_issues_count']);
    Route::get('/fetch_inprocess_count', [IssueController::class, 'fetch_inprocess_count']);
    Route::get('/fetch_approve_count', [IssueController::class, 'fetch_approve_count']);
    Route::get('/fetch_delete_count', [IssueController::class, 'fetch_delete_count']);
    Route::get('/fetch_reply_count', [IssueController::class, 'fetch_reply_count']);

    //return admin
    Route::get('return_admin/{admin}', [AuthTrickController::class, 'trick'])->name('return_admin');

});

//Auth
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/profile/avatar',[AvatarController::class, 'update'])->name('profile.avatar');
});

Route::middleware(['auth', 'admin'])->group(function () {
    // Admin
    Route::get('/user_remark_show/pagination', [UserRemarkShowController::class, 'index']);
    Route::get('/user_remark/search', [UserRemarkShowController::class, 'search']);
        //admins
    Route::get('/admins', [AdminManagementController::class, 'index'])->name('admins');
    Route::get('/admin-paginate',[AdminManagementController::class, 'paginate'])->name('admin.paginate');
    Route::get('/fetch-admins',[AdminManagementController::class, 'admin_fetch']);
    Route::delete('/admin-delete/{admin}',[AdminManagementController::class, 'admin_destroy'])->name('admin.destroy');
    Route::get('/admin_search',[AdminManagementController::class, 'search']);
    Route::post('/admin-create',[AdminManagementController::class, 'admin_create']);
    Route::get('/admin/{admin}',[AdminManagementController::class, 'admin_edit']);
    Route::post('/admin-update/{admin}', [AdminManagementController::class, 'admin_update'])->name('admin.update');
        //admindashboard
    Route::get('/admindashboard',[AdminDashboardController::class, 'index'])->name('admindashboard');
    Route::post('/admindashboard_filter',[AdminDashboardController::class,'filter'])->name('admindashboard_filter');
    Route::get('/admindashboard_getAllData', [AdminDashboardController::class, 'admindashboard_getAllData']);
        //investorprofile
    Route::get('/investorprofile',[InvestorprofileController::class, 'index'])->name('investorprofile');
    Route::get('/investorprofile-paginate',[InvestorprofileController::class, 'paginate'])->name('investorprofile.paginate');
    Route::post('/invstorprofile-remark/{profile}', [InvestorprofileController::class, 'remove_remark'])->name('investorprofile_remark');

    Route::get('/admininvestor-paginate',[InvestorprofileController::class, 'investorpaginate']);
    Route::get('/admininvestor_search',[InvestorprofileController::class, 'investor_search']);

    Route::get('/adminbusiness-paginate',[InvestorprofileController::class, 'businesspaginate']);
    Route::get('/adminbusiness_search',[InvestorprofileController::class, 'business_search']);

    Route::get('/admincompanyName-paginate',[InvestorprofileController::class, 'companyNamepaginate']);
    Route::get('/admincompanyName_search',[InvestorprofileController::class, 'companyName_search']);

    Route::get('/adminhrmanager-paginate',[InvestorprofileController::class, 'hrmanagerpaginate']);
    Route::get('/adminhrmanager_search',[InvestorprofileController::class, 'hrmanager_search']);

    Route::get('/adminendorsement-paginate',[InvestorprofileController::class, 'endorsementpaginate']);
    Route::get('/adminendorsement_search',[InvestorprofileController::class, 'endorsement_search']);

    Route::get('/adminconstruction-paginate',[InvestorprofileController::class, 'constructionpaginate']);
    Route::get('/adminconstruction_search',[InvestorprofileController::class, 'construction_search']);

    Route::get('/admindirector-paginate',[InvestorprofileController::class, 'directorpaginate']);
    Route::get('/admindir_search',[InvestorprofileController::class, 'dir_search']);
    Route::get('/adminshareholder-paginate',[InvestorprofileController::class, 'shareholderpaginate']);
    Route::get('/adminshare_search',[InvestorprofileController::class, 'share_search']);
    Route::get('/investorprofile/{profile}',[InvestorprofileController::class, 'show'])->name('investorprofile.show');
    Route::get('/investorprofile_edit/{user}',[InvestorprofileController::class, 'edit'])->name('investorprofile.edit');
    Route::get('/investorprofile_search', [InvestorprofileController::class, 'search']);

    // admin investment form
    Route::get('/admin/InvestmentForm/search/{profile_id}', [InvestorprofileController::class, 'investmentFormSearch']);
    Route::get('/investmentForm/pagination', [InvestorprofileController::class, 'investmentFormPagination']);

    // admin landarea
    Route::get('/admin/landarea/search/{profile_id}', [InvestorprofileController::class, 'landAreaSearch']);
    Route::get('/landArea/pagination', [InvestorprofileController::class, 'landAreaPagination']);

    // admin investment place
    Route::get('/admin/investmentplace/search/{profile_id}', [InvestorprofileController::class, 'investmentPlaceSearch']);
    Route::get('/admin/investmentPlace/pagination', [InvestorprofileController::class, 'investmentPlacePagination']);

    // admin appointed labour
    Route::get('/appointedLabour/search/{profile_id}', [InvestorprofileController::class, 'appointedLabourSearch']);
    Route::get('/appointedLabour/pagination', [InvestorprofileController::class, 'appointedLabourPagination']);

    // admin general amend
    Route::get('/admin/generalAmend/search/{profile_id}', [InvestorprofileController::class, 'generalAmendSearch']);
    Route::get('/generalAmend/pagination', [InvestorprofileController::class, 'generalAmendPagination']);

    //admin raw
    Route::get('/admin_raw_paginate',[InvestorprofileController::class, 'raw_paginate']);
    Route::get('/admin_raw_search',[InvestorprofileController::class, 'raw_search']);

    //admin product
    Route::get('/admin_product_paginate',[InvestorprofileController::class, 'product_paginate']);
    Route::get('/admin_product_search',[InvestorprofileController::class, 'product_search']);

    // terminate list
    Route::post('/terminate/{profile}', [InvestorprofileController::class, 'terminate'])->name('terminate');
    Route::get('/terminateCompany/render/{terminateList}', [InvestorprofileController::class, 'terminateList']);

    //reactivate
    Route::post('/reactivate/{profile}', [InvestorprofileController::class, 'reactivate'])->name('reactivate');

    // terminate
    Route::get('/terminateCompany/search', [UserController::class, 'terminateCompanySearch']);
    Route::get('/terminateCompany/pagination', [UserController::class, 'terminateCompanyPagination']);

    // history
    Route::get('/history/search', [UserController::class, 'historySearch']);
    Route::get('/history/pagination', [UserController::class, 'historyPagination']);

    // admin shareholder modal
    Route::get('/admin/shareholder/modal/{shareholder_id}', [InvestorprofileController::class, 'shareholderModal']);

    // admin investment place modal
    Route::get('/admin/investmentPlace/modal/{investmentplace_id}', [InvestorprofileController::class, 'investmentplaceModal']);

    // admin appointed labour modal
    Route::get('/admin/appointedLabour/modal/{appointedLabour_id}', [InvestorprofileController::class, 'appointedLabourModal']);
        //users
    Route::get('/users',[UserController::class, 'index'])->name('users');
    Route::patch('/users/{user}', [UserController::class, 'update'])->name('users.approve');
    Route::delete('/users/{user}',[UserController::class, 'destroy'])->name('users.reject');
    Route::get('/users-paginate',[UserController::class, 'paginate'])->name('users.paginate');
    Route::get('/users_search', [UserController::class, 'search']);

        //userdata
    Route::resource('userdata', UserdataController::class)->parameters(['userdata' => "userdata"]);
    Route::get('/userdata_search', [UserdataController::class, 'search']);
    Route::post('/userdata/excel/export', [UserdataController::class, 'excelExport'])->name('userdata.excelExport');
    Route::get('/getAllData', [UserdataController::class, 'getAllData']);
    // Route::post('/userdata/excel/export', [UserdataController::class, 'excelExport'])->name('userdata.excelExport');
    Route::post('/filterReport', [UserdataController::class, 'filterReportSearch']);
    Route::get('/filterDistrictBusinessZone/{region_id}', [UserdataController::class, 'filterDistrictBusinesszone']);
    Route::get('/filterTownship/{district_id}', [UserdataController::class, 'filterTownship']);
    Route::get('/reportPagination', [UserdataController::class, 'reportPagination']);
        //sector
    Route::get('/sectors/{sector}',[SectorController::class, 'edit'])->name('sector.edit');
    Route::post('/sectors/{sector}',[SectorController::class, 'update'])->name('sector.update');
    Route::get('/fetch-sectors',[SectorController::class, 'fetch'])->name('sector.fetch');
    Route::get('/sectors',[SectorController::class, 'index'])->name('sector');
    Route::get('/sector_search',[SectorController::class, 'search']);
        //map
    Route::get('/map', [MapController::class, 'index'])->name('map');
    Route::get('/tsp', [MapController::class, 'township']);
    Route::get('/filter', [MapController::class, 'filtering']);
    Route::post('/area_color', [MapController::class, 'color']);
        //adminissue
    Route::get('/admin_issue', [AdminIssueController::class, 'index'])->name('ad_issue');
    Route::get('/ad_issue_view/{issue}',[AdminIssueController::class, 'issue_view']);
    Route::post('/issue_filter', [AdminIssueController::class, 'issue_filter']);
    Route::post('/issue-submit/{issue}', [AdminIssueController::class, 'submit']);
    Route::post('/issue-sendback/{issue}', [AdminIssueController::class, 'sendback']);
    Route::post('/issue-approve/{issue}', [AdminIssueController::class, 'approve']);
    Route::post('/issue-assign/{issue}', [AdminIssueController::class, 'assign']);
    Route::post('/issue-reply/{issue}', [AdminIssueController::class, 'reply']);
    Route::delete('/issue-destroy/{issue}',[AdminIssueController::class, 'destroy']);
    Route::delete('/issue-hard-del/{issue}',[AdminIssueController::class, 'hard_delete']);
    Route::get('/admin-issue-paginate',[AdminIssueController::class, 'issue_paginate'])->name('issues.admin_paginate');
    //fetch
    Route::get('/fetch_ad_issues', [AdminIssueController::class, 'fetch_ad_issue']);
    Route::get('/fetch_ad_submit', [AdminIssueController::class, 'fetch_submit']);
    Route::get('/fetch_ad_sendback', [AdminIssueController::class, 'fetch_sendback']);
    Route::get('/fetch_ad_approve', [AdminIssueController::class, 'fetch_approve']);
    Route::get('/fetch_ad_reply', [AdminIssueController::class, 'fetch_reply']);
    Route::get('/fetch_ad_reapply', [AdminIssueController::class, 'fetch_reapply']);
    Route::get('/fetch_ad_delete', [AdminIssueController::class, 'fetch_delete']);
    Route::get('/fetch_ad_inprocess', [AdminIssueController::class, 'fetch_inprocess']);
    Route::get('/fetch_ad_assign', [AdminIssueController::class, 'fetch_assign']);
    Route::get('/fetch-cos', [AdminIssueController::class, 'fetch_cos']);
    //counts
    Route::get('/fetch_ad_issues_count', [AdminIssueController::class, 'fetch_issues_count']);
    Route::get('/fetch_ad_submit_count', [AdminIssueController::class, 'fetch_submit_count']);
    Route::get('/fetch_ad_sendback_count', [AdminIssueController::class, 'fetch_sendback_count']);
    Route::get('/fetch_ad_approve_count', [AdminIssueController::class, 'fetch_approve_count']);
    Route::get('/fetch_ad_reply_count', [AdminIssueController::class, 'fetch_reply_count']);
    Route::get('/fetch_ad_reapply_count', [AdminIssueController::class, 'fetch_reapply_count']);
    Route::get('/fetch_ad_delete_count', [AdminIssueController::class, 'fetch_delete_count']);
    Route::get('/fetch_ad_inprocess_count', [AdminIssueController::class, 'fetch_inprocess_count']);
    Route::get('/fetch_ad_assign_count', [AdminIssueController::class, 'fetch_assign_count']);

    // Delete Account
    Route::delete('/delete_account/{user_id}',[deleteaccountController::class, 'delete_user_account']);

    Route::get('/database_download', [ExportDatabaseController::class, 'export'])->name('downloadSql');
});

//test
Route::view('/welcome2', 'welcome2');
require __DIR__.'/auth.php';
