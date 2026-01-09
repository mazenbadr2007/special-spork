// translations.js
const translations = {
    // General & Sidebar
    'home': { en: 'Home', ar: 'الرئيسية' },
    'client_registration': { en: 'Client Registration', ar: 'تسجيل عميل' },
    'client_dashboard': { en: 'Client Dashboard', ar: 'لوحة العملاء' },
    'manager_dashboard': { en: 'Manager Dashboard', ar: 'لوحة المدير' },
    'follow_ups': { en: 'Follow-ups', ar: 'المتابعات' },
    'charts': { en: 'Charts', ar: 'الرسوم البيانية' },
    'calendar': { en: 'Calendar', ar: 'التقويم' },
    'settings': { en: 'Settings', ar: 'الإعدادات' },
    'logout': { en: 'Logout', ar: 'تسجيل الخروج' },
    'my_crm': { en: 'My CRM', ar: 'نظامي' },

    // Settings Page
    'settings_title': { en: 'Settings', ar: 'الإعدادات' },
    'settings_subtitle': { en: 'Manage your application preferences.', ar: 'تحكم في تفضيلات التطبيق الخاصة بك.' },
    'display_settings_title': { en: 'Display Settings', ar: 'إعدادات العرض' },
    'dark_mode': { en: 'Dark Mode', ar: 'الوضع الداكن' },
    'dark_mode_desc': { en: 'Switch to a darker theme to reduce eye strain.', ar: 'حوّل إلى المظهر الداكن لتقليل إجهاد العين.' },
    'language_settings_title': { en: 'Language Settings', ar: 'إعدادات اللغة' },
    'language_desc': { en: 'Choose your preferred language.', ar: 'اختر لغتك المفضلة لواجهة التطبيق.' },

    // Client Registration & Details Pages
    'client_reg_title': { en: 'Client Registration', ar: 'تسجيل عميل جديد' },
    'client_reg_subtitle': { en: 'Enter the details of the new client below.', ar: 'أدخل تفاصيل العميل الجديد بالأسفل.' },
    'client_name': { en: 'Client Name', ar: 'اسم العميل' },
    'phone_number': { en: 'Phone Number', ar: 'رقم الهاتف' },
    'project_location': { en: 'Project Location', ar: 'موقع المشروع' },

    'New_Cairo' : { en: 'New Cairo', ar: 'القاهرة الجديدة'},
    'El_Shorouk_City' : { en: 'El Shorouk City', ar: 'مدينة الشروق'},
    'Badr_City' : { en: 'Badr City', ar: 'مدينة بدر'},
    'Nasr_City' : { en: 'Nasr City', ar: 'مدينة نصر'},

       'Ground_Floor' : { en: 'Ground Floor', ar: 'الدور الأرضي'},
    'Duplex' : { en: 'Duplex', ar: 'دوبلكس'},
    'Typical_Floor' : { en: 'Typical Floor', ar: 'دور متكرر'},
    'Roof' : { en: 'Roof', ar: 'روف'},

      
    'Ready_to_Move': { en: 'Ready to Move', ar: 'جاهز للاستلام'},
    'Under_Construction': { en: 'Under Construction', ar: 'تحت الإنشاء'},

     'Monthly': { en: 'Monthly', ar: 'شهري'},
    'Quarterly': { en: 'Quarterly', ar: 'ربع سنوي'},
    'Semi_annually': { en: 'Semi-annually', ar: 'نصف سنوي'}, // المفتاح هنا بالـ _
    'Annually': { en: 'Annually', ar: 'سنوي'},

      'Location': { en: 'Location', ar: 'الموقع' },
    'Company': { en: 'Company', ar: 'الشركة' },
    'Call': { en: 'Call', ar: 'مكالمة' },
    'Location_&_Company': { en: 'Location & Company', ar: 'الموقع والشركة' },
    
       'Interested': { en: 'Interested', ar: 'مهتم' },
    'Follow_up': { en: 'Follow-up', ar: 'متابعة' }, // ## هنا التعديل الأهم: المفتاح بقى Follow_up ##
    'Not_Interested': { en: 'Not Interested', ar: 'غير مهتم' },
    'Rejected': { en: 'Rejected', ar: 'مرفوض' },
    'Contracted': { en: 'Contracted', ar: 'تم التعاقد' },

    'project_name': { en: 'Project Name', ar: 'اسم المشروع' },
    'unit_area': { en: 'Unit Area (m²)', ar: 'مساحة الوحدة (م²)' },
    'the_role': { en: 'The Role', ar: 'الدور' },
    'receiving': { en: 'Receiving', ar: 'الاستلام' },
    'unit_price': { en: 'Unit Price', ar: 'سعر الوحدة' },
    'down_payment': { en: 'Down Payment', ar: 'المقدم' },
    'installment': { en: 'Installment', ar: 'نظام التقسيط' },
    'installment_amount': { en: 'Installment Amount', ar: 'قيمة القسط' },
    'visit': { en: 'Visit', ar: 'الزيارة' },
    'call_outcome': { en: 'Call Outcome', ar: 'نتيجة المكالمة' },
    'visit_outcome': { en: 'Visit Outcome', ar: 'نتيجة الزيارة' },
    'final_status': { en: 'Final Status', ar: 'الحالة النهائية' },
    'event_title_cal': { en: 'Event Title (for Calendar)', ar: 'عنوان الحدث (للتقويم)' },
    'event_date': { en: 'Event Date', ar: 'تاريخ الحدث' },
    'event_time': { en: 'Event Time', ar: 'وقت الحدث' },
    'note': { en: 'Note', ar: 'ملاحظات' },
    'save_client_btn': { en: 'Save Client', ar: 'حفظ العميل' },

    // Clients Dashboard
    'clients_dash_title': { en: 'Clients Dashboard', ar: 'لوحة تحكم العملاء' },
    'clients_dash_subtitle': { en: 'View, update, and contact all your clients.', ar: 'عرض وتحديث والتواصل مع جميع عملائك.' },
    'search_placeholder': { en: 'Search by name or phone...', ar: 'ابحث بالاسم أو رقم الهاتف...' },
    'add_new_client': { en: 'Add New Client', ar: 'إضافة عميل جديد' },
    'update_btn': { en: 'Update', ar: 'تحديث' },
    'whatsapp_btn': { en: 'WhatsApp', ar: 'واتساب' },
    'no_clients_found': { en: 'No clients found.', ar: 'لا يوجد عملاء.' },
    'project_details': { en: 'Project Details', ar: 'تفاصيل المشروع' },
    'financials': { en: 'Financials', ar: 'البيانات المالية' },
    'communication': { en: 'Communication', ar: 'التواصل' },
    'calendar_event': { en: 'Calendar Event', ar: 'حدث التقويم' },
    'note_section': { en: 'Note', ar: 'ملاحظات' },
    'added_by': { en: 'Added By', ar: 'أضيف بواسطة' },
    

    //Manager Dashboard
    'manager_dash_title': { en: 'Manager Dashboard', ar: 'لوحة تحكم المدير' },
    'manager_dash_subtitle' : { en: "An overview of your team's performance and system activity.", ar: 'نظرة عامة على أداء فريقك ونشاط النظام.' },
    'total_employees': { en: 'Total Employees', ar: 'إجمالي الموظفين' },
    'total_clients': { en: 'Total Clients', ar: 'إجمالي العملاء'},
    'employee_performance': { en: 'Employee Performance', ar: 'أداء الموظفين' },
    'employee': { en: 'Employee', ar: 'الموظف' },
    'clients_added': { en: 'Clients Added', ar: 'العملاء المضافين' },
    'recent_activity': { en: 'Recent Activity', ar: 'النشاطات الأخيرة' },
    'added_by_manager': { en: 'Added by {user}', ar: 'أضيف بواسطة {user}' }, // {user} is a placeholder

    //Follow-ups List
    'follow_ups_list_title': { en: 'Follow-ups List', ar: 'قائمة المتابعات' },
    'follow_ups_list_subtitle': { en: 'A simple list of all clients and their current status.', ar: 'قائمة بسيطة لجميع العملاء وحالتهم الحالية.' },

    //Charts Page
    'charts_analytics_title': { en: 'Charts & Analytics', ar: 'الرسوم البيانية والتحليلات' },
    'charts_analytics_subtitle': { en: 'Visual insights into your client data.', ar: 'رؤى بصرية حول بيانات العملاء الخاصة بك.' },
    'chart_clients_by_status': { en: 'Clients by Final Status', ar: 'العملاء حسب الحالة النهائية' },
    'chart_clients_by_location': { en: 'Clients by Project Location', ar: 'العملاء حسب موقع المشروع' },
    'chart_new_clients_per_month': { en: 'New Clients Registered Per Month', ar: 'العملاء الجدد المسجلين شهرياً' },

    //Home Page
    'home_welcome': {en: 'Welcome to Your Real Estate Hub', ar: 'مرحبًا بك في مركزك العقاري'},
    'home_welcome_subtitle' : {en: 'Manage everything from one place, seamlessly.', ar: 'إدارة كل شيء من مكان واحد، بسلاسة.'},
    'home_why_crm': { en: 'Why Our CRM?', ar: 'إدارة فريق المبيعات'},
    'home_why_crm_subtitle': { en: 'A toolkit designed for peak performance and efficiency.', ar: 'مجموعة أدوات مصممة لتحقيق الأداء والكفاءة القصوى.' },
    'home_feat_client_mgmt': { en: 'Client Management', ar: 'إدارة العملاء' },
    'home_feat_client_mgmt_desc': { en: 'Keep track of all your clients, interactions, and follow-ups in one organized database.', ar: 'تتبع جميع عملائك وتفاعلاتك والمتابعات في قاعدة بيانات منظمة واحدة.' },
    'home_feat_prop_track': { en: 'Property Tracking', ar: 'تتبع العقارات' },
    'home_feat_prop_track_desc': { en: 'Manage your property listings, viewings, and status updates with our intuitive tools.', ar: 'إدارة قوائم العقارات الخاصة بك، والمشاهدات، وتحديثات الحالة باستخدام أدواتنا البسيطة.' },
    'home_feat_analytics': { en: 'Insightful Analytics', ar: 'تحليلات مفيدة' },
    'home_feat_analytics_desc': { en: 'Get detailed reports and charts to understand your performance and drive growth.', ar: 'احصل على تقارير ورسوم بيانية لفهم أدائك ودفع النمو.' },

    // Calendar Page & Modal
    'calendar_title': { en: 'Calendar', ar: 'التقويم' },
    'calendar_subtitle': { en: 'View and manage all your scheduled events and follow-ups.', ar: 'عرض وإدارة جميع الأحداث والمتابعات المجدولة الخاصة بك.' },
    'modal_follow_up_details': { en: 'Follow-up Details', ar: 'تفاصيل المتابعة' },
    'modal_client_name': { en: 'Client Name:', ar: 'اسم العميل:' },
    'modal_phone': { en: 'Phone:', ar: 'رقم الهاتف:' },
    'modal_call_outcome': { en: 'Call Outcome:', ar: 'نتيجة المكالمة:' },
    'modal_note': { en: 'Note:', ar: 'ملاحظات:' },
    'modal_close_btn': { en: 'Close', ar: 'إغلاق' },
    'modal_update_client_btn': { en: 'Update Client', ar: 'تحديث بيانات العميل' },

    // FullCalendar specific translations
    'calendar_today': { en: 'today', ar: 'اليوم' },
    'calendar_month': { en: 'month', ar: 'شهر' },
    'calendar_week': { en: 'week', ar: 'أسبوع' },
    'calendar_list': { en: 'list', ar: 'قائمة' },


    // FullCalendar Full Localization (Months and Days)
    'January': { en: 'January', ar: 'يناير' },
    'February': { en: 'February', ar: 'فبراير' },
    'March': { en: 'March', ar: 'مارس' },
    'April': { en: 'April', ar: 'أبريل' },
    'May': { en: 'May', ar: 'مايو' },
    'June': { en: 'June', ar: 'يونيو' },
    'July': { en: 'July', ar: 'يوليو' },
    'August': { en: 'August', ar: 'أغسطس' },
    'September': { en: 'September', ar: 'سبتمبر' },
    'October': { en: 'October', ar: 'أكتوبر' },
    'November': { en: 'November', ar: 'نوفمبر' },
    'December': { en: 'December', ar: 'ديسمبر' },
    'Sunday': { en: 'Sunday', ar: 'الأحد' },
    'Monday': { en: 'Monday', ar: 'الإثنين' },
    'Tuesday': { en: 'Tuesday', ar: 'الثلاثاء' },
    'Wednesday': { en: 'Wednesday', ar: 'الأربعاء' },
    'Thursday': { en: 'Thursday', ar: 'الخميس' },
    'Friday': { en: 'Friday', ar: 'الجمعة' },
    'Saturday': { en: 'Saturday', ar: 'السبت' },
    'Sun': { en: 'Sun', ar: 'ح' },
    'Mon': { en: 'Mon', ar: 'ن' },
    'Tue': { en: 'Tue', ar: 'ث' },
    'Wed': { en: 'Wed', ar: 'ر' },
    'Thu': { en: 'Thu', ar: 'خ' },
    'Fri': { en: 'Fri', ar: 'ج' },
    'Sat': { en: 'Sat', ar: 'س' },


};