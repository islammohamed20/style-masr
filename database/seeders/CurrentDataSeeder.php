<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CurrentDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $data = array (
  'addresses' => 
  array (
  ),
  'attribute_values' => 
  array (
    0 => 
    array (
      'id' => 2,
      'attribute_id' => 1,
      'value_ar' => 'أسود',
      'value_en' => 'Black',
      'color_code' => '#000000',
      'order' => 1,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    1 => 
    array (
      'id' => 3,
      'attribute_id' => 1,
      'value_ar' => 'أبيض',
      'value_en' => 'White',
      'color_code' => '#FFFFFF',
      'order' => 2,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    2 => 
    array (
      'id' => 4,
      'attribute_id' => 1,
      'value_ar' => 'رمادي فحمي',
      'value_en' => 'Charcoal',
      'color_code' => '#36454F',
      'order' => 3,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    3 => 
    array (
      'id' => 5,
      'attribute_id' => 1,
      'value_ar' => 'رمادي',
      'value_en' => 'Gray',
      'color_code' => '#9B9B9B',
      'order' => 4,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    4 => 
    array (
      'id' => 6,
      'attribute_id' => 1,
      'value_ar' => 'رمادي فاتح',
      'value_en' => 'Light Gray',
      'color_code' => '#D3D3D3',
      'order' => 5,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    5 => 
    array (
      'id' => 7,
      'attribute_id' => 1,
      'value_ar' => 'كحلي',
      'value_en' => 'Navy',
      'color_code' => '#1B2A4A',
      'order' => 6,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    6 => 
    array (
      'id' => 8,
      'attribute_id' => 1,
      'value_ar' => 'أزرق',
      'value_en' => 'Blue',
      'color_code' => '#0066CC',
      'order' => 7,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    7 => 
    array (
      'id' => 9,
      'attribute_id' => 1,
      'value_ar' => 'أزرق سماوي',
      'value_en' => 'Sky Blue',
      'color_code' => '#87CEEB',
      'order' => 8,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    8 => 
    array (
      'id' => 10,
      'attribute_id' => 1,
      'value_ar' => 'أزرق جينز',
      'value_en' => 'Denim Blue',
      'color_code' => '#1560BD',
      'order' => 9,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    9 => 
    array (
      'id' => 11,
      'attribute_id' => 1,
      'value_ar' => 'أخضر',
      'value_en' => 'Green',
      'color_code' => '#4CAF50',
      'order' => 10,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    10 => 
    array (
      'id' => 12,
      'attribute_id' => 1,
      'value_ar' => 'أخضر زيتوني',
      'value_en' => 'Olive Green',
      'color_code' => '#808000',
      'order' => 11,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    11 => 
    array (
      'id' => 13,
      'attribute_id' => 1,
      'value_ar' => 'أخضر نعناعي',
      'value_en' => 'Mint Green',
      'color_code' => '#AAF0D1',
      'order' => 12,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    12 => 
    array (
      'id' => 14,
      'attribute_id' => 1,
      'value_ar' => 'أحمر',
      'value_en' => 'Red',
      'color_code' => '#E53935',
      'order' => 13,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    13 => 
    array (
      'id' => 15,
      'attribute_id' => 1,
      'value_ar' => 'خمري',
      'value_en' => 'Burgundy',
      'color_code' => '#800020',
      'order' => 14,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    14 => 
    array (
      'id' => 16,
      'attribute_id' => 1,
      'value_ar' => 'وردي',
      'value_en' => 'Pink',
      'color_code' => '#FF80AB',
      'order' => 15,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    15 => 
    array (
      'id' => 17,
      'attribute_id' => 1,
      'value_ar' => 'وردي فيوشيا',
      'value_en' => 'Fuchsia',
      'color_code' => '#FF1493',
      'order' => 16,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    16 => 
    array (
      'id' => 18,
      'attribute_id' => 1,
      'value_ar' => 'وردي باودر',
      'value_en' => 'Powder Pink',
      'color_code' => '#FFB6C1',
      'order' => 17,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    17 => 
    array (
      'id' => 19,
      'attribute_id' => 1,
      'value_ar' => 'بنفسجي',
      'value_en' => 'Purple',
      'color_code' => '#7B1FA2',
      'order' => 18,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    18 => 
    array (
      'id' => 20,
      'attribute_id' => 1,
      'value_ar' => 'لافندر',
      'value_en' => 'Lavender',
      'color_code' => '#E6E6FA',
      'order' => 19,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    19 => 
    array (
      'id' => 21,
      'attribute_id' => 1,
      'value_ar' => 'برتقالي',
      'value_en' => 'Orange',
      'color_code' => '#FF9800',
      'order' => 20,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    20 => 
    array (
      'id' => 22,
      'attribute_id' => 1,
      'value_ar' => 'مرجاني',
      'value_en' => 'Coral',
      'color_code' => '#FF6B6B',
      'order' => 21,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    21 => 
    array (
      'id' => 23,
      'attribute_id' => 1,
      'value_ar' => 'خردلي',
      'value_en' => 'Mustard',
      'color_code' => '#FFDB58',
      'order' => 22,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    22 => 
    array (
      'id' => 24,
      'attribute_id' => 1,
      'value_ar' => 'أصفر',
      'value_en' => 'Yellow',
      'color_code' => '#FDD835',
      'order' => 23,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    23 => 
    array (
      'id' => 25,
      'attribute_id' => 1,
      'value_ar' => 'بيج',
      'value_en' => 'Beige',
      'color_code' => '#F5F5DC',
      'order' => 24,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    24 => 
    array (
      'id' => 26,
      'attribute_id' => 1,
      'value_ar' => 'كريمي',
      'value_en' => 'Cream',
      'color_code' => '#FFFDD0',
      'order' => 25,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    25 => 
    array (
      'id' => 27,
      'attribute_id' => 1,
      'value_ar' => 'بني',
      'value_en' => 'Brown',
      'color_code' => '#795548',
      'order' => 26,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    26 => 
    array (
      'id' => 28,
      'attribute_id' => 1,
      'value_ar' => 'كاميل',
      'value_en' => 'Camel',
      'color_code' => '#C19A6B',
      'order' => 27,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    27 => 
    array (
      'id' => 29,
      'attribute_id' => 1,
      'value_ar' => 'ذهبي',
      'value_en' => 'Gold',
      'color_code' => '#FFD700',
      'order' => 28,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    28 => 
    array (
      'id' => 30,
      'attribute_id' => 1,
      'value_ar' => 'فضي',
      'value_en' => 'Silver',
      'color_code' => '#C0C0C0',
      'order' => 29,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    29 => 
    array (
      'id' => 31,
      'attribute_id' => 1,
      'value_ar' => 'روز جولد',
      'value_en' => 'Rose Gold',
      'color_code' => '#B76E79',
      'order' => 30,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    30 => 
    array (
      'id' => 32,
      'attribute_id' => 1,
      'value_ar' => 'تركواز',
      'value_en' => 'Turquoise',
      'color_code' => '#40E0D0',
      'order' => 31,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    31 => 
    array (
      'id' => 33,
      'attribute_id' => 2,
      'value_ar' => 'XXS',
      'value_en' => 'XXS',
      'color_code' => NULL,
      'order' => 1,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    32 => 
    array (
      'id' => 34,
      'attribute_id' => 2,
      'value_ar' => 'XS',
      'value_en' => 'XS',
      'color_code' => NULL,
      'order' => 2,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    33 => 
    array (
      'id' => 35,
      'attribute_id' => 2,
      'value_ar' => 'S',
      'value_en' => 'S',
      'color_code' => NULL,
      'order' => 3,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    34 => 
    array (
      'id' => 36,
      'attribute_id' => 2,
      'value_ar' => 'M',
      'value_en' => 'M',
      'color_code' => NULL,
      'order' => 4,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    35 => 
    array (
      'id' => 37,
      'attribute_id' => 2,
      'value_ar' => 'L',
      'value_en' => 'L',
      'color_code' => NULL,
      'order' => 5,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    36 => 
    array (
      'id' => 38,
      'attribute_id' => 2,
      'value_ar' => 'XL',
      'value_en' => 'XL',
      'color_code' => NULL,
      'order' => 6,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    37 => 
    array (
      'id' => 39,
      'attribute_id' => 2,
      'value_ar' => 'XXL',
      'value_en' => 'XXL',
      'color_code' => NULL,
      'order' => 7,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    38 => 
    array (
      'id' => 40,
      'attribute_id' => 2,
      'value_ar' => '3XL',
      'value_en' => '3XL',
      'color_code' => NULL,
      'order' => 8,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    39 => 
    array (
      'id' => 41,
      'attribute_id' => 2,
      'value_ar' => '4XL',
      'value_en' => '4XL',
      'color_code' => NULL,
      'order' => 9,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    40 => 
    array (
      'id' => 42,
      'attribute_id' => 2,
      'value_ar' => 'مقاس حر',
      'value_en' => 'One Size',
      'color_code' => NULL,
      'order' => 10,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    41 => 
    array (
      'id' => 43,
      'attribute_id' => 2,
      'value_ar' => '28',
      'value_en' => '28',
      'color_code' => NULL,
      'order' => 11,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    42 => 
    array (
      'id' => 44,
      'attribute_id' => 2,
      'value_ar' => '30',
      'value_en' => '30',
      'color_code' => NULL,
      'order' => 12,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    43 => 
    array (
      'id' => 45,
      'attribute_id' => 2,
      'value_ar' => '32',
      'value_en' => '32',
      'color_code' => NULL,
      'order' => 13,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    44 => 
    array (
      'id' => 46,
      'attribute_id' => 2,
      'value_ar' => '34',
      'value_en' => '34',
      'color_code' => NULL,
      'order' => 14,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    45 => 
    array (
      'id' => 47,
      'attribute_id' => 2,
      'value_ar' => '36',
      'value_en' => '36',
      'color_code' => NULL,
      'order' => 15,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    46 => 
    array (
      'id' => 48,
      'attribute_id' => 2,
      'value_ar' => '38',
      'value_en' => '38',
      'color_code' => NULL,
      'order' => 16,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    47 => 
    array (
      'id' => 49,
      'attribute_id' => 2,
      'value_ar' => '40',
      'value_en' => '40',
      'color_code' => NULL,
      'order' => 17,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    48 => 
    array (
      'id' => 50,
      'attribute_id' => 2,
      'value_ar' => '42',
      'value_en' => '42',
      'color_code' => NULL,
      'order' => 18,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    49 => 
    array (
      'id' => 51,
      'attribute_id' => 2,
      'value_ar' => '44',
      'value_en' => '44',
      'color_code' => NULL,
      'order' => 19,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    50 => 
    array (
      'id' => 52,
      'attribute_id' => 2,
      'value_ar' => '45',
      'value_en' => '45',
      'color_code' => NULL,
      'order' => 20,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
    51 => 
    array (
      'id' => 53,
      'attribute_id' => 2,
      'value_ar' => '46',
      'value_en' => '46',
      'color_code' => NULL,
      'order' => 21,
      'is_active' => 1,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
  ),
  'attributes' => 
  array (
    0 => 
    array (
      'id' => 1,
      'name_ar' => 'اللون',
      'name_en' => 'Color',
      'slug' => 'color',
      'type' => 'color',
      'is_filterable' => 1,
      'is_visible' => 1,
      'order' => 1,
      'created_at' => '2026-05-19 04:36:44',
      'updated_at' => '2026-05-19 04:36:44',
    ),
    1 => 
    array (
      'id' => 2,
      'name_ar' => 'المقاس',
      'name_en' => 'Size',
      'slug' => 'size',
      'type' => 'button',
      'is_filterable' => 1,
      'is_visible' => 1,
      'order' => 2,
      'created_at' => '2026-05-19 04:38:32',
      'updated_at' => '2026-05-19 04:38:32',
    ),
  ),
  'banners' => 
  array (
    0 => 
    array (
      'id' => 1,
      'title_ar' => 'تشكيلة الصيف الجديدة',
      'title_en' => 'New Summer Collection',
      'description_ar' => 'اكتشفي أحدث صيحات الموضة والأزياء العصرية',
      'description_en' => 'Discover the latest fashion trends and modern wear',
      'image_desktop' => 'banners/hero_banner.png',
      'image_mobile' => 'banners/hero_banner.png',
      'link_url' => '/products',
      'link_text_ar' => 'تسوقي الآن',
      'link_text_en' => 'Shop Now',
      'type' => 'hero',
      'position' => 'home_hero',
      'order' => 0,
      'is_active' => 1,
      'starts_at' => NULL,
      'expires_at' => NULL,
      'click_count' => 0,
      'created_at' => '2026-05-19 04:25:42',
      'updated_at' => '2026-05-19 04:25:42',
    ),
  ),
  'brands' => 
  array (
    0 => 
    array (
      'id' => 1,
      'name_ar' => 'Style Masr',
      'name_en' => 'Style Masr',
      'slug' => 'style-masr',
      'description_ar' => 'ماركة Style Masr للأزياء العصرية',
      'description_en' => 'Style Masr fashion brand',
      'logo' => NULL,
      'banner_image' => NULL,
      'website' => NULL,
      'is_active' => 1,
      'is_featured' => 1,
      'is_local' => 0,
      'order' => 1,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
      'deleted_at' => NULL,
    ),
    1 => 
    array (
      'id' => 2,
      'name_ar' => 'فاشن هاوس',
      'name_en' => 'Fashion House',
      'slug' => 'fashion-house',
      'description_ar' => 'ماركة فاشن هاوس للأزياء العصرية',
      'description_en' => 'Fashion House fashion brand',
      'logo' => NULL,
      'banner_image' => NULL,
      'website' => NULL,
      'is_active' => 1,
      'is_featured' => 1,
      'is_local' => 0,
      'order' => 2,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
      'deleted_at' => NULL,
    ),
    2 => 
    array (
      'id' => 3,
      'name_ar' => 'إيليت',
      'name_en' => 'Elite',
      'slug' => 'elite',
      'description_ar' => 'ماركة إيليت للأزياء العصرية',
      'description_en' => 'Elite fashion brand',
      'logo' => NULL,
      'banner_image' => NULL,
      'website' => NULL,
      'is_active' => 1,
      'is_featured' => 0,
      'is_local' => 0,
      'order' => 3,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
      'deleted_at' => NULL,
    ),
    3 => 
    array (
      'id' => 4,
      'name_ar' => 'مودرن',
      'name_en' => 'Modern',
      'slug' => 'modern',
      'description_ar' => 'ماركة مودرن للأزياء العصرية',
      'description_en' => 'Modern fashion brand',
      'logo' => NULL,
      'banner_image' => NULL,
      'website' => NULL,
      'is_active' => 1,
      'is_featured' => 0,
      'is_local' => 0,
      'order' => 4,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
      'deleted_at' => NULL,
    ),
  ),
  'cache' => 
  array (
    0 => 
    array (
      'key' => '23987a11add3daa789455b06faf2ec539d678627',
      'value' => 'i:1;',
      'expiration' => 1779164815,
    ),
    1 => 
    array (
      'key' => '23987a11add3daa789455b06faf2ec539d678627:timer',
      'value' => 'i:1779164815;',
      'expiration' => 1779164815,
    ),
    2 => 
    array (
      'key' => 'card_attr_values_compact',
      'value' => 'O:39:"Illuminate\\Database\\Eloquent\\Collection":2:{s:8:"' . "\0" . '*' . "\0" . 'items";a:0:{}s:28:"' . "\0" . '*' . "\0" . 'escapeWhenCastingToString";b:0;}',
      'expiration' => 1779168354,
    ),
    3 => 
    array (
      'key' => 'card_value_to_attr_compact',
      'value' => 'a:0:{}',
      'expiration' => 1779168354,
    ),
    4 => 
    array (
      'key' => 'setting:desktop_logo_height',
      'value' => 'N;',
      'expiration' => 1779168354,
    ),
    5 => 
    array (
      'key' => 'setting:favicon',
      'value' => 'N;',
      'expiration' => 1779168354,
    ),
    6 => 
    array (
      'key' => 'setting:site_logo',
      'value' => 'N;',
      'expiration' => 1779168354,
    ),
  ),
  'cache_locks' => 
  array (
  ),
  'cart_items' => 
  array (
  ),
  'carts' => 
  array (
  ),
  'categories' => 
  array (
    0 => 
    array (
      'id' => 1,
      'name_ar' => 'فساتين',
      'name_en' => 'Dresses',
      'slug' => 'dresses',
      'description_ar' => 'تشكيلة واسعة من فساتين',
      'description_en' => 'Wide selection of Dresses',
      'parent_id' => NULL,
      'image' => 'categories/dresses.png',
      'order' => 1,
      'is_active' => 1,
      'is_featured' => 1,
      'meta_title_ar' => NULL,
      'meta_title_en' => NULL,
      'meta_description_ar' => NULL,
      'meta_description_en' => NULL,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
      'deleted_at' => NULL,
    ),
    1 => 
    array (
      'id' => 2,
      'name_ar' => 'بلوزات وقمصان',
      'name_en' => 'Tops & Blouses',
      'slug' => 'tops-blouses',
      'description_ar' => 'تشكيلة واسعة من بلوزات وقمصان',
      'description_en' => 'Wide selection of Tops & Blouses',
      'parent_id' => NULL,
      'image' => 'categories/tops.png',
      'order' => 2,
      'is_active' => 1,
      'is_featured' => 1,
      'meta_title_ar' => NULL,
      'meta_title_en' => NULL,
      'meta_description_ar' => NULL,
      'meta_description_en' => NULL,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
      'deleted_at' => NULL,
    ),
    2 => 
    array (
      'id' => 3,
      'name_ar' => 'بناطيل',
      'name_en' => 'Pants',
      'slug' => 'pants',
      'description_ar' => 'تشكيلة واسعة من بناطيل',
      'description_en' => 'Wide selection of Pants',
      'parent_id' => NULL,
      'image' => 'categories/pants.png',
      'order' => 3,
      'is_active' => 1,
      'is_featured' => 1,
      'meta_title_ar' => NULL,
      'meta_title_en' => NULL,
      'meta_description_ar' => NULL,
      'meta_description_en' => NULL,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
      'deleted_at' => NULL,
    ),
    3 => 
    array (
      'id' => 4,
      'name_ar' => 'جاكيتات',
      'name_en' => 'Jackets',
      'slug' => 'jackets',
      'description_ar' => 'تشكيلة واسعة من جاكيتات',
      'description_en' => 'Wide selection of Jackets',
      'parent_id' => NULL,
      'image' => 'categories/jackets.png',
      'order' => 4,
      'is_active' => 1,
      'is_featured' => 1,
      'meta_title_ar' => NULL,
      'meta_title_en' => NULL,
      'meta_description_ar' => NULL,
      'meta_description_en' => NULL,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
      'deleted_at' => NULL,
    ),
    4 => 
    array (
      'id' => 5,
      'name_ar' => 'تنانير',
      'name_en' => 'Skirts',
      'slug' => 'skirts',
      'description_ar' => 'تشكيلة واسعة من تنانير',
      'description_en' => 'Wide selection of Skirts',
      'parent_id' => NULL,
      'image' => 'categories/skirts.png',
      'order' => 5,
      'is_active' => 1,
      'is_featured' => 1,
      'meta_title_ar' => NULL,
      'meta_title_en' => NULL,
      'meta_description_ar' => NULL,
      'meta_description_en' => NULL,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
      'deleted_at' => NULL,
    ),
    5 => 
    array (
      'id' => 6,
      'name_ar' => 'ملابس رياضية',
      'name_en' => 'Sportswear',
      'slug' => 'sportswear',
      'description_ar' => 'تشكيلة واسعة من ملابس رياضية',
      'description_en' => 'Wide selection of Sportswear',
      'parent_id' => NULL,
      'image' => 'categories/skirts.png',
      'order' => 6,
      'is_active' => 1,
      'is_featured' => 0,
      'meta_title_ar' => NULL,
      'meta_title_en' => NULL,
      'meta_description_ar' => NULL,
      'meta_description_en' => NULL,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
      'deleted_at' => NULL,
    ),
    6 => 
    array (
      'id' => 7,
      'name_ar' => 'ملابس نوم',
      'name_en' => 'Sleepwear',
      'slug' => 'sleepwear',
      'description_ar' => 'تشكيلة واسعة من ملابس نوم',
      'description_en' => 'Wide selection of Sleepwear',
      'parent_id' => NULL,
      'image' => 'categories/tops.png',
      'order' => 7,
      'is_active' => 1,
      'is_featured' => 0,
      'meta_title_ar' => NULL,
      'meta_title_en' => NULL,
      'meta_description_ar' => NULL,
      'meta_description_en' => NULL,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
      'deleted_at' => NULL,
    ),
    7 => 
    array (
      'id' => 8,
      'name_ar' => 'إكسسوارات',
      'name_en' => 'Accessories',
      'slug' => 'accessories',
      'description_ar' => 'تشكيلة واسعة من إكسسوارات',
      'description_en' => 'Wide selection of Accessories',
      'parent_id' => NULL,
      'image' => 'categories/skirts.png',
      'order' => 8,
      'is_active' => 1,
      'is_featured' => 1,
      'meta_title_ar' => NULL,
      'meta_title_en' => NULL,
      'meta_description_ar' => NULL,
      'meta_description_en' => NULL,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
      'deleted_at' => NULL,
    ),
    8 => 
    array (
      'id' => 9,
      'name_ar' => 'شنط',
      'name_en' => 'Bags',
      'slug' => 'shnt',
      'description_ar' => NULL,
      'description_en' => NULL,
      'parent_id' => NULL,
      'image' => NULL,
      'order' => 0,
      'is_active' => 1,
      'is_featured' => 0,
      'meta_title_ar' => NULL,
      'meta_title_en' => NULL,
      'meta_description_ar' => NULL,
      'meta_description_en' => NULL,
      'created_at' => '2026-05-19 04:37:59',
      'updated_at' => '2026-05-19 04:37:59',
      'deleted_at' => NULL,
    ),
    9 => 
    array (
      'id' => 10,
      'name_ar' => 'ميكاب',
      'name_en' => 'Makeup',
      'slug' => 'mykab',
      'description_ar' => NULL,
      'description_en' => NULL,
      'parent_id' => NULL,
      'image' => NULL,
      'order' => 0,
      'is_active' => 1,
      'is_featured' => 0,
      'meta_title_ar' => NULL,
      'meta_title_en' => NULL,
      'meta_description_ar' => NULL,
      'meta_description_en' => NULL,
      'created_at' => '2026-05-19 04:38:21',
      'updated_at' => '2026-05-19 04:38:21',
      'deleted_at' => NULL,
    ),
  ),
  'coupon_usages' => 
  array (
  ),
  'coupons' => 
  array (
  ),
  'email_logs' => 
  array (
  ),
  'email_templates' => 
  array (
  ),
  'failed_jobs' => 
  array (
  ),
  'flash_sales' => 
  array (
  ),
  'job_batches' => 
  array (
  ),
  'jobs' => 
  array (
  ),
  'migrations' => 
  array (
    0 => 
    array (
      'id' => 1,
      'migration' => '0001_01_01_000000_create_users_table',
      'batch' => 1,
    ),
    1 => 
    array (
      'id' => 2,
      'migration' => '0001_01_01_000001_create_cache_table',
      'batch' => 1,
    ),
    2 => 
    array (
      'id' => 3,
      'migration' => '0001_01_01_000002_create_jobs_table',
      'batch' => 1,
    ),
    3 => 
    array (
      'id' => 4,
      'migration' => '2026_05_06_233859_create_categories_table',
      'batch' => 1,
    ),
    4 => 
    array (
      'id' => 5,
      'migration' => '2026_05_06_233900_create_01_attributes_table',
      'batch' => 1,
    ),
    5 => 
    array (
      'id' => 6,
      'migration' => '2026_05_06_233900_create_02_attribute_values_table',
      'batch' => 1,
    ),
    6 => 
    array (
      'id' => 7,
      'migration' => '2026_05_06_233900_create_03_brands_table',
      'batch' => 1,
    ),
    7 => 
    array (
      'id' => 8,
      'migration' => '2026_05_06_233900_create_04_products_table',
      'batch' => 1,
    ),
    8 => 
    array (
      'id' => 9,
      'migration' => '2026_05_06_233900_create_product_images_table',
      'batch' => 1,
    ),
    9 => 
    array (
      'id' => 10,
      'migration' => '2026_05_06_233900_create_product_variants_table',
      'batch' => 1,
    ),
    10 => 
    array (
      'id' => 11,
      'migration' => '2026_05_06_233901_create_01_coupons_table',
      'batch' => 1,
    ),
    11 => 
    array (
      'id' => 12,
      'migration' => '2026_05_06_233901_create_02_carts_table',
      'batch' => 1,
    ),
    12 => 
    array (
      'id' => 13,
      'migration' => '2026_05_06_233901_create_03_cart_items_table',
      'batch' => 1,
    ),
    13 => 
    array (
      'id' => 14,
      'migration' => '2026_05_06_233901_create_04_orders_table',
      'batch' => 1,
    ),
    14 => 
    array (
      'id' => 15,
      'migration' => '2026_05_06_233901_create_05_order_items_table',
      'batch' => 1,
    ),
    15 => 
    array (
      'id' => 16,
      'migration' => '2026_05_06_233901_create_06_coupon_usages_table',
      'batch' => 1,
    ),
    16 => 
    array (
      'id' => 17,
      'migration' => '2026_05_06_233901_create_addresses_table',
      'batch' => 1,
    ),
    17 => 
    array (
      'id' => 18,
      'migration' => '2026_05_06_233901_create_product_attributes_table',
      'batch' => 1,
    ),
    18 => 
    array (
      'id' => 19,
      'migration' => '2026_05_06_233901_create_product_reviews_table',
      'batch' => 1,
    ),
    19 => 
    array (
      'id' => 20,
      'migration' => '2026_05_06_233901_create_wishlists_table',
      'batch' => 1,
    ),
    20 => 
    array (
      'id' => 21,
      'migration' => '2026_05_06_233902_create_banners_table',
      'batch' => 1,
    ),
    21 => 
    array (
      'id' => 22,
      'migration' => '2026_05_06_233902_create_settings_table',
      'batch' => 1,
    ),
    22 => 
    array (
      'id' => 23,
      'migration' => '2026_05_06_233903_create_pages_table',
      'batch' => 1,
    ),
    23 => 
    array (
      'id' => 24,
      'migration' => '2026_05_06_233905_create_variant_attribute_value_table',
      'batch' => 1,
    ),
    24 => 
    array (
      'id' => 25,
      'migration' => '2026_05_07_000001_add_is_admin_to_users_table',
      'batch' => 1,
    ),
    25 => 
    array (
      'id' => 26,
      'migration' => '2026_05_08_000001_create_shipping_methods_table',
      'batch' => 1,
    ),
    26 => 
    array (
      'id' => 27,
      'migration' => '2026_05_08_164520_create_flash_sales_table',
      'batch' => 1,
    ),
    27 => 
    array (
      'id' => 28,
      'migration' => '2026_05_08_170000_add_local_brand_fields_to_brands_table',
      'batch' => 1,
    ),
    28 => 
    array (
      'id' => 29,
      'migration' => '2026_05_09_015501_create_notifications_table',
      'batch' => 1,
    ),
    29 => 
    array (
      'id' => 30,
      'migration' => '2026_05_10_015041_create_email_templates_table',
      'batch' => 1,
    ),
    30 => 
    array (
      'id' => 31,
      'migration' => '2026_05_10_015042_create_email_logs_table',
      'batch' => 1,
    ),
    31 => 
    array (
      'id' => 32,
      'migration' => '2026_05_19_000001_add_new_expires_at_to_products_table',
      'batch' => 1,
    ),
  ),
  'notifications' => 
  array (
  ),
  'order_items' => 
  array (
  ),
  'orders' => 
  array (
  ),
  'pages' => 
  array (
  ),
  'password_reset_tokens' => 
  array (
  ),
  'product_attributes' => 
  array (
  ),
  'product_images' => 
  array (
    0 => 
    array (
      'id' => 1,
      'product_id' => 1,
      'image_path' => 'products/dress.png',
      'thumbnail_path' => NULL,
      'alt_text_ar' => NULL,
      'alt_text_en' => NULL,
      'order' => 1,
      'is_primary' => 1,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
    ),
    1 => 
    array (
      'id' => 2,
      'product_id' => 2,
      'image_path' => 'products/blouse.png',
      'thumbnail_path' => NULL,
      'alt_text_ar' => NULL,
      'alt_text_en' => NULL,
      'order' => 1,
      'is_primary' => 1,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
    ),
    2 => 
    array (
      'id' => 3,
      'product_id' => 3,
      'image_path' => 'products/jeans.png',
      'thumbnail_path' => NULL,
      'alt_text_ar' => NULL,
      'alt_text_en' => NULL,
      'order' => 1,
      'is_primary' => 1,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
    ),
    3 => 
    array (
      'id' => 4,
      'product_id' => 4,
      'image_path' => 'products/jacket.png',
      'thumbnail_path' => NULL,
      'alt_text_ar' => NULL,
      'alt_text_en' => NULL,
      'order' => 1,
      'is_primary' => 1,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
    ),
    4 => 
    array (
      'id' => 5,
      'product_id' => 5,
      'image_path' => 'products/skirt.png',
      'thumbnail_path' => NULL,
      'alt_text_ar' => NULL,
      'alt_text_en' => NULL,
      'order' => 1,
      'is_primary' => 1,
      'created_at' => '2026-05-19 04:25:42',
      'updated_at' => '2026-05-19 04:25:42',
    ),
  ),
  'product_reviews' => 
  array (
  ),
  'product_variants' => 
  array (
  ),
  'products' => 
  array (
    0 => 
    array (
      'id' => 1,
      'name_ar' => 'فستان صيفي أنيق',
      'name_en' => 'Elegant Summer Dress',
      'slug' => 'elegant-summer-dress-1',
      'sku' => 'SM-00001',
      'description_ar' => 'وصف تفصيلي لـفستان صيفي أنيق. منتج عالي الجودة مصنوع من أفضل الخامات.',
      'description_en' => 'Detailed description for Elegant Summer Dress. High quality product made from best materials.',
      'short_description_ar' => 'فستان صيفي أنيق - جودة عالية',
      'short_description_en' => 'Elegant Summer Dress - High Quality',
      'category_id' => 1,
      'brand_id' => 2,
      'price' => '450.00',
      'sale_price' => '350.00',
      'cost' => '270.00',
      'stock_quantity' => 82,
      'manage_stock' => 1,
      'stock_status' => 'in_stock',
      'low_stock_threshold' => 5,
      'material_ar' => NULL,
      'material_en' => NULL,
      'care_instructions_ar' => NULL,
      'care_instructions_en' => NULL,
      'size_guide' => NULL,
      'is_featured' => 1,
      'is_new' => 1,
      'new_expires_at' => NULL,
      'is_bestseller' => 0,
      'is_active' => 1,
      'status' => 'published',
      'view_count' => 0,
      'sales_count' => 0,
      'rating' => '4.90',
      'reviews_count' => 35,
      'meta_title_ar' => NULL,
      'meta_title_en' => NULL,
      'meta_description_ar' => NULL,
      'meta_description_en' => NULL,
      'tags' => NULL,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
      'deleted_at' => NULL,
    ),
    1 => 
    array (
      'id' => 2,
      'name_ar' => 'بلوزة بيضاء كلاسيكية',
      'name_en' => 'Classic White Blouse',
      'slug' => 'classic-white-blouse-2',
      'sku' => 'SM-00002',
      'description_ar' => 'وصف تفصيلي لـبلوزة بيضاء كلاسيكية. منتج عالي الجودة مصنوع من أفضل الخامات.',
      'description_en' => 'Detailed description for Classic White Blouse. High quality product made from best materials.',
      'short_description_ar' => 'بلوزة بيضاء كلاسيكية - جودة عالية',
      'short_description_en' => 'Classic White Blouse - High Quality',
      'category_id' => 2,
      'brand_id' => 2,
      'price' => '280.00',
      'sale_price' => NULL,
      'cost' => '168.00',
      'stock_quantity' => 53,
      'manage_stock' => 1,
      'stock_status' => 'in_stock',
      'low_stock_threshold' => 5,
      'material_ar' => NULL,
      'material_en' => NULL,
      'care_instructions_ar' => NULL,
      'care_instructions_en' => NULL,
      'size_guide' => NULL,
      'is_featured' => 1,
      'is_new' => 1,
      'new_expires_at' => NULL,
      'is_bestseller' => 0,
      'is_active' => 1,
      'status' => 'published',
      'view_count' => 0,
      'sales_count' => 0,
      'rating' => '4.50',
      'reviews_count' => 9,
      'meta_title_ar' => NULL,
      'meta_title_en' => NULL,
      'meta_description_ar' => NULL,
      'meta_description_en' => NULL,
      'tags' => NULL,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
      'deleted_at' => NULL,
    ),
    2 => 
    array (
      'id' => 3,
      'name_ar' => 'بنطلون جينز عصري',
      'name_en' => 'Modern Jeans',
      'slug' => 'modern-jeans-3',
      'sku' => 'SM-00003',
      'description_ar' => 'وصف تفصيلي لـبنطلون جينز عصري. منتج عالي الجودة مصنوع من أفضل الخامات.',
      'description_en' => 'Detailed description for Modern Jeans. High quality product made from best materials.',
      'short_description_ar' => 'بنطلون جينز عصري - جودة عالية',
      'short_description_en' => 'Modern Jeans - High Quality',
      'category_id' => 3,
      'brand_id' => 2,
      'price' => '380.00',
      'sale_price' => '299.00',
      'cost' => '228.00',
      'stock_quantity' => 89,
      'manage_stock' => 1,
      'stock_status' => 'in_stock',
      'low_stock_threshold' => 5,
      'material_ar' => NULL,
      'material_en' => NULL,
      'care_instructions_ar' => NULL,
      'care_instructions_en' => NULL,
      'size_guide' => NULL,
      'is_featured' => 0,
      'is_new' => 0,
      'new_expires_at' => NULL,
      'is_bestseller' => 1,
      'is_active' => 1,
      'status' => 'published',
      'view_count' => 0,
      'sales_count' => 0,
      'rating' => '5.00',
      'reviews_count' => 46,
      'meta_title_ar' => NULL,
      'meta_title_en' => NULL,
      'meta_description_ar' => NULL,
      'meta_description_en' => NULL,
      'tags' => NULL,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
      'deleted_at' => NULL,
    ),
    3 => 
    array (
      'id' => 4,
      'name_ar' => 'جاكيت جلد فاخر',
      'name_en' => 'Luxury Leather Jacket',
      'slug' => 'luxury-leather-jacket-4',
      'sku' => 'SM-00004',
      'description_ar' => 'وصف تفصيلي لـجاكيت جلد فاخر. منتج عالي الجودة مصنوع من أفضل الخامات.',
      'description_en' => 'Detailed description for Luxury Leather Jacket. High quality product made from best materials.',
      'short_description_ar' => 'جاكيت جلد فاخر - جودة عالية',
      'short_description_en' => 'Luxury Leather Jacket - High Quality',
      'category_id' => 4,
      'brand_id' => 1,
      'price' => '890.00',
      'sale_price' => NULL,
      'cost' => '534.00',
      'stock_quantity' => 49,
      'manage_stock' => 1,
      'stock_status' => 'in_stock',
      'low_stock_threshold' => 5,
      'material_ar' => NULL,
      'material_en' => NULL,
      'care_instructions_ar' => NULL,
      'care_instructions_en' => NULL,
      'size_guide' => NULL,
      'is_featured' => 1,
      'is_new' => 1,
      'new_expires_at' => NULL,
      'is_bestseller' => 0,
      'is_active' => 1,
      'status' => 'published',
      'view_count' => 0,
      'sales_count' => 0,
      'rating' => '4.80',
      'reviews_count' => 19,
      'meta_title_ar' => NULL,
      'meta_title_en' => NULL,
      'meta_description_ar' => NULL,
      'meta_description_en' => NULL,
      'tags' => NULL,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
      'deleted_at' => NULL,
    ),
    4 => 
    array (
      'id' => 5,
      'name_ar' => 'تنورة قصيرة مطبوعة',
      'name_en' => 'Printed Short Skirt',
      'slug' => 'printed-short-skirt-5',
      'sku' => 'SM-00005',
      'description_ar' => 'وصف تفصيلي لـتنورة قصيرة مطبوعة. منتج عالي الجودة مصنوع من أفضل الخامات.',
      'description_en' => 'Detailed description for Printed Short Skirt. High quality product made from best materials.',
      'short_description_ar' => 'تنورة قصيرة مطبوعة - جودة عالية',
      'short_description_en' => 'Printed Short Skirt - High Quality',
      'category_id' => 5,
      'brand_id' => 1,
      'price' => '250.00',
      'sale_price' => '199.00',
      'cost' => '150.00',
      'stock_quantity' => 65,
      'manage_stock' => 1,
      'stock_status' => 'in_stock',
      'low_stock_threshold' => 5,
      'material_ar' => NULL,
      'material_en' => NULL,
      'care_instructions_ar' => NULL,
      'care_instructions_en' => NULL,
      'size_guide' => NULL,
      'is_featured' => 0,
      'is_new' => 0,
      'new_expires_at' => NULL,
      'is_bestseller' => 1,
      'is_active' => 1,
      'status' => 'published',
      'view_count' => 0,
      'sales_count' => 0,
      'rating' => '3.80',
      'reviews_count' => 11,
      'meta_title_ar' => NULL,
      'meta_title_en' => NULL,
      'meta_description_ar' => NULL,
      'meta_description_en' => NULL,
      'tags' => NULL,
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
      'deleted_at' => NULL,
    ),
  ),
  'sessions' => 
  array (
    0 => 
    array (
      'id' => 'fta0hcOUlNzzC6OGWB45xQXkY6zNy1OfMcWUoKes',
      'user_id' => NULL,
      'ip_address' => '127.0.0.1',
      'user_agent' => 'Symfony',
      'payload' => 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRkszcmhsMGowU01XN3hvTFptdGtlN1JSQk44YjFMeGZwbFdDWHFZTCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjM6Imh0dHA6Ly8xOTIuMTY4LjEuNzo4MDk1Ijt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==',
      'last_activity' => 1779164498,
    ),
    1 => 
    array (
      'id' => 'KZHaSid5Ywz4tLF1gohmorlXZu0kY5SU1ibxj585',
      'user_id' => 21,
      'ip_address' => '192.168.1.11',
      'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0',
      'payload' => 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoibFNhN05ySXV6RHFOWW41bzJyNjQ2azlsSlBIWVltbk1BWWVUekRpNCI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjE6e3M6MzoidXJsIjtzOjQwOiJodHRwOi8vMTkyLjE2OC4xLjc6ODA5NS9hZG1pbi9jYXRlZ29yaWVzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MjE7fQ==',
      'last_activity' => 1779168156,
    ),
  ),
  'settings' => 
  array (
    0 => 
    array (
      'id' => 1,
      'key' => 'site_name_ar',
      'value' => 'Style Masr',
      'type' => 'string',
      'group' => 'general',
      'created_at' => '2026-05-19 04:25:42',
      'updated_at' => '2026-05-19 04:25:42',
    ),
    1 => 
    array (
      'id' => 2,
      'key' => 'site_name_en',
      'value' => 'Style Masr',
      'type' => 'string',
      'group' => 'general',
      'created_at' => '2026-05-19 04:25:42',
      'updated_at' => '2026-05-19 04:25:42',
    ),
    2 => 
    array (
      'id' => 3,
      'key' => 'site_tagline_ar',
      'value' => 'أزياء عصرية للمرأة المصرية',
      'type' => 'string',
      'group' => 'general',
      'created_at' => '2026-05-19 04:25:42',
      'updated_at' => '2026-05-19 04:25:42',
    ),
    3 => 
    array (
      'id' => 4,
      'key' => 'free_shipping_threshold',
      'value' => '500',
      'type' => 'integer',
      'group' => 'shipping',
      'created_at' => '2026-05-19 04:25:42',
      'updated_at' => '2026-05-19 04:25:42',
    ),
    4 => 
    array (
      'id' => 5,
      'key' => 'cairo_shipping_cost',
      'value' => '50',
      'type' => 'integer',
      'group' => 'shipping',
      'created_at' => '2026-05-19 04:25:42',
      'updated_at' => '2026-05-19 04:25:42',
    ),
    5 => 
    array (
      'id' => 6,
      'key' => 'other_governorates_shipping_cost',
      'value' => '80',
      'type' => 'integer',
      'group' => 'shipping',
      'created_at' => '2026-05-19 04:25:42',
      'updated_at' => '2026-05-19 04:25:42',
    ),
    6 => 
    array (
      'id' => 7,
      'key' => 'guest_checkout_enabled',
      'value' => '1',
      'type' => 'string',
      'group' => 'checkout',
      'created_at' => '2026-05-19 04:25:42',
      'updated_at' => '2026-05-19 04:25:42',
    ),
  ),
  'shipping_methods' => 
  array (
  ),
  'users' => 
  array (
    0 => 
    array (
      'id' => 21,
      'name' => 'مدير الموقع',
      'email' => 'admin@stylemasr.com',
      'email_verified_at' => '2026-05-19 04:25:41',
      'password' => '$2y$12$VjkFAK.lWv4U9GpClYcO7eWJquhxu.iUMNAMYOhQTqiBjxJOAEpxy',
      'is_admin' => 1,
      'remember_token' => 'AfrEihZQJQ',
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
    ),
    1 => 
    array (
      'id' => 22,
      'name' => 'عميل تجريبي',
      'email' => 'user@stylemasr.com',
      'email_verified_at' => '2026-05-19 04:25:41',
      'password' => '$2y$12$6Ch.oP.GWRdip/gKMHrQEeSOEExdHFjBXRglOcxrVkUqOGnKZBYGG',
      'is_admin' => 0,
      'remember_token' => 'xwv10Jdgz5',
      'created_at' => '2026-05-19 04:25:41',
      'updated_at' => '2026-05-19 04:25:41',
    ),
  ),
  'variant_attribute_value' => 
  array (
  ),
  'wishlists' => 
  array (
  ),
);

        foreach ($data as $table => $rows) {
            if (empty($rows)) {
                continue;
            }
            DB::table($table)->insertOrIgnore($rows);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}