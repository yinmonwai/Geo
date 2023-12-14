<?php

namespace App\Http\Controllers;

use App\Models\AppointedLabour;
use App\Models\ApproveRejectHistory;
use App\Models\BudgetPeriod;
use App\Models\BusinessTypeDetail;
use App\Models\Capital;
use App\Models\CapitalAttach;
use App\Models\CapitalType;
use App\Models\CompanyName;
use App\Models\ConstructionPeriod;
use App\Models\Director;
use App\Models\GeneralAmend;
use App\Models\HrManager;
use App\Models\InvestmentForm;
use App\Models\InvestorInformation;
use App\Models\Issue;
use App\Models\IssueRemark;
use App\Models\LandArea;
use App\Models\Landtype;
use App\Models\PlaceOfInvestment;
use App\Models\Product;
use App\Models\Profile;
use App\Models\Raw;
use App\Models\Shareholder;
use App\Models\TerminateList;
use App\Models\User;
use App\Models\Userdata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class deleteaccountController extends Controller
{
    public function delete_user_account($user_id){

        $user_id = User::where('id', $user_id)->first('id');
        $profile_id = Profile::where('user_id',$user_id->id)->first('id');

        function del_att($attachmentPath){
            if(File::exists($attachmentPath)) {
               File::delete($attachmentPath);
            }
        }

        $capital_attachments = CapitalAttach::where('profile_id',$profile_id->id)->get();

        foreach ($capital_attachments as $capitalAttachment) {
            del_att(public_path().'/storage/'.$capitalAttachment->attach);
            del_att(public_path().'/storage/'.$capitalAttachment->import_declaration);
            $capitalAttachment->delete();
        }

        $appointed_labour = AppointedLabour::where('profile_id',$profile_id->id)->get();

        foreach ($appointed_labour as $appointedLabour)
        {
            del_att(public_path().'/storage/'.$appointedLabour->image);
            del_att(public_path().'/storage/'.$appointedLabour->formc);
            del_att(public_path().'/storage/'.$appointedLabour->labour_card);
            del_att(public_path().'/storage/'.$appointedLabour->mic_approve_letter);
            del_att(public_path().'/storage/'.$appointedLabour->extract_form);
            $appointedLabour->delete();
        }

        $issues = Issue::where('profile_id',$profile_id->id)->get();

        foreach ($issues as $issue)
        {
            del_att(public_path().'/storage/'.$issue->presented_letter);
            del_att(public_path().'/storage/'.$issue->representative_letter);
            del_att(public_path().'/storage/'.$issue->bod_resolution);
            del_att(public_path().'/storage/'.$issue->cover_letter);
            del_att(public_path().'/storage/'.$issue->transfer_share_business);
            del_att(public_path().'/storage/'.$issue->other_attachments);
            $issue->delete();
        }

        $products = Product::where('profile_id',$profile_id->id)->get();
        foreach ($products as $product)
        {
            del_att(public_path().'/storage/'.$product->product_attach);
            $product->delete();
        }

        $raws = Raw::where('profile_id',$profile_id->id)->get();
        foreach ($raws as $raw)
        {
            del_att(public_path().'/storage/'.$raw->raw_attach);
            $raw->delete();
        }

        $profiles = Profile::where('user_id', $user_id->id)->get();
        foreach ($profiles as $profile)
        {
            del_att(public_path().'/storage/'.$profile->cover);
            del_att(public_path().'/storage/'.$profile->frontcover);
            del_att(public_path().'/storage/'.$profile->insidecover);
            del_att(public_path().'/storage/'.$profile->construct_bcc_attach);
            del_att(public_path().'/storage/'.$profile->construct_permit_attach);
            del_att(public_path().'/storage/'.$profile->fire_insu_attach);
            del_att(public_path().'/storage/'.$profile->municipal_attach);
            del_att(public_path().'/storage/'.$profile->export_inport_attach);
            del_att(public_path().'/storage/'.$profile->recommendation_attach);
            del_att(public_path().'/storage/'.$profile->enviromental_manage_plan_attach);
            del_att(public_path().'/storage/'.$profile->indusry_reg_attach);
            del_att(public_path().'/storage/'.$profile->company_certificate);
            del_att(public_path().'/storage/'.$profile->extract_form);
            // $profile->delete();
        }

        $profileId_models = [
            BudgetPeriod::class,
            Capital::class,
            CapitalType::class,
            Director::class,
            IssueRemark::class,
            PlaceOfInvestment::class,
            Shareholder::class,
            TerminateList::class,
            BusinessTypeDetail::class,
            CompanyName::class,
            ConstructionPeriod::class,
            GeneralAmend::class,
            HrManager::class,
            InvestmentForm::class,
            InvestorInformation::class,
            LandArea::class,
        ];

        foreach ($profileId_models as $profilemodel)
        {
            $profilemodel::where('profile_id',$profile_id->id)->delete();
        }

        $userId_models = [
            ApproveRejectHistory::class,
            Landtype::class,
            Userdata::class,
        ];

        foreach ($userId_models as $usermodel)
        {
            $usermodel::where('user_id',$user_id->id)->delete();
        }

        $users = User::where('id', $user_id->id)->get();
        foreach ($users as $user) {
            del_att(public_path().'/storage/'.$user->avatar);
        }

        User::where('id', $user_id->id)->delete();
        Profile::where('user_id', $user_id->id)->delete();

        return redirect(route('investorprofile'))->with('error', __('alerts.data_delete_success'));
    }
}
