<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductReview;
use App\Models\ProductJsonb;
use App\Models\MongoProduct;
use Faker\Factory as Faker;
use Illuminate\Support\Str;

class DatabaseComparisonController extends Controller
{
    /**
     * Get basic stats (counts of records) from both databases.
     */
    public function getStats()
    {
        try {
            $categoriesCount = Category::count();
            $productsCount = Product::count();
            $attributesCount = ProductAttribute::count();
            $reviewsCount = ProductReview::count();
            
            $jsonbCount = ProductJsonb::count();
            
            // For Mongo, we can count the collection
            $mongoCount = MongoProduct::count();

            return response()->json([
                'success' => true,
                'sql_relational' => [
                    'categories' => $categoriesCount,
                    'products' => $productsCount,
                    'attributes' => $attributesCount,
                    'reviews' => $reviewsCount,
                ],
                'sql_jsonb' => [
                    'products' => $jsonbCount,
                ],
                'nosql_mongo' => [
                    'products' => $mongoCount,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Clear all tables and seed fresh mock data.
     * Measures write performance for all 3 setups.
     */
    public function seedData(Request $request)
    {
        $count = (int) $request->input('count', 100);
        if ($count < 10) $count = 10;
        if ($count > 5000) $count = 5000;

        $faker = Faker::create();

        // 1. Clean up databases
        try {
            // Postgres Relational
            Schema::disableForeignKeyConstraints();
            ProductReview::truncate();
            ProductAttribute::truncate();
            Product::truncate();
            Category::truncate();
            Schema::enableForeignKeyConstraints();

            // Postgres JSONB
            ProductJsonb::truncate();

            // MongoDB
            MongoProduct::truncate();
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Clean up failed: ' . $e->getMessage()
            ], 500);
        }

        // Prepare categories and products data
        $categoriesList = ['Electronics', 'Clothing', 'Home & Kitchen', 'Books', 'Sports & Outdoors'];
        
        // Setup data to seed
        $seedingData = [];
        for ($i = 0; $i < $count; $i++) {
            $cat = $faker->randomElement($categoriesList);
            $title = $faker->words(3, true) . ' ' . $faker->randomElement(['Pro', 'Max', 'Ultra', 'Lite', 'Edition', 'v2']);
            $sku = strtoupper($faker->bothify('???-#####-##'));
            $price = $faker->randomFloat(2, 5, 2000);
            $desc = $faker->paragraph(2);
            
            // specs (key-value)
            $specs = [
                'color' => $faker->randomElement(['Midnight Black', 'Platinum Silver', 'Emerald Green', 'Royal Blue', 'Crimson Red']),
                'weight' => $faker->randomFloat(2, 0.1, 10) . ' kg',
                'warranty' => $faker->randomElement(['6 Months', '1 Year', '2 Years', 'Lifetime']),
                'brand' => $faker->randomElement(['Sony', 'Samsung', 'Adidas', 'Nike', 'Apple', 'Bose', 'Logitech', 'KitchenAid'])
            ];
            
            // reviews
            $reviews = [];
            $reviewCount = rand(1, 5);
            for ($r = 0; $r < $reviewCount; $r++) {
                $reviews[] = [
                    'reviewer_name' => $faker->name,
                    'rating' => rand(1, 5),
                    'comment' => $faker->sentence(10),
                    'created_at' => now()->subDays(rand(1, 60))->toDateTimeString()
                ];
            }

            $seedingData[] = [
                'category' => $cat,
                'title' => $title,
                'sku' => $sku,
                'price' => $price,
                'description' => $desc,
                'specs' => $specs,
                'reviews' => $reviews
            ];
        }

        // --- BENCHMARK 1: SQL Relational ---
        $sqlRelationalTimeStart = microtime(true);
        
        // Seed categories first and map their IDs
        $catIds = [];
        foreach ($categoriesList as $cName) {
            $category = Category::create([
                'name' => $cName,
                'slug' => strtolower(str_replace(' ', '-', $cName))
            ]);
            $catIds[$cName] = $category->id;
        }

        // Seed products and relationships
        foreach ($seedingData as $data) {
            $product = Product::create([
                'category_id' => $catIds[$data['category']],
                'title' => $data['title'],
                'sku' => $data['sku'],
                'price' => $data['price'],
                'description' => $data['description']
            ]);

            // attributes
            foreach ($data['specs'] as $key => $val) {
                ProductAttribute::create([
                    'product_id' => $product->id,
                    'name' => $key,
                    'value' => $val
                ]);
            }

            // reviews
            foreach ($data['reviews'] as $rev) {
                ProductReview::create([
                    'product_id' => $product->id,
                    'reviewer_name' => $rev['reviewer_name'],
                    'rating' => $rev['rating'],
                    'comment' => $rev['comment'],
                    'created_at' => $rev['created_at']
                ]);
            }
        }
        $sqlRelationalTimeEnd = microtime(true);
        $sqlRelationalDuration = ($sqlRelationalTimeEnd - $sqlRelationalTimeStart) * 1000; // ms

        // --- BENCHMARK 2: SQL JSONB ---
        $sqlJsonbTimeStart = microtime(true);
        foreach ($seedingData as $data) {
            ProductJsonb::create([
                'category_name' => $data['category'],
                'title' => $data['title'],
                'sku' => $data['sku'],
                'price' => $data['price'],
                'description' => $data['description'],
                'data' => [
                    'attributes' => $data['specs'],
                    'reviews' => $data['reviews']
                ]
            ]);
        }
        $sqlJsonbTimeEnd = microtime(true);
        $sqlJsonbDuration = ($sqlJsonbTimeEnd - $sqlJsonbTimeStart) * 1000; // ms

        // --- BENCHMARK 3: NoSQL MongoDB ---
        $mongoTimeStart = microtime(true);
        foreach ($seedingData as $data) {
            MongoProduct::create([
                'category_name' => $data['category'],
                'title' => $data['title'],
                'sku' => $data['sku'],
                'price' => $data['price'],
                'description' => $data['description'],
                'attributes' => $data['specs'],
                'reviews' => $data['reviews']
            ]);
        }
        $mongoTimeEnd = microtime(true);
        $mongoDuration = ($mongoTimeEnd - $mongoTimeStart) * 1000; // ms

        return response()->json([
            'success' => true,
            'count' => $count,
            'benchmarks' => [
                'sql_relational' => round($sqlRelationalDuration, 2),
                'sql_jsonb' => round($sqlJsonbDuration, 2),
                'nosql_mongo' => round($mongoDuration, 2),
            ]
        ]);
    }

    /**
     * Run read query benchmarks.
     */
    public function runReadBenchmark()
    {
        // 1. SIMPLE QUERY (Price range search)
        // PostgreSQL Relational
        $start = microtime(true);
        $resSqlRel = Product::whereBetween('price', [100.00, 500.00])->limit(100)->get();
        $sqlRelSimple = (microtime(true) - $start) * 1000;

        // PostgreSQL JSONB
        $start = microtime(true);
        $resSqlJsonb = ProductJsonb::whereBetween('price', [100.00, 500.00])->limit(100)->get();
        $sqlJsonbSimple = (microtime(true) - $start) * 1000;

        // MongoDB
        $start = microtime(true);
        $resMongo = MongoProduct::whereBetween('price', [100.00, 500.00])->limit(100)->get();
        $mongoSimple = (microtime(true) - $start) * 1000;


        // 2. JOIN/EAGER QUERY (Load Product + Reviews)
        // PostgreSQL Relational (Needs SQL Join/Eager loading)
        $start = microtime(true);
        $resSqlRelJoin = Product::with('reviews')->limit(100)->get();
        $sqlRelJoin = (microtime(true) - $start) * 1000;

        // PostgreSQL JSONB (Data already embedded, no join needed)
        $start = microtime(true);
        $resSqlJsonbJoin = ProductJsonb::limit(100)->get();
        $sqlJsonbJoin = (microtime(true) - $start) * 1000;

        // MongoDB (Embedded document, no lookup needed)
        $start = microtime(true);
        $resMongoJoin = MongoProduct::limit(100)->get();
        $mongoJoin = (microtime(true) - $start) * 1000;


        // 3. NESTED/SPEC QUERY (Find products where spec "color" is "Midnight Black")
        // PostgreSQL Relational (Requires Join to attributes table)
        $start = microtime(true);
        $resSqlRelSpec = Product::whereHas('attributes', function($query) {
            $query->where('name', 'color')->where('value', 'Midnight Black');
        })->limit(100)->get();
        $sqlRelSpec = (microtime(true) - $start) * 1000;

        // PostgreSQL JSONB (Requires JSONB path search)
        $start = microtime(true);
        $resSqlJsonbSpec = ProductJsonb::whereRaw("data->'attributes'->>'color' = ?", ['Midnight Black'])->limit(100)->get();
        $sqlJsonbSpec = (microtime(true) - $start) * 1000;

        // MongoDB (Requires nested attribute search)
        $start = microtime(true);
        $resMongoSpec = MongoProduct::where('attributes.color', 'Midnight Black')->limit(100)->get();
        $mongoSpec = (microtime(true) - $start) * 1000;

        return response()->json([
            'success' => true,
            'simple_query' => [
                'sql_relational' => round($sqlRelSimple, 2),
                'sql_jsonb' => round($sqlJsonbSimple, 2),
                'nosql_mongo' => round($mongoSimple, 2),
                'count' => count($resSqlRel)
            ],
            'join_query' => [
                'sql_relational' => round($sqlRelJoin, 2),
                'sql_jsonb' => round($sqlJsonbJoin, 2),
                'nosql_mongo' => round($mongoJoin, 2),
                'count' => count($resSqlRelJoin)
            ],
            'nested_spec_query' => [
                'sql_relational' => round($sqlRelSpec, 2),
                'sql_jsonb' => round($sqlJsonbSpec, 2),
                'nosql_mongo' => round($mongoSpec, 2),
                'count' => count($resSqlRelSpec)
            ]
        ]);
    }

    /**
     * Run aggregation queries benchmarks.
     */
    public function runAggregationBenchmark()
    {
        // SQL Relational Aggregation (Join + Group By)
        $start = microtime(true);
        $resSqlRel = DB::connection('pgsql')
            ->table('product_reviews')
            ->join('products', 'product_reviews.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.name as category', DB::raw('AVG(product_reviews.rating) as avg_rating'), DB::raw('COUNT(DISTINCT products.id) as product_count'))
            ->groupBy('categories.name')
            ->get();
        $sqlRelTime = (microtime(true) - $start) * 1000;

        // SQL JSONB Aggregation (Unwinding JSONB Array in Postgres)
        $start = microtime(true);
        $resSqlJsonb = DB::connection('pgsql')
            ->table('products_jsonb')
            ->crossJoin(DB::raw("jsonb_to_recordset(products_jsonb.data->'reviews') as r(rating int)"))
            ->select('category_name as category', DB::raw('AVG(r.rating) as avg_rating'), DB::raw('COUNT(DISTINCT products_jsonb.id) as product_count'))
            ->groupBy('category_name')
            ->get();
        $sqlJsonbTime = (microtime(true) - $start) * 1000;

        // MongoDB Aggregation (Pipeline aggregate with $unwind and $group)
        $start = microtime(true);
        $collection = DB::connection('mongodb')->getCollection('products');
        $cursor = $collection->aggregate([
            ['$unwind' => '$reviews'],
            ['$group' => [
                '_id' => '$category_name',
                'avg_rating' => ['$avg' => '$reviews.rating'],
                'product_count' => ['$sum' => 1]
            ]]
        ]);
        $resMongo = iterator_to_array($cursor);
        $mongoTime = (microtime(true) - $start) * 1000;

        return response()->json([
            'success' => true,
            'sql_relational' => [
                'time' => round($sqlRelTime, 2),
                'data' => $resSqlRel
            ],
            'sql_jsonb' => [
                'time' => round($sqlJsonbTime, 2),
                'data' => $resSqlJsonb
            ],
            'nosql_mongo' => [
                'time' => round($mongoTime, 2),
                'data' => array_map(function($item) {
                    return [
                        'category' => $item['_id'],
                        'avg_rating' => round($item['avg_rating'], 2),
                        'product_count' => $item['product_count']
                    ];
                }, $resMongo)
            ]
        ]);
    }

    /**
     * Postgres ACID Transactions Sandbox Demo.
     */
    public function demonstrateTransaction(Request $request)
    {
        $triggerError = filter_var($request->input('trigger_error', false), FILTER_VALIDATE_BOOLEAN);
        $log = [];
        $log[] = "Memulai transaksi database PostgreSQL...";
        
        // Store starting counts
        $startProdCount = Product::count();
        $startReviewCount = ProductReview::count();

        DB::connection('pgsql')->beginTransaction();
        
        try {
            // Find or create category
            $category = Category::firstOrCreate(['name' => 'Demo Category'], ['slug' => 'demo-category']);
            $log[] = "Kategori [Demo Category] berhasil disiapkan.";

            // Insert a new Product
            $sku = 'TX-' . strtoupper(Str::random(8));
            $product = Product::create([
                'category_id' => $category->id,
                'title' => 'ACID Test Product',
                'sku' => $sku,
                'price' => 299.99,
                'description' => 'Produk untuk testing integritas ACID'
            ]);
            $log[] = "Menyisipkan produk baru dengan SKU: " . $sku . " (ID: {$product->id})";

            // Insert review
            $productId = $product->id;
            if ($triggerError) {
                // Trigger foreign key violation by inserting review for a non-existent product ID
                $productId = 99999999;
                $log[] = "Memicu kegagalan: mencoba menyisipkan review dengan product_id invalid ({$productId})...";
            } else {
                $log[] = "Menyisipkan review produk untuk product_id: {$productId}...";
            }

            ProductReview::create([
                'product_id' => $productId,
                'reviewer_name' => 'John Doe',
                'rating' => 5,
                'comment' => 'Produk ini luar biasa!'
            ]);
            $log[] = "Review produk berhasil disimpan.";

            // Commit transaction
            DB::connection('pgsql')->commit();
            $log[] = "Transaksi BERHASIL berkomitmen (COMMIT). Semua perubahan disimpan permanen.";
            $status = 'committed';
        } catch (\Exception $e) {
            DB::connection('pgsql')->rollBack();
            $log[] = "ERROR TERJADI: " . $e->getMessage();
            $log[] = "Transaksi BATAL & DIKEMBALIKAN (ROLLBACK). Seluruh operasi dibatalkan.";
            $status = 'rolled_back';
        }

        // Fetch counts after operation
        $endProdCount = Product::count();
        $endReviewCount = ProductReview::count();

        return response()->json([
            'success' => true,
            'status' => $status,
            'log' => $log,
            'stats' => [
                'products_before' => $startProdCount,
                'products_after' => $endProdCount,
                'reviews_before' => $startReviewCount,
                'reviews_after' => $endReviewCount,
                'product_added' => ($endProdCount - $startProdCount),
                'review_added' => ($endReviewCount - $startReviewCount)
            ]
        ]);
    }

    /**
     * MongoDB Dynamic Schema-less Flexibility Demo.
     */
    public function demonstrateMongoFlexibility(Request $request)
    {
        $payload = $request->input('document');
        
        if (empty($payload)) {
            return response()->json([
                'success' => false,
                'message' => 'Dokumen JSON tidak boleh kosong.'
            ], 400);
        }

        if (is_string($payload)) {
            $payload = json_decode($payload, true);
        }

        if (json_last_error() !== JSON_ERROR_NONE) {
            return response()->json([
                'success' => false,
                'message' => 'Format JSON tidak valid: ' . json_last_error_msg()
            ], 400);
        }

        try {
            // Generate SKU to ensure uniqueness
            if (!isset($payload['sku'])) {
                $payload['sku'] = 'FLEX-' . strtoupper(Str::random(8));
            }
            if (!isset($payload['title'])) {
                $payload['title'] = 'Dynamic Flex Product';
            }
            if (!isset($payload['price'])) {
                $payload['price'] = 99.99;
            }

            // Insert directly using MongoProduct model.
            // Since MongoDB is schema-less, any fields inside the payload array will be persisted exactly as sent!
            $product = MongoProduct::create($payload);

            return response()->json([
                'success' => true,
                'message' => 'Dokumen berhasil disimpan ke MongoDB!',
                'stored_document' => $product
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan ke MongoDB: ' . $e->getMessage()
            ], 500);
        }
    }
}
