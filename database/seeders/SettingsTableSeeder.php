<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class SettingsTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('settings')->insert([
            'ar_address' => 'اللاذقية _ المشروع العاشر _ قرب مقهى سول',
            'en_address' => 'Latakia _ Project 10 _ Near Soul Cafe',
            'phone' => '+963935612565',
            'email' => 'Operation-1@nova-logistic-group.com',
            'facebook_url' => 'https://www.facebook.com/novalogisticgroup',
            'instagram_url' => 'https://www.instagram.com/novalogisticgroup/',
            'ar_about_us' => 'تأسست شركة شحن سريع عام 2009 برؤية واضحة: تقديم خدمات شحن ولوجستيات عالمية المستوى للشركات والأفراد في المنطقة. على مدى أكثر من 15 عامًا، نمت الشركة لتصبح واحدة من أبرز مزودي خدمات الشحن في المنطقة.

نحن نفخر بشبكتنا العالمية التي تمتد عبر أكثر من 200 دولة، وفريقنا المتخصص الذي يعمل على مدار الساعة لضمان وصول شحناتك بأمان وفي الوقت المحدد. نستخدم أحدث التقنيات في التتبع والإدارة اللوجستية لضمان الشفافية والكفاءة في كل مرحلة من مراحل الشحن.

سواء كنت تبحث عن شحن جوي سريع، أو شحن بحري اقتصادي، أو شحن بري محلي، أو حلول لوجستية متكاملة، فإن شحن سريع هي شريكك الموثوق لتلبية جميع احتياجاتك.',
            'en_about_us' => 'Fast Shipping Company was founded in 2009 with a clear vision: to provide world-class shipping and logistics services for businesses and individuals in the region. Over more than 15 years, the company has grown to become one of the leading shipping service providers in the region.

We pride ourselves on our global network spanning over 200 countries, and our specialized team working around the clock to ensure your shipments arrive safely and on time. We use the latest technologies in tracking and logistics management to ensure transparency and efficiency at every stage of shipping.

Whether you are looking for fast air shipping, economical sea shipping, local ground delivery, or comprehensive logistics solutions, Fast Shipping is your trusted partner to meet all your needs.',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
