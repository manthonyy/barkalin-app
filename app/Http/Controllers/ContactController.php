<?php

namespace App\Http\Controllers;

use App\Models\CompanyContact;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        $contact = CompanyContact::first();

        return view('contact', compact('contact'));
    }
}
