<?php

namespace Database\Seeders;

use App\Models\Issue;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminIssueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $both_null_assign_issues = Issue::where('condition_status_id', 7)->where('case_officer_id', null)->where('assign_by_id', null)->get();

        foreach ($both_null_assign_issues as $issue) {
            $issue->update([
                'case_officer_id' => 140,
                'assign_by_id' => 143,
            ]);
        }

        $assign_by_null_issues = Issue::where('condition_status_id', 7)->where('assign_by_id', null)->get();

        foreach ($assign_by_null_issues as $issue) {
            $issue->update([
                'assign_by_id' => 143,
            ]);
        }

        $submitted_admin_null_issues = Issue::where('condition_status_id', 6)->whereNull('submitted_admin_id')->get();

        foreach ($submitted_admin_null_issues as $issue) {
            $issue->update([
                'submitted_admin_id' => 109,
            ]);
        }

        $both_null_submit_issues = Issue::where('condition_status_id', 6)->where('case_officer_id', null)->where('assign_by_id', null)->get();

        foreach ($both_null_submit_issues as $issue) {
            $issue->update([
                'case_officer_id' => 140,
                'assign_by_id' => 143,
            ]);
        }

        $assign_by_null_submit_issues = Issue::where('condition_status_id', 6)->where('assign_by_id', null)->get();

        foreach ($assign_by_null_submit_issues as $issue) {
            $issue->update([
                'assign_by_id' => 143,
            ]);
        }

        $both_null_sendback_issues = Issue::where('condition_status_id', 5)->where('case_officer_id', null)->where('assign_by_id', null)->get();

        foreach ($both_null_sendback_issues as $issue) {
            $issue->update([
                'case_officer_id' => 140,
                'assign_by_id' => 143,
            ]);
        }

        $sent_back_to_null_issues = Issue::where('condition_status_id', 5)->where('sent_back_admin_id', null)->get();

        foreach ($sent_back_to_null_issues as $issue) {
            $issue->update([
                'sent_back_admin_id' => 109,
            ]);
        }

        $both_null_accept_delete_issues = Issue::whereIn('condition_status_id', [2, 4])->where('case_officer_id', null)->where('assign_by_id', null)->get();

        foreach ($both_null_accept_delete_issues as $issue) {
            $issue->update([
                'case_officer_id' => 140,
                'assign_by_id' => 143,
            ]);
        }

        $assign_by_accept_delete_null_issues = Issue::whereIn('condition_status_id', [2, 4])->where('assign_by_id', null)->get();

        foreach ($assign_by_accept_delete_null_issues as $issue) {
            $issue->update([
                'assign_by_id' => 143,
            ]);
        }

        $both_null_reply_issues = Issue::where('condition_status_id', 3)->whereNull('case_officer_id')->where('assign_by_id', null)->get();

        foreach ($both_null_reply_issues as $issue) {
            $issue->update([
                'case_officer_id' => 140,
                'assign_by_id' => 143,
            ]);
        }

        $assign_by_reply_null_issues = Issue::where('condition_status_id', 3)->where('assign_by_id', null)->get();

        foreach ($assign_by_reply_null_issues as $issue) {
            $issue->update([
                'assign_by_id' => 143,
            ]);
        }

        $reapply_admin_reply_null_issues = Issue::where('condition_status_id', 3)->where('reapply_admin_id', null)->get();

        foreach ($reapply_admin_reply_null_issues as $issue) {
            $issue->update([
                'reapply_admin_id' => $issue->case_officer_id,
            ]);
        }

        $both_null_reapply_issues = Issue::where('condition_status_id', 8)->whereNull('case_officer_id')->where('assign_by_id', null)->get();

        foreach ($both_null_reapply_issues as $issue) {
            $issue->update([
                'case_officer_id' => 140,
                'assign_by_id' => 143,
            ]);
        }

        $assign_by_reapply_null_issues = Issue::where('condition_status_id', 8)->where('assign_by_id', null)->get();

        foreach ($assign_by_reapply_null_issues as $issue) {
            $issue->update([
                'assign_by_id' => 143,
            ]);
        }

        $reapply_admin_reapply_null_issues = Issue::where('condition_status_id', 8)->where('reapply_admin_id', null)->get();

        foreach ($reapply_admin_reapply_null_issues as $issue) {
            $issue->update([
                'reapply_admin_id' => $issue->case_officer_id,
            ]);
        }
    }
}
