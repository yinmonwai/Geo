<?php

namespace App\Http\Controllers;

use App\Http\Requests\IssueRemarkUpdateRequest;
use App\Models\ConditionStatus;
use App\Models\HardDeleteIssueHistory;
use App\Models\Issue;
use App\Models\IssueRemark;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class AdminIssueController extends Controller
{
    public function index(){
        $today = \Carbon\Carbon::now();
        $threeMonthsLater = \Carbon\Carbon::now()->addMonths(3);
        $issues = Issue::with('condition_status')->whereNot('condition_status_id', 4)->orderby('created_at', 'desc')->paginate(20);
        $case_officers = User::where('admin_type_id', 1)->get();
        $condition_status = ConditionStatus::all();
        if (auth()->user()->admin_type_id == 2) {
            $submitted_issues = Issue::where('condition_status_id', 6)->count();
            $sentback_issues = Issue::where('condition_status_id', 5)->count();
            $reply_issues = Issue::where('condition_status_id', 3)->count();
            $approve_issues = Issue::where('condition_status_id', 2)->count();
            $delete_issues = Issue::where('condition_status_id', 4)->whereBetween('created_at', [$today, $threeMonthsLater])->count();
            $assign_issues = Issue::where('condition_status_id', 7)->count();
        } else {
            $submitted_issues = Issue::where('condition_status_id', 6)->where('case_officer_id', auth()->user()->id)->count();
            $sentback_issues = Issue::where('condition_status_id', 5)->where('case_officer_id', auth()->user()->id)->count();
            $reply_issues = Issue::where('condition_status_id', 3)->where('case_officer_id', auth()->user()->id)->count();
            $approve_issues = Issue::where('condition_status_id', 2)->where('case_officer_id', auth()->user()->id)->count();
            $delete_issues = Issue::where('condition_status_id', 4)->whereBetween('created_at', [$today, $threeMonthsLater])->where('case_officer_id', auth()->user()->id)->count();
            $assign_issues = Issue::where('condition_status_id', 7)->where('case_officer_id', auth()->user()->id)->count();
        }
        $inprocess_issues = Issue::where('condition_status_id', 1)->count();
        $all_issues = Issue::whereNot('condition_status_id', 4)->count();
        return view('admin.admin_issue.admin_issue', compact('issues', 'condition_status', 'submitted_issues', 'sentback_issues', 'reply_issues', 'inprocess_issues', 'approve_issues', 'delete_issues', 'assign_issues', 'all_issues', 'case_officers'));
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
            ->orderby('created_at', 'desc')
            ->paginate(20);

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
            ->orderby('created_at', 'desc')
            ->paginate(20);

        } else if ($condition == 'inprocess') {

            $issues = Issue::query()
            ->with('condition_status')
            ->where('condition_status_id', 1)
            ->when($searchInput, function ($query) use ($searchInput) {
                $query->where(function ($query) use ($searchInput) {
                    $query->where('subject', 'LIKE', '%' . $searchInput . '%')
                        ->orWhereHas('profile', function ($profileQuery) use ($searchInput) {
                            $profileQuery->where('company_name', 'LIKE', '%' . $searchInput . '%');
                        })->orWhereHas('case_officer', function ($coQuery) use ($searchInput) {
                            $coQuery->where('name', 'LIKE', '%' . $searchInput . '%');
                        });
                });
            })
            ->orderby('created_at', 'desc')
            ->paginate(20);

        } else if ($condition == 'assign') {

            $issues = Issue::query()
            ->with('condition_status')
            ->where('condition_status_id', 7)
            ->when($searchInput, function ($query) use ($searchInput) {
                $query->where(function ($query) use ($searchInput) {
                    $query->where('subject', 'LIKE', '%' . $searchInput . '%')
                        ->orWhereHas('profile', function ($profileQuery) use ($searchInput) {
                            $profileQuery->where('company_name', 'LIKE', '%' . $searchInput . '%');
                        })->orWhereHas('case_officer', function ($coQuery) use ($searchInput) {
                            $coQuery->where('name', 'LIKE', '%' . $searchInput . '%');
                        });
                });
            })
            ->orderby('created_at', 'desc')
            ->paginate(20);

        } else if ($condition == 'approve') {

            $issues = Issue::query()
            ->with('condition_status')
            ->where('condition_status_id', 2)
            ->when($searchInput, function ($query) use ($searchInput) {
                $query->where(function ($query) use ($searchInput) {
                    $query->where('subject', 'LIKE', '%' . $searchInput . '%')
                        ->orWhereHas('profile', function ($profileQuery) use ($searchInput) {
                            $profileQuery->where('company_name', 'LIKE', '%' . $searchInput . '%');
                        })->orWhereHas('case_officer', function ($coQuery) use ($searchInput) {
                            $coQuery->where('name', 'LIKE', '%' . $searchInput . '%');
                        });
                });
            })
            ->orderby('created_at', 'desc')
            ->paginate(20);

        } else if ($condition == 'delete') {
            $today = \Carbon\Carbon::now();
            $threeMonthsLater = \Carbon\Carbon::now()->addMonths(3);
            $issues = Issue::query()
            ->with('condition_status')
            ->where('condition_status_id', 4)
            ->whereBetween('created_at', [$today, $threeMonthsLater])
            ->when($searchInput, function ($query) use ($searchInput) {
                $query->where(function ($query) use ($searchInput) {
                    $query->where('subject', 'LIKE', '%' . $searchInput . '%')
                        ->orWhereHas('profile', function ($profileQuery) use ($searchInput) {
                            $profileQuery->where('company_name', 'LIKE', '%' . $searchInput . '%');
                        })->orWhereHas('case_officer', function ($coQuery) use ($searchInput) {
                            $coQuery->where('name', 'LIKE', '%' . $searchInput . '%');
                        });
                });
            })
            ->orderby('created_at', 'desc')
            ->paginate(20);

        } else if ($condition == 'reply') {

            $issues = Issue::query()
            ->with('condition_status')
            ->where('condition_status_id', 3)
            ->when($searchInput, function ($query) use ($searchInput) {
                $query->where(function ($query) use ($searchInput) {
                    $query->where('subject', 'LIKE', '%' . $searchInput . '%')
                        ->orWhereHas('profile', function ($profileQuery) use ($searchInput) {
                            $profileQuery->where('company_name', 'LIKE', '%' . $searchInput . '%');
                        })
                        ->orWhereHas('case_officer', function ($coQuery) use ($searchInput) {
                            $coQuery->where('name', 'LIKE', '%' . $searchInput . '%');
                        });
                });
            })
            ->orderby('created_at', 'desc')
            ->paginate(20);

        } else if ($condition == 'all') {

            $issues = Issue::query()
            ->with('condition_status')
            ->whereNot('condition_status_id', 4)
            ->when($searchInput, function ($query) use ($searchInput) {
                $query->where(function ($query) use ($searchInput) {
                    $query->where('subject', 'LIKE', '%' . $searchInput . '%')
                        ->orWhereHas('profile', function ($profileQuery) use ($searchInput) {
                            $profileQuery->where('company_name', 'LIKE', '%' . $searchInput . '%');
                        })
                        ->orWhereHas('case_officer', function ($coQuery) use ($searchInput) {
                            $coQuery->where('name', 'LIKE', '%' . $searchInput . '%');
                        });
                });
            })
            ->orderby('created_at', 'desc')
            ->paginate(20);
        }

        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function assign(Issue $issue, Request $request){
        $request->validate([
            'co_id' => 'required',
        ], [
            'required' => 'Need to choose a case officer to assign!',
        ]);

        $issue->update([
            'condition_status_id' => 7,
            'case_officer_id' => $request->co_id,
        ]);

        return Response::json(['message'=>__('alerts.issue_assign_success')]);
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
        $issues = Issue::with('condition_status')->whereNot('condition_status_id', 4)->orderby('created_at', 'desc')->paginate(20);
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_submit(){
        if (auth()->user()->admin_type_id == 2) {
            $issues = Issue::where('condition_status_id', 6)->orderby('created_at', 'desc')->with('condition_status')->paginate(20);
        } else {
            $issues = Issue::where('condition_status_id', 6)->where('case_officer_id', auth()->user()->id)->orderby('created_at', 'desc')->with('condition_status')->paginate(20);
        }
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_sendback(){
        if (auth()->user()->admin_type_id == 2) {
            $issues = Issue::where('condition_status_id', 5)->with('condition_status')->orderby('created_at', 'desc')->paginate(20);
        } else {
            $issues = Issue::where('condition_status_id', 5)->where('case_officer_id', auth()->user()->id)->with('condition_status')->orderby('created_at', 'desc')->paginate(20);
        }
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_approve(){
        if (auth()->user()->admin_type_id == 2) {
            $issues = Issue::where('condition_status_id', 2)->with('condition_status')->orderby('created_at', 'desc')->paginate(20);
        } else {
            $issues = Issue::where('condition_status_id', 2)->where('case_officer_id', auth()->user()->id)->with('condition_status')->orderby('created_at', 'desc')->paginate(20);
        }
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_inprocess(){
        $issues = Issue::where('condition_status_id', 1)->with('condition_status')->orderby('created_at', 'desc')->paginate(20);
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_reply(){
        if (auth()->user()->admin_type_id == 2) {
            $issues = Issue::where('condition_status_id', 3)->with('condition_status')->orderby('created_at', 'desc')->paginate(20);
        } else {
            $issues = Issue::where('condition_status_id', 3)->where('case_officer_id', auth()->user()->id)->with('condition_status')->orderby('created_at', 'desc')->paginate(20);
        }
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_delete(){
        $today = \Carbon\Carbon::now();
        $threeMonthsLater = \Carbon\Carbon::now()->addMonths(3);
        if (auth()->user()->admin_type_id == 2) {
            $issues = Issue::where('condition_status_id', 4)->with('condition_status')->whereBetween('created_at', [$today, $threeMonthsLater])->orderby('created_at', 'desc')->paginate(20);
        } else {
            $issues = Issue::where('condition_status_id', 4)->whereBetween('created_at', [$today, $threeMonthsLater])->where('case_officer_id', auth()->user()->id)->with('condition_status')->orderby('created_at', 'desc')->paginate(20);
        }
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_assign(){
        if (auth()->user()->admin_type_id == 2) {
            $issues = Issue::where('condition_status_id', 7)->with('condition_status')->orderby('created_at', 'desc')->paginate(20);
        } else {
            $issues = Issue::where('condition_status_id', 7)->where('case_officer_id', auth()->user()->id)->with('condition_status')->orderby('created_at', 'desc')->paginate(20);
        }
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_cos(){
        $case_officers = User::where('admin_type_id', '1')->get();
        return $case_officers;
    }

    public function fetch_issues_count(){
        $count = Issue::orderby('created_at', 'desc')->count();
        return $count;
    }

    public function fetch_submit_count(){
        if (auth()->user()->admin_type_id == 2) {
            $count = Issue::where('condition_status_id', 6)->orderby('created_at', 'desc')->count();
        } else {
            $count = Issue::where('condition_status_id', 6)->where('case_officer_id', auth()->user()->id)->orderby('created_at', 'desc')->count();
        }
        return $count;
    }

    public function fetch_sendback_count(){
        if (auth()->user()->admin_type_id == 2) {
            $count = Issue::where('condition_status_id', 5)->orderby('created_at', 'desc')->count();
        } else {
            $count = Issue::where('condition_status_id', 5)->where('case_officer_id', auth()->user()->id)->orderby('created_at', 'desc')->count();
        }
        return $count;
    }

    public function fetch_inprocess_count(){
        if (auth()->user()->admin_type_id == 2) {
            $count = Issue::where('condition_status_id', 1)->orderby('created_at', 'desc')->count();
        } else {
            $count = Issue::where('condition_status_id', 1)->where('case_officer_id', auth()->user()->id)->orderby('created_at', 'desc')->count();
        }
        return $count;
    }

    public function fetch_approve_count(){
        if (auth()->user()->admin_type_id == 2) {
            $count = Issue::where('condition_status_id', 2)->orderby('created_at', 'desc')->count();
        } else {
            $count = Issue::where('condition_status_id', 2)->where('case_officer_id', auth()->user()->id)->orderby('created_at', 'desc')->count();
        }
        return $count;
    }

    public function fetch_reply_count(){
        if (auth()->user()->admin_type_id == 2) {
            $count = Issue::where('condition_status_id', 3)->orderby('created_at', 'desc')->count();
        } else {
            $count = Issue::where('condition_status_id', 3)->where('case_officer_id', auth()->user()->id)->orderby('created_at', 'desc')->count();
        }
        return $count;
    }

    public function fetch_delete_count(){
        $today = \Carbon\Carbon::now();
        $threeMonthsLater = \Carbon\Carbon::now()->addMonths(3);
        if (auth()->user()->admin_type_id == 2) {
            $count = Issue::where('condition_status_id', 4)->whereBetween('created_at', [$today, $threeMonthsLater])->orderby('created_at', 'desc')->count();
        } else {
            $count = Issue::where('condition_status_id', 4)->whereBetween('created_at', [$today, $threeMonthsLater])->where('case_officer_id', auth()->user()->id)->orderby('created_at', 'desc')->count();
        }
        return $count;
    }

    public function fetch_assign_count(){
        if (auth()->user()->admin_type_id == 2) {
            $count = Issue::where('condition_status_id', 7)->orderby('created_at', 'desc')->count();
        } else {
            $count = Issue::where('condition_status_id', 7)->where('case_officer_id', auth()->user()->id)->orderby('created_at', 'desc')->count();
        }
        return $count;
    }

    public function issue_paginate(Request $request){
        $condition = $request->condition;
        $today = \Carbon\Carbon::now();
        $threeMonthsLater = \Carbon\Carbon::now()->addMonths(3);

        if ($condition == 'submit') {
            $issues = Issue::where('condition_status_id', 6)->orderby('created_at', 'desc')->paginate(20);
        } else if ($condition == 'sendback') {
            $issues = Issue::where('condition_status_id', 5)->orderby('created_at', 'desc')->paginate(20);
        } else if ($condition == 'inprocess') {
            $issues = Issue::where('condition_status_id', 1)->orderby('created_at', 'desc')->paginate(20);
        } else if ($condition == 'approve') {
            $issues = Issue::where('condition_status_id', 2)->orderby('created_at', 'desc')->paginate(20);
        } else if ($condition == 'delete') {
            $issues = Issue::where('condition_status_id', 4)->whereBetween('created_at', [$today, $threeMonthsLater])->orderby('created_at', 'desc')->paginate(20);
        } else if ($condition == 'reply') {
            $issues = Issue::where('condition_status_id', 3)->orderby('created_at', 'desc')->paginate(20);
        } else if ($condition == 'assign') {
            $issues = Issue::where('condition_status_id', 7)->orderby('created_at', 'desc')->paginate(20);
        } else if ($condition == 'all') {
            $issues = Issue::whereNot('condition_status_id', 4)->orderby('created_at', 'desc')->paginate(20);
        }
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function destroy(Issue $issue){
        $issue->update([
            'condition_status_id' => 4,
            'delete_by_id' => auth()->user()->id,
        ]);
        return response()->json(['message' => __('alerts.issue_delete_success')]);
    }

    public function hard_delete(Issue $issue){
        $issue->update([
            'delete_by_id' => auth()->user()->id,
        ]);
        $issue_attributes = $issue->toArray();
        unset($issue_attributes['created_at'], $issue_attributes['updated_at']);
        HardDeleteIssueHistory::create($issue_attributes);
        $issue->delete();
        return response()->json(['message' => __('alerts.issue_delete_success')]);
    }
}
