<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@pos.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Cashier',
            'email' => 'cashier@pos.com',
            'password' => Hash::make('password'),
        ]);

        $coffee = Category::create([
            'name' => 'Coffee',
            'slug' => 'coffee',
            'description' => 'Various coffee drinks',
            'status' => true,
        ]);

        $drinks = Category::create([
            'name' => 'Drinks',
            'slug' => 'drinks',
            'description' => 'Cold and hot drinks',
            'status' => true,
        ]);

        $snacks = Category::create([
            'name' => 'Snacks',
            'slug' => 'snacks',
            'description' => 'Quick bites and snacks',
            'status' => true,
        ]);

        $meals = Category::create([
            'name' => 'Meals',
            'slug' => 'meals',
            'description' => 'Main meals and platters',
            'status' => true,
        ]);

        $dessert = Category::create([
            'name' => 'Dessert',
            'slug' => 'dessert',
            'description' => 'Sweet treats',
            'status' => true,
        ]);

        Product::create(['category_id' => $coffee->id, 'name' => 'Espresso', 'slug' => 'espresso', 'price' => 40, 'description' => 'Strong black coffee', 'status' => true]);
        Product::create(['category_id' => $coffee->id, 'name' => 'Cappuccino', 'slug' => 'cappuccino', 'price' => 80, 'description' => 'Coffee with milk foam', 'status' => true]);
        Product::create(['category_id' => $coffee->id, 'name' => 'Latte', 'slug' => 'latte', 'price' => 90, 'description' => 'Coffee with steamed milk', 'status' => true]);
        Product::create(['category_id' => $coffee->id, 'name' => 'Americano', 'slug' => 'americano', 'price' => 60, 'description' => 'Diluted espresso', 'status' => true]);
        Product::create(['category_id' => $coffee->id, 'name' => 'Mocha', 'slug' => 'mocha', 'price' => 100, 'description' => 'Chocolate coffee', 'status' => true]);

        Product::create(['category_id' => $drinks->id, 'name' => 'Orange Juice', 'slug' => 'orange-juice', 'price' => 60, 'description' => 'Fresh orange juice', 'status' => true]);
        Product::create(['category_id' => $drinks->id, 'name' => 'Mango Lassi', 'slug' => 'mango-lassi', 'price' => 70, 'description' => 'M yogurt drink', 'status' => true]);
        Product::create(['category_id' => $drinks->id, 'name' => 'Cold Water', 'slug' => 'cold-water', 'price' => 15, 'description' => 'Bottled water', 'status' => true]);
        Product::create(['category_id' => $drinks->id, 'name' => 'Soft Drink', 'slug' => 'soft-drink', 'price' => 25, 'description' => 'Coca cola or Pepsi', 'status' => true]);
        Product::create(['category_id' => $drinks->id, 'name' => 'Lemon Tea', 'slug' => 'lemon-tea', 'price' => 50, 'description' => 'Hot tea with lemon', 'status' => true]);

        Product::create(['category_id' => $snacks->id, 'name' => 'Sandwich', 'slug' => 'sandwich', 'price' => 80, 'description' => 'Vegetable sandwich', 'status' => true]);
        Product::create(['category_id' => $snacks->id, 'name' => 'Burger', 'slug' => 'burger', 'price' => 120, 'description' => 'Chicken burger', 'status' => true]);
        Product::create(['category_id' => $snacks->id, 'name' => 'Fries', 'slug' => 'fries', 'price' => 60, 'description' => 'French fries', 'status' => true]);
        Product::create(['category_id' => $snacks->id, 'name' => 'Nachos', 'slug' => 'nachos', 'price' => 150, 'description' => 'Cheese nachos', 'status' => true]);

        Product::create(['category_id' => $meals->id, 'name' => 'Fried Rice', 'slug' => 'fried-rice', 'price' => 180, 'description' => 'Chicken fried rice', 'status' => true]);
        Product::create(['category_id' => $meals->id, 'name' => 'Biryani', 'slug' => 'biryani', 'price' => 200, 'description' => 'Chicken biryani', 'status' => true]);
        Product::create(['category_id' => $meals->id, 'name' => 'Khicuri', 'slug' => 'khicuri', 'price' => 120, 'description' => 'Khicuri with egg', 'status' => true]);
        Product::create(['category_id' => $meals->id, 'name' => 'Pasta', 'slug' => 'pasta', 'price' => 150, 'description' => 'White sauce pasta', 'status' => true]);

        Product::create(['category_id' => $dessert->id, 'name' => 'Ice Cream', 'slug' => 'ice-cream', 'price' => 50, 'description' => 'Vanilla ice cream', 'status' => true]);
        Product::create(['category_id' => $dessert->id, 'name' => 'Brownie', 'slug' => 'brownie', 'price' => 80, 'description' => 'Chocolate brownie', 'status' => true]);
        Product::create(['category_id' => $dessert->id, 'name' => 'Cake Slice', 'slug' => 'cake-slice', 'price' => 60, 'description' => 'Chocolate cake', 'status' => true]);

        $order1 = Order::create([
            'invoice_number' => 'INV-000001',
            'user_id' => $admin->id,
            'subtotal' => 280,
            'tax' => 0,
            'discount' => 0,
            'total' => 280,
            'payment_method' => 'cash',
            'status' => 'completed',
        ]);

        OrderItem::create(['order_id' => $order1->id, 'product_id' => 1, 'quantity' => 1, 'unit_price' => 40, 'subtotal' => 40]);
        OrderItem::create(['order_id' => $order1->id, 'product_id' => 2, 'quantity' => 2, 'unit_price' => 80, 'subtotal' => 160]);
        OrderItem::create(['order_id' => $order1->id, 'product_id' => 6, 'quantity' => 1, 'unit_price' => 60, 'subtotal' => 60]);
        OrderItem::create(['order_id' => $order1->id, 'product_id' => 11, 'quantity' => 1, 'unit_price' => 20, 'subtotal' => 20]);

        Setting::set('system_name', 'Green Garden POS');
        Setting::set('university_name', 'Daffodil International University');
        Setting::set('address', 'Dhanmondi, Dhaka, Bangladesh');
        Setting::set('phone', '+880 1234567890');
        Setting::set('currency', 'BDT');
        Setting::set('tax_percent', 0);
        Setting::set('receipt_footer', 'Thank you for visiting Green Garden!');
    }
}