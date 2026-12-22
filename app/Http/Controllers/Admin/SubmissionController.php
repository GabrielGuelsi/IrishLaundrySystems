<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;

class SubmissionController extends Controller
{
    public function index()
    {
        return view('admin.submissions.index', ['submissions' => ContactSubmission::orderByDesc('id')->paginate(50)]);
    }

    public function show(ContactSubmission $sub)
    {
        return view('admin.submissions.show', compact('sub'));
    }

    public function destroy(ContactSubmission $sub)
    {
        $sub->delete();

        return redirect()->route('admin.submissions.index')->with('success', 'The enquiry from '.$sub->name.' was deleted.');
    }
}
