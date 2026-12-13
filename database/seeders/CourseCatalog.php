<?php

namespace Database\Seeders;

/**
 * The institute's course catalogue: five courses per academic year in each
 * department, engineering's fifth year being the graduation project only.
 * Names follow the institute's Arabic wording with an English name alongside.
 */
class CourseCatalog
{
    public const DEPARTMENTS = [
        ['code' => 'CS', 'name_ar' => 'علوم حاسب', 'name_en' => 'Computer Science', 'short_ar' => 'حاسب', 'years' => 4, 'accent' => 'indigo',
         'description_ar' => 'برمجة، قواعد بيانات، شبكات، هندسة برمجيات وذكاء اصطناعي.'],
        ['code' => 'ENG', 'name_ar' => 'هندسة', 'name_en' => 'Engineering', 'short_ar' => 'هندسة', 'years' => 5, 'accent' => 'teal',
         'description_ar' => 'هندسة كهربية، إلكترونيات، تحكم، اتصالات، ومشروع تخرج في السنة الخامسة.'],
        ['code' => 'BUS', 'name_ar' => 'إدارة', 'name_en' => 'Business Administration', 'short_ar' => 'إدارة', 'years' => 4, 'accent' => 'amber',
         'description_ar' => 'محاسبة، تسويق، موارد بشرية، إدارة مالية ونظم معلومات.'],
    ];

