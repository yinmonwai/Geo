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
        $threeMonthsAgo = \Carbon\Carbon::now()->subMonths(3);
        $issues = Issue::with('condition_status')->whereNot('condition_status_id', 4)->orderby('created_at', 'desc')->paginate(20);
        $adminTypeMap = [
            1 => [4, 5, 6],
            2 => [1, 4, 5, 6],
            4 => [5, 6],
            5 => [6],
        ];

        $submitAdminMap = [
            1 => [2],
            4 => [1, 2],
            5 => [1, 2, 4],
            6 => [1, 2, 4, 5],
        ];

        $currentAdminTypeId = auth()->user()->admin_type_id;

        $case_officers = User::whereIn('admin_type_id', $adminTypeMap[$currentAdminTypeId] ?? [])->get();
        $submit_officers = User::whereIn('admin_type_id', $submitAdminMap[$currentAdminTypeId] ?? [])->get();
        $condition_status = ConditionStatus::all();
        if (auth()->user()->admin_type_id == 2) {
            $submitted_issues = Issue::where('condition_status_id', 6)->count();
            $sentback_issues = Issue::where('condition_status_id', 5)->count();
            $reply_issues = Issue::where('condition_status_id', 3)->count();
            $assign_issues = Issue::where('condition_status_id', 7)->count();
        } else {
            $submitted_issues = Issue::where('condition_status_id', 6)->where(function($query) {
                                    $query->where('submitted_admin_id', auth()->user()->id)
                                        ->orWhere('case_officer_id', auth()->user()->id);
                                })->count();;
            $sentback_issues = Issue::where('condition_status_id', 5)->where('case_officer_id', auth()->user()->id)->count();
            $reply_issues = Issue::where('condition_status_id', 3)->where('case_officer_id', auth()->user()->id)->count();
            $assign_issues = Issue::where('condition_status_id', 7)->where('case_officer_id', auth()->user()->id)->count();
        }
        $approve_issues = Issue::where('condition_status_id', 2)->count();
        $delete_issues = Issue::where('condition_status_id', 4)->whereBetween('created_at', [$threeMonthsAgo, $today])->count();
        $inprocess_issues = Issue::where('condition_status_id', 1)->count();
        $all_issues = Issue::whereNot('condition_status_id', 4)->count();
        $reapply_issues = Issue::where('condition_status_id', 8)->where('reapply_admin_id', auth()->user()->id)->count();
        if (auth()->user()->admin_type_id == 2) {
            // $reapply_issues = Issue::where('condition_status_id', 8)->count();
            $reply_issues = Issue::where('condition_status_id', 3)->count();
        } else {
            $reply_issues = Issue::where('condition_status_id', 3)->where('case_officer_id', auth()->user()->id)->count();
            // $reapply_issues = Issue::where('condition_status_id', 8)->where('reapply_admin_id', auth()->user()->id)->count();
        }

        return view('admin.admin_issue.admin_issue', compact('issues', 'condition_status', 'reapply_issues', 'submitted_issues', 'sentback_issues', 'reply_issues', 'inprocess_issues', 'approve_issues', 'delete_issues', 'assign_issues', 'all_issues', 'case_officers', 'submit_officers'));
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
            $threeMonthsAgo = \Carbon\Carbon::now()->subMonths(3);
            $issues = Issue::query()
            ->with('condition_status')
            ->where('condition_status_id', 4)
            ->whereBetween('created_at', [$threeMonthsAgo, $today])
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
            'assign_by_id' => auth()->user()->id,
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
            'last_submitted_admin_id' => $issue->submitted_admin_id,
            'submitted_admin_id' => $request->submitted_admin_id,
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
            'submitted_admin_id' => null,
            'sent_back_admin_id' => auth()->user()->id,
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
            'reapply_admin_id' => auth()->user()->id,
        ]);

        return Response::json(['message'=>__('alerts.issue_reply_success')]);
    }

    public function fetch_ad_issue(){
        $issues = Issue::with('condition_status')->whereNot('condition_status_id', 4)->orderby('created_at', 'desc')->paginate(20);
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_submit(Request $request){
        $admin_type = auth()->user()->admin_type_id;
        $submit_choice = $request->choice;
        $query = Issue::where('condition_status_id', 6)->with('condition_status')->orderby('created_at', 'desc');
        if ($admin_type != 2 && $admin_type != 6) {
            $query = $submit_choice == 0 ? $query->where('submitted_admin_id', auth()->user()->id) : $query->where('case_officer_id', auth()->user()->id)->orWhere('last_submitted_admin_id', auth()->user()->id);
        }
        $issues = $admin_type == 6 ? $query->where('case_officer_id', auth()->user()->id)->paginate(20) : $query->paginate(20);

        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_sendback(Request $request){
        $admin_type = auth()->user()->admin_type_id;
        $sendback_choice = $request->choice;
        $query = Issue::where('condition_status_id', 5)->with('condition_status')->orderby('created_at', 'desc');
        if ($admin_type != 2 && $admin_type != 6) {
            $query = $sendback_choice == 0 ? $query->where('case_officer_id', auth()->user()->id) : $query->where('sent_back_admin_id', auth()->user()->id);
        }
        $issues = $admin_type == 6 ? $query->where('case_officer_id', auth()->user()->id)->paginate(20) : $query->where('sent_back_admin_id', auth()->user()->id)->paginate(20);
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_approve(){
        $issues = Issue::where('condition_status_id', 2)->with('condition_status')->orderby('created_at', 'desc')->paginate(20);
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

    public function fetch_reapply(){
        $issues = Issue::where('condition_status_id', 8)->where('reapply_admin_id', auth()->user()->id)->with('condition_status')->orderby('created_at', 'desc')->paginate(20);
        // if (auth()->user()->admin_type_id == 2) {
        //     $issues = Issue::where('condition_status_id', 8)->with('condition_status')->orderby('created_at', 'desc')->paginate(20);
        // } else {
        //     $issues = Issue::where('condition_status_id', 8)->where('reapply_admin_id', auth()->user()->id)->with('condition_status')->orderby('created_at', 'desc')->paginate(20);
        // }
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_delete(){
        $today = \Carbon\Carbon::now();
        $threeMonthsAgo = \Carbon\Carbon::now()->subMonths(3);
        $issues = Issue::where('condition_status_id', 4)->with('condition_status')->whereBetween('created_at', [$threeMonthsAgo, $today])->orderby('created_at', 'desc')->paginate(20);
        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_assign(Request $request)
    {
        $admin_type = auth()->user()->admin_type_id;
        $assign_choice = $request->choice;
        $query = Issue::where('condition_status_id', 7)->with('condition_status')->orderby('created_at', 'desc');

        if ($admin_type != 2 && $admin_type != 6) {
            $query = $assign_choice == 0 ? $query->where('case_officer_id', auth()->user()->id) : $query->where('assign_by_id', auth()->user()->id);
        } else if($admin_type == 6){
            $query->where('case_officer_id', auth()->user()->id);
        }

        $issues = $query->paginate(20);

        return view('admin.admin_issue.admin_issue_table', compact('issues'))->render();
    }

    public function fetch_cos(){
        $adminTypeMap = [
            1 => [4, 5, 6],
            2 => [1, 4, 5, 6],
            4 => [5, 6],
            5 => [6],
        ];

        $currentAdminTypeId = auth()->user()->admin_type_id;

        $case_officers = User::whereIn('admin_type_id', $adminTypeMap[$currentAdminTypeId] ?? [])->get();

        return $case_officers;
    }

    public function fetch_issues_count(){
        $count = Issue::whereNot('condition_status_id', 4)->orderby('created_at', 'desc')->count();
        return $count;
    }

    public function fetch_submit_count(Request $request){
        $admin_type = auth()->user()->admin_type_id;
        $submit_choice = $request->choice;
        $query = Issue::where('condition_status_id', 6)->with('condition_status')->orderby('created_at', 'desc');
        if ($admin_type != 2 && $admin_type != 6) {
            $query = $submit_choice == 0 ? $query->where('submitted_admin_id', auth()->user()->id) : $query->where('case_officer_id', auth()->user()->id)->orWhere('last_submitted_admin_id', auth()->user()->id);
        }
        return $admin_type == 6 ? $query->where('case_officer_id', auth()->user()->id)->count() : $query->count();
    }

    public function fetch_sendback_count(Request $request){
        $admin_type = auth()->user()->admin_type_id;
        $sendback_choice = $request->choice;
        $query = Issue::where('condition_status_id', 5)->orderby('created_at', 'desc');
        if ($admin_type != 2 && $admin_type != 6) {
            $query = $sendback_choice == 0 ? $query->where('case_officer_id', auth()->user()->id) : $query->where('sent_back_admin_id', auth()->user()->id);
        }
        return $admin_type == 6 ? $query->where('case_officer_id', auth()->user()->id)->count() : $query->where('sent_back_admin_id', auth()->user()->id)->count();
    }

    public function fetch_inprocess_count(){
        $count = Issue::where('condition_status_id', 1)->orderby('created_at', 'desc')->count();
        return $count;
    }

    public function fetch_approve_count(){
        $count = Issue::where('condition_status_id', 2)->orderby('created_at', 'desc')->count();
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

    public function fetch_reapply_count(){
        // if (auth()->user()->admin_type_id == 2) {
        //     $count = Issue::where('condition_status_id', 8)->orderby('created_at', 'desc')->count();
        // } else {
        //     $count = Issue::where('condition_status_id', 8)->where('reapply_admin_id', auth()->user()->id)->orderby('created_at', 'desc')->count();
        // }
        $count = Issue::where('condition_status_id', 8)->where('reapply_admin_id', auth()->user()->id)->orderby('created_at', 'desc')->count();
        return $count;
    }

    public function fetch_delete_count(){
        $today = \Carbon\Carbon::now();
        $threeMonthsAgo = \Carbon\Carbon::now()->subMonths(3);
        $count = Issue::where('condition_status_id', 4)->whereBetween('created_at', [$threeMonthsAgo, $today])->orderby('created_at', 'desc')->count();
        return $count;
    }

    public function fetch_assign_count(Request $request){
        $admin_type = auth()->user()->admin_type_id;
        $assign_choice = $request->choice;
        $query = Issue::where('condition_status_id', 7)->with('condition_status')->orderby('created_at', 'desc');

        if ($admin_type != 2) {
            $query = $assign_choice == 0 ? $query->where('case_officer_id', auth()->user()->id) : $query->where('assign_by_id', auth()->user()->id);
        }

        return $query->count();
    }

    public function issue_paginate(Request $request){
        $condition = $request->condition;
        $today = \Carbon\Carbon::now();
        $threeMonthsAgo = \Carbon\Carbon::now()->subMonths(3);

        if ($condition == 'submit') {
            $issues = Issue::where('condition_status_id', 6)->orderby('created_at', 'desc')->paginate(20);
        } else if ($condition == 'sendback') {
            $issues = Issue::where('condition_status_id', 5)->orderby('created_at', 'desc')->paginate(20);
        } else if ($condition == 'inprocess') {
            $issues = Issue::where('condition_status_id', 1)->orderby('created_at', 'desc')->paginate(20);
        } else if ($condition == 'approve') {
            $issues = Issue::where('condition_status_id', 2)->orderby('created_at', 'desc')->paginate(20);
        } else if ($condition == 'delete') {
            $issues = Issue::where('condition_status_id', 4)->whereBetween('created_at', [$threeMonthsAgo, $today])->orderby('created_at', 'desc')->paginate(20);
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
