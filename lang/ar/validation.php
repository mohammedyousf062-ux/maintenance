<?php

return [
    'required' => 'حقل :attribute مطلوب.',
    'email' => 'أدخل بريداً إلكترونياً صحيحاً.',
    'unique' => ':attribute مستخدم من قبل.',
    'confirmed' => 'تأكيد :attribute غير مطابق.',
    'min' => ['string' => 'يجب ألا يقل :attribute عن :min أحرف.', 'numeric' => 'يجب ألا تقل قيمة :attribute عن :min.'],
    'max' => ['string' => 'يجب ألا يزيد :attribute على :max حرف.', 'numeric' => 'يجب ألا تزيد قيمة :attribute على :max.'],
    'before_or_equal' => 'يجب ألا يكون :attribute في المستقبل.',
    'integer' => 'يجب أن يكون :attribute عدداً صحيحاً.',
    'attributes' => ['name' => 'الاسم', 'email' => 'البريد الإلكتروني', 'password' => 'كلمة المرور',
        'last_done_date' => 'آخر إنجاز', 'interval_value' => 'التكرار', 'done_on' => 'التاريخ', 'cost' => 'التكلفة'],
];
