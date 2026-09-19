<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Career;
use App\Models\Education;
use App\Models\Testimonial;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing
        Project::truncate();
        Skill::truncate();
        Career::truncate();
        Education::truncate();
        Testimonial::truncate();

        // Projects
        Project::create([
            'title_ar'       => 'كفالتي - منصة كفالة الأيتام',
            'title_en'       => 'Kafalty - Orphan Sponsorship Platform',
            'category'       => 'programming',
            'description_ar' => "Kafalty هو نظام ويب متكامل لإدارة كفالة الأيتام، تم تطويره لتسهيل وتنظيم جميع عمليات إدارة الأيتام والكفلاء وطلبات الكفالة والمدفوعات والتقارير من خلال منصة واحدة.\n\nأبرز خصائص النظام:\n• لوحة تحكم متكاملة للإدارة لمتابعة وإدارة النظام.\n• إضافة وتعديل وحذف بيانات الأيتام.\n• استيراد جماعي لبيانات الأيتام من ملفات Excel لتوفير الوقت وتقليل الإدخال اليدوي.\n• إدارة بيانات الكفلاء وحساباتهم.\n• استقبال ومراجعة طلبات الكفالة ومتابعة حالتها.\n• إدارة عمليات الكفالة وربط الأيتام بالكفلاء.\n• إدارة المدفوعات وطرق الدفع ومتابعة حالتها.\n• نظام إشعارات لتحديث المستخدمين بمستجدات الطلبات والكفالات.\n• تقارير وإحصائيات شاملة للإدارة، وتقارير مخصصة للكفيل.\n• نظام تسجيل دخول وصلاحيات منفصلة للإدارة والكفلاء.\n• دعم 3 لغات (العربية والإنجليزية والفرنسية) واتجاهي RTL و LTR.\n• تصميم متجاوب مع مختلف الأجهزة والشاشات.\n\nتم التطوير باستخدام Laravel و PHP و MySQL و Blade و HTML و CSS و JavaScript مع تصميم قاعدة بيانات مترابطة وهيكلية منظمة قابلة للتطوير.",
            'description_en' => "Kafalty is a complete web system for managing orphan sponsorship, built to streamline and organize all operations for orphans, sponsors, sponsorship requests, payments, and reports in a single platform.\n\nKey features:\n• Full admin dashboard to monitor and manage the system.\n• Add, edit, and delete orphan records.\n• Bulk import of orphan data from Excel files to save time and reduce manual entry.\n• Manage sponsors' data and accounts.\n• Receive, review, and track sponsorship requests.\n• Manage sponsorships and link orphans with sponsors.\n• Manage payments, payment methods, and their statuses.\n• Notifications system to keep users updated on requests and sponsorships.\n• Comprehensive reports and statistics for admins, plus dedicated reports for sponsors.\n• Separate login and permissions for admins and sponsors.\n• Supports 3 languages (Arabic, English, French) with RTL and LTR layouts.\n• Fully responsive design across devices and screens.\n\nBuilt with Laravel, PHP, MySQL, Blade, HTML, CSS, and JavaScript, with a well-structured, scalable relational database design.",
            'image'          => 'projects/home.png',
            'link'           => 'http://kafalty-orphansponsorship.infinityfree.me/',
            'github_link'    => null,
            'tags_ar'        => 'Laravel, MySQL, HTML / CSS',
            'tags_en'        => 'Laravel, MySQL, HTML / CSS',
        ]);

        Project::create([
            'title_ar'       => 'EduCleanse - نظام معالجة البيانات',
            'title_en'       => 'EduCleanse - Data Processing System',
            'category'       => 'programming',
            'description_ar' => 'نظام ذكي لتنظيف ومعالجة بيانات الطلاب من ملفات Excel، يكشف التكرارات تلقائياً ويصنّف السجلات بدقة عالية. يتيح import آلاف السجلات في ثوانٍ.',
            'description_en' => 'An intelligent system for cleaning and processing student data from Excel files, automatically detecting duplicates and categorizing records with high accuracy. Allows importing thousands of records in seconds.',
            'image'          => 'projects/educleanse.png',
            'link'           => null,
            'github_link'    => null,
            'tags_ar'        => 'Laravel, Excel Import, MySQL, PHP',
            'tags_en'        => 'Laravel, Excel Import, MySQL, PHP',
        ]);

        // Skills
        $skills = [
            ['name_ar' => 'PHP', 'name_en' => 'PHP', 'icon' => 'fab fa-php', 'category' => 'programming', 'level' => 90, 'percentage' => 90, 'is_soft' => false, 'delay' => 0],
            ['name_ar' => 'Laravel', 'name_en' => 'Laravel', 'icon' => 'fab fa-laravel', 'category' => 'programming', 'level' => 85, 'percentage' => 85, 'is_soft' => false, 'delay' => 100],
            ['name_ar' => 'JavaScript', 'name_en' => 'JavaScript', 'icon' => 'fab fa-js', 'category' => 'programming', 'level' => 80, 'percentage' => 80, 'is_soft' => false, 'delay' => 200],
            ['name_ar' => 'MySQL', 'name_en' => 'MySQL', 'icon' => 'fas fa-database', 'category' => 'programming', 'level' => 85, 'percentage' => 85, 'is_soft' => false, 'delay' => 300],
            ['name_ar' => 'HTML5', 'name_en' => 'HTML5', 'icon' => 'fab fa-html5', 'category' => 'programming', 'level' => 90, 'percentage' => 90, 'is_soft' => false, 'delay' => 400],
            ['name_ar' => 'CSS3', 'name_en' => 'CSS3', 'icon' => 'fab fa-css3-alt', 'category' => 'programming', 'level' => 85, 'percentage' => 85, 'is_soft' => false, 'delay' => 500],
            ['name_ar' => 'Bootstrap', 'name_en' => 'Bootstrap', 'icon' => 'fab fa-bootstrap', 'category' => 'programming', 'level' => 80, 'percentage' => 80, 'is_soft' => false, 'delay' => 600],
            ['name_ar' => 'Tailwind CSS', 'name_en' => 'Tailwind CSS', 'icon' => 'fas fa-wind', 'category' => 'programming', 'level' => 80, 'percentage' => 80, 'is_soft' => false, 'delay' => 700],
            ['name_ar' => 'Git / GitHub', 'name_en' => 'Git / GitHub', 'icon' => 'fab fa-git-alt', 'category' => 'programming', 'level' => 75, 'percentage' => 75, 'is_soft' => false, 'delay' => 800],
            ['name_ar' => 'UI/UX Design', 'name_en' => 'UI/UX Design', 'icon' => 'fas fa-palette', 'category' => 'design', 'level' => 70, 'percentage' => 70, 'is_soft' => false, 'delay' => 900],
            ['name_ar' => 'تصميم الجرافيك', 'name_en' => 'Graphic Design', 'icon' => 'fas fa-paint-brush', 'category' => 'design', 'level' => 85, 'percentage' => 85, 'is_soft' => false, 'delay' => 1000],
            ['name_ar' => 'فوتوشوب', 'name_en' => 'Photoshop', 'icon' => 'fab fa-adobe', 'category' => 'design', 'level' => 85, 'percentage' => 85, 'is_soft' => false, 'delay' => 1100],
            ['name_ar' => 'إليستريتور', 'name_en' => 'Illustrator', 'icon' => 'fas fa-pen-nib', 'category' => 'design', 'level' => 80, 'percentage' => 80, 'is_soft' => false, 'delay' => 1200],
            ['name_ar' => 'كانفا', 'name_en' => 'Canva', 'icon' => 'fas fa-palette', 'category' => 'design', 'level' => 90, 'percentage' => 90, 'is_soft' => false, 'delay' => 1300],
            ['name_ar' => 'تصميم بوستات السوشيال ميديا', 'name_en' => 'Social Media Posts Design', 'icon' => 'fas fa-hashtag', 'category' => 'design', 'level' => 90, 'percentage' => 90, 'is_soft' => false, 'delay' => 1400],
        ];

        $softSkills = [
            ['name_ar' => 'العمل الجماعي', 'name_en' => 'Teamwork', 'icon' => 'fas fa-users', 'category' => 'soft', 'level' => 90, 'percentage' => 90, 'is_soft' => true, 'delay' => 0],
            ['name_ar' => 'حل المشاكل', 'name_en' => 'Problem Solving', 'icon' => 'fas fa-puzzle-piece', 'category' => 'soft', 'level' => 85, 'percentage' => 85, 'is_soft' => true, 'delay' => 100],
            ['name_ar' => 'التواصل', 'name_en' => 'Communication', 'icon' => 'fas fa-comments', 'category' => 'soft', 'level' => 80, 'percentage' => 80, 'is_soft' => true, 'delay' => 200],
            ['name_ar' => 'التفكير النقدي', 'name_en' => 'Critical Thinking', 'icon' => 'fas fa-brain', 'category' => 'soft', 'level' => 85, 'percentage' => 85, 'is_soft' => true, 'delay' => 300],
        ];

        foreach (array_merge($skills, $softSkills) as $skill) {
            Skill::create($skill);
        }

        // Career
        Career::create(['date_ar' => '2023 – الحالي', 'date_en' => '2023 – Present', 'role_ar' => 'مطورة Full Stack', 'role_en' => 'Full Stack Developer', 'company_ar' => 'مشاريع خاصة', 'company_en' => 'Personal Projects', 'description_ar' => 'بناء تطبيقات ويب متكاملة باستخدام Laravel و PHP مع واجهات مستخدم تفاعلية وقواعد بيانات فعالة', 'description_en' => 'Building complete web applications using Laravel & PHP with interactive UI and efficient databases', 'order' => 1]);
        Career::create(['date_ar' => '2022 – 2023', 'date_en' => '2022 – 2023', 'role_ar' => 'مطورة واجهات أمامية', 'role_en' => 'Frontend Developer', 'company_ar' => 'مشاريع حرية', 'company_en' => 'Freelance Projects', 'description_ar' => 'تصميم وتطوير واجهات مستخدم تفاعلية باستخدام HTML, CSS, JavaScript و Bootstrap', 'description_en' => 'Designing and developing interactive user interfaces using HTML, CSS, JavaScript and Bootstrap', 'order' => 2]);
        Career::create(['date_ar' => '2021 – 2022', 'date_en' => '2021 – 2022', 'role_ar' => 'متدربة تطوير ويب', 'role_en' => 'Web Development Intern', 'company_ar' => 'بداية المسيرة', 'company_en' => 'Career Start', 'description_ar' => 'تعلم أساسيات تطوير الويب وبناء المواقع باستخدام HTML, CSS و PHP', 'description_en' => 'Learning web development fundamentals and building websites using HTML, CSS and PHP', 'order' => 3]);

        // Education
        Education::create(['title_ar' => 'بكالوريوس هندسة تكنولوجيا المعلومات', 'title_en' => 'B.Sc. in Information Technology Engineering', 'school_ar' => 'جامعة فلسطين التقنية', 'school_en' => 'Palestine Technical University', 'year_ar' => '2020 – 2024', 'year_en' => '2020 – 2024', 'badge_ar' => 'Grade: جيد جداً', 'badge_en' => 'Grade: Very Good', 'badge_color' => 'green', 'order' => 1]);
        Education::create(['title_ar' => 'ثانوية عامة - مسار علمي', 'title_en' => 'High School – Scientific Track', 'school_ar' => 'ثانوية فلسطين', 'school_en' => 'Palestine High School', 'year_ar' => '2017 – 2020', 'year_en' => '2017 – 2020', 'badge_ar' => 'متفوقة', 'badge_en' => 'Honors', 'badge_color' => 'purple', 'order' => 2]);

        // Testimonials
        Testimonial::create(['text_ar' => 'هديل مطورة ممتازة. ساعدتني في بناء منصة كفالة الأيتام بشكل احترافي وسلس. أنصح بالعمل معها بشدة.', 'text_en' => 'Hadeel is an excellent developer. She helped me build the orphan sponsorship platform professionally and smoothly. I highly recommend working with her.', 'name_ar' => 'أحمد محمد', 'name_en' => 'Ahmed Mohammed', 'role_ar' => 'مدير مشروع كفالتي', 'role_en' => 'Kafalty Project Manager', 'order' => 1]);
        Testimonial::create(['text_ar' => 'واحدة من أفضل العقول التقنية التي عملت معها. الواجهة كانت مبنية بشكل مثالي وسهلة الاستخدام للغاية.', 'text_en' => 'One of the best engineering minds I\'ve worked with. The interface was flawlessly built and incredibly intuitive to use.', 'name_ar' => 'سارة خالد', 'name_en' => 'Sarah Khalid', 'role_ar' => 'رائدة أعمال', 'role_en' => 'Entrepreneur', 'order' => 2]);
        Testimonial::create(['text_ar' => 'سلّمت مشاريع معقدة بوقت قياسي وبدقة عالية. اهتمامها بالتفاصيل والمتابعة لا يُضاهى.', 'text_en' => 'Delivered complex projects in record time with high precision. Her attention to detail and follow-up is unparalleled.', 'name_ar' => 'محمد علي', 'name_en' => 'Mohammed Ali', 'role_ar' => 'مطور ويب', 'role_en' => 'Web Developer', 'order' => 3]);
    }
}
