<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {


        // Categories

       Category::create([
    'name'=>[
        'ar'=>'فساتين',
        'en'=>'Dresses'
    ],
    'description'=>[
        'ar'=>'فساتين نسائية',
        'en'=>'Women dresses'
    ],
    'status'=>'active'
]);


Category::create([
    'name'=>[
        'ar'=>'قمصان',
        'en'=>'Shirts'
    ],
    'description'=>[
        'ar'=>'قمصان نسائية',
        'en'=>'Women shirts'
    ],
    'status'=>'active'
]);


Category::create([
    'name'=>[
        'ar'=>'أحذية',
        'en'=>'Shoes'
    ],
    'description'=>[
        'ar'=>'أحذية نسائية',
        'en'=>'Women shoes'
    ],
    'status'=>'active'
]);


Category::create([
    'name'=>[
        'ar'=>'حقائب',
        'en'=>'Bags'
    ],
    'description'=>[
        'ar'=>'حقائب نسائية',
        'en'=>'Women bags'
    ],
    'status'=>'active'
]);


Category::create([
    'name'=>[
        'ar'=>'إكسسوارات',
        'en'=>'Accessories'
    ],
    'description'=>[
        'ar'=>'إكسسوارات نسائية',
        'en'=>'Women accessories'
    ],
    'status'=>'active'
]);


        // Suppliers

        Supplier::insert([

            [
                'name'=>'سارة محمد',
                'company_name'=>'Fashion House',
                'email'=>'sara@fashion.com',
                'phone_number'=>'0599000001',
                'address'=>'رام الله',
                'status'=>'active'
            ],

            [
                'name'=>'ليان أحمد',
                'company_name'=>'Elegant Wear',
                'email'=>'lian@fashion.com',
                'phone_number'=>'0599000002',
                'address'=>'نابلس',
                'status'=>'active'
            ],

            [
                'name'=>'محمد علي',
                'company_name'=>'Style Factory',
                'email'=>'mohammad@style.com',
                'phone_number'=>'0599000003',
                'address'=>'الخليل',
                'status'=>'active'
            ],

            [
                'name'=>'نور حسن',
                'company_name'=>'Beauty Line',
                'email'=>'noor@beauty.com',
                'phone_number'=>'0599000004',
                'address'=>'بيت لحم',
                'status'=>'active'
            ],

            [
                'name'=>'ريم خالد',
                'company_name'=>'Fashion World',
                'email'=>'reem@world.com',
                'phone_number'=>'0599000005',
                'address'=>'القدس',
                'status'=>'inactive'
            ]

        ]);



        // Customers

        Customer::insert([

            [
                'name'=>'أحمد خالد',
                'email'=>'ahmad@gmail.com',
                'phone_number'=>'0598111111',
                'address'=>'رام الله',
                'status'=>'active'
            ],

            [
                'name'=>'سلمى علي',
                'email'=>'salma@gmail.com',
                'phone_number'=>'0598222222',
                'address'=>'نابلس',
                'status'=>'active'
            ],

            [
                'name'=>'ريم محمد',
                'email'=>'reem@gmail.com',
                'phone_number'=>'0598333333',
                'address'=>'الخليل',
                'status'=>'active'
            ],

            [
                'name'=>'ليلى حسن',
                'email'=>'layla@gmail.com',
                'phone_number'=>'0598444444',
                'address'=>'القدس',
                'status'=>'inactive'
            ],

            [
                'name'=>'نور أحمد',
                'email'=>'noor@gmail.com',
                'phone_number'=>'0598555555',
                'address'=>'بيت لحم',
                'status'=>'active'
            ]

        ]);
        // Products

Product::create([

    'name'=>[
        'ar'=>'فستان سهرة أسود',
        'en'=>'Black Evening Dress'
    ],

    'description'=>[
        'ar'=>'فستان سهرة نسائي أنيق',
        'en'=>'Elegant women evening dress'
    ],

    'sku'=>'DRESS-001',

    'price'=>150,

    'discount'=>30,

    'final_price'=>120,

    'cost_price'=>80,

    'quantity'=>20,

    'low_stock_quantity'=>5,

    'status'=>'active',

    'category_id'=>1,

    'supplier_id'=>1

]);



Product::create([

    'name'=>[
        'ar'=>'قميص نسائي أبيض',
        'en'=>'White Women Shirt'
    ],

    'description'=>[
        'ar'=>'قميص قطني مريح',
        'en'=>'Comfort cotton shirt'
    ],

    'sku'=>'SHIRT-001',

    'price'=>60,

    'discount'=>10,

    'final_price'=>50,

    'cost_price'=>30,

    'quantity'=>40,

    'low_stock_quantity'=>10,

    'status'=>'active',

    'category_id'=>2,

    'supplier_id'=>2

]);



Product::create([

    'name'=>[
        'ar'=>'حذاء نسائي',
        'en'=>'Women Shoes'
    ],

    'description'=>[
        'ar'=>'حذاء رسمي أنيق',
        'en'=>'Elegant formal shoes'
    ],

    'sku'=>'SHOE-001',

    'price'=>90,

    'discount'=>15,

    'final_price'=>75,

    'cost_price'=>45,

    'quantity'=>25,

    'low_stock_quantity'=>5,

    'status'=>'active',

    'category_id'=>3,

    'supplier_id'=>3

]);



Product::create([

    'name'=>[
        'ar'=>'حقيبة جلدية',
        'en'=>'Leather Bag'
    ],

    'description'=>[
        'ar'=>'حقيبة نسائية جلدية',
        'en'=>'Women leather bag'
    ],

    'sku'=>'BAG-001',

    'price'=>120,

    'discount'=>20,

    'final_price'=>100,

    'cost_price'=>70,

    'quantity'=>8,

    'low_stock_quantity'=>10,

    'status'=>'active',

    'category_id'=>4,

    'supplier_id'=>4

]);



Product::create([

    'name'=>[
        'ar'=>'قلادة ذهبية',
        'en'=>'Golden Necklace'
    ],

    'description'=>[
        'ar'=>'إكسسوار نسائي',
        'en'=>'Women accessory'
    ],

    'sku'=>'ACC-001',

    'price'=>50,

    'discount'=>5,

    'final_price'=>45,

    'cost_price'=>20,

    'quantity'=>0,

    'low_stock_quantity'=>5,

    'status'=>'inactive',

    'category_id'=>5,

    'supplier_id'=>5

]);
// Orders

$order = Order::create([

    'customer_id'=>1,

    'total_amount'=>220,

    'payment_status'=>'paid',

    'order_status'=>'completed',

    'order_date'=>'2026-07-17',

    'notes'=>'طلب ملابس نسائية'

]);


OrderItem::create([

    'order_id'=>$order->id,

    'product_id'=>1,

    'quantity'=>1,

    'unit_price'=>120,

    'discount'=>30,

    'subtotal'=>120

]);


OrderItem::create([

    'order_id'=>$order->id,

    'product_id'=>2,

    'quantity'=>2,

    'unit_price'=>50,

    'discount'=>10,

    'subtotal'=>100

]);

    }
}