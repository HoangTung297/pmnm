<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Customer;
use App\Models\League;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSize;
use App\Models\ProductSizeMapping;
use App\Models\SystemSetting;
use App\Models\Team;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FootballShopSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedCategories();
        $this->seedBrands();
        $this->seedLeagues();
        $this->seedTeams();
        $this->seedProductSizes();
        $this->seedProducts();
        $this->seedSystemSettings();
        $this->seedCustomersAndAccounts();
        $this->seedSampleOrder();
    }

    protected function seedCategories(): void
    {
        $categories = [
            ['category_name' => 'Áo đấu', 'description' => 'Chất liệu cao cấp, thiết kế tối ưu cho sân cỏ và sân trong.'],
            ['category_name' => 'Giày bóng đá', 'description' => 'Giày thể thao và giày đá banh có độ bám, đệm êm và bền.'],
            ['category_name' => 'Phụ kiện', 'description' => 'Balo, tất, túi, găng tay và vật phẩm hỗ trợ luyện tập.'],
            ['category_name' => 'Bóng', 'description' => 'Bóng đá chính hãng cho tập luyện và thi đấu.'],
            ['category_name' => 'Quần áo tập', 'description' => 'Áo khoác, quần dài và bộ đồ tập luyện.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['category_name' => $category['category_name']], $category);
        }
    }

    protected function seedBrands(): void
    {
        $brands = [
            ['brand_name' => 'Adidas', 'description' => 'Thương hiệu toàn cầu nổi tiếng với công nghệ bóng đá.'],
            ['brand_name' => 'Nike', 'description' => 'Thiết kế thể thao đỉnh cao dành cho vận động viên.'],
            ['brand_name' => 'Puma', 'description' => 'Phong cách mạnh mẽ, hiệu suất bền bỉ.'],
            ['brand_name' => 'New Balance', 'description' => 'Chất lượng cao và sự thoải mái tối ưu.'],
            ['brand_name' => 'Under Armour', 'description' => 'Phù hợp cho tập luyện và thi đấu chuyên nghiệp.'],
        ];

        foreach ($brands as $brand) {
            Brand::updateOrCreate(['brand_name' => $brand['brand_name']], $brand);
        }
    }

    protected function seedLeagues(): void
    {
        $leagues = [
            ['league_name' => 'Premier League', 'country' => 'England', 'logo_url' => 'https://upload.wikimedia.org/wikipedia/en/f/f2/Premier_League_Logo.svg', 'type' => 'Câu lạc bộ'],
            ['league_name' => 'La Liga', 'country' => 'Spain', 'logo_url' => 'https://upload.wikimedia.org/wikipedia/en/5/5c/LaLiga.svg', 'type' => 'Câu lạc bộ'],
            ['league_name' => 'Serie A', 'country' => 'Italy', 'logo_url' => 'https://upload.wikimedia.org/wikipedia/en/0/0a/Serie_A_logo.svg', 'type' => 'Câu lạc bộ'],
            ['league_name' => 'UEFA Champions League', 'country' => 'Europe', 'logo_url' => 'https://upload.wikimedia.org/wikipedia/en/2/24/UEFA_Champions_League_logo.svg', 'type' => 'Quốc tế'],
            ['league_name' => 'V.League 1', 'country' => 'Vietnam', 'logo_url' => 'https://upload.wikimedia.org/wikipedia/commons/3/3a/V.League_1_logo.svg', 'type' => 'Câu lạc bộ'],
        ];

        foreach ($leagues as $league) {
            League::updateOrCreate(['league_name' => $league['league_name']], $league);
        }
    }

    protected function seedTeams(): void
    {
        $teams = [
            ['team_name' => 'Real Madrid', 'league_id' => League::where('league_name', 'La Liga')->value('league_id'), 'country' => 'Spain', 'logo_url' => 'https://upload.wikimedia.org/wikipedia/en/5/56/Real_Madrid_CF.svg'],
            ['team_name' => 'Barcelona', 'league_id' => League::where('league_name', 'La Liga')->value('league_id'), 'country' => 'Spain', 'logo_url' => 'https://upload.wikimedia.org/wikipedia/en/4/43/FC_Barcelona.svg'],
            ['team_name' => 'Manchester City', 'league_id' => League::where('league_name', 'Premier League')->value('league_id'), 'country' => 'England', 'logo_url' => 'https://upload.wikimedia.org/wikipedia/en/e/eb/Manchester_City_FC_badge.svg'],
            ['team_name' => 'Bayern Munich', 'league_id' => League::where('league_name', 'UEFA Champions League')->value('league_id'), 'country' => 'Germany', 'logo_url' => 'https://upload.wikimedia.org/wikipedia/commons/1/1b/FC_Bayern_M%C3%BCnchen_logo_%282017%29.svg'],
            ['team_name' => 'Vietnam National Team', 'league_id' => null, 'country' => 'Vietnam', 'logo_url' => 'https://upload.wikimedia.org/wikipedia/commons/6/6a/Vietnam_national_football_team_logo.svg'],
        ];

        foreach ($teams as $team) {
            Team::updateOrCreate(['team_name' => $team['team_name']], $team);
        }
    }

    protected function seedProductSizes(): void
    {
        $sizes = [
            ['size_name' => 'S', 'size_type' => 'Clothing'],
            ['size_name' => 'M', 'size_type' => 'Clothing'],
            ['size_name' => 'L', 'size_type' => 'Clothing'],
            ['size_name' => 'XL', 'size_type' => 'Clothing'],
            ['size_name' => 'XXL', 'size_type' => 'Clothing'],
            ['size_name' => '16', 'size_type' => 'Kids'],
            ['size_name' => '18', 'size_type' => 'Kids'],
            ['size_name' => '20', 'size_type' => 'Kids'],
            ['size_name' => '22', 'size_type' => 'Kids'],
            ['size_name' => '24', 'size_type' => 'Kids'],
            ['size_name' => '39', 'size_type' => 'Shoes'],
            ['size_name' => '40', 'size_type' => 'Shoes'],
            ['size_name' => '41', 'size_type' => 'Shoes'],
            ['size_name' => '42', 'size_type' => 'Shoes'],
            ['size_name' => '43', 'size_type' => 'Shoes'],
            ['size_name' => '44', 'size_type' => 'Shoes'],
            ['size_name' => 'Free', 'size_type' => 'Free'],
        ];

        foreach ($sizes as $size) {
            ProductSize::updateOrCreate([
                'size_name' => $size['size_name'],
                'size_type' => $size['size_type'],
            ], $size);
        }
    }

    protected function seedProducts(): void
    {
        $products = [
            [
                'product_name' => 'Áo đấu Real Madrid Home 2025/26',
                'description' => 'Áo thi đấu sân nhà chính hãng, công nghệ thấm hút mồ hôi.',
                'category_id' => Category::where('category_name', 'Áo đấu')->value('category_id'),
                'brand_id' => Brand::where('brand_name', 'Adidas')->value('brand_id'),
                'league_id' => League::where('league_name', 'La Liga')->value('league_id'),
                'team_id' => Team::where('team_name', 'Real Madrid')->value('team_id'),
                'unit' => 'Cái',
                'import_price' => 520000,
                'selling_price' => 1450000,
                'discount' => 10,
                'season' => '2025/26',
                'player_name' => 'Vinícius Júnior',
                'kit_type' => 'Home',
                'version' => 'Player',
                'target_group' => 'Men',
                'status' => 'Active',
                'image_url' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'product_name' => 'Áo thi đấu Barcelona Away 2025/26',
                'description' => 'Áo sân khách với tinh thần chiến đấu và độ bền cao.',
                'category_id' => Category::where('category_name', 'Áo đấu')->value('category_id'),
                'brand_id' => Brand::where('brand_name', 'Nike')->value('brand_id'),
                'league_id' => League::where('league_name', 'La Liga')->value('league_id'),
                'team_id' => Team::where('team_name', 'Barcelona')->value('team_id'),
                'unit' => 'Cái',
                'import_price' => 480000,
                'selling_price' => 1380000,
                'discount' => 12,
                'season' => '2025/26',
                'player_name' => 'Lamine Yamal',
                'kit_type' => 'Away',
                'version' => 'Player',
                'target_group' => 'Men',
                'status' => 'Active',
                'image_url' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'product_name' => 'Giày đá banh Predator Elite',
                'description' => 'Giày sân cỏ nhân tạo, bám tốt, phản hồi cao.',
                'category_id' => Category::where('category_name', 'Giày bóng đá')->value('category_id'),
                'brand_id' => Brand::where('brand_name', 'Adidas')->value('brand_id'),
                'league_id' => League::where('league_name', 'Premier League')->value('league_id'),
                'unit' => 'Đôi',
                'import_price' => 620000,
                'selling_price' => 1890000,
                'discount' => 8,
                'season' => '2025',
                'player_name' => 'Theo dõi',
                'kit_type' => null,
                'version' => 'Player',
                'target_group' => 'Men',
                'status' => 'Active',
                'image_url' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'product_name' => 'Bóng đá FIFA Pro Match',
                'description' => 'Bóng đá chính hãng, bề mặt chuyên nghiệp cho thi đấu hiệu quả.',
                'category_id' => Category::where('category_name', 'Bóng')->value('category_id'),
                'brand_id' => Brand::where('brand_name', 'Nike')->value('brand_id'),
                'league_id' => League::where('league_name', 'UEFA Champions League')->value('league_id'),
                'unit' => 'Cái',
                'import_price' => 210000,
                'selling_price' => 620000,
                'discount' => 5,
                'season' => '2025',
                'player_name' => null,
                'kit_type' => null,
                'version' => 'Fan',
                'target_group' => 'Men',
                'status' => 'Active',
                'image_url' => 'https://images.unsplash.com/photo-1517466787929-bc90951d0974?auto=format&fit=crop&w=900&q=80',
            ],
        ];

        foreach ($products as $productPayload) {
            $imageUrl = $productPayload['image_url'];
            unset($productPayload['image_url']);

            $product = Product::updateOrCreate([
                'product_name' => $productPayload['product_name'],
                'brand_id' => $productPayload['brand_id'],
            ], $productPayload);

            ProductImage::updateOrCreate(
                ['product_id' => $product->product_id],
                ['image_url' => $imageUrl, 'is_main' => true]
            );

            $sizeList = match ($product->category_id) {
                Category::where('category_name', 'Áo đấu')->value('category_id') => ['S', 'M', 'L', 'XL', 'XXL'],
                Category::where('category_name', 'Giày bóng đá')->value('category_id') => ['39', '40', '41', '42', '43', '44'],
                default => ['Free'],
            };

            foreach ($sizeList as $sizeName) {
                $size = ProductSize::where('size_name', $sizeName)->first();

                if (! $size) {
                    continue;
                }

                ProductSizeMapping::updateOrCreate(
                    ['product_id' => $product->product_id, 'size_id' => $size->size_id],
                    ['stock_quantity' => ($sizeName === 'Free') ? 25 : 12, 'is_active' => true]
                );
            }
        }
    }

    protected function seedSystemSettings(): void
    {
        SystemSetting::updateOrCreate(
            ['store_name' => 'Football Shop'],
            [
                'store_name' => 'Football Shop',
                'store_email' => 'contact@footballshop.local',
                'currency' => 'VND',
                'shipping_fee' => 30000,
            ]
        );
    }

    protected function seedCustomersAndAccounts(): void
    {
        Customer::updateOrCreate(
            ['email' => 'customer@example.com'],
            [
                'full_name' => 'Nguyễn Văn A',
                'address' => '123 Đường Láng, Hà Nội',
                'phone' => '0901234567',
                'email' => 'customer@example.com',
                'password' => Hash::make('password123'),
                'status' => true,
            ]
        );

        Account::updateOrCreate(
            ['username' => 'admin'],
            [
                'username' => 'admin',
                'full_name' => 'SEASAR Admin',
                'password' => Hash::make('password123'),
                'email' => 'admin@footballshop.local',
                'phone' => '0912345678',
                'status' => true,
                'is_super_admin' => true,
            ]
        );
    }

    protected function seedSampleOrder(): void
    {
        $customer = Customer::first();
        $product = Product::first();
        $size = ProductSize::where('size_name', 'M')->first();

        if (! $customer || ! $product || ! $size) {
            return;
        }

        $order = Order::create([
            'customer_id' => $customer->customer_id,
            'status' => 'Pending',
            'receiver_name' => $customer->full_name,
            'receiver_phone' => $customer->phone,
            'shipping_address' => $customer->address,
            'payment_method' => 'COD',
            'note' => 'Giao hàng trong ngày',
            'shipping_fee' => 30000,
            'discount_amount' => 0,
            'total_price' => $product->selling_price + 30000,
        ]);

        OrderDetail::create([
            'order_id' => $order->order_id,
            'product_id' => $product->product_id,
            'size_id' => $size->size_id,
            'quantity' => 1,
            'unit_price' => $product->selling_price,
            'discount' => $product->discount,
            'subtotal' => $product->selling_price - ($product->selling_price * $product->discount / 100),
        ]);
    }
}
