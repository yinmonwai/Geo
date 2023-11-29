<?php

namespace App\Http\Controllers;

use App\Http\Requests\IssueRemarkUpdateRequest;
use App\Models\ConditionStatus;
use App\Models\Issue;
use App\Models\IssueRemark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class AdminIssueController extends Controller
{
    public function index(){
        $issues = Issue::with('condition_status')->paginate(10);
        $condition_status = ConditionStatus::all();
        $submitted_issues = Issue::where('condition_status_id', 6)->count();
        $sentback_issues = Issue::where('condition_status_id', 5)->count();
        return view('admin.admin_issue.admin_issue', compact('issues', 'condition_status', 'submitted_issues', 'sentback_issues'));
    }

    public function issue_view(Issue $issue){
        $issue_remark = IssueRemark::where('issue_id', $issue->id)->with(['user', 'issue', 'condition_status', 'profile'])->orderby('created_at', 'desc')->get();
        return Response::json(['issue'=>$issue, 'issue_remark'=>$issue_remark]);
    }

    public function issue_filter(Request $request){
        $searchInput = $request->admin_issue_SearchInput;

        if ($request->submitted) {
            $issues = Issue::query()
            ->with('condition_status')
            ->where('condition_status_id', 6)
            ->when($searchInput, function ($query) use ($searchInput) {
                $query->where(function ($query) use ($searchInput) {
                    $query->where('subject', 'LIKE', '%' . $searchInput . '%')
                        ->orWhere('issue', 'LIKE', '%' . $searchInput . '%')
                        ->orWhereHas('profile', function ($profileQuery) use ($searchInput) {
                            $profileQuery->where('company_name', 'LIKE', '%' . $searchInput . '%');
                        });
                });
            })
            ->when($request->admin_issue_condition, function ($query) use ($request) {
                $query->where('condition_status_id', $request->admin_issue_condition);
            })
            ->paginate(20);
        } else if ($request->sentback) {
            $issues = Issue::query()
            ->with('condition_status')
            ->where('condition_status_id', 5)
            ->when($searchInput, function ($query) use ($searchInput) {
                $query->where(function ($query) use ($searchInput) {
                    $query->where('subject', 'LIKE', '%' . $searchInput . '%')
                        ->orWhere('issue', 'LIKE', '%' . $searchInput . '%')
                        ->orWhereHas('profile', function ($profileQuery) use ($searchInput) {
                            $profileQuery->where('company_name', 'LIKE', '%' . $searchInput . '%');
                        });
                });
            })
            ->when($request->admin_issue_condition, function ($query) use ($request) {
                $query->where('condition_status_id', $request->admin_issue_condition);
            })
            ->paginate(20);
        } else {
            $issues = Issue::query()
            ->with('condition_status')
            ->when($searchInput, function ($query) use ($searchInput) {
                $query->where(function ($query) use ($searchInput) {
                    $query->where('subject', 'LIKE', '%' . $searchInput . '%')
                        ->orWhere('issue', 'LIKE', '%' . $searchInput . '%')
                        ->orWhereHas('profile', function ($profileQuery) use ($searchInput) {
                            $profileQuery->where('company_name', 'LIKE', '%' . $searchInput . '%');
                        });
                });
            })
            ->when($request->admin_issue_condition, function ($query) use ($request) {
                $query->where('condition_status_id', $request->admin_issue_condition);
            })
            ->paginate(20);
        }

        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function submit(Issue $issue, IssueRemarkUpdateRequest $request){

        if ($request->remark) {
            $validatedData = $request->validated();

            IssueRemark::firstOrCreate(array_merge($validatedData,[
                'profile_id' => $issue->profile->id,
                'condition_status_id' => 6,
                'user_id' => auth()->user()->id,
                'issue_id' => $issue->id,
                ]
            ));
        }

        $issue->update([
            'condition_status_id' => 6,
        ]);

        return Response::json(['message'=>__('alerts.issue_submit_success')]);
    }

    public function sendback(Issue $issue, IssueRemarkUpdateRequest $request){

        if ($request->remark) {
            $validatedData = $request->validated();

            IssueRemark::firstOrCreate(array_merge($validatedData,[
                'profile_id' => $issue->profile->id,
                'condition_status_id' => 5,
                'user_id' => auth()->user()->id,
                'issue_id' => $issue->id,
                ]
            ));
        }

        $issue->update([
            'condition_status_id' => 5,
        ]);

        return Response::json(['message'=>__('alerts.issue_sendback_success')]);
    }

    public function approve(Issue $issue, IssueRemarkUpdateRequest $request){

        if ($request->remark) {
            $validatedData = $request->validated();

            IssueRemark::firstOrCreate(array_merge($validatedData,[
                'profile_id' => $issue->profile->id,
                'condition_status_id' => 2,
                'user_id' => auth()->user()->id,
                'issue_id' => $issue->id,
                ]
            ));
        }

        $issue->update([
            'condition_status_id' => 2,
        ]);

        return Response::json(['message'=>__('alerts.issue_approve_success')]);
    }

    public function reply(Issue $issue, IssueRemarkUpdateRequest $request){

        if ($request->remark) {
            $validatedData = $request->validated();

            IssueRemark::firstOrCreate(array_merge($validatedData,[
                'profile_id' => $issue->profile->id,
                'condition_status_id' => 3,
                'user_id' => auth()->user()->id,
                'issue_id' => $issue->id,
                ]
            ));
        }

        $issue->update([
            'condition_status_id' => 3,
        ]);

        return Response::json(['message'=>__('alerts.issue_reply_success')]);
    }

    public function fetch_ad_issue(){
        $issues = Issue::with('condition_status')->paginate(20);
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_submit(){
        $issues = Issue::where('condition_status_id', 6)->with('condition_status')->paginate(20);
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_submit_count(){
        $count = Issue::where('condition_status_id', 6)->count();
        return $count;
    }

    public function fetch_sendback(){
        $issues = Issue::where('condition_status_id', 5)->with('condition_status')->paginate(20);
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_sendback_count(){
        $count = Issue::where('condition_status_id', 5)->count();
        return $count;
    }
}
