<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the standard messages used by the
    | validator class. Some of these messages are size specific. When these
    | messages are used, they are given to the validator to format the message
    | placeholder.
    |
    */

    'accepted' => 'فیلد :attribute باید پذیرفته شود.',
    'accepted_if' => 'فیلد :attribute باید :other برابر :value باشد.',
    'active_url' => 'فیلد :attribute یک نشانی اینترنتی معتبر نیست.',
    'after' => 'فیلد :attribute باید تاریخی بعد از :date باشد.',
    'after_or_equal' => 'فیلد :attribute باید تاریخی بعد از :date یا هم‌زمان با آن باشد.',
    'alpha' => 'فیلد :attribute باید فقط شامل حروف باشد.',
    'alpha_dash' => 'فیلد :attribute باید فقط شامل حروف، اعداد، خط تیره و زیرخط باشد.',
    'alpha_num' => 'فیلد :attribute باید فقط شامل حروف و اعداد باشد.',
    'array' => 'فیلد :attribute باید یک آرایه باشد.',
    'before' => 'فیلد :attribute باید تاریخی قبل از :date باشد.',
    'before_or_equal' => 'فیلد :attribute باید تاریخی قبل از :date یا هم‌زمان با آن باشد.',
    'between' => [
        'array' => 'فیلد :attribute باید بین :min تا :max آیتم داشته باشد.',
        'file' => 'حجم فایل :attribute باید بین :min تا :max کیلوبایت باشد.',
        'numeric' => 'فیلد :attribute باید بین :min تا :max باشد.',
        'string' => 'فیلد :attribute باید بین :min تا :max کاراکتر باشد.',
    ],
    'boolean' => 'فیلد :attribute باید درست یا غلط باشد.',
    'confirmed' => 'تأیید فیلد :attribute مطابقت ندارد.',
    'current_password' => 'رمز عبور فعلی نادرست است.',
    'date' => 'فیلد :attribute یک تاریخ معتبر نیست.',
    'date_equals' => 'فیلد :attribute باید تاریخی برابر با :date باشد.',
    'date_format' => 'فرمت فیلد :attribute با فرمت :format مطابقت ندارد.',
    'declined' => 'فیلد :attribute باید رد شود.',
    'declined_if' => 'فیلد :attribute باید زمانی که :other برابر :value است رد شود.',
    'different' => 'فیلدهای :attribute و :other باید متفاوت باشند.',
    'digits' => 'فیلد :attribute باید :digits رقم باشد.',
    'digits_between' => 'فیلد :attribute باید بین :min تا :max رقم باشد.',
    'dimensions' => 'فیلد :attribute دارای ابعاد نامعتبر است.',
    'distinct' => 'فیلد :attribute دارای مقدار تکراری است.',
    'email' => 'فرمت فیلد :attribute نامعتبر است.',
    'ends_with' => 'فیلد :attribute باید به یکی از موارد زیر ختم شود: :values',
    'exists' => 'مقدار انتخاب‌شده برای فیلد :attribute معتبر نیست.',
    'file' => 'فیلد :attribute باید یک فایل باشد.',
    'filled' => 'فیلد :attribute نباید خالی باشد.',
    'gt' => [
        'array' => 'فیلد :attribute باید بیش از :value آیتم داشته باشد.',
        'file' => 'حجم فایل :attribute باید بیشتر از :value کیلوبایت باشد.',
        'numeric' => 'فیلد :attribute باید بیشتر از :value باشد.',
        'string' => 'فیلد :attribute باید بیشتر از :value کاراکتر باشد.',
    ],
    'gte' => [
        'array' => 'فیلد :attribute باید :value آیتم یا بیشتر داشته باشد.',
        'file' => 'حجم فایل :attribute باید :value کیلوبایت یا بیشتر باشد.',
        'numeric' => 'فیلد :attribute باید :value یا بیشتر باشد.',
        'string' => 'فیلد :attribute باید :value کاراکتر یا بیشتر باشد.',
    ],
    'image' => 'فیلد :attribute باید یک تصویر باشد.',
    'in' => 'مقدار انتخاب‌شده برای فیلد :attribute معتبر نیست.',
    'in_array' => 'فیلد :attribute باید در :other وجود داشته باشد.',
    'in_file' => 'فیلد :attribute باید یکی از فایل‌های زیر باشد: :values',
    'integer' => 'فیلد :attribute باید عدد صحیح باشد.',
    'ip' => 'فیلد :attribute باید یک آدرس IP معتبر باشد.',
    'ipv4' => 'فیلد :attribute باید یک آدرس IPv4 معتبر باشد.',
    'ipv6' => 'فیلد :attribute باید یک آدرس IPv6 معتبر باشد.',
    'json' => 'فیلد :attribute باید یک رشته JSON معتبر باشد.',
    'lt' => [
        'array' => 'فیلد :attribute باید کمتر از :value آیتم داشته باشد.',
        'file' => 'حجم فایل :attribute باید کمتر از :value کیلوبایت باشد.',
        'numeric' => 'فیلد :attribute باید کمتر از :value باشد.',
        'string' => 'فیلد :attribute باید کمتر از :value کاراکتر باشد.',
    ],
    'lte' => [
        'array' => 'فیلد :attribute باید :value آیتم یا کمتر داشته باشد.',
        'file' => 'حجم فایل :attribute باید :value کیلوبایت یا کمتر باشد.',
        'numeric' => 'فیلد :attribute باید :value یا کمتر باشد.',
        'string' => 'فیلد :attribute باید :value کاراکتر یا کمتر باشد.',
    ],
    'mac_address' => 'فیلد :attribute باید یک آدرس MAC معتبر باشد.',
    'max' => [
        'array' => 'فیلد :attribute نباید بیش از :max آیتم داشته باشد.',
        'file' => 'حجم فایل :attribute نباید بیشتر از :max کیلوبایت باشد.',
        'numeric' => 'فیلد :attribute نباید بزرگ‌تر از :max باشد.',
        'string' => 'فیلد :attribute نباید بیشتر از :max کاراکتر باشد.',
    ],
    'mimes' => 'فیلد :attribute باید یکی از انواع فایل‌های زیر باشد: :values',
    'mimetypes' => 'فیلد :attribute باید یکی از انواع فایل‌های زیر باشد: :values',
    'min' => [
        'array' => 'فیلد :attribute باید حداقل :min آیتم داشته باشد.',
        'file' => 'حجم فایل :attribute باید حداقل :min کیلوبایت باشد.',
        'numeric' => 'فیلد :attribute باید حداقل :min باشد.',
        'string' => 'فیلد :attribute باید حداقل :min کاراکتر باشد.',
    ],
    'multiple_of' => 'فیلد :attribute باید مضربی از :value باشد.',
    'not_in' => 'مقدار انتخاب‌شده برای فیلد :attribute معتبر نیست.',
    'not_in_array' => 'فیلد :attribute نباید در :other وجود داشته باشد.',
    'not_in_file' => 'فیلد :attribute نباید یکی از فایل‌های زیر باشد: :values',
    'not_regex' => 'فرمت فیلد :attribute نامعتبر است.',
    'nullable' => 'فیلد :attribute می‌تواند خالی باشد.',
    'numeric' => 'فیلد :attribute باید عدد باشد.',
    'password' => [
        'letters' => 'فیلد :attribute باید حداقل یک حرف داشته باشد.',
        'mixed' => 'فیلد :attribute باید حداقل یک حرف بزرگ و یک حرف کوچک داشته باشد.',
        'numbers' => 'فیلد :attribute باید حداقل یک عدد داشته باشد.',
        'symbols' => 'فیلد :attribute باید حداقل یک نماد داشته باشد.',
        'uncompromised' => 'فیلد :attribute در یک نشت داده یافت شده است. لطفاً رمز عبور دیگری انتخاب کنید.',
    ],
    'present' => 'فیلد :attribute باید وجود داشته باشد.',
    'present_if' => 'فیلد :attribute زمانی که :other برابر :value است باید وجود داشته باشد.',
    'present_unless' => 'فیلد :attribute باید وجود داشته باشد مگر اینکه :other برابر :value باشد.',
    'present_with' => 'فیلد :attribute زمانی که :other وجود دارد باید وجود داشته باشد.',
    'present_with_all' => 'فیلد :attribute زمانی که :values وجود دارد باید وجود داشته باشد.',
    'prohibited' => 'فیلد :attribute ممنوع است.',
    'prohibited_if' => 'فیلد :attribute زمانی که :other برابر :value است ممنوع است.',
    'prohibited_unless' => 'فیلد :attribute ممنوع است مگر اینکه :other برابر :values باشد.',
    'prohibited_with' => 'فیلد :attribute زمانی که :other وجود دارد ممنوع است.',
    'prohibited_with_all' => 'فیلد :attribute زمانی که :values وجود دارد ممنوع است.',
    'regex' => 'فرمت فیلد :attribute نامعتبر است.',
    'required' => 'فیلد :attribute الزامی است.',
    'required_array_keys' => 'فیلد :attribute باید شامل کلیدهای زیر باشد: :values',
    'required_if' => 'فیلد :attribute زمانی که :other برابر :value است الزامی است.',
    'required_if_accepted' => 'فیلد :attribute زمانی که :other پذیرفته شده است الزامی است.',
    'required_unless' => 'فیلد :attribute الزامی است مگر اینکه :other برابر :values باشد.',
    'required_unless_accepted' => 'فیلد :attribute الزامی است مگر اینکه :other پذیرفته شده باشد.',
    'required_with' => 'فیلد :attribute زمانی که :values وجود دارد الزامی است.',
    'required_with_all' => 'فیلد :attribute زمانی که :values وجود دارد الزامی است.',
    'required_without' => 'فیلد :attribute زمانی که :values وجود ندارد الزامی است.',
    'required_without_all' => 'فیلد :attribute زمانی که هیچ‌کدام از :values وجود ندارد الزامی است.',
    'same' => 'فیلدهای :attribute و :other باید مطابقت داشته باشند.',
    'size' => [
        'array' => 'فیلد :attribute باید دقیقاً :size آیتم داشته باشد.',
        'file' => 'حجم فایل :attribute باید دقیقاً :size کیلوبایت باشد.',
        'numeric' => 'فیلد :attribute باید برابر :size باشد.',
        'string' => 'فیلد :attribute باید دقیقاً :size کاراکتر باشد.',
    ],
    'starts_with' => 'فیلد :attribute باید با یکی از موارد زیر شروع شود: :values',
    'string' => 'فیلد :attribute باید متن باشد.',
    'timezone' => 'فیلد :attribute باید یک منطقه زمانی معتبر باشد.',
    'unique' => 'مقدار فیلد :attribute قبلاً ثبت شده است.',
    'uploaded' => 'فیلد :attribute بارگذاری نشد.',
    'uppercase' => 'فیلد :attribute باید با حروف بزرگ باشد.',
    'url' => 'فرمت فیلد :attribute نامعتبر است.',
    'ulid' => 'فیلد :attribute باید یک شناسه ULID معتبر باشد.',
    'uuid' => 'فیلد :attribute باید یک UUID معتبر باشد.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap the attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This helps to quickly identify the field on the error report.
    |
    */

    'attributes' => [
        'mobile' => 'شماره موبایل',
        'code' => 'کد تأیید',
        'refresh_token' => 'توکن رفرش',
        'product_variant_id' => 'تنوع محصول',
        'quantity' => 'تعداد',
        'role' => 'نام نقش',
        'type' => 'نوع',
        'address_id' => 'آدرس',
        'payment_method' => 'روش پرداخت',
        'shipping_method' => 'روش ارسال',
        'customer_note' => 'یادداشت مشتری',
        'preferred_delivery_date' => 'تاریخ تحویل',
        'preferred_delivery_time_slot' => 'بازه زمانی تحویل',
        'title' => 'عنوان',
        'receiver_name' => 'نام گیرنده',
        'receiver_mobile' => 'موبایل گیرنده',
        'province_id' => 'استان',
        'city_id' => 'شهر',
        'address' => 'آدرس',
        'building_number' => 'پلاک',
        'unit' => 'واحد',
        'postal_code' => 'کد پستی',
        'latitude' => 'عرض جغرافیایی',
        'longitude' => 'طول جغرافیایی',
        'is_default' => 'آدرس پیش‌فرض',
        'name' => 'نام',
        'slug' => 'اسلاگ',
        'is_filterable' => 'قابل فیلتر',
        'is_variant' => 'قابل تنوع',
        'is_required' => 'الزامی',
        'sort_order' => 'ترتیب نمایش',
        'is_active' => 'وضعیت فعال',
        'values' => 'مقادیر',
        'banner_position_id' => 'موقعیت بنر',
        'subtitle' => 'زیرعنوان',
        'image' => 'تصویر',
        'mobile_image' => 'تصویر موبایل',
        'alt_text' => 'متن جایگزین',
        'alt' => 'متن جایگزین',
        'linkable_type' => 'نوع لینک',
        'linkable_id' => 'شناسه لینک',
        'custom_url' => 'آدرس اینترنتی سفارشی',
        'background_color' => 'رنگ پس‌زمینه',
        'text_color' => 'رنگ متن',
        'starts_at' => 'تاریخ شروع',
        'ends_at' => 'تاریخ پایان',
        'logo' => 'لوگو',
        'description' => 'توضیحات',
        'parent_id' => 'دسته والد',
        'icon_key' => 'آیکون',
        'banner' => 'بنر',
        'discount_id' => 'تخفیف',
        'usage_limit' => 'سقف استفاده',
        'discountable_type' => 'نوع هدف تخفیف',
        'discountable_ids' => 'اهداف تخفیف',
        'value' => 'مقدار',
        'stackable' => 'قابل ترکیب',
        'quantity_limit' => 'سقف تعداد',
        'priority' => 'اولویت',
        'is_flash_sale' => 'فروش فلش',
        'product_id' => 'محصول',
        'body' => 'متن نظر',
        'rating' => 'امتیاز',
        'advantages' => 'نقاط قوت',
        'disadvantages' => 'نقاط ضعف',
        'reason' => 'دلیل',
        'session_id' => 'شناسه نشست',
        'status' => 'وضعیت',
        'transaction_id' => 'شماره تراکنش',
        'note' => 'یادداشت',
        'per_page' => 'تعداد در هر صفحه',
        'search' => 'جستجو',
        'category' => 'دسته‌بندی',
        'sort_by' => 'مرتب‌سازی بر اساس',
        'sort_order' => 'ترتیب مرتب‌سازی',
        'categories' => 'دسته‌بندی‌ها',
        'variants' => 'تنوع‌ها',
        'brand_id' => 'برند',
        'short_description' => 'توضیح مختصر',
        'meta_title' => 'عنوان سئو',
        'meta_keywords' => 'کلمات کلیدی',
        'meta_description' => 'توضیحات سئو',
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Values
    |--------------------------------------------------------------------------
    |
    | The language lines below can be used to place specific value rules into
    | messages such as values of a attribute. This helps to translate the
    | rules into an understandable format. Sometimes when you specific a
    | validation rule on a numeric to string, and the user can not
    | understand what you mean by "vals" or "size" then it is not very
    | helpful to them to get that message.
    |
    */

    'values' => [
        'array' => [
            'required' => 'الزامی',
            'nullable' => 'قابل خالی',
        ],
    ],

];
