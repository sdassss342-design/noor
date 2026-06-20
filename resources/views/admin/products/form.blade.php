@extends('admin.layout')

@section('title', $product->exists ? 'تعديل المنتج' : 'إضافة منتج')

@php
    $isEdit = $product->exists;
    $action = $isEdit ? route('admin.products.update', $product) : route('admin.products.store');
    // Handle features - ensure it's an array
    $features = [];
    if ($product->features) {
        if (is_array($product->features)) {
            $features = $product->features;
        } elseif (is_string($product->features)) {
            $features = json_decode($product->features, true) ?? [];
        }
    }
    $featuresText = !empty($features) ? implode("\n", (array)$features) : '';
    
    // Handle specs - ensure it's an array/object
    $specs = [];
    if ($product->specs) {
        if (is_array($product->specs)) {
            $specs = $product->specs;
        } elseif (is_string($product->specs)) {
            $specs = json_decode($product->specs, true) ?? [];
        }
    }
@endphp

@section('content')
  <a href="{{ route('admin.products.index') }}" class="btn btn-light btn-sm" style="margin-bottom:18px;">&rarr; رجوع للمنتجات</a>

  @if ($errors->any())
    <div class="alert alert-error">يوجد أخطاء في النموذج، يرجى المراجعة.</div>
  @endif

  <form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    {{-- المعلومات الأساسية --}}
    <div class="card" style="margin-bottom:20px;">
      <div class="card-head"><h2>المعلومات الأساسية</h2></div>
      <div class="card-body">
        <div class="form-grid">
          <div class="field full">
            <label>اسم المنتج *</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
            @error('name') <div class="field-error">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label>الصنف</label>
            <select name="category_id">
              <option value="">— بدون —</option>
              @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="field">
            <label>العلامة التجارية (brand)</label>
            <input type="text" name="brand" value="{{ old('brand', $product->brand) }}">
          </div>
          {{-- SKU مخفي لأننا ننشئه تلقائياً اذا لم يُعطَ --}}
          <input type="hidden" name="sku" value="{{ old('sku', $product->sku) }}">
          <div class="field" style="display:none;">
            <label>الوسم (tag)</label>
            <input type="text" name="tag" value="{{ old('tag', $product->tag) }}">
          </div>
        </div>
      </div>
    </div>

    {{-- التسعير والمخزون --}}
    <div class="card" style="margin-bottom:20px;">
      <div class="card-head"><h2>التسعير والمخزون</h2></div>
      <div class="card-body">
        <div class="form-grid">
          <div class="field">
            <label>السعر *</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required>
            @error('price') <div class="field-error">{{ $message }}</div> @enderror
          </div>
          <div class="field">
            <label>السعر القديم</label>
            <input type="number" step="0.01" name="old_price" value="{{ old('old_price', $product->old_price) }}">
          </div>
          <div class="field">
            <label>المخزون</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}">
          </div>
          <div class="field">
            <label>ملاحظة التوفر</label>
            <input type="text" name="availability_note" value="{{ old('availability_note', $product->availability_note) }}">
          </div>
          <div class="checkbox-row">
            <input type="checkbox" id="is_available" name="is_available" value="1" @checked(old('is_available', $product->exists ? $product->is_available : true))>
            <label for="is_available" style="margin:0">متوفر للبيع</label>
          </div>
        </div>
      </div>
    </div>

    {{-- الصور --}}
    <div class="card" style="margin-bottom:20px;">
      <div class="card-head"><h2>الصور</h2></div>
      <div class="card-body">
        <div class="form-grid">
          <div class="field">
            <label>الصورة الرئيسية</label>
            @if ($product->image)
              <img class="thumb" src="{{ $product->image }}" alt="" style="margin-bottom:8px;width:70px;height:70px;">
            @endif
            <input type="file" name="image" accept="image/*">
            <div class="hint">اترك الحقل فارغاً للإبقاء على الصورة الحالية.</div>
          </div>
          <div class="field">
            <label>صور إضافية</label>
            @foreach (['image_2', 'image_3', 'image_4', 'image_5'] as $field)
              @if ($product->$field)
                <img class="thumb" src="{{ $product->$field }}" alt="" style="margin-bottom:8px;width:70px;height:70px;">
              @endif
              <input type="file" name="{{ $field }}" accept="image/*" style="margin-bottom:10px;">
            @endforeach
          </div>
        </div>
      </div>
    </div>

    {{-- المحتوى --}}
    <div class="card" style="margin-bottom:20px;">
      <div class="card-head"><h2>المحتوى</h2></div>
      <div class="card-body">
        <div class="form-grid">
          <div class="field full">
            <label>وصف مختصر</label>
            <textarea name="short_description">{{ old('short_description', $product->short_description) }}</textarea>
          </div>
          <div class="field full">
            <label>وصف كامل</label>
            <textarea name="description" style="min-height:140px;">{{ old('description', $product->description) }}</textarea>
          </div>
          <div class="field full">
            <label>المميزات</label>
            <textarea name="features" placeholder="ميزة في كل سطر">{{ old('features', $featuresText) }}</textarea>
            <div class="hint">اكتب ميزة واحدة في كل سطر.</div>
          </div>

          {{-- NEW: specs as key/value rows --}}
          <div class="field full">
            <label>المواصفات</label>
            <div id="specsContainer" style="display:flex;flex-direction:column;gap:8px;">
              {{-- existing specs from old input or product will be injected by JS --}}
            </div>
            <div style="margin-top:8px;">
              <button type="button" id="addSpecBtn" class="btn btn-sm">+ إضافة مواصفة</button>
            </div>
            <div class="hint">أدخل مفتاح المواصفة في الحقل الأيسر والقيمة في الحقل الأيمن. اترك المفتاح فارغًا لتجاهل السطر.</div>

            <template id="specRowTpl">
              <div class="spec-row" style="display:flex;gap:8px;align-items:center;">
                <input type="text" name="specs_keys[]" class="spec-key" placeholder="المفتاح" style="flex:1;padding:8px;border:1px solid #ddd;border-radius:6px;">
                <input type="text" name="specs_values[]" class="spec-val" placeholder="القيمة" style="flex:1;padding:8px;border:1px solid #ddd;border-radius:6px;">
                <button type="button" class="btn btn-light btn-sm removeSpecBtn" aria-label="حذف">×</button>
              </div>
            </template>
          </div>

        </div>
      </div>
    </div>

    {{-- الإعدادات --}}
    <div class="card" style="margin-bottom:20px;">
      <div class="card-head"><h2>الإعدادات</h2></div>
      <div class="card-body">
        <div style="display:flex;flex-direction:column;gap:14px;">
          <div class="checkbox-row">
            <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $product->exists ? $product->is_active : true))>
            <label for="is_active" style="margin:0">المنتج مفعّل</label>
          </div>
          <div class="checkbox-row" style="display:none;">
            <input type="checkbox" id="allow_reviews" name="allow_reviews" value="1" @checked(old('allow_reviews', $product->exists ? $product->allow_reviews : true))>
            <label for="allow_reviews" style="margin:0">السماح بالمراجعات</label>
          </div>
        </div>
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn">{{ $isEdit ? 'حفظ التعديلات' : 'إضافة المنتج' }}</button>
      <a href="{{ route('admin.products.index') }}" class="btn btn-light">إلغاء</a>
    </div>
  </form>

  <script>
    (function(){
      const specsContainer = document.getElementById('specsContainer');
      const tpl = document.getElementById('specRowTpl');
      const addBtn = document.getElementById('addSpecBtn');

      function addRow(key = '', val = ''){
        const node = tpl.content.cloneNode(true);
        const row = node.querySelector('.spec-row');
        row.querySelector('.spec-key').value = key;
        row.querySelector('.spec-val').value = val;
        row.querySelector('.removeSpecBtn').addEventListener('click', ()=> row.remove());
        specsContainer.appendChild(row);
      }

      // Populate from old input if available
      const oldKeys = @json(old('specs_keys', []));
      const oldVals = @json(old('specs_values', []));
      if (Array.isArray(oldKeys) && oldKeys.length){
        for (let i=0;i<oldKeys.length;i++){
          addRow(oldKeys[i] ?? '', oldVals[i] ?? '');
        }
      } else {
        // populate from product $specs
        const initialSpecs = @json($specs);
        if (initialSpecs && Object.keys(initialSpecs).length) {
          Object.entries(initialSpecs).forEach(([k,v]) => addRow(k, Array.isArray(v) ? JSON.stringify(v) : (v ?? '')));
        } else {
          // start with one empty row
          addRow('', '');
        }
      }

      addBtn.addEventListener('click', ()=> addRow('',''));
    })();
  </script>

@endsection