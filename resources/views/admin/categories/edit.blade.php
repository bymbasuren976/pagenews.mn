@extends('admin.layout')

@section('title', 'Ангилал засах - Админ Хэсэг')

@section('content')
<div>
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.categories.index') }}" style="color: #3498db; text-decoration: none;">← Буцах</a>
        <h1 style="font-size: 2rem; color: #2c3e50; margin-top: 1rem;">Ангилал засах</h1>
    </div>
    
    @if($errors->any())
        <div style="padding: 1rem; background: #f8d7da; color: #721c24; border-radius: 4px; margin-bottom: 1rem;">
            <ul style="list-style: none; padding: 0; margin: 0;">
                @foreach($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">
                    Нэр *
                    <span style="cursor: help; color: #7f8c8d; font-weight: normal;" title="Ангилалын нэр давхцаж болохгүй. Өөр нэр оруулна уу.">ⓘ</span>
                </label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;"
                       title="Ангилалын нэр давхцаж болохгүй">
                <small style="color: #7f8c8d; font-size: 0.875rem; display: block; margin-top: 0.25rem;">Ангилалын нэр давхцаж болохгүй байх ёстой</small>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Тайлбар</label>
                <textarea name="description" rows="3"
                          style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">{{ old('description', $category->description) }}</textarea>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Эцэг ангилал (дэд цэс болгох)</label>
                <select name="parent_id" style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">
                    <option value="">Үндсэн ангилал</option>
                    @foreach($parentCategories as $parent)
                        <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                    @endforeach
                </select>
                <small style="color: #7f8c8d; font-size: 0.875rem; display: block; margin-top: 0.25rem;">Хэрэг дэд цэс биш бол хоосон үлдээнэ</small>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Эрэмбэ</label>
                <input type="number" name="order" value="{{ old('order', $category->order) }}"
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Дизайн загвар</label>
                <select name="template" id="template-select" style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">
                    <option value="default" {{ old('template', $category->template) == 'default' ? 'selected' : '' }}>Үндсэн (Default)</option>
                    <option value="sport" {{ old('template', $category->template) == 'sport' ? 'selected' : '' }}>Спорт (Sport)</option>
                    <option value="business" {{ old('template', $category->template) == 'business' ? 'selected' : '' }}>Бизнес (Business)</option>
                    <option value="magazine" {{ old('template', $category->template) == 'magazine' ? 'selected' : '' }}>Сэтгүүл (Magazine)</option>
                    <option value="grid" {{ old('template', $category->template) == 'grid' ? 'selected' : '' }}>Grid хэлбэр</option>
                    <option value="health" {{ old('template', $category->template) == 'health' ? 'selected' : '' }}>Эрүүл мэнд (Health)</option>
                      <option value="news" {{ old('template', $category->template) == 'news' ? 'selected' : '' }}>Мэдээ (News)</option>
                </select>
                <small style="color: #7f8c8d; font-size: 0.875rem; display: block; margin-top: 0.25rem;">Категорийн хуудасны харагдах байдал</small>
                
                <!-- Template Preview -->
                <div id="template-preview" style="margin-top: 1rem; padding: 1rem; background: #f8f9fa; border-radius: 6px; border: 2px solid #e0e0e0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem;">
                        <strong style="color: #2c3e50;">Загварын харагдах байдал:</strong>
                        <button type="button" onclick="openPreviewModal()" style="padding: 0.5rem 1rem; background: #3498db; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 0.875rem;">
                            🔍 Том харах
                        </button>
                    </div>
                    <div id="preview-content" style="background: white; padding: 1rem; border-radius: 4px; min-height: 200px;">
                        <!-- Preview content will be inserted here -->
                    </div>
                </div>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Өнгө</label>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <input type="color" name="color" value="{{ old('color', $category->color ?? '#bb1919') }}" 
                           style="width: 80px; height: 50px; border: 2px solid #e0e0e0; border-radius: 6px; cursor: pointer;">
                    <input type="text" id="color-text" value="{{ old('color', $category->color ?? '#bb1919') }}" 
                           style="flex: 1; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem; font-family: monospace;"
                           pattern="^#[0-9A-Fa-f]{6}$" maxlength="7">
                </div>
                <small style="color: #7f8c8d; font-size: 0.875rem; display: block; margin-top: 0.25rem;">Категорийн accent өнгө (жишээ: #bb1919)</small>
            </div>
            
            <script>
                // Color picker sync
                const colorPicker = document.querySelector('input[type="color"]');
                const colorText = document.getElementById('color-text');
                
                colorPicker.addEventListener('input', function() {
                    colorText.value = this.value;
                });
                
                colorText.addEventListener('input', function() {
                    if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
                        colorPicker.value = this.value;
                    }
                });
            </script>
            
            <script>
                const templateDescriptions = {
                    'default': {
                        title: 'Үндсэн загвар',
                        description: 'Энгийн grid хэлбэртэй, мэдээ бүр зураг, гарчиг, товч агуулга бүхий карт хэлбэртэй харагдана.',
                        features: ['3 багананы grid', 'Зураг дээд талд', 'Товч мета мэдээлэл'],
                        color: '#3498db',
                        layout: `
                            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
                                <div style="border: 2px solid #ddd; padding: 10px; border-radius: 4px;">
                                    <div style="background: #e0e0e0; height: 80px; margin-bottom: 8px; border-radius: 3px;"></div>
                                    <div style="height: 12px; background: #333; margin-bottom: 5px; border-radius: 2px;"></div>
                                    <div style="height: 8px; background: #999; width: 80%; border-radius: 2px;"></div>
                                </div>
                                <div style="border: 2px solid #ddd; padding: 10px; border-radius: 4px;">
                                    <div style="background: #e0e0e0; height: 80px; margin-bottom: 8px; border-radius: 3px;"></div>
                                    <div style="height: 12px; background: #333; margin-bottom: 5px; border-radius: 2px;"></div>
                                    <div style="height: 8px; background: #999; width: 80%; border-radius: 2px;"></div>
                                </div>
                                <div style="border: 2px solid #ddd; padding: 10px; border-radius: 4px;">
                                    <div style="background: #e0e0e0; height: 80px; margin-bottom: 8px; border-radius: 3px;"></div>
                                    <div style="height: 12px; background: #333; margin-bottom: 5px; border-radius: 2px;"></div>
                                    <div style="height: 8px; background: #999; width: 80%; border-radius: 2px;"></div>
                                </div>
                            </div>
                        `
                    },
                    'sport': {
                        title: 'Спорт загвар',
                        description: 'Gradient өнгөтэй header, карт хэлбэртэй дизайн, hover дээр хөдлөх анимаци бүхий загвар.',
                        features: ['Gradient header', '3 багананы grid', 'Hover анимаци', 'Дугуй булан'],
                        color: '#667eea',
                        layout: `
                            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; border-radius: 6px; margin-bottom: 10px;">
                                <div style="font-size: 18px; font-weight: bold;">СПОРТ</div>
                            </div>
                            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
                                <div style="border: 2px solid #667eea; padding: 10px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 80px; margin-bottom: 8px; border-radius: 6px;"></div>
                                    <div style="height: 12px; background: #667eea; margin-bottom: 5px; border-radius: 2px;"></div>
                                    <div style="height: 8px; background: #999; width: 80%; border-radius: 2px;"></div>
                                </div>
                                <div style="border: 2px solid #667eea; padding: 10px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 80px; margin-bottom: 8px; border-radius: 6px;"></div>
                                    <div style="height: 12px; background: #667eea; margin-bottom: 5px; border-radius: 2px;"></div>
                                    <div style="height: 8px; background: #999; width: 80%; border-radius: 2px;"></div>
                                </div>
                                <div style="border: 2px solid #667eea; padding: 10px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                                    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); height: 80px; margin-bottom: 8px; border-radius: 6px;"></div>
                                    <div style="height: 12px; background: #667eea; margin-bottom: 5px; border-radius: 2px;"></div>
                                    <div style="height: 8px; background: #999; width: 80%; border-radius: 2px;"></div>
                                </div>
                            </div>
                        `
                    },
                    'business': {
                        title: 'Бизнес загвар',
                        description: 'Албан ёсны, мэргэжлийн бизнес дизайн. 2 баганын том layout.',
                        features: ['2 багананы grid', 'Том зураг', 'Мэргэжлийн харагдац'],
                        color: '#16a085',
                        layout: `
                            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                                <div style="border: 2px solid #16a085; padding: 12px; border-radius: 4px;">
                                    <div style="background: #16a085; height: 120px; margin-bottom: 10px; border-radius: 3px;"></div>
                                    <div style="height: 14px; background: #333; margin-bottom: 6px; border-radius: 2px;"></div>
                                    <div style="height: 10px; background: #999; width: 90%; margin-bottom: 4px; border-radius: 2px;"></div>
                                    <div style="height: 10px; background: #999; width: 70%; border-radius: 2px;"></div>
                                </div>
                                <div style="border: 2px solid #16a085; padding: 12px; border-radius: 4px;">
                                    <div style="background: #16a085; height: 120px; margin-bottom: 10px; border-radius: 3px;"></div>
                                    <div style="height: 14px; background: #333; margin-bottom: 6px; border-radius: 2px;"></div>
                                    <div style="height: 10px; background: #999; width: 90%; margin-bottom: 4px; border-radius: 2px;"></div>
                                    <div style="height: 10px; background: #999; width: 70%; border-radius: 2px;"></div>
                                </div>
                            </div>
                        `
                    },
                    'magazine': {
                        title: 'Сэтгүүл загвар',
                        description: 'Сэтгүүл маягийн уран дизайн, том зураг, урт текст бүхий.',
                        features: ['Том featured мэдээ', 'Урт текст', 'Сэтгүүл маяг'],
                        color: '#e74c3c',
                        layout: `
                            <div style="border: 2px solid #e74c3c; padding: 15px; border-radius: 6px; margin-bottom: 10px;">
                                <div style="background: #e74c3c; height: 150px; margin-bottom: 12px; border-radius: 4px;"></div>
                                <div style="height: 16px; background: #333; margin-bottom: 8px; border-radius: 2px; width: 80%;"></div>
                                <div style="height: 10px; background: #999; margin-bottom: 4px; border-radius: 2px;"></div>
                                <div style="height: 10px; background: #999; margin-bottom: 4px; border-radius: 2px; width: 90%;"></div>
                                <div style="height: 10px; background: #999; border-radius: 2px; width: 70%;"></div>
                            </div>
                            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
                                <div style="border: 1px solid #ddd; padding: 8px; border-radius: 4px;">
                                    <div style="background: #e0e0e0; height: 60px; margin-bottom: 6px; border-radius: 3px;"></div>
                                    <div style="height: 10px; background: #333; border-radius: 2px;"></div>
                                </div>
                                <div style="border: 1px solid #ddd; padding: 8px; border-radius: 4px;">
                                    <div style="background: #e0e0e0; height: 60px; margin-bottom: 6px; border-radius: 3px;"></div>
                                    <div style="height: 10px; background: #333; border-radius: 2px;"></div>
                                </div>
                                <div style="border: 1px solid #ddd; padding: 8px; border-radius: 4px;">
                                    <div style="background: #e0e0e0; height: 60px; margin-bottom: 6px; border-radius: 3px;"></div>
                                    <div style="height: 10px; background: #333; border-radius: 2px;"></div>
                                </div>
                            </div>
                        `
                    },
                    'grid': {
                        title: 'Grid загвар',
                        description: 'Хялбар grid layout, зургийн галерей маяг.',
                        features: ['4 багананы grid', 'Зураг төвд', 'Компакт дизайн'],
                        color: '#9b59b6',
                        layout: `
                            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px;">
                                <div style="border: 1px solid #ddd; padding: 8px; border-radius: 4px;">
                                    <div style="background: #9b59b6; height: 70px; margin-bottom: 6px; border-radius: 3px;"></div>
                                    <div style="height: 10px; background: #333; margin-bottom: 4px; border-radius: 2px;"></div>
                                    <div style="height: 8px; background: #999; width: 60%; border-radius: 2px;"></div>
                                </div>
                                <div style="border: 1px solid #ddd; padding: 8px; border-radius: 4px;">
                                    <div style="background: #9b59b6; height: 70px; margin-bottom: 6px; border-radius: 3px;"></div>
                                    <div style="height: 10px; background: #333; margin-bottom: 4px; border-radius: 2px;"></div>
                                    <div style="height: 8px; background: #999; width: 60%; border-radius: 2px;"></div>
                                </div>
                                <div style="border: 1px solid #ddd; padding: 8px; border-radius: 4px;">
                                    <div style="background: #9b59b6; height: 70px; margin-bottom: 6px; border-radius: 3px;"></div>
                                    <div style="height: 10px; background: #333; margin-bottom: 4px; border-radius: 2px;"></div>
                                    <div style="height: 8px; background: #999; width: 60%; border-radius: 2px;"></div>
                                </div>
                                <div style="border: 1px solid #ddd; padding: 8px; border-radius: 4px;">
                                    <div style="background: #9b59b6; height: 70px; margin-bottom: 6px; border-radius: 3px;"></div>
                                    <div style="height: 10px; background: #333; margin-bottom: 4px; border-radius: 2px;"></div>
                                    <div style="height: 8px; background: #999; width: 60%; border-radius: 2px;"></div>
                                </div>
                            </div>
                        `
                    },
                    'health': {
                        title: 'Эрүүл мэнд загвар',
                        description: 'BBC Health стиль - том featured мэдээ, 3 багананы grid, эрүүл мэндийн сэдвүүдэд тохирсон.',
                        features: ['Том featured мэдээ', '3 багананы grid', 'Урт excerpt', 'BBC Health загвар'],
                        color: '#bb1919',
                        layout: `
                            <div style="border: 2px solid #bb1919; padding: 15px; border-radius: 4px; margin-bottom: 10px;">
                                <div style="background: linear-gradient(135deg, #bb1919 0%, #990000 100%); height: 120px; margin-bottom: 10px; border-radius: 3px;"></div>
                                <div style="display: inline-block; background: #bb1919; color: white; padding: 2px 6px; font-size: 10px; margin-bottom: 5px;">ОНЦЛОХ</div>
                                <div style="height: 16px; background: #333; margin-bottom: 8px; border-radius: 2px; width: 90%;"></div>
                                <div style="height: 10px; background: #666; margin-bottom: 3px; border-radius: 2px;"></div>
                                <div style="height: 10px; background: #666; border-radius: 2px; width: 70%;"></div>
                            </div>
                            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px;">
                                <div style="border: 1px solid #ddd; padding: 10px; border-radius: 4px;">
                                    <div style="background: #e5e5e5; height: 70px; margin-bottom: 8px; border-radius: 3px;"></div>
                                    <div style="height: 12px; background: #333; margin-bottom: 5px; border-radius: 2px;"></div>
                                    <div style="height: 8px; background: #999; width: 80%; border-radius: 2px;"></div>
                                </div>
                                <div style="border: 1px solid #ddd; padding: 10px; border-radius: 4px;">
                                    <div style="background: #e5e5e5; height: 70px; margin-bottom: 8px; border-radius: 3px;"></div>
                                    <div style="height: 12px; background: #333; margin-bottom: 5px; border-radius: 2px;"></div>
                                    <div style="height: 8px; background: #999; width: 80%; border-radius: 2px;"></div>
                                </div>
                                <div style="border: 1px solid #ddd; padding: 10px; border-radius: 4px;">
                                    <div style="background: #e5e5e5; height: 70px; margin-bottom: 8px; border-radius: 3px;"></div>
                                    <div style="height: 12px; background: #333; margin-bottom: 5px; border-radius: 2px;"></div>
                                    <div style="height: 8px; background: #999; width: 80%; border-radius: 2px;"></div>
                                </div>
                            </div>
                        `
                    },
                    'news': {
                        title: 'Мэдээ загвар',
                        description: 'BBC News стиль - ШУУД мэдээ, том featured зураг, 3 багананы grid бүтэц. Онцлох мэдээнүүдэд тохирсон.',
                        features: ['ШУУД мэдээ label', '3 багананы layout', 'Том featured зураг', '4 багананы grid доор'],
                        color: '#bb1919',
                        layout: `
                            <div style="display: grid; grid-template-columns: 1fr 2fr 1fr; gap: 10px; margin-bottom: 10px;">
                                <div style="border: 1px solid #ddd; padding: 8px; border-radius: 4px;">
                                    <div style="background: #bb1919; color: white; padding: 2px 6px; font-size: 9px; margin-bottom: 5px; width: fit-content; font-weight: bold;">● ШУУД</div>
                                    <div style="height: 10px; background: #333; margin-bottom: 4px; border-radius: 2px;"></div>
                                    <div style="height: 8px; background: #999; width: 80%; border-radius: 2px;"></div>
                                </div>
                                <div style="border: 1px solid #ddd; padding: 8px; border-radius: 4px;">
                                    <div style="background: #e0e0e0; height: 100px; margin-bottom: 6px; border-radius: 3px;"></div>
                                    <div style="height: 12px; background: #333; margin-bottom: 4px; border-radius: 2px;"></div>
                                    <div style="height: 8px; background: #999; width: 90%; border-radius: 2px;"></div>
                                </div>
                                <div style="border: 1px solid #ddd; padding: 8px; border-radius: 4px;">
                                    <div style="background: #e5e5e5; height: 30px; margin-bottom: 4px; border-radius: 3px;"></div>
                                    <div style="height: 8px; background: #333; margin-bottom: 3px; border-radius: 2px;"></div>
                                    <div style="height: 6px; background: #999; width: 70%; border-radius: 2px;"></div>
                                </div>
                            </div>
                            <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; border-top: 1px solid #e0e0e0; padding-top: 10px;">
                                <div style="border: 1px solid #ddd; padding: 6px; border-radius: 4px;">
                                    <div style="background: #e0e0e0; height: 50px; margin-bottom: 4px; border-radius: 3px;"></div>
                                    <div style="height: 8px; background: #333; border-radius: 2px;"></div>
                                </div>
                                <div style="border: 1px solid #ddd; padding: 6px; border-radius: 4px;">
                                    <div style="background: #e0e0e0; height: 50px; margin-bottom: 4px; border-radius: 3px;"></div>
                                    <div style="height: 8px; background: #333; border-radius: 2px;"></div>
                                </div>
                                <div style="border: 1px solid #ddd; padding: 6px; border-radius: 4px;">
                                    <div style="background: #e0e0e0; height: 50px; margin-bottom: 4px; border-radius: 3px;"></div>
                                    <div style="height: 8px; background: #333; border-radius: 2px;"></div>
                                </div>
                                <div style="border: 1px solid #ddd; padding: 6px; border-radius: 4px;">
                                    <div style="background: #e0e0e0; height: 50px; margin-bottom: 4px; border-radius: 3px;"></div>
                                    <div style="height: 8px; background: #333; border-radius: 2px;"></div>
                                </div>
                            </div>
                        `
                    }
                };
                
                function updatePreview() {
                    const select = document.getElementById('template-select');
                    const selectedTemplate = select.value;
                    const previewContent = document.getElementById('preview-content');
                    const template = templateDescriptions[selectedTemplate];
                    
                    previewContent.innerHTML = `
                        <div style="margin-bottom: 15px;">
                            <h3 style="color: ${template.color}; margin-bottom: 8px; font-size: 1.1rem;">${template.title}</h3>
                            <p style="color: #555; font-size: 0.9rem; line-height: 1.5; margin-bottom: 10px;">${template.description}</p>
                            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                ${template.features.map(f => `<span style="background: ${template.color}; color: white; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem;">${f}</span>`).join('')}
                            </div>
                        </div>
                        <div style="border: 2px solid #e0e0e0; border-radius: 6px; padding: 15px; background: #fafafa;">
                            <div style="font-size: 0.75rem; color: #999; margin-bottom: 10px; text-align: center;">ЗАГВАРЫН ЖИШЭЭ</div>
                            ${template.layout}
                        </div>
                    `;
                }
                
                function openPreviewModal() {
                    const select = document.getElementById('template-select');
                    const selectedTemplate = select.value;
                    const template = templateDescriptions[selectedTemplate];
                    
                    const modal = window.open('', 'Template Preview', 'width=1000,height=700');
                    modal.document.write(`
                        <html>
                        <head>
                            <title>${template.title} - Preview</title>
                            <style>
                                body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; padding: 30px; background: #f5f5f5; }
                                .container { max-width: 900px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
                                h1 { color: ${template.color}; margin-bottom: 15px; }
                                .description { color: #555; line-height: 1.6; margin-bottom: 20px; }
                                .features { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 30px; }
                                .feature { background: ${template.color}; color: white; padding: 8px 15px; border-radius: 20px; font-size: 0.9rem; }
                                .preview { border: 3px solid #e0e0e0; border-radius: 8px; padding: 30px; background: #fafafa; transform: scale(1.5); transform-origin: top left; }
                            </style>
                        </head>
                        <body>
                            <div class="container">
                                <h1>${template.title}</h1>
                                <p class="description">${template.description}</p>
                                <div class="features">
                                    ${template.features.map(f => `<span class="feature">${f}</span>`).join('')}
                                </div>
                                <div class="preview">
                                    ${template.layout}
                                </div>
                            </div>
                        </body>
                        </html>
                    `);
                }
                
                // Initialize preview on page load
                document.addEventListener('DOMContentLoaded', function() {
                    updatePreview();
                    document.getElementById('template-select').addEventListener('change', updatePreview);
                });
            </script>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                           style="width: 20px; height: 20px; margin-right: 0.5rem;">
                    <span style="color: #2c3e50; font-weight: 500;">Идэвхтэй</span>
                </label>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" 
                        style="padding: 0.875rem 2rem; background: #3498db; color: white; border: none; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer;">
                    Шинэчлэх
                </button>
                <a href="{{ route('admin.categories.index') }}" 
                   style="padding: 0.875rem 2rem; background: #95a5a6; color: white; text-decoration: none; border-radius: 6px; font-size: 1rem; font-weight: 600; display: inline-block;">
                    Цуцлах
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
