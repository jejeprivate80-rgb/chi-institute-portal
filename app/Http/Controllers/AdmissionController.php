<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Department;
use Illuminate\Http\Request;

/**
 * New-student flow: the applicant enters their nomination card (بطاقة الترشيح),
 * the admin approves it, and only then is the account created with a username
 * and a student ID, and the student sets their own password.
 */
class AdmissionController extends Controller
{
    public function form()
    {
        return view('public.apply', [
            'departments' => Department::orderBy('id')->get(),
        ]);
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:160'],
            'nomination_card' => ['required', 'string', 'max:40', 'unique:applications,nomination_card'],
            'national_id' => ['required', 'string', 'min:14', 'max:24'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:160'],
            'department_id' => ['required', 'exists:departments,id'],
            'high_school' => ['nullable', 'string', 'max:160'],
            'high_school_grade' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['nullable', 'in:male,female'],
            'address' => ['nullable', 'string', 'max:255'],
        ], [
            'full_name.required' => 'اكتب الاسم بالكامل.',
            'nomination_card.required' => 'اكتب رقم بطاقة الترشيح.',
            'nomination_card.unique' => 'بطاقة الترشيح هذه مقدّمة بالفعل. تابع حالة الطلب من هنا.',
            'national_id.required' => 'اكتب الرقم القومي.',
            'national_id.min' => 'الرقم القومي 14 رقمًا.',
            'phone.required' => 'اكتب رقم الموبايل.',
            'department_id.required' => 'اختر الشعبة.',
        ]);

        $application = Application::create($data + ['status' => 'pending']);

        return redirect()->route('apply.status', ['card' => $application->nomination_card])
            ->with('ok', 'تم إرسال طلبك. سيظهر حسابك بعد موافقة شؤون الطلاب.');
    }

    public function status(Request $request, ?string $card = null)
    {
        $card = $card ?? $request->query('card');
        $application = $card ? Application::where('nomination_card', $card)->first() : null;

        return view('public.apply-status', ['application' => $application, 'card' => $card]);
    }
}
