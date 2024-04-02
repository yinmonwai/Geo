<?php

namespace App\Http\Controllers;

use App\Http\Requests\IssueUpdateRequest;
use App\Models\ConditionStatus;
use App\Models\Issue;
use App\Models\IssueRemark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class IssueController extends Controller
{
    public function index(){
        $issues = Issue::where('profile_id', auth()->user()->profile->id)->orderby('created_at', 'asc')->paginate(5);
        $condition_status = ConditionStatus::all();
        $reply_issues = Issue::where('condition_status_id', 3)->where('profile_id', auth()->user()->profile->id)->count();
        $inprocess_issues = Issue::whereIn('condition_status_id', [1,5,6,7])->where('profile_id', auth()->user()->profile->id)->count();
        $approve_issues = Issue::where('condition_status_id', 2)->where('profile_id', auth()->user()->profile->id)->count();
        $delete_issues = Issue::where('condition_status_id', 4)->where('profile_id', auth()->user()->profile->id)->count();
        $all_issues = Issue::where('profile_id', auth()->user()->profile->id)->count();
        return view('user.issue.issue', compact('issues','condition_status','reply_issues', 'inprocess_issues', 'approve_issues', 'delete_issues', 'all_issues'));
    }

    public function issue_search(Request $request){
        $searchItem = $request->issue_input;
        $condition = $request->issue_condition;
        $id = auth()->user()->profile->id;

        if($condition == 'reply'){

            $issues = Issue::query()
                    ->with('condition_status')->where('profile_id', $id)
                    ->where('condition_status_id', 3)
                    ->when($searchItem, function ($query) use ($searchItem) {
                        $query->where(function ($query) use ($searchItem) {
                            $query->where('subject', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('issue', 'LIKE', '%' . $searchItem . '%');
                        });
                    })
                    ->orderby('created_at', 'asc')
                    ->paginate(5);

        } elseif ($condition == 'all') {

            $issues = Issue::query()
                    ->with('condition_status')->where('profile_id', $id)
                    ->when($searchItem, function ($query) use ($searchItem) {
                        $query->where(function ($query) use ($searchItem) {
                            $query->where('subject', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('issue', 'LIKE', '%' . $searchItem . '%');
                        });
                    })
                    ->orderby('created_at', 'asc')
                    ->paginate(5);

        } elseif ($condition == 'inprocess') {

            $issues = Issue::query()
            ->with('condition_status')->where('profile_id', $id)
            ->whereIn('condition_status_id', [1,5,6,7])
            ->when($searchItem, function ($query) use ($searchItem) {
                $query->where(function ($query) use ($searchItem) {
                    $query->where('subject', 'LIKE', '%' . $searchItem . '%')
                        ->orWhere('issue', 'LIKE', '%' . $searchItem . '%');
                });
            })
            ->orderby('created_at', 'asc')
            ->paginate(5);

        } elseif ($condition == 'approve') {

            $issues = Issue::query()
                    ->with('condition_status')->where('profile_id', $id)
                    ->where('condition_status_id', 2)
                    ->when($searchItem, function ($query) use ($searchItem) {
                        $query->where(function ($query) use ($searchItem) {
                            $query->where('subject', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('issue', 'LIKE', '%' . $searchItem . '%');
                        });
                    })
                    ->orderby('created_at', 'asc')
                    ->paginate(5);

        } elseif ($condition == 'delete') {

            $issues = Issue::query()
                    ->with('condition_status')->where('profile_id', $id)
                    ->where('condition_status_id', 4)
                    ->when($searchItem, function ($query) use ($searchItem) {
                        $query->where(function ($query) use ($searchItem) {
                            $query->where('subject', 'LIKE', '%' . $searchItem . '%')
                                ->orWhere('issue', 'LIKE', '%' . $searchItem . '%');
                        });
                    })
                    ->orderby('created_at', 'asc')
                    ->paginate(5);

        }
        return view('user.issue.issue_table', compact('issues'))->render();
    }

    public function fetch_reply()
    {
        $issues = Issue::where('condition_status_id', 3)->where('profile_id', auth()->user()->profile->id)->orderby('created_at', 'asc')->with('condition_status')->paginate(5);
        return view('user.issue.issue_table', compact('issues'))->render();
    }

    public function fetch_inprocess()
    {
        $issues = Issue::whereIn('condition_status_id', [1,5,6,7])->where('profile_id', auth()->user()->profile->id)->orderby('created_at', 'asc')->with('condition_status')->paginate(5);
        return view('user.issue.issue_table', compact('issues'))->render();
    }

    public function fetch_approve()
    {
        $issues = Issue::where('condition_status_id', 2)->where('profile_id', auth()->user()->profile->id)->orderby('created_at', 'asc')->with('condition_status')->paginate(5);
        return view('user.issue.issue_table', compact('issues'))->render();
    }

    public function fetch_delete()
    {
        $issues = Issue::where('condition_status_id', 4)->where('profile_id', auth()->user()->profile->id)->orderby('created_at', 'asc')->with('condition_status')->paginate(5);
        return view('user.issue.issue_table', compact('issues'))->render();
    }

    public function fetch_issues_count(){
        $count = Issue::where('profile_id', auth()->user()->profile->id)->count();
        return $count;
    }

    public function fetch_reply_count()
    {
        $count = Issue::where('condition_status_id', 3)->where('profile_id', auth()->user()->profile->id)->count();
        return $count;
    }

    public function fetch_inprocess_count()
    {
        $count = Issue::whereIn('condition_status_id', [1,5,6,7])->where('profile_id', auth()->user()->profile->id)->count();
        return $count;
    }

    public function fetch_approve_count()
    {
        $count = Issue::where('condition_status_id', 2)->where('profile_id', auth()->user()->profile->id)->count();
        return $count;
    }

    public function fetch_delete_count()
    {
        $count = Issue::where('condition_status_id', 4)->where('profile_id', auth()->user()->profile->id)->count();
        return $count;
    }

    public function issue_create(IssueUpdateRequest $request){
        $validatedData = $request->validated();
        $presented_letter = null;
        $representative_letter = null;
        $bod_resolution = null;
        $cover_letter = null;
        $transfer_share_business = null;
        $other_attachments = null;

        if ($request->file('presented_letter')) {
            $presented_letter = Storage::disk('public')->put(('presented_letter'), $request->file('presented_letter'));
        }
        if ($request->file('representative_letter')) {
            $representative_letter = Storage::disk('public')->put(('representative_letter'), $request->file('representative_letter'));
        }
        if ($request->file('bod_resolution')) {
            $bod_resolution = Storage::disk('public')->put(('bod_resolution'), $request->file('bod_resolution'));
        }
        if ($request->file('cover_letter')) {
            $cover_letter = Storage::disk('public')->put(('cover_letter'), $request->file('cover_letter'));
        }
        if ($request->file('transfer_share_business')) {
            $transfer_share_business = Storage::disk('public')->put(('transfer_share_business'), $request->file('transfer_share_business'));
        }
        if ($request->file('other_attachments')) {
            $other_attachments = Storage::disk('public')->put(('other_issue_attachments'), $request->file('other_attachments'));
        }
        $issue = Issue::firstOrCreate(array_merge($validatedData,[
            'profile_id' => $request->user()->profile->id,
            'condition_status_id' => 1,
            'presented_letter' => $presented_letter,
            'representative_letter' => $representative_letter,
            'bod_resolution' => $bod_resolution,
            'cover_letter' => $cover_letter,
            'transfer_share_business' => $transfer_share_business,
            'other_attachments' => $other_attachments,
            ]
        ));
        return response()->json(['message' => __('alerts.issue_create_success'), 'issue' => $issue]);
    }

    public function issue_edit(Issue $issue){
        $issue_remark = IssueRemark::where('issue_id', $issue->id)->where('condition_status_id', 3)->with(['user', 'issue', 'condition_status', 'profile'])->latest()->first();
        return Response::json(['issue'=>$issue, 'issue_remark'=>$issue_remark]);
    }

    public function issue_update(IssueUpdateRequest $request, Issue $issue)
    {
        if ($request->file('presented_letter')) {
            $presented_letter = Storage::disk('public')->put(('presented_letter'), $request->file('presented_letter'));
            if ($old_presented_letter = $issue->presented_letter) {
                Storage::disk('public')->delete($old_presented_letter);
            }
        } else {
            $presented_letter = $issue->presented_letter;
        }

        if ($request->file('representative_letter')) {
            $representative_letter = Storage::disk('public')->put(('representative_letter'), $request->file('representative_letter'));
            if ($old_representative_letter = $issue->representative_letter) {
                Storage::disk('public')->delete($old_representative_letter);
            }
        } else {
            $representative_letter = $issue->representative_letter;
        }

        if ($request->file('bod_resolution')) {
            $bod_resolution = Storage::disk('public')->put(('bod_resolution'), $request->file('bod_resolution'));
            if ($old_bod_resolution = $issue->bod_resolution) {
                Storage::disk('public')->delete($old_bod_resolution);
            }
        } else {
            $bod_resolution = $issue->bod_resolution;
        }

        if ($request->file('cover_letter')) {
            $cover_letter = Storage::disk('public')->put(('cover_letter'), $request->file('cover_letter'));
            if ($old_cover_letter = $issue->cover_letter) {
                Storage::disk('public')->delete($old_cover_letter);
            }
        } else {
            $cover_letter = $issue->cover_letter;
        }

        if ($request->file('transfer_share_business')) {
            $transfer_share_business = Storage::disk('public')->put(('transfer_share_business'), $request->file('transfer_share_business'));
            if ($old_transfer_share_business = $issue->transfer_share_business) {
                Storage::disk('public')->delete($old_transfer_share_business);
            }
        } else {
            $transfer_share_business = $issue->transfer_share_business;
        }

        if ($request->file('other_attachments')) {
            $other_attachments = Storage::disk('public')->put(('other_issue_attachments'), $request->file('other_attachments'));
            if ($old_other_attachments = $issue->other_attachments) {
                Storage::disk('public')->delete($old_other_attachments);
            }
        } else {
            $other_attachments = $issue->other_attachments;
        }

        $issue->update(array_merge($request->validated(), [
            'condition_status_id' => !$issue->case_officer_id ? 1 : 7,
            'presented_letter' => $presented_letter,
            'representative_letter' => $representative_letter,
            'bod_resolution' => $bod_resolution,
            'cover_letter' => $cover_letter,
            'transfer_share_business' => $transfer_share_business,
            'other_attachments'=> $other_attachments,
        ]));

        return Response::json(['message'=>__('alerts.issue_update_success'), 'issue'=>$issue]);
    }

    public function issue_fetch(){
        $issues = Issue::where('profile_id', auth()->user()->profile->id)
        ->with('condition_status')
        ->orderby('created_at', 'asc')
        ->paginate(5);
        return view('user.issue.issue_table', compact('issues'))->render();
    }

    public function issue_destroy(Issue $issue){
        $issue->update([
            'condition_status_id' => 4,
        ]);
        return response()->json(['message' => __('alerts.issue_delete_success')]);
    }

    public function issue_paginate(Request $request){
        $condition = $request->condition;

        if ($condition == 'inprocess') {
            $issues = Issue::whereIn('condition_status_id', [1,5,6])->where('profile_id', auth()->user()->profile->id)->orderby('created_at', 'asc')->paginate(5);
        } else if ($condition == 'approve') {
            $issues = Issue::where('condition_status_id', 2)->where('profile_id', auth()->user()->profile->id)->orderby('created_at', 'asc')->paginate(5);
        } else if ($condition == 'delete') {
            $issues = Issue::where('condition_status_id', 4)->where('profile_id', auth()->user()->profile->id)->orderby('created_at', 'asc')->paginate(5);
        } else if ($condition == 'reply') {
            $issues = Issue::where('condition_status_id', 3)->where('profile_id', auth()->user()->profile->id)->orderby('created_at', 'asc')->paginate(5);
        } else if ($condition == 'all') {
            $issues = Issue::orderby('created_at', 'asc')->paginate(5);
        }
        return view('user.issue.issue_table', compact('issues'))->render();
    }
}
