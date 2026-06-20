<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Product::query();

            if ($search = $request->input('q')) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%");
            }

            $products = $query->latest()->paginate(20)->withQueryString();

            return view('admin.products.index', compact('products'));
        } catch (Throwable $e) {
            Log::error('Product Index Error', ['error' => $e->getMessage()]);
            return back()->with('error', 'حدث خطأ في تحميل قائمة المنتجات');
        }
    }

    public function create()
    {
        try {
            $categories = Category::orderBy('name')->get();
            $product = new Product();

            return view('admin.products.form', compact('product', 'categories'));
        } catch (Throwable $e) {
            Log::error('Product Create Page Error', ['error' => $e->getMessage()]);
            return back()->with('error', 'حدث خطأ في فتح صفحة إضافة المنتج');
        }
    }

    public function store(Request $request)
    {
        try {
            $data = $this->validateData($request);
            $data = $this->handleImages($request, $data);
            $data = $this->parseJsonFields($request, $data);

            // Ensure category/tag are populated and sanitized
            if (!empty($data['category_id'])) {
                $cat = Category::find($data['category_id']);
                $data['category'] = $cat ? $this->sanitizeString($cat->name) : $this->sanitizeString($data['category'] ?? '');
            } else {
                $data['category'] = $this->sanitizeString($data['category'] ?? '');
            }
            $data['tag'] = $this->sanitizeString($data['tag'] ?? '');

            $data['short_description'] = $this->sanitizeString($data['short_description'] ?? '');
            $data['description'] = $this->sanitizeString($data['description'] ?? '');

            // تأكد من الحقول الإجبارية
            $data['stock'] = $data['stock'] ?? 0;
            $data['availability_note'] = $data['availability_note'] ?? '';

            $data = $this->ensureSku($data);

            if (empty($data['sku'])) {
                throw new \Exception('فشل في إنشاء كود المنتج. يرجى المحاولة مرة أخرى');
            }

            Log::info('PRODUCT STORE PAYLOAD', $data);

            Product::create($data);

            return redirect()->route('admin.products.index')->with('success', 'تم إضافة المنتج بنجاح ✓');
        } catch (ValidationException $e) {
            Log::warning('Product Validation Error', ['errors' => $e->errors()]);
            return back()->withErrors($e->errors())->withInput();
        } catch (Throwable $e) {
            Log::error('Product Store Error', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            $errorMsg = $this->parseErrorMessage($e);
            return back()->with('error', $errorMsg)->withInput();
        }
    }

    public function edit(Product $product)
    {
        try {
            $categories = Category::orderBy('name')->get();
            return view('admin.products.form', compact('product', 'categories'));
        } catch (Throwable $e) {
            Log::error('Product Edit Page Error', ['error' => $e->getMessage()]);
            return back()->with('error', 'حدث خطأ في فتح صفحة تعديل المنتج');
        }
    }

    public function update(Request $request, Product $product)
    {
        try {
            $data = $this->validateData($request, $product->id);
            $data = $this->handleImages($request, $data, $product);
            $data = $this->parseJsonFields($request, $data);

            // Ensure category/tag are populated and sanitized
            if (!empty($data['category_id'])) {
                $cat = Category::find($data['category_id']);
                $data['category'] = $cat ? $this->sanitizeString($cat->name) : $this->sanitizeString($data['category'] ?? '');
            } else {
                $data['category'] = $this->sanitizeString($data['category'] ?? '');
            }
            $data['tag'] = $this->sanitizeString($data['tag'] ?? '');

            $data['short_description'] = $this->sanitizeString($data['short_description'] ?? '');
            $data['description'] = $this->sanitizeString($data['description'] ?? '');

            // تأكد من الحقول الإجبارية
            $data['stock'] = $data['stock'] ?? 0;
            $data['availability_note'] = $data['availability_note'] ?? '';

            $data = $this->ensureSku($data);

            if (empty($data['sku'])) {
                throw new \Exception('فشل في إنشاء كود المنتج. يرجى المحاولة مرة أخرى');
            }

            Log::info('PRODUCT UPDATE PAYLOAD', ['id' => $product->id] + $data);

            $product->update($data);

            return redirect()->route('admin.products.index')->with('success', 'تم تحديث المنتج بنجاح ✓');
        } catch (ValidationException $e) {
            Log::warning('Product Validation Error', ['errors' => $e->errors()]);
            return back()->withErrors($e->errors())->withInput();
        } catch (Throwable $e) {
            Log::error('Product Update Error', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            $errorMsg = $this->parseErrorMessage($e);
            return back()->with('error', $errorMsg)->withInput();
        }
    }

    public function destroy(Product $product)
    {
        try {
            $product->delete();
            return back()->with('success', 'تم حذف المنتج بنجاح ✓');
        } catch (Throwable $e) {
            Log::error('Product Delete Error', ['error' => $e->getMessage()]);
            $errorMsg = $this->parseErrorMessage($e);
            return back()->with('error', $errorMsg);
        }
    }

    /**
     * تحويل رسائل الأخطاء التقنية إلى رسائل عربية واضحة
     */
    private function parseErrorMessage(Throwable $e): string
    {
        $errorMessage = $e->getMessage();

        // أخطاء قاعدة البيانات
        if (strpos($errorMessage, 'Integrity constraint violation') !== false) {
            if (strpos($errorMessage, 'stock') !== false) {
                return 'خطأ: حقل المخزون (Stock) إجباري ولا يمكن تركه فارغاً';
            }
            if (strpos($errorMessage, 'UNIQUE constraint failed') !== false || strpos($errorMessage, 'Duplicate entry') !== false) {
                return 'خطأ: هذه البيانات مكررة في النظام. تأكد من عدم تكرار الكود (SKU)';
            }
            if (strpos($errorMessage, 'Column') !== false && strpos($errorMessage, 'cannot be null') !== false) {
                preg_match("/Column '([^']+)' cannot be null/", $errorMessage, $matches);
                $field = $matches[1] ?? 'غير معروف';
                $fieldNames = [
                    'name' => 'اسم المنتج',
                    'price' => 'السعر',
                    'category' => 'الفئة',
                    'stock' => 'المخزون',
                ];
                $fieldAr = $fieldNames[$field] ?? $field;
                return "خطأ: حقل '{$fieldAr}' إجباري ولا يمكن تركه فارغاً";
            }
            return 'حدث خطأ في قاعدة البيانات. تأكد من صحة البيانات المدخلة';
        }

        // أخطاء الملفات
        if (strpos($errorMessage, 'image') !== false || strpos($errorMessage, 'file') !== false) {
            return 'حدث خطأ في معالجة الصور. تأكد من صيغة الصور وحجمها (أقصى 4 ميجابايت)';
        }

        // أخطاء التخزين
        if (strpos($errorMessage, 'storage') !== false || strpos($errorMessage, 'disk') !== false) {
            return 'حدث خطأ في حفظ الملفات. تأكد من صلاحيات المجلدات';
        }

        // أخطاء أخرى
        if (strpos($errorMessage, 'Connection') !== false) {
            return 'خطأ في الاتصال بقاعدة البيانات. تحقق من إعدادات الاتصال';
        }

        // رسالة افتراضية
        return 'حدث خطأ غير متوقع. يرجى المحاولة مرة أخرى أو التواصل مع الدعم الفني';
    }

    private function validateData(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'category_id'       => ['nullable', 'exists:categories,id'],
            'sku'               => ['nullable', 'string', 'max:255'],
            'name'              => ['required', 'string', 'max:255'],
            'category'          => ['nullable', 'string', 'max:255'],
            'tag'               => ['nullable', 'string', 'max:255'],
            'badge'             => ['nullable', 'string', 'max:255'],
            'brand'             => ['nullable', 'string', 'max:255'],
            'weight'            => ['nullable', 'numeric'],
            'length'            => ['nullable', 'numeric'],
            'width'             => ['nullable', 'numeric'],
            'height'            => ['nullable', 'numeric'],
            'price'             => ['required', 'numeric', 'min:0'],
            'old_price'         => ['nullable', 'numeric', 'min:0'],
            'discount_price'    => ['nullable', 'numeric', 'min:0'],
            'discount_start_at' => ['nullable', 'date'],
            'discount_end_at'   => ['nullable', 'date'],
            'rating'            => ['nullable', 'numeric', 'min:0', 'max:5'],
            'reviews'           => ['nullable', 'integer', 'min:0'],
            'short_description' => ['nullable', 'string'],
            'description'       => ['nullable', 'string'],
            'stock'             => ['nullable', 'integer', 'min:0'],
            'availability_note' => ['nullable', 'string', 'max:255'],
            'allow_reviews'     => ['nullable', 'boolean'],
            'is_available'      => ['nullable', 'boolean'],
            'is_active'         => ['nullable', 'boolean'],
            'image'             => ['nullable', 'image', 'max:4096'],
            'image_2'           => ['nullable', 'image', 'max:4096'],
            'image_3'           => ['nullable', 'image', 'max:4096'],
            'image_4'           => ['nullable', 'image', 'max:4096'],
            'image_5'           => ['nullable', 'image', 'max:4096'],
        ], [
            'name.required'     => 'اسم المنتج مطلوب',
            'price.required'    => 'السعر مطلوب',
            'price.numeric'     => 'السعر يجب أن يكون رقماً صحيحاً',
            'price.min'         => 'السعر لا يمكن أن يكون سالباً',
            'image.image'       => 'يجب أن تكون الصورة بصيغة صحيحة (JPG, PNG, ...)',
            'image.max'         => 'حجم الصورة لا يجب أن يتجاوز 4 ميجابايت',
        ]);
    }

    private function handleImages(Request $request, array $data, ?Product $product = null): array
    {
        try {
            $imageFields = ['image', 'image_2', 'image_3', 'image_4', 'image_5'];

            foreach ($imageFields as $field) {
                try {
                    if ($request->hasFile($field)) {
                        $file = $request->file($field);
                        
                        if (!$file->isValid()) {
                            throw new \Exception("ملف $field غير صحيح أو تالف");
                        }

                        $path = $file->store('products', 'public');
                        if (!$path) {
                            throw new \Exception("فشل في حفظ الصورة $field");
                        }

                        $data[$field] = '/storage/' . $path;
                    } else {
                        if ($product && $product->exists && !empty($product->$field)) {
                            unset($data[$field]);
                        } else {
                            $data[$field] = '';
                        }
                    }
                } catch (Throwable $e) {
                    Log::error("Image handling error for field $field", ['error' => $e->getMessage()]);
                    throw new \Exception("خطأ في الصورة: $field");
                }
            }

            $data['allow_reviews'] = $request->boolean('allow_reviews');
            $data['is_available']  = $request->boolean('is_available');
            $data['is_active']     = $request->boolean('is_active');

            return $data;
        } catch (Throwable $e) {
            Log::error('Image handling error', ['error' => $e->getMessage()]);
            throw new \Exception('حدث خطأ في معالجة الصور: ' . $e->getMessage());
        }
    }

    private function parseJsonFields(Request $request, array $data): array
    {
        try {
            // features: one per line -> array
            $features = collect(preg_split('/\r\n|\r|\n/', (string) $request->input('features')))
                ->map(fn ($l) => $this->sanitizeString(trim($l)))->filter()->values()->all();
            $data['features'] = $features;

            // specs
            $specs = [];

            if ($request->has('specs_keys') && is_array($request->input('specs_keys'))) {
                $keys = $request->input('specs_keys', []);
                $vals = $request->input('specs_values', []);
                foreach ($keys as $i => $k) {
                    $k = $this->sanitizeString((string) ($k ?? ''));
                    $v = $this->sanitizeString((string) ($vals[$i] ?? ''));
                    if ($k === '' && $v === '') {
                        continue;
                    }
                    if ($k === '') {
                        continue;
                    }
                    $specs[$k] = $v;
                }
            } else {
                foreach (preg_split('/\r\n|\r|\n/', (string) $request->input('specs')) as $line) {
                    $line = trim($line);
                    if ($line === '' || !str_contains($line, ':')) {
                        continue;
                    }
                    [$k, $v] = explode(':', $line, 2);
                    $k = $this->sanitizeString(trim($k));
                    $v = $this->sanitizeString(trim($v));
                    if ($k === '') continue;
                    $specs[$k] = $v;
                }
            }

            $data['specs'] = $specs;

            return $data;
        } catch (Throwable $e) {
            Log::error('Parse JSON fields error', ['error' => $e->getMessage()]);
            throw new \Exception('حدث خطأ في معالجة البيانات الإضافية');
        }
    }

    private function ensureSku(array $data): array
    {
        try {
            if (!empty($data['sku'])) {
                $data['sku'] = trim((string) $data['sku']);
                $exists = Product::where('sku', $data['sku'])->exists();
                if ($exists) {
                    do {
                        $candidate = $data['sku'] . '-' . strtoupper(Str::random(4));
                    } while (Product::where('sku', $candidate)->exists());
                    $data['sku'] = $candidate;
                }
                return $data;
            }

            do {
                $sku = 'PRD-' . strtoupper(Str::random(6));
            } while (Product::where('sku', $sku)->exists());

            $data['sku'] = $sku;
            return $data;
        } catch (Throwable $e) {
            Log::error('SKU generation error', ['error' => $e->getMessage()]);
            throw new \Exception('فشل في إنشاء كود المنتج');
        }
    }

    private function sanitizeString(string $s): string
    {
        $s = preg_replace('/\{\{.*?\}\}/s', '', $s);
        $s = preg_replace('/@\w+(?:\([^)]*\))?/', '', $s);
        $s = strip_tags($s);
        $s = trim(preg_replace('/\s+/', ' ', $s));
        return $s;
    }
}
