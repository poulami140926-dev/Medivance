<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EnquirySubmissionController extends Controller
{
    public function homePopup(Request $request): RedirectResponse
    {
        return $this->store($request, 'popup', 'Home', 'Admission popup', ['email', 'city']);
    }

    public function homeBottom(Request $request): RedirectResponse
    {
        return $this->store($request, 'home', 'Home', 'Bottom enquiry form');
    }

    public function contact(Request $request): RedirectResponse
    {
        return $this->store($request, 'contact', 'Contact', 'Contact page form', ['current_class']);
    }

    private function store(
        Request $request,
        string $formKey,
        string $sourcePage,
        string $sourceForm,
        array $requiredFields = []
    ): RedirectResponse {
        $field = fn (string $name): string => "{$formKey}.{$name}";
        $required = fn (string $name): string => in_array($name, $requiredFields, true)
            ? 'required'
            : 'nullable';

        $validator = Validator::make($request->all(), [
            $field('name') => ['required', 'string', 'max:255'],
            $field('parent_name') => ['nullable', 'string', 'max:255'],
            $field('email') => [$required('email'), 'email', 'max:255'],
            $field('phone') => ['required', 'string', 'max:30', 'regex:/^[0-9+\s().-]{7,30}$/'],
            $field('city') => [$required('city'), 'string', 'max:255'],
            $field('course') => ['required', 'string', 'max:255'],
            $field('current_class') => [$required('current_class'), 'string', 'max:100'],
            $field('learning_mode') => ['nullable', 'string', 'max:100'],
            $field('enquiry_type') => ['nullable', 'string', 'max:100'],
            $field('transaction_id') => ['nullable', 'string', 'max:255'],
            $field('message') => ['nullable', 'string', 'max:5000'],
            $field('website') => ['nullable', 'prohibited'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->to($this->formUrl($formKey))
                ->withErrors($validator, $formKey)
                ->withInput();
        }

        $values = $validator->validated()[$formKey];

        Enquiry::create([
            'name' => $values['name'],
            'parent_name' => $values['parent_name'] ?? null,
            'email' => $values['email'] ?? null,
            'phone' => $values['phone'],
            'city' => $values['city'] ?? null,
            'course' => $values['course'],
            'current_class' => $values['current_class'] ?? null,
            'learning_mode' => $values['learning_mode'] ?? null,
            'enquiry_type' => $values['enquiry_type'] ?? null,
            'transaction_id' => $values['transaction_id'] ?? null,
            'message' => $values['message'] ?? null,
            'source_page' => $sourcePage,
            'source_form' => $sourceForm,
        ]);

        return redirect()
            ->to($this->formUrl($formKey))
            ->with("enquiry_success_{$formKey}", 'Thank you. Your enquiry has been submitted.');
    }

    private function formUrl(string $formKey): string
    {
        return match ($formKey) {
            'popup' => route('home'),
            'home' => route('home').'#contact',
            'contact' => route('contact').'#contact-enquiry-form',
        };
    }
}