    /** [dept, year, code, name_ar, name_en, credits, is_project, prerequisite code|null] */
    public const COURSES = [
        // ---------------- Computer Science ----------------
        ['CS', 1, 'CS101', 'مقدمة في علوم الحاسب', 'Introduction to Computer Science', 3, false, null],
        ['CS', 1, 'CS102', 'البرمجة (1)', 'Programming I', 3, false, null],
        ['CS', 1, 'MA101', 'الرياضيات المتقطعة', 'Discrete Mathematics', 3, false, null],
        ['CS', 1, 'PH101', 'فيزياء عامة', 'General Physics', 3, false, null],
        ['CS', 1, 'EN101', 'اللغة الإنجليزية', 'English Language', 3, false, null],

        ['CS', 2, 'CS201', 'هياكل البيانات', 'Data Structures', 3, false, 'CS102'],
        ['CS', 2, 'CS210', 'تطوير الويب (1)', 'Web Development I', 3, false, 'CS102'],
        ['CS', 2, 'CS220', 'مقدمة في قواعد البيانات', 'Introduction to Databases', 3, false, 'CS101'],
        ['CS', 2, 'CS230', 'البرمجة الشيئية', 'Object Oriented Programming', 3, false, 'CS201'],
        ['CS', 2, 'MA201', 'الجبر الخطي', 'Linear Algebra', 3, false, 'MA101'],

        ['CS', 3, 'CS310', 'تطوير الويب (2)', 'Web Development II', 3, false, 'CS210'],
        ['CS', 3, 'CS320', 'قواعد البيانات المتقدمة', 'Advanced Databases', 3, false, 'CS220'],
        ['CS', 3, 'CS330', 'شبكات الحاسب', 'Computer Networks', 3, false, null],
        ['CS', 3, 'CS340', 'هندسة البرمجيات', 'Software Engineering', 3, false, 'CS230'],
        ['CS', 3, 'CS350', 'تحليل وتصميم النظم', 'Systems Analysis and Design', 3, false, 'CS220'],

        ['CS', 4, 'CS410', 'الذكاء الاصطناعي', 'Artificial Intelligence', 3, false, 'CS201'],
        ['CS', 4, 'CS420', 'أمن المعلومات', 'Information Security', 3, false, 'CS330'],
        ['CS', 4, 'CS430', 'تطبيقات الموبايل', 'Mobile Applications', 3, false, 'CS310'],
        ['CS', 4, 'CS440', 'الحوسبة السحابية', 'Cloud Computing', 3, false, 'CS330'],
        ['CS', 4, 'CS450', 'مشروع التخرج', 'Graduation Project', 3, true, null],

        // ---------------- Engineering ----------------
        ['ENG', 1, 'EG101', 'الرياضيات (1)', 'Mathematics I', 3, false, null],
        ['ENG', 1, 'EG102', 'الفيزياء (1)', 'Physics I', 3, false, null],
        ['ENG', 1, 'EG103', 'الرسم الهندسي', 'Engineering Drawing', 2, false, null],
        ['ENG', 1, 'EG104', 'مقدمة في الهندسة', 'Introduction to Engineering', 3, false, null],
        ['ENG', 1, 'EG105', 'الكيمياء العامة', 'General Chemistry', 3, false, null],

        ['ENG', 2, 'EG201', 'الرياضيات (2)', 'Mathematics II', 3, false, 'EG101'],
        ['ENG', 2, 'EG202', 'الميكانيكا', 'Mechanics', 3, false, 'EG102'],
        ['ENG', 2, 'EG203', 'الدوائر الكهربية', 'Electric Circuits', 3, false, 'EG102'],
        ['ENG', 2, 'EG204', 'برمجة الحاسب', 'Computer Programming', 3, false, null],
        ['ENG', 2, 'EG205', 'الإحصاء الهندسي', 'Engineering Statistics', 3, false, 'EG101'],

        ['ENG', 3, 'EG301', 'تحليل الدوائر', 'Circuit Analysis', 3, false, 'EG203'],
        ['ENG', 3, 'EG302', 'الإلكترونيات', 'Electronics', 3, false, 'EG203'],
        ['ENG', 3, 'EG303', 'نظرية التحكم', 'Control Theory', 3, false, 'EG201'],
        ['ENG', 3, 'EG304', 'ميكانيكا المواد', 'Mechanics of Materials', 3, false, 'EG202'],
        ['ENG', 3, 'EG305', 'قواعد البيانات الهندسية', 'Engineering Databases', 3, false, 'EG204'],

        ['ENG', 4, 'EG401', 'الأنظمة الرقمية', 'Digital Systems', 3, false, 'EG302'],
        ['ENG', 4, 'EG402', 'الاتصالات', 'Communications', 3, false, 'EG301'],
        ['ENG', 4, 'EG403', 'هندسة البرمجيات', 'Software Engineering', 3, false, 'EG204'],
        ['ENG', 4, 'EG404', 'إدارة المشروعات', 'Project Management', 3, false, null],
        ['ENG', 4, 'EG405', 'الذكاء الاصطناعي', 'Artificial Intelligence', 3, false, 'EG204'],

        ['ENG', 5, 'EG501', 'مشروع التخرج', 'Graduation Project', 6, true, null],

        // ---------------- Business Administration ----------------
        ['BUS', 1, 'BA101', 'مبادئ الإدارة', 'Principles of Management', 3, false, null],
        ['BUS', 1, 'BA102', 'مبادئ المحاسبة', 'Principles of Accounting', 3, false, null],
        ['BUS', 1, 'BA103', 'مبادئ الاقتصاد', 'Principles of Economics', 3, false, null],
        ['BUS', 1, 'BA104', 'الرياضيات للأعمال', 'Business Mathematics', 3, false, null],
        ['BUS', 1, 'BA105', 'الحاسب وتطبيقاته', 'Computers and Applications', 3, false, null],

        ['BUS', 2, 'BA201', 'المحاسبة المالية', 'Financial Accounting', 3, false, 'BA102'],
        ['BUS', 2, 'BA202', 'إدارة الموارد البشرية', 'Human Resource Management', 3, false, 'BA101'],
        ['BUS', 2, 'BA203', 'التسويق', 'Marketing', 3, false, 'BA101'],
        ['BUS', 2, 'BA204', 'نظم المعلومات الإدارية', 'Management Information Systems', 3, false, 'BA105'],
        ['BUS', 2, 'BA205', 'الإحصاء للأعمال', 'Business Statistics', 3, false, 'BA104'],

        ['BUS', 3, 'BA301', 'الإدارة المالية', 'Financial Management', 3, false, 'BA201'],
        ['BUS', 3, 'BA302', 'بحوث العمليات', 'Operations Research', 3, false, 'BA205'],
        ['BUS', 3, 'BA303', 'قانون الأعمال', 'Business Law', 3, false, null],
        ['BUS', 3, 'BA304', 'إدارة المشروعات', 'Project Management', 3, false, 'BA202'],
        ['BUS', 3, 'BA305', 'قواعد البيانات', 'Databases', 3, false, 'BA204'],

        ['BUS', 4, 'BA401', 'الإدارة الاستراتيجية', 'Strategic Management', 3, false, 'BA301'],
        ['BUS', 4, 'BA402', 'التجارة الإلكترونية', 'E-Commerce', 3, false, 'BA305'],
        ['BUS', 4, 'BA403', 'ريادة الأعمال', 'Entrepreneurship', 3, false, 'BA304'],
        ['BUS', 4, 'BA404', 'تحليل وتصميم النظم', 'Systems Analysis', 3, false, 'BA305'],
        ['BUS', 4, 'BA405', 'مشروع التخرج', 'Graduation Project', 3, true, null],
    ];

