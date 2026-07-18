<?php
// Standalone API for Shein Extension - Direct database access
// Place this in /var/www/html/public/shein_api.php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);
$path = str_replace('/shein_api.php', '', $path);

// Database config
$db_host = '127.0.0.1';
$db_name = 'style_masr';
$db_user = 'root';
$db_pass = 'root';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// ---- دالة تنزيل صورة واحدة ----
function downloadImage($url) {
    $ctx = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => [
                'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Accept: image/webp,image/apng,image/*,*/*;q=0.8',
                'Referer: https://www.shein.com/',
            ],
            'timeout' => 15,
            'ignore_errors' => true,
        ],
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
        ]
    ]);
    
    try {
        $data = @file_get_contents($url, false, $ctx);
        if ($data !== false && strlen($data) > 100) {
            return $data;
        }
    } catch (Exception $e) {}
    
    // محاولة بديلة باستخدام cURL
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
            CURLOPT_REFERER => 'https://www.shein.com/',
            CURLOPT_HTTPHEADER => ['Accept: image/webp,image/apng,image/*,*/*;q=0.8'],
        ]);
        $data = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($code === 200 && $data !== false && strlen($data) > 100) {
            return $data;
        }
    }
    
    return false;
}

// ---- استخراج امتداد الصورة من URL ----
function getImageExtension($url) {
    $ext = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION) ?: 'jpg';
    $ext = preg_replace('/[^a-z]/', '', strtolower($ext));
    if (!in_array($ext, ['jpg','jpeg','png','webp','gif'])) $ext = 'jpg';
    return $ext;
}

// ---- تنزيل صورة وحفظها محلياً ----
function downloadAndSaveImage($url, $local_file) {
    if (file_exists($local_file)) return true;
    
    $img_data = downloadImage($url);
    if ($img_data !== false) {
        file_put_contents($local_file, $img_data);
        return true;
    }
    return false;
}

// ---- دالة تنزيل صور الألوان وحفظها محلياً ----
function downloadColorImages($pdo, $shein_id, $color_images_json, $colors_json) {
    $base_path = '/var/www/html/storage/shein_images/' . $shein_id;
    $web_path = '/storage/shein_images/' . $shein_id;
    
    if (!is_dir($base_path)) {
        @mkdir($base_path, 0755, true);
    }
    
    $local_color_images = [];
    $download_count = 0;
    
    // تنزيل من color_images_json (الصيغة الجديدة: {اسم_اللون: {main_image, all_images, goods_id}})
    if (is_array($color_images_json) || is_object($color_images_json)) {
        foreach ($color_images_json as $color_name => $color_data) {
            $safe_name = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $color_name);
            $local_entry = [
                'color_name' => $color_name,
                'main_image' => '',
                'all_images' => [],
                'goods_id' => ''
            ];
            
            // التعامل مع الصيغة الجديدة (object) والقديمة (string)
            if (is_array($color_data) || is_object($color_data)) {
                $color_data = (array)$color_data;
                $main_url = $color_data['main_image'] ?? '';
                $all_urls = $color_data['all_images'] ?? [];
                $local_entry['goods_id'] = $color_data['goods_id'] ?? '';
            } else {
                $main_url = (string)$color_data;
                $all_urls = [];
            }
            
            // تنزيل الصورة الرئيسية
            if (!empty($main_url) && filter_var($main_url, FILTER_VALIDATE_URL)) {
                $ext = getImageExtension($main_url);
                $local_file = $base_path . '/' . $safe_name . '_main.' . $ext;
                $local_web = $web_path . '/' . $safe_name . '_main.' . $ext;
                
                if (downloadAndSaveImage($main_url, $local_file)) {
                    $local_entry['main_image'] = $local_web;
                    $download_count++;
                } else {
                    $local_entry['main_image'] = $main_url; // الاحتفاظ بالرابط الأصلي
                }
            }
            
            // تنزيل الصور الإضافية (أقصى 6 لكل لون)
            if (is_array($all_urls)) {
                foreach (array_slice($all_urls, 0, 6) as $idx => $img_url) {
                    if (!empty($img_url) && filter_var($img_url, FILTER_VALIDATE_URL)) {
                        $ext = getImageExtension($img_url);
                        $local_file = $base_path . '/' . $safe_name . '_' . $idx . '.' . $ext;
                        $local_web = $web_path . '/' . $safe_name . '_' . $idx . '.' . $ext;
                        
                        if (downloadAndSaveImage($img_url, $local_file)) {
                            $local_entry['all_images'][] = $local_web;
                            $download_count++;
                        } else {
                            $local_entry['all_images'][] = $img_url;
                        }
                    }
                }
            }
            
            $local_color_images[$color_name] = $local_entry;
        }
    }
    
    // تنزيل من colors_json أيضاً (كمصدر احتياطي)
    if (empty($local_color_images) && is_array($colors_json)) {
        foreach ($colors_json as $color) {
            $color = (array)$color;
            $color_name = $color['name'] ?? '';
            $img_url = $color['image'] ?? '';
            
            if (empty($color_name) || empty($img_url)) continue;
            if (isset($local_color_images[$color_name])) continue;
            
            $safe_name = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $color_name);
            $local_entry = [
                'color_name' => $color_name,
                'main_image' => '',
                'all_images' => [],
                'goods_id' => $color['goods_id'] ?? ''
            ];
            
            if (filter_var($img_url, FILTER_VALIDATE_URL)) {
                $ext = getImageExtension($img_url);
                $local_file = $base_path . '/' . $safe_name . '_main.' . $ext;
                $local_web = $web_path . '/' . $safe_name . '_main.' . $ext;
                
                if (downloadAndSaveImage($img_url, $local_file)) {
                    $local_entry['main_image'] = $local_web;
                    $download_count++;
                } else {
                    $local_entry['main_image'] = $img_url;
                }
            }
            
            // تنزيل all_images
            $all_imgs = $color['all_images'] ?? [];
            if (is_array($all_imgs)) {
                foreach (array_slice($all_imgs, 0, 6) as $idx => $ai_url) {
                    if (!empty($ai_url) && filter_var($ai_url, FILTER_VALIDATE_URL)) {
                        $ext = getImageExtension($ai_url);
                        $local_file = $base_path . '/' . $safe_name . '_' . $idx . '.' . $ext;
                        $local_web = $web_path . '/' . $safe_name . '_' . $idx . '.' . $ext;
                        
                        if (downloadAndSaveImage($ai_url, $local_file)) {
                            $local_entry['all_images'][] = $local_web;
                            $download_count++;
                        } else {
                            $local_entry['all_images'][] = $ai_url;
                        }
                    }
                }
            }
            
            $local_color_images[$color_name] = $local_entry;
        }
    }
    
    // تحديث قاعدة البيانات بالمسارات المحلية
    if (!empty($local_color_images)) {
        $stmt = $pdo->prepare("UPDATE shein_products SET color_images_json = ? WHERE shein_id = ?");
        $stmt->execute([json_encode($local_color_images, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $shein_id]);
    }
    
    return $download_count;
}

