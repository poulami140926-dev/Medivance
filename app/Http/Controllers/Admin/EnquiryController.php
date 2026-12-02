<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'source_form' => ['nullable', 'string', 'in:Admission popup,Bottom enquiry form,Contact page form'],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => [
                'nullable',
                'date_format:Y-m-d',
                ...($request->filled('date_from') ? ['after_or_equal:date_from'] : []),
            ],
        ]);

        $query = Enquiry::query();

        if (! empty($filters['source_form'])) {
            $query->where('source_form', $filters['source_form']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        $search = trim($filters['search'] ?? '');
        if ($search !== '') {
            $query->where(function (Builder $query) use ($search): void {
                $pattern = "%{$search}%";
                $query->where('name', 'like', $pattern)
                    ->orWhere('parent_name', 'like', $pattern)
                    ->orWhere('email', 'like', $pattern)
                    ->orWhere('phone', 'like', $pattern)
                    ->orWhere('city', 'like', $pattern)
                    ->orWhere('course', 'like', $pattern)
                    ->orWhere('current_class', 'like', $pattern)
                    ->orWhere('learning_mode', 'like', $pattern)
                    ->orWhere('enquiry_type', 'like', $pattern)
                    ->orWhere('message', 'like', $pattern)
                    ->orWhere('source_page', 'like', $pattern)
                    ->orWhere('source_form', 'like', $pattern);
            });
        }

        $enquiries = $query
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $sourceOptions = [
            'Admission popup' => 'Home · Admission popup',
            'Bottom enquiry form' => 'Home · Bottom enquiry form',
            'Contact page form' => 'Contact · Contact page form',
        ];

        return view('admin.enquiries.index', compact('enquiries', 'filters', 'sourceOptions'));
    }
}
