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
        $issues = Issue::with('condition_status')->orderby('created_at', 'asc')->paginate(10);
        $condition_status = ConditionStatus::all();
        $submitted_issues = Issue::where('condition_status_id', 6)->count();
        $sentback_issues = Issue::where('condition_status_id', 5)->count();
        $reply_issues = Issue::where('condition_status_id', 3)->count();
        $inprocess_issues = Issue::where('condition_status_id', 1)->count();
        $approve_issues = Issue::where('condition_status_id', 2)->count();
        $delete_issues = Issue::where('condition_status_id', 4)->count();
        $all_issues = Issue::count();
        return view('admin.admin_issue.admin_issue', compact('issues', 'condition_status', 'submitted_issues', 'sentback_issues', 'reply_issues', 'inprocess_issues', 'approve_issues', 'delete_issues', 'all_issues'));
    }

    public function issue_view(Issue $issue){
        $issue_remark = IssueRemark::where('issue_id', $issue->id)->with(['user', 'issue', 'condition_status', 'profile'])->orderby('created_at', 'desc')->get();
        return Response::json(['issue'=>$issue, 'issue_remark'=>$issue_remark]);
    }

    public function issue_filter(Request $request){
        $searchInput = $request->admin_issue_SearchInput;
        $condition = $request->issue_condition;

        if ($condition == 'submit') {

            $issues = Issue::query()
            ->with('condition_status')
            ->where('condition_status_id', 6)
            ->when($searchInput, function ($query) use ($searchInput) {
                $query->where(function ($query) use ($searchInput) {
                    $query->where('subject', 'LIKE', '%' . $searchInput . '%')
                        ->orWhereHas('profile', function ($profileQuery) use ($searchInput) {
                            $profileQuery->where('company_name', 'LIKE', '%' . $searchInput . '%');
                        });
                });
            })
            ->orderby('created_at', 'asc')
            ->paginate(10);

        } else if ($condition == 'sendback') {

            $issues = Issue::query()
            ->with('condition_status')
            ->where('condition_status_id', 5)
            ->when($searchInput, function ($query) use ($searchInput) {
                $query->where(function ($query) use ($searchInput) {
                    $query->where('subject', 'LIKE', '%' . $searchInput . '%')
                        ->orWhereHas('profile', function ($profileQuery) use ($searchInput) {
                            $profileQuery->where('company_name', 'LIKE', '%' . $searchInput . '%');
                        });
                });
            })
            ->orderby('created_at', 'asc')
            ->paginate(10);

        } else if ($condition == 'inprocess') {

            $issues = Issue::query()
            ->with('condition_status')
            ->where('condition_status_id', 1)
            ->when($searchInput, function ($query) use ($searchInput) {
                $query->where(function ($query) use ($searchInput) {
                    $query->where('subject', 'LIKE', '%' . $searchInput . '%')
                        ->orWhereHas('profile', function ($profileQuery) use ($searchInput) {
                            $profileQuery->where('company_name', 'LIKE', '%' . $searchInput . '%');
                        });
                });
            })
            ->orderby('created_at', 'asc')
            ->paginate(10);

        } else if ($condition == 'approve') {

            $issues = Issue::query()
            ->with('condition_status')
            ->where('condition_status_id', 2)
            ->when($searchInput, function ($query) use ($searchInput) {
                $query->where(function ($query) use ($searchInput) {
                    $query->where('subject', 'LIKE', '%' . $searchInput . '%')
                        ->orWhereHas('profile', function ($profileQuery) use ($searchInput) {
                            $profileQuery->where('company_name', 'LIKE', '%' . $searchInput . '%');
                        });
                });
            })
            ->orderby('created_at', 'asc')
            ->paginate(10);

        } else if ($condition == 'delete') {

            $issues = Issue::query()
            ->with('condition_status')
            ->where('condition_status_id', 4)
            ->when($searchInput, function ($query) use ($searchInput) {
                $query->where(function ($query) use ($searchInput) {
                    $query->where('subject', 'LIKE', '%' . $searchInput . '%')
                        ->orWhereHas('profile', function ($profileQuery) use ($searchInput) {
                            $profileQuery->where('company_name', 'LIKE', '%' . $searchInput . '%');
                        });
                });
            })
            ->orderby('created_at', 'asc')
            ->paginate(10);

        } else if ($condition == 'reply') {

            $issues = Issue::query()
            ->with('condition_status')
            ->where('condition_status_id', 3)
            ->when($searchInput, function ($query) use ($searchInput) {
                $query->where(function ($query) use ($searchInput) {
                    $query->where('subject', 'LIKE', '%' . $searchInput . '%')
                        ->orWhereHas('profile', function ($profileQuery) use ($searchInput) {
                            $profileQuery->where('company_name', 'LIKE', '%' . $searchInput . '%');
                        });
                });
            })
            ->orderby('created_at', 'asc')
            ->paginate(10);

        } else if ($condition == 'all') {

            $issues = Issue::query()
            ->with('condition_status')
            ->when($searchInput, function ($query) use ($searchInput) {
                $query->where(function ($query) use ($searchInput) {
                    $query->where('subject', 'LIKE', '%' . $searchInput . '%')
                        ->orWhereHas('profile', function ($profileQuery) use ($searchInput) {
                            $profileQuery->where('company_name', 'LIKE', '%' . $searchInput . '%');
                        });
                });
            })
            ->orderby('created_at', 'asc')
            ->paginate(10);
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
        $issues = Issue::with('condition_status')->orderby('created_at', 'asc')->paginate(10);
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_submit(){
        $issues = Issue::where('condition_status_id', 6)->orderby('created_at', 'asc')->with('condition_status')->paginate(10);
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_sendback(){
        $issues = Issue::where('condition_status_id', 5)->with('condition_status')->orderby('created_at', 'asc')->paginate(10);
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_approve(){
        $issues = Issue::where('condition_status_id', 2)->with('condition_status')->orderby('created_at', 'asc')->paginate(10);
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }
    
    public function fetch_inprocess(){
        $issues = Issue::where('condition_status_id', 1)->with('condition_status')->orderby('created_at', 'asc')->paginate(10);
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_reply(){
        $issues = Issue::where('condition_status_id', 3)->with('condition_status')->orderby('created_at', 'asc')->paginate(10);
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_delete(){
        $issues = Issue::where('condition_status_id', 4)->with('condition_status')->orderby('created_at', 'asc')->paginate(10);
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_issues_count(){
        $count = Issue::orderby('created_at', 'asc')->count();
        return $count;
    }

    public function fetch_submit_count(){
        $count = Issue::where('condition_status_id', 6)->orderby('created_at', 'asc')->count();
        return $count;
    }

    public function fetch_sendback_count(){
        $count = Issue::where('condition_status_id', 5)->orderby('created_at', 'asc')->count();
        return $count;
    }

    public function fetch_inprocess_count(){
        $count = Issue::where('condition_status_id', 1)->orderby('created_at', 'asc')->count();
        return $count;
    }

    public function fetch_approve_count(){
        $count = Issue::where('condition_status_id', 2)->orderby('created_at', 'asc')->count();
        return $count;
    }

    public function fetch_reply_count(){
        $count = Issue::where('condition_status_id', 3)->orderby('created_at', 'asc')->count();
        return $count;
    }

    public function fetch_delete_count(){
        $count = Issue::where('condition_status_id', 4)->orderby('created_at', 'asc')->count();
        return $count;
    }

    public function issue_paginate(Request $request){
        $condition = $request->condition;
        
        if ($condition == 'submit') {
            $issues = Issue::where('condition_status_id', 6)->orderby('created_at', 'asc')->paginate(10);
        } else if ($condition == 'sendback') {
            $issues = Issue::where('condition_status_id', 5)->orderby('created_at', 'asc')->paginate(10);
        } else if ($condition == 'inprocess') {
            $issues = Issue::where('condition_status_id', 1)->orderby('created_at', 'asc')->paginate(10);
        } else if ($condition == 'approve') {
            $issues = Issue::where('condition_status_id', 2)->orderby('created_at', 'asc')->paginate(10);
        } else if ($condition == 'delete') {
            $issues = Issue::where('condition_status_id', 4)->orderby('created_at', 'asc')->paginate(10);
        } else if ($condition == 'reply') {
            $issues = Issue::where('condition_status_id', 3)->orderby('created_at', 'asc')->paginate(10);
        } else if ($condition == 'all') {
            $issues = Issue::orderby('created_at', 'asc')->paginate(10);
        }
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }
}
