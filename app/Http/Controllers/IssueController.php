<?php

namespace App\Http\Controllers;

use App\Http\Requests\IssueUpdateRequest;
use App\Models\Issue;
use App\Models\IssueRemark;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class IssueController extends Controller
{
    public function index(){
        $issues = Issue::where('profile_id', auth()->user()->profile->id)->paginate(10);
        return view('user.issue.issue', compact('issues'));
    }

    public function issue_search(Request $request){
        $searchItem = $request->item;
        $id = auth()->user()->profile->id;

        $issues = Issue::query()
                        ->with('condition_status')->where('profile_id', $id)
                        ->where(function($query) use ($searchItem) {
                            $query->where('subject', 'LIKE', '%' . $searchItem . '%')
                                ->orwhere('issue', 'LIKE', '%' . $searchItem . '%');
                        })
                        ->orWhereHas('condition_status', function ($query) use ($searchItem, $id) {
                            $query->where('name', 'LIKE', '%' . $searchItem . '%')
                                ->where('profile_id', $id);
                        })
                        ->paginate(10);
        return view('user.issue.issue_table', compact('issues'))->render();
    }

    public function issue_create(IssueUpdateRequest $request){
        $validatedData = $request->validated();
        $presented_letter = null;
        $representative_letter = null;
        $bod_resolution = null;

        if ($request->file('presented_letter')) {
            $presented_letter = Storage::disk('public')->put(('presented_letter'), $request->file('presented_letter'));
        }
        if ($request->file('representative_letter')) {
            $representative_letter = Storage::disk('public')->put(('representative_letter'), $request->file('representative_letter'));
        }
        if ($request->file('bod_resolution')) {
            $bod_resolution = Storage::disk('public')->put(('bod_resolution'), $request->file('bod_resolution'));
        }
        $issue = Issue::firstOrCreate(array_merge($validatedData,[
            'profile_id' => $request->user()->profile->id,
            'condition_status_id' => 1,
            'presented_letter' => $presented_letter,
            'representative_letter' => $representative_letter,
            'bod_resolution' => $bod_resolution,
            ]
        ));
        return response()->json(['message' => __('alerts.issue_create_success'), 'issue' => $issue]);
    }

    public function issue_edit(Issue $issue){
        $issue_remark = IssueRemark::where('issue_id', $issue->id)->where('condition_status_id', 3)->with(['user', 'issue', 'condition_status', 'profile'])->orderby('created_at', 'desc')->first();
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

        $issue->update(array_merge($request->validated(), [
            'condition_status_id' => 1,
            'presented_letter' => $presented_letter,
            'representative_letter' => $representative_letter,
            'bod_resolution' => $bod_resolution,
        ]));

        return Response::json(['message'=>__('alerts.issue_update_success'), 'issue'=>$issue]);
    }

    public function issue_fetch(){
        $issues = Issue::where('profile_id', auth()->user()->profile->id)
        ->with('condition_status')
        ->paginate(10);
        return view('user.issue.issue_table', compact('issues'))->render();
    }

    public function issue_destroy(Issue $issue){
        $issue->update([
            'condition_status_id' => 4,
        ]);
        return response()->json(['message' => __('alerts.issue_delete_success')]);
    }

    public function issue_paginate(){
        $issues = Issue::where('profile_id', auth()->user()->profile->id)->paginate(10);
        return view('user.issue.issue_table', compact('issues'))->render();
    }
}
