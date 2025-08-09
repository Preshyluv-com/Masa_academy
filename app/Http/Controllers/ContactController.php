<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormSubmitted;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Show the form
    public function create()
    {
        $programs = [
            'Computer Science',
            'Business Administration',
            'Engineering',
            'Medicine',
            'Law',
            'Education',
            'Accounting',
            'Mass Communication',
            'Agriculture',
            'Pharmacy'
        ];

        return view('contact.create', compact('programs'));
    }

    // Handle form submission
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'profile' => 'nullable|file|mimes:jpg,png,jpeg|max:2048',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'program' => 'required|string',
            'address' => 'required|string',
            'courses' => 'required|array'
        ]);

        // Handle profile image upload if exists
        if ($request->hasFile('profile')) {
            $validated['profile'] = $request->file('profile')->store('profiles', 'public');
        }

        // Store courses as JSON
        $validated['courses'] = json_encode($validated['courses']);

        $contact = Contact::create($validated);
        Mail::to('admin@masa.com')->send(new ContactFormSubmitted($contact));


        return redirect()->back()->with('success', 'Contact form submitted successfully!');
    }
    public function index()
    {
    $contacts = Contact::latest()->get();
    return view('contact.index', compact('contacts'));
    }
    // Show edit form
public function edit($id)
{
    $contact = Contact::findOrFail($id);

    $programs = [
        'Computer Science',
        'Business Administration',
        'Engineering',
        'Medicine',
        'Law',
        'Education',
        'Accounting',
        'Mass Communication',
        'Agriculture',
        'Pharmacy'
    ];

    return view('contact.edit', compact('contact', 'programs'));
}

// Update record
public function update(Request $request, $id)
{
    $contact = Contact::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'profile' => 'nullable|file|mimes:jpg,png,jpeg|max:2048',
        'phone' => 'required|string|max:20',
        'email' => 'required|email|max:255',
        'program' => 'required|string',
        'address' => 'required|string',
        'courses' => 'required|array'
    ]);

    if ($request->hasFile('profile')) {
        $validated['profile'] = $request->file('profile')->store('profiles', 'public');
    }

    $validated['courses'] = json_encode($validated['courses']);

    $contact->update($validated);

    return redirect()->route('contact.index')->with('success', 'Contact updated successfully!');
}

// Delete record
public function destroy($id)
{
    $contact = Contact::findOrFail($id);
    $contact->delete();

    return redirect()->route('contact.index')->with('success', 'Contact deleted successfully!');
}

}
