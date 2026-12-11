<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CenterExpense;
use App\Models\Student;
use App\Models\StudentInvoice;
use App\Models\StudentReceipt;
use App\Models\StudyCenter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CenterRecordsController extends Controller
{
    public function admissions(Request $request): View
    {
        $centerId = $this->selectedCenterId($request);
        $search = trim((string) $request->query('search', ''));
        $admissions = StudentInvoice::query()
            ->with(['student', 'studyCenter'])
            ->when($centerId, fn ($query) => $query->where('study_center_id', $centerId))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('invoice_number', 'like', '%'.$search.'%')
                        ->orWhere('course_name', 'like', '%'.$search.'%')
                        ->orWhereHas('student', function ($query) use ($search): void {
                            $query->where('student_name', 'like', '%'.$search.'%')
                                ->orWhere('student_code', 'like', '%'.$search.'%');
                        });
                });
            })
            ->orderByDesc('invoice_date')
            ->orderByDesc('id')
            ->paginate(30)
            ->withQueryString();
        $centers = StudyCenter::orderBy('name')->get(['id', 'name', 'code']);

        return view('admin.records.admissions', compact('admissions', 'centers', 'centerId', 'search'));
    }

    public function students(Request $request): View
    {
        $centerId = $this->selectedCenterId($request);
        $search = trim((string) $request->query('search', ''));
        $students = Student::query()
            ->with(['studyCenter', 'batch'])
            ->when($centerId, fn ($query) => $query->where('study_center_id', $centerId))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('student_name', 'like', '%'.$search.'%')
                        ->orWhere('student_code', 'like', '%'.$search.'%')
                        ->orWhere('student_phone', 'like', '%'.$search.'%')
                        ->orWhere('course_name', 'like', '%'.$search.'%');
                });
            })
            ->latest('created_at')
            ->paginate(30)
            ->withQueryString();
        $centers = StudyCenter::orderBy('name')->get(['id', 'name', 'code']);

        return view('admin.records.students', compact('students', 'centers', 'centerId', 'search'));
    }

    public function expenses(Request $request): View
    {
        $centerId = $this->selectedCenterId($request);
        $expenses = CenterExpense::query()
            ->with('studyCenter')
            ->when($centerId, fn ($query) => $query->where('study_center_id', $centerId))
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->paginate(30)
            ->withQueryString();
        $centers = StudyCenter::orderBy('name')->get(['id', 'name', 'code']);

        return view('admin.records.expenses', compact('expenses', 'centers', 'centerId'));
    }

    public function receipts(Request $request): View
    {
        $centerId = $this->selectedCenterId($request);
        $receipts = StudentReceipt::query()
            ->with(['student', 'invoice', 'studyCenter'])
            ->when($centerId, fn ($query) => $query->where('study_center_id', $centerId))
            ->orderByDesc('receipt_date')
            ->orderByDesc('id')
            ->paginate(30)
            ->withQueryString();
        $centers = StudyCenter::orderBy('name')->get(['id', 'name', 'code']);

        return view('admin.records.receipts', compact('receipts', 'centers', 'centerId'));
    }

    public function receipt(StudentReceipt $receipt): Response
    {
        $receipt->load(['student', 'invoice', 'studyCenter']);

        return Pdf::loadView('center.receipt', compact('receipt'))
            ->setPaper('a4')
            ->stream($receipt->receipt_number.'.pdf');
    }

    public function invoice(StudentInvoice $invoice): Response
    {
        $invoice->load(['batch', 'student', 'studyCenter']);

        return Pdf::loadView('center.invoice', compact('invoice'))
            ->setPaper('a4')
            ->stream($invoice->invoice_number.'.pdf');
    }

    private function selectedCenterId(Request $request): ?int
    {
        if (! $request->filled('center_id')) {
            return null;
        }

        $value = $request->query('center_id');
        abort_unless(is_scalar($value), 404);
        $centerId = filter_var($value, FILTER_VALIDATE_INT);
        abort_if($centerId === false, 404);

        return StudyCenter::whereKey($centerId)->value('id')
            ?? abort(404);
    }
}
