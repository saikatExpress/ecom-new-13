<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [

            // General Settings
            [
                'group_name'  => 'general',
                'setting_key' => 'site_name',
                'label'       => 'Site Name',
                'value'       => 'My Ecommerce',
                'type'        => 'string'
            ],
            [
                'group_name'  => 'general',
                'setting_key' => 'site_tagline',
                'label'       => 'Site Tagline',
                'value'       => 'Best Online Shopping Experience',
                'type'        => 'string'
            ],
            [
                'group_name'  => 'general',
                'setting_key' => 'invoice_prefix',
                'label'       => 'Invoice Prefix',
                'value'       => 'INV',
                'type'        => 'string'
            ],
            [
                'group_name'  => 'general',
                'setting_key' => 'invoice_sequence',
                'label'       => 'Invoice Sequence',
                'value'       => 0,
                'type'        => 'number'
            ],
            [
                'group_name'  => 'general',
                'setting_key' => 'support_email',
                'label'       => 'Support Email',
                'value'       => 'support@myecommerce.com',
                'type'        => 'email'
            ],
            [
                'group_name'  => 'general',
                'setting_key' => 'support_phone',
                'label'       => 'Support Phone',
                'value'       => '+8801700000000',
                'type'        => 'string'
            ],
            [
                'group_name'  => 'general',
                'setting_key' => 'store_address',
                'label'       => 'Store Address',
                'value'       => 'Dhaka, Bangladesh',
                'type'        => 'textarea'
            ],
            [
                'group_name'  => 'general',
                'setting_key' => 'maintenance_mode',
                'label'       => 'Maintenance Mode',
                'value'       => 0,
                'type'        => 'boolean'
            ],
            [
                'group_name'  => 'general',
                'setting_key' => 'currency_code',
                'label'       => 'Currency Code',
                'value'       => 'BDT',
                'type'        => 'string'
            ],
            [
                'group_name'  => 'general',
                'setting_key' => 'currency_symbol',
                'label'       => 'Currency Symbol',
                'value'       => '৳',
                'type'        => 'string'
            ],
            [
                'group_name'  => 'general',
                'setting_key' => 'duplicate_order_duration',
                'label'       => 'Duplicate Order Duration',
                'value'       => 30,
                'type'        => 'number'
            ],
            [
                'group_name'  => 'general',
                'setting_key' => 'time_zone',
                'label'       => 'Time Zone',
                'value'       => 'Asia/Dhaka',
                'type'        => 'dropdown',
                'options'     => [
                    [
                        'label' => '(UTC-12:00) Baker Island',
                        'value' => 'Etc/GMT+12',
                    ],
                    [
                        'label' => '(UTC-11:00) American Samoa',
                        'value' => 'Pacific/Pago_Pago',
                    ],
                    [
                        'label' => '(UTC-10:00) Hawaii',
                        'value' => 'Pacific/Honolulu',
                    ],
                    [
                        'label' => '(UTC-09:00) Alaska',
                        'value' => 'America/Anchorage',
                    ],
                    [
                        'label' => '(UTC-08:00) Los Angeles',
                        'value' => 'America/Los_Angeles',
                    ],
                    [
                        'label' => '(UTC-07:00) Denver',
                        'value' => 'America/Denver',
                    ],
                    [
                        'label' => '(UTC-06:00) Chicago',
                        'value' => 'America/Chicago',
                    ],
                    [
                        'label' => '(UTC-05:00) New York',
                        'value' => 'America/New_York',
                    ],
                    [
                        'label' => '(UTC-04:00) Caracas',
                        'value' => 'America/Caracas',
                    ],
                    [
                        'label' => '(UTC-03:00) Buenos Aires',
                        'value' => 'America/Argentina/Buenos_Aires',
                    ],
                    [
                        'label' => '(UTC-01:00) Azores',
                        'value' => 'Atlantic/Azores',
                    ],
                    [
                        'label' => '(UTC+00:00) London',
                        'value' => 'Europe/London',
                    ],
                    [
                        'label' => '(UTC+01:00) Paris',
                        'value' => 'Europe/Paris',
                    ],
                    [
                        'label' => '(UTC+02:00) Cairo',
                        'value' => 'Africa/Cairo',
                    ],
                    [
                        'label' => '(UTC+03:00) Riyadh',
                        'value' => 'Asia/Riyadh',
                    ],
                    [
                        'label' => '(UTC+03:30) Tehran',
                        'value' => 'Asia/Tehran',
                    ],
                    [
                        'label' => '(UTC+04:00) Dubai',
                        'value' => 'Asia/Dubai',
                    ],
                    [
                        'label' => '(UTC+05:00) Karachi',
                        'value' => 'Asia/Karachi',
                    ],
                    [
                        'label' => '(UTC+05:30) Kolkata',
                        'value' => 'Asia/Kolkata',
                    ],
                    [
                        'label' => '(UTC+05:45) Kathmandu',
                        'value' => 'Asia/Kathmandu',
                    ],
                    [
                        'label' => '(UTC+06:00) Dhaka',
                        'value' => 'Asia/Dhaka',
                    ],
                    [
                        'label' => '(UTC+06:30) Yangon',
                        'value' => 'Asia/Yangon',
                    ],
                    [
                        'label' => '(UTC+07:00) Bangkok',
                        'value' => 'Asia/Bangkok',
                    ],
                    [
                        'label' => '(UTC+08:00) Singapore',
                        'value' => 'Asia/Singapore',
                    ],
                    [
                        'label' => '(UTC+08:00) Hong Kong',
                        'value' => 'Asia/Hong_Kong',
                    ],
                    [
                        'label' => '(UTC+09:00) Tokyo',
                        'value' => 'Asia/Tokyo',
                    ],
                    [
                        'label' => '(UTC+09:30) Adelaide',
                        'value' => 'Australia/Adelaide',
                    ],
                    [
                        'label' => '(UTC+10:00) Sydney',
                        'value' => 'Australia/Sydney',
                    ],
                    [
                        'label' => '(UTC+12:00) Auckland',
                        'value' => 'Pacific/Auckland',
                    ],
                    [
                        'label' => '(UTC+00:00) UTC',
                        'value' => 'UTC',
                    ],
                ],
            ],
            [
                'group_name'  => 'general',
                'setting_key' => 'customer_login',
                'label'       => 'Customer Login',
                'value'       => 1,
                'type'        => 'boolean'
            ],

            // Logo Setting
            [
                'group_name'  => 'logo',
                'setting_key' => 'site_favicon',
                'label'       => 'Site Favicon',
                'value'       => 'assets/images/favicon.ico',
                'type'        => 'image'
            ],
            [
                'group_name'  => 'logo',
                'setting_key' => 'header_logo',
                'label'       => 'Header Logo',
                'value'       => 'assets/images/favicon.ico',
                'type'        => 'image'
            ],
            [
                'group_name'  => 'logo',
                'setting_key' => 'footer_logo',
                'label'       => 'Footer Logo',
                'value'       => 'assets/images/favicon.ico',
                'type'        => 'image'
            ],
            [
                'group_name'  => 'logo',
                'setting_key' => 'social_logo',
                'label'       => 'Social Logo',
                'value'       => 'assets/images/favicon.ico',
                'type'        => 'image'
            ],

            // Theme & UI Settings (Frontend Customization)
            [
                [
                    'group_name'  => 'theme',
                    'setting_key' => 'primary_color',
                    'label'       => 'Primary Color',
                    'value'       => '#FF5722',
                    'type'        => 'color',
                ],
                [
                    'group_name'  => 'theme',
                    'setting_key' => 'secondary_color',
                    'label'       => 'Secondary Color',
                    'value'       => '#212121',
                    'type'        => 'color',
                ],
                [
                    'group_name'  => 'theme',
                    'setting_key' => 'background_color',
                    'label'       => 'Background Color',
                    'value'       => '#F8F9FA',
                    'type'        => 'color',
                ],
                [
                    'group_name'  => 'theme',
                    'setting_key' => 'text_color',
                    'label'       => 'Body Text Color',
                    'value'       => '#333333',
                    'type'        => 'color',
                ],
                [
                    'group_name'  => 'theme',
                    'setting_key' => 'border_color',
                    'label'       => 'Border Color',
                    'value'       => '#E5E7EB',
                    'type'        => 'color',
                ],
                [
                    'group_name'  => 'theme',
                    'setting_key' => 'success_color',
                    'label'       => 'Success Color',
                    'value'       => '#16A34A',
                    'type'        => 'color',
                ],
                [
                    'group_name'  => 'theme',
                    'setting_key' => 'danger_color',
                    'label'       => 'Danger Color',
                    'value'       => '#DC2626',
                    'type'        => 'color',
                ],
                [
                    'group_name'  => 'theme',
                    'setting_key' => 'add_to_cart_button_text',
                    'label'       => 'Add To Cart Text',
                    'value'       => 'Add to Cart',
                    'type'        => 'string',
                ],
                [
                    'group_name'  => 'theme',
                    'setting_key' => 'buy_now_button_text',
                    'label'       => 'Buy Now Text',
                    'value'       => 'Buy Now',
                    'type'        => 'string',
                ],
                [
                    'group_name'  => 'theme',
                    'setting_key' => 'add_to_cart_button_color',
                    'label'       => 'Add To Cart Button Color',
                    'value'       => '#FF5722',
                    'type'        => 'color',
                ],
                [
                    'group_name'  => 'theme',
                    'setting_key' => 'buy_now_button_color',
                    'label'       => 'Buy Now Button Color',
                    'value'       => '#16A34A',
                    'type'        => 'color',
                ],
            ],
            // Product & Catalog Settings
            [
                'group_name'  => 'product',
                'setting_key' => 'refund_policy',
                'label'       => 'Refund Policy',
                'value'       => "",
                'type'        => 'textarea'
            ],
            [
                'group_name'  => 'product',
                'setting_key' => 'why_choose_us',
                'label'       => 'Why Choose Us',
                'value'       => "",
                'type'        => 'textarea'
            ],
            [
                'group_name'  => 'product',
                'setting_key' => 'is_subcategory_show',
                'label'       => 'Is Sub Category Show',
                'value'       => 1,
                'type'        => 'boolean'
            ],
            [
                'group_name'  => 'product',
                'setting_key' => 'is_subsubcategory_show',
                'label'       => 'Is Sub Sub Category Show',
                'value'       => 1,
                'type'        => 'boolean'
            ],
            [
                'group_name'  => 'product',
                'setting_key' => 'is_stock_maintain',
                'label'       => 'Is Stock Maintain',
                'value'       => 1,
                'type'        => 'boolean'
            ],
            [
                'group_name'  => 'product',
                'setting_key' => 'is_negative_stock_allow',
                'label'       => 'Is Negative Stock Allow',
                'value'       => 1,
                'type'        => 'boolean'
            ],
            [
                'group_name'  => 'product',
                'setting_key' => 'enable_product_reviews',
                'label'       => 'Enable Product Reviews',
                'value'       => true,
                'type'        => 'boolean'
            ],
            [
                'group_name'  => 'product',
                'setting_key' => 'product_sorting',
                'label'       => 'Product Sorting',
                'value'       => 'low_to_high',
                'type'        => 'dropdown',
                'options'     => [
                    [
                        'label' => 'Price Low To High',
                        'value' => 'low_to_high',
                    ],
                    [
                        'label' => 'Price High To Low',
                        'value' => 'high_to_low',
                    ],
                ],
            ],

            // Shipping Settings
            [
                'group_name'  => 'shipping',
                'setting_key' => 'delivery_charge_inside_city',
                'label'       => 'Delivery Charge (Inside City)',
                'value'       => 60,
                'type'        => 'number'
            ],
            [
                'group_name'  => 'shipping',
                'setting_key' => 'delivery_charge_outside_city',
                'label'       => 'Delivery Charge (Outside City)',
                'value'       => 120,
                'type'        => 'number'
            ],
            [
                'group_name'  => 'shipping',
                'setting_key' => 'free_shipping_threshold',
                'label'       => 'Free Shipping Amount',
                'value'       => 5000, // Order above this gets free shipping
                'type'        => 'number'
            ],

            // Payment Gateway Toggles
            [
                'group_name'  => 'payment',
                'setting_key' => 'cod_enabled',
                'label'       => 'Cash On Delivery Enabled',
                'value'       => true,
                'type'        => 'boolean'
            ],
            [
                'group_name'  => 'payment',
                'setting_key' => 'bkash_enabled',
                'label'       => 'bKash Enabled',
                'value'       => false,
                'type'        => 'boolean'
            ],
            [
                'group_name'  => 'payment',
                'setting_key' => 'sslcommerz_enabled',
                'label'       => 'SSLCommerz Enabled',
                'value'       => false,
                'type'        => 'boolean'
            ],

            // Header & Footer
            [
                'group_name'  => 'header & footer',
                'setting_key' => 'use_top_header',
                'label'       => 'Use Top Header',
                'value'       => 1,
                'type'        => 'boolean'
            ],
            [
                'group_name'  => 'header & footer',
                'setting_key' => 'phone_number',
                'label'       => 'Phone Number',
                'value'       => '01600000000',
                'type'        => 'string'
            ],
            [
                'group_name'  => 'header & footer',
                'setting_key' => 'whatsapp_number',
                'label'       => 'Whatsapp Number',
                'value'       => '01600000000',
                'type'        => 'string'
            ],
            [
                'group_name'  => 'header & footer',
                'setting_key' => 'email',
                'label'       => 'Email',
                'value'       => 'info@gmail.com',
                'type'        => 'string'
            ],
            [
                'group_name'  => 'header & footer',
                'setting_key' => 'facebook_page_link',
                'label'       => 'Facebook Page Link',
                'value'       => "https://www.facebook.com/profile.php?id=61596142385917",
                'type'        => 'string'
            ],
            [
                'group_name'  => 'header & footer',
                'setting_key' => 'instagram_link',
                'label'       => 'Instagram Link',
                'value'       => "https://www.instagram.com/",
                'type'        => 'string'
            ],
            [
                'group_name'  => 'header & footer',
                'setting_key' => 'tiktok_link',
                'label'       => 'Tiktok Link',
                'value'       => "https://www.tiktok.com/explore",
                'type'        => 'string'
            ],
            [
                'group_name'  => 'header & footer',
                'setting_key' => 'youtube_link',
                'label'       => 'Youtube Link',
                'value'       => "https://www.youtube.com/",
                'type'        => 'string'
            ],
            [
                'group_name'  => 'header & footer',
                'setting_key' => 'footer_text',
                'label'       => 'Footer Text',
                'value'       => "Bangladesh's trusted single-vendor marketplace for electronics, fashion, and essentials with fast delivery.",
                'type'        => 'textarea'
            ],
            // SEO & Analytics
            [
                'group_name'  => 'seo',
                'setting_key' => 'meta_title',
                'label'       => 'Default Meta Title',
                'value'       => 'My Ecommerce - Best Online Shop',
                'type'        => 'string'
            ],
            [
                'group_name'  => 'seo',
                'setting_key' => 'meta_description',
                'label'       => 'Default Meta Description',
                'value'       => 'Buy the best products at the cheapest prices from My Ecommerce.',
                'type'        => 'textarea'
            ],
            [
                'group_name'  => 'seo',
                'setting_key' => 'google_analytics_id',
                'label'       => 'Google Analytics Measurement ID',
                'value'       => '',
                'type'        => 'string'
            ],
            [
                'group_name'  => 'seo',
                'setting_key' => 'facebook_pixel_id',
                'label'       => 'Facebook Pixel ID',
                'value'       => '',
                'type'        => 'string'
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                [
                    'group_name'  => $setting['group_name'],
                    'setting_key' => $setting['setting_key'],
                ],
                array_merge($setting, [
                    'autoload' => true,
                ])
            );
        }
    }
}