    /** Six doctors: two per department. Farouk teaches Software Engineering in CS. */
    public const DOCTORS = [
        ['CS', 'د. فاروق السيد عبد الرحمن', 'Dr. Farouk Elsayed Abdelrahman', 'farouk.abdelrahman', 'أستاذ هندسة البرمجيات', ['CS340', 'CS350', 'CS310']],
        ['CS', 'د. هالة مصطفى كامل', 'Dr. Hala Mostafa Kamel', 'hala.kamel', 'أستاذ قواعد البيانات', ['CS220', 'CS320', 'CS410']],
        ['ENG', 'د. طارق عبد العزيز منصور', 'Dr. Tarek Abdelaziz Mansour', 'tarek.mansour', 'أستاذ الإلكترونيات', ['EG302', 'EG301', 'EG401']],
        ['ENG', 'د. منى إبراهيم الشافعي', 'Dr. Mona Ibrahim Elshafei', 'mona.elshafei', 'أستاذ الرياضيات الهندسية', ['EG201', 'EG303', 'EG402']],
        ['BUS', 'د. عمرو حسام الدين فؤاد', 'Dr. Amr Hossameldin Fouad', 'amr.fouad', 'أستاذ إدارة الأعمال', ['BA101', 'BA301', 'BA401']],
        ['BUS', 'د. سلمى نبيل عطية', 'Dr. Salma Nabil Attia', 'salma.attia', 'أستاذ المحاسبة', ['BA102', 'BA201', 'BA402']],
    ];

    /** Teaching assistants, two per department, each responsible for his own courses. */
    public const ASSISTANTS = [
        ['CS', 'م. أحمد شريف حسن', 'Ahmed Sherif Hassan', 'ahmed.sherif', ['CS101', 'CS102', 'CS201', 'CS210']],
        ['CS', 'م. ندى وليد سمير', 'Nada Walid Samir', 'nada.walid', ['CS220', 'CS230', 'CS320', 'CS330']],
        ['ENG', 'م. كريم عادل لطفي', 'Karim Adel Lotfy', 'karim.adel', ['EG101', 'EG102', 'EG203', 'EG204']],
        ['ENG', 'م. سارة محمود فتحي', 'Sara Mahmoud Fathy', 'sara.fathy', ['EG202', 'EG205', 'EG304', 'EG403']],
        ['BUS', 'م. يوسف إمام صابر', 'Youssef Emam Saber', 'youssef.emam', ['BA103', 'BA104', 'BA203', 'BA205']],
        ['BUS', 'م. مريم خالد رشدي', 'Mariam Khaled Roshdy', 'mariam.khaled', ['BA202', 'BA204', 'BA302', 'BA305']],
    ];

    public const ADMINS = [
        ['نيفين عبد المنعم الشرقاوي', 'Nevine Abdelmoneim Elsharkawy', 'nevine.elsharkawy', 'مديرة شؤون الطلاب'],
        ['مصطفى جمال الدين', 'Mostafa Gamaleldin', 'mostafa.gamal', 'مسؤول نظم المعلومات'],
    ];

    public const FIRST_NAMES = [
        'أحمد', 'محمود', 'مصطفى', 'كريم', 'عمر', 'يوسف', 'زياد', 'مروان', 'حسام', 'طارق',
        'محمد', 'إبراهيم', 'عبد الرحمن', 'خالد', 'سيف', 'أدهم', 'رامي', 'شادي', 'نادر', 'وليد',
        'مريم', 'سارة', 'نورهان', 'هبة', 'دعاء', 'إسراء', 'أمنية', 'فاطمة', 'رنا', 'سلمى',
        'ياسمين', 'نهى', 'شيماء', 'أسماء', 'منة', 'جنى', 'ريم', 'لمى', 'حبيبة', 'ملك',
        'إياد', 'باسل', 'تميم', 'حاتم', 'خليل', 'راشد', 'سامي', 'صهيب', 'عادل', 'عصام', 'فراس', 'مازن', 'نبيل', 'هشام', 'وسام', 'يعقوب', 'أنس', 'بدر', 'جاد', 'حمزة',
    ];

    public const LAST_NAMES = [
        'عبد الله', 'الشريف', 'حسن', 'السيد', 'محمود', 'فؤاد', 'كامل', 'منصور', 'الشافعي', 'عطية',
        'سالم', 'الجندي', 'بدوي', 'شعبان', 'النجار', 'عوض', 'رمضان', 'صقر', 'الزيات', 'عبد العال',
        'الشامي', 'الديب', 'سليمان', 'الطحاوي', 'غانم', 'مرسي', 'الخولي', 'بدر', 'قنديل', 'الحلواني',
        'الألفي', 'البنا', 'الجزار', 'الحسيني', 'الخشاب', 'الرفاعي', 'السقا', 'الشعراوي', 'العدل', 'العشري', 'الغزالي', 'الفقي', 'القاضي', 'الكفراوي', 'المليجي', 'المنشاوي', 'الهواري', 'الوكيل', 'بسيوني', 'توفيق', 'جاد الله', 'حجازي', 'درويش', 'زهران', 'سعفان', 'شلبي', 'صبري', 'عبد الحميد', 'عبد الرازق', 'عز الدين',
    ];
}
