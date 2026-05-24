<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        DB::table('admin_users')->insertOrIgnore([
            'name'       => 'Admin',
            'email'      => 'admin@brightcore.qa',
            'password'   => Hash::make('admin123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Default settings
        $settings = [
            'site_name'        => 'BRIGHTCORE',
            'site_logo'        => '',
            'phone'            => '+70494524',
            'whatsapp'         => '+70494524',
            'email'            => 'info@brightcore.qa',
            'address_en'       => 'Bin Dirham Plaza, Floor 4 Office 409, Building 113, Street 220, Zone 25, B Ring Road, Doha.',
            'address_ar'       => 'برج بن درهم، الطابق الرابع، مكتب 409، مبنى 113، شارع 220، المنطقة 25، الطريق الدائري B، الدوحة.',
            'facebook'         => '#',
            'linkedin'         => '#',
            'instagram'        => '#',
            'twitter'          => '#',
            'footer_about_en'  => 'Professional manpower recruitment and staffing solutions for construction, office, industrial and international businesses.',
            'footer_about_ar'  => 'حلول احترافية للتوظيف ووضع الكوادر البشرية لقطاعات البناء والمكاتب والصناعة والأعمال الدولية.',
            'copyright'        => '2026 BRIGHTCORE. All Rights Reserved.',
        ];
        foreach ($settings as $key => $value) {
            DB::table('settings')->insertOrIgnore([
                'key'        => $key,
                'value'      => $value,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Default expertise
        $expertise = [
            ['title_en' => 'COMMERCIAL & ADMINISTRATIVE', 'title_ar' => 'التجاري والإداري', 'image_url' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=600&q=80', 'sort_order' => 1],
            ['title_en' => 'INDUSTRIAL SOLUTIONS',        'title_ar' => 'الحلول الصناعية',  'image_url' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=600&q=80', 'sort_order' => 2],
            ['title_en' => 'INFRASTRUCTURE & CIVIL',      'title_ar' => 'البنية التحتية والمدني', 'image_url' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=600&q=80', 'sort_order' => 3],
            ['title_en' => 'PREMIUM RESIDENTIAL CREW',   'title_ar' => 'طواقم سكنية متميزة', 'image_url' => 'https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?auto=format&fit=crop&w=600&q=80', 'sort_order' => 4],
            ['title_en' => 'TECHNICAL & ENGINEERING',    'title_ar' => 'التقني والهندسي',   'image_url' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=600&q=80', 'sort_order' => 5],
            ['title_en' => 'TRADING SERVICE',            'title_ar' => 'خدمات التجارة',    'image_url' => '/img/service-vs-trade-business.jpg', 'sort_order' => 6],
        ];
        foreach ($expertise as $item) {
            DB::table('expertise')->insertOrIgnore(array_merge($item, ['is_active' => true, 'created_at' => now(), 'updated_at' => now()]));
        }

        // Default projects
        $projects = [
            ['title_en' => 'Renovation & Maintenance Works', 'title_ar' => 'أعمال التجديد والصيانة', 'description_en' => 'Comprehensive structural overhaul, asset expansion management, and modern tactical layout optimization for state sites.', 'description_ar' => 'تجديد هيكلي شامل وإدارة توسيع الأصول وتحسين التخطيط التكتيكي الحديث للمواقع الحكومية.', 'location_en' => 'Doha, Qatar', 'location_ar' => 'الدوحة، قطر', 'category' => 'infrastructure', 'status_en' => 'Ongoing', 'status_ar' => 'جارٍ', 'image_url' => 'https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?auto=format&fit=crop&w=800&q=80', 'sort_order' => 1],
            ['title_en' => 'Enterprise Regional Complexes', 'title_ar' => 'المجمعات الإقليمية للشركات', 'description_en' => 'Design execution and ground-up development of specialized turn-key installations complete with integrated utility networks.', 'description_ar' => 'تنفيذ التصميم والتطوير الكامل لمنشآت متخصصة جاهزة للتسليم مع شبكات مرافق متكاملة.', 'location_en' => 'Multiple Locations', 'location_ar' => 'مواقع متعددة', 'category' => 'commercial', 'status_en' => 'Ongoing', 'status_ar' => 'جارٍ', 'image_url' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=800&q=80', 'sort_order' => 2],
            ['title_en' => 'Medical Science & Research Hub', 'title_ar' => 'مركز العلوم الطبية والبحوث', 'description_en' => 'State-of-the-art engineering plant featuring automated internal environmental climate controls and high-impact structural layout.', 'description_ar' => 'منشأة هندسية متطورة تتضمن أنظمة تحكم مناخية داخلية آلية وتصميم هيكلي عالي التأثير.', 'location_en' => 'Al-Rayyan, Qatar', 'location_ar' => 'الريان، قطر', 'category' => 'commercial', 'status_en' => 'Ongoing', 'status_ar' => 'جارٍ', 'image_url' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=800&q=80', 'sort_order' => 3],
            ['title_en' => 'Moza Bint Mohamed Cultural Complex', 'title_ar' => 'مجمع موزة بنت محمد الثقافي', 'description_en' => 'An architectural development project adding structural expansion systems, spatial layout modernization, and premium stonemasonry finishes.', 'description_ar' => 'مشروع تطوير معماري يضيف أنظمة توسع هيكلية وتحديث تخطيط مكاني ولمسات حجرية فاخرة.', 'location_en' => 'Al-Waab', 'location_ar' => 'الواب', 'category' => 'commercial', 'status_en' => 'Ongoing', 'status_ar' => 'جارٍ', 'image_url' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=800&q=80', 'sort_order' => 4],
            ['title_en' => 'Awqaf Corporate Administrative HQ', 'title_ar' => 'المقر الإداري لشركة الأوقاف', 'description_en' => 'Structural construction and technical glassmorphism façade modeling for high-density public governance administration.', 'description_ar' => 'بناء هيكلي ونمذجة واجهة زجاجية تقنية لإدارة الحوكمة العامة عالية الكثافة.', 'location_en' => 'Lusail, Qatar', 'location_ar' => 'لوسيل، قطر', 'category' => 'commercial', 'status_en' => 'Ongoing', 'status_ar' => 'جارٍ', 'image_url' => 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=800&q=80', 'sort_order' => 5],
            ['title_en' => 'Multi-Purpose Logistic Depots', 'title_ar' => 'مستودعات لوجستية متعددة الأغراض', 'description_en' => 'A heavy complex infrastructure solution comprising industrial fabrication plants, warehouses, and structural engineering deployment grids.', 'description_ar' => 'حل بنية تحتية معقد وثقيل يشمل مصانع تصنيع صناعية ومستودعات وشبكات نشر هندسية هيكلية.', 'location_en' => 'Mesaieed Industrial Area', 'location_ar' => 'المنطقة الصناعية في مسيعيد', 'category' => 'industrial', 'status_en' => 'Ongoing', 'status_ar' => 'جارٍ', 'image_url' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=800&q=80', 'sort_order' => 6],
        ];
        foreach ($projects as $project) {
            DB::table('projects')->insertOrIgnore(array_merge($project, ['is_active' => true, 'created_at' => now(), 'updated_at' => now()]));
        }
    }
}
