<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Frontwebsitecontact;

class FrontwebsitecontactController extends Controller
{
    public function store(Request $request)
    {
        $request->validateWithBag('contact', [
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'required|string|max:1000',
            'mobile_no' => ['required', 'regex:/^[0-9]{10}$/']
        ], [
            'name.*'      => 'कृपया आपले नाव योग्य भरा.',
            'email.*'     => 'कृपया योग्य ईमेल पत्ता टाका.',
            'message.*'   => 'कृपया संदेश लिहा (जास्तीत जास्त १००० अक्षरे).',
            'mobile_no.*' => 'कृपया १० अंकी योग्य मोबाईल नंबर टाका.',
        ]);

        Frontwebsitecontact::create($request->all());

        return redirect()->to(url()->previous() . '#contact')
                 ->with('success', 'आपला संदेश यशस्वीरित्या जतन झाला आहे!');
    }
}
