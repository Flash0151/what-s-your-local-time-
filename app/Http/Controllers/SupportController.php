<?php

namespace App\Http\Controllers;

use App\Mail\ProblemReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SupportController extends Controller
{
    public function show()
    {
        return view('support.report');
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        try {
            Mail::to(env('MAIL_TO_ADDRESS', 'flash1fast151@gmail.com'))
                ->send(new ProblemReport($validated));

            return back()->with('success', 'Your report has been sent successfully! We will look into it as soon as possible.');
        } catch (\Exception $e) {
            \Log::error('Mail sending failed: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Sorry, there was an error sending your report. Please try again later.');
        }
    }
}