function decodeIfJsonString($value) {
    if (!is_string($value)) return $value;
    $trimmed = trim($value);
    if ($trimmed === '') return $value;
    $first = substr($trimmed, 0, 1);
    if ($first !== '{' && $first !== '[') return $value;
    $decoded = json_decode($trimmed, true);
    return (json_last_error() === JSON_ERROR_NONE) ? $decoded : $value;
}

function normalizeArrayField($value) {
    $value = decodeIfJsonString($value);
    return is_array($value) ? $value : [];
}

function normalizeObjectField($value) {
    $value = decodeIfJsonString($value);
    if (is_array($value)) return $value;
    if (is_object($value)) return (array)$value;
    return [];
}

function normalizeNumericField($value) {
    if ($value === null || $value === '') return null;
    if (is_numeric($value)) return (float)$value;
    $sanitized = preg_replace('/[^0-9.\-]/', '', (string)$value);
    return is_numeric($sanitized) ? (float)$sanitized : null;
}

// =======================================
// ---- معالجة الطلبات ----
// =======================================
try {
    if ($path === '/products' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        
        if (!isset($data['products']) || !is_array($data['products'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid data']);
            exit;
        }
        
        $created = 0;
        $updated = 0;
        $skipped = 0;
        $images_downloaded = 0;
        
        foreach ($data['products'] as $product) {
            $shein_id = $product['shein_id'] ?? '';
            if (empty($shein_id)) continue;
            $force_update = !empty($product['force_update']);

            $image_urls = normalizeArrayField($product['image_urls'] ?? []);
            $variants_json = normalizeArrayField($product['variants_json'] ?? []);
            $attributes_json = normalizeObjectField($product['attributes_json'] ?? []);
            $sizes_json = normalizeArrayField($product['sizes_json'] ?? []);
            $colors_json = normalizeArrayField($product['colors_json'] ?? []);
            $color_images_json = normalizeObjectField($product['color_images_json'] ?? []);

            $main_image_url = $product['main_image_url'] ?? null;
            if (empty($main_image_url) && !empty($product['image_url'])) {
                $main_image_url = $product['image_url'];
            }
            if (empty($main_image_url) && !empty($image_urls)) {
                $main_image_url = $image_urls[0];
            }
            if (empty($main_image_url) && !empty($colors_json[0]['image'])) {
                $main_image_url = $colors_json[0]['image'];
            }

            $price = normalizeNumericField($product['price'] ?? null);
            $sale_price = normalizeNumericField($product['sale_price'] ?? null);
            $currency = strtoupper(trim((string)($product['currency'] ?? 'USD')));
            
            // Check if exists
            $stmt = $pdo->prepare("SELECT id, status FROM shein_products WHERE shein_id = ?");
            $stmt->execute([$shein_id]);
            $existing = $stmt->fetch(PDO::FETCH_ASSOC);

            
            if ($existing) {
                if ($existing['status'] === 'imported' && !$force_update) {
                    $skipped++;
                    continue;
                }
                
                // Update
                $stmt = $pdo->prepare("UPDATE shein_products SET
                    name = ?, description = ?, price = ?, sale_price = ?, currency = ?,
                    main_image_url = ?, image_urls = ?, url = ?, variants_json = ?,
                    attributes_json = ?, colors_json = ?, sizes_json = ?, color_images_json = ?,
                    shein_category = ?,
                    seller_name = ?, seller_store_url = ?, seller_rating = ?, seller_followers = ?,
                    seller_response_rate = ?, seller_ship_on_time = ?, seller_location = ?,
                    seller_type = ?, seller_phone = ?, brand_name = ?
                    WHERE shein_id = ?");

                $stmt->execute([
                    $product['name'] ?? null,
                    $product['description'] ?? null,
                    $price,
                    $sale_price,
                    $currency ?: 'USD',
                    $main_image_url,
                    !empty($image_urls) ? json_encode($image_urls, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                    $product['url'] ?? null,
                    !empty($variants_json) ? json_encode($variants_json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                    !empty($attributes_json) ? json_encode($attributes_json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                    !empty($colors_json) ? json_encode($colors_json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                    !empty($sizes_json) ? json_encode($sizes_json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                    !empty($color_images_json) ? json_encode($color_images_json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                    $product['shein_category'] ?? null,
                    $product['seller_name'] ?? null,
                    $product['seller_store_url'] ?? null,
                    $product['seller_rating'] ?? null,
                    $product['seller_followers'] ?? null,
                    $product['seller_response_rate'] ?? null,
                    $product['seller_ship_on_time'] ?? null,
                    $product['seller_location'] ?? null,
                    $product['seller_type'] ?? null,
                    $product['seller_phone'] ?? null,
                    $product['brand_name'] ?? null,
                    $shein_id
                ]);
                $updated++;
            } else {
                // Insert
                $stmt = $pdo->prepare("INSERT INTO shein_products (
                    shein_id, shein_category, name, description, price, sale_price, currency,
                    main_image_url, image_urls, url, variants_json, attributes_json,
                    colors_json, sizes_json, color_images_json, status,
                    seller_name, seller_store_url, seller_rating, seller_followers,
                    seller_response_rate, seller_ship_on_time, seller_location,
                    seller_type, seller_phone, brand_name
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

                $stmt->execute([
                    $shein_id,
                    $product['shein_category'] ?? null,
                    $product['name'] ?? null,
                    $product['description'] ?? null,
                    $price,
                    $sale_price,
                    $currency ?: 'USD',
                    $main_image_url,
                    !empty($image_urls) ? json_encode($image_urls, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                    $product['url'] ?? null,
                    !empty($variants_json) ? json_encode($variants_json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                    !empty($attributes_json) ? json_encode($attributes_json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                    !empty($colors_json) ? json_encode($colors_json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                    !empty($sizes_json) ? json_encode($sizes_json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                    !empty($color_images_json) ? json_encode($color_images_json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null,
                    $product['seller_name'] ?? null,
                    $product['seller_store_url'] ?? null,
                    $product['seller_rating'] ?? null,
                    $product['seller_followers'] ?? null,
                    $product['seller_response_rate'] ?? null,
                    $product['seller_ship_on_time'] ?? null,
                    $product['seller_location'] ?? null,
                    $product['seller_type'] ?? null,
                    $product['seller_phone'] ?? null,
                    $product['brand_name'] ?? null
                ]);
                $created++;
            }
            
            // تنزيل صور الألوان وحفظها محلياً
            if ($color_images_json || $colors_json) {
                $dl_count = downloadColorImages($pdo, $shein_id, $color_images_json, $colors_json);
                $images_downloaded += $dl_count;
            }
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'تم استقبال المنتجات بنجاح',
            'data' => [
                'created' => $created,
                'updated' => $updated,
                'skipped' => $skipped,
                'images_downloaded' => $images_downloaded
            ]
        ]);
        
    } elseif ($path === '/categories' && $_SERVER['REQUEST_METHOD'] === 'GET') {
        $stmt = $pdo->query("SELECT shein_category, COUNT(*) as count FROM shein_products GROUP BY shein_category ORDER BY shein_category");
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'success' => true,
            'data' => $categories
        ]);
        
    } elseif ($path === '/status' && $_SERVER['REQUEST_METHOD'] === 'GET') {
        $stmt = $pdo->query("SELECT status, COUNT(*) as count FROM shein_products GROUP BY status");
        $status = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $result = [
            'total' => 0,
            'pending' => 0,
            'selected' => 0,
            'imported' => 0,
            'skipped' => 0
        ];
        
        foreach ($status as $row) {
            $result['total'] += $row['count'];
            $result[$row['status']] = $row['count'];
        }
        
        echo json_encode([
            'success' => true,
            'data' => $result
        ]);
        
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid endpoint']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
