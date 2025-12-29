<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CardController extends Controller
{
    public function temp(Request $request)
    {
            // حفظ الصورة إذا تم رفعها
            $filePath = null;
            if ($request->hasFile('profile_photo')) {
                $filePath = $request->file('profile_photo')->store('profile_photos', 'public');
            }

            // إرسال البيانات إلى الـ View
            return view('cartmp', [
                'full_name' => $request->input('full_name'),
                'job_title' => $request->input('job_title'),
                'start_year' => $request->input('start_year'),
                'profile_photo' => $filePath ?? null,
            ]);
   }

    public function show_temp($id)
    {
        // استرجاع البيانات بناءً على id
        $template = Template::findOrFail($id);  // يمكن أن يكون بيانات القالب أو بطاقة

        return view('Digital_id', compact('Digital_id'));  // إظهار القالب في صفحة عرض
    }
}
