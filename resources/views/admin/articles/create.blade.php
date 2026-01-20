@extends('admin.layout')

@section('title', 'Шинэ мэдээ нэмэх - Админ Хэсэг')

@push('styles')
<script src="https://cdn.tiny.cloud/1/lhb6b3e9nobs7la43cr3swbnpo73ghkw018pi5xo2itp0p9e/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>
@endpush

@section('content')
<div>
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.articles.index') }}" style="color: #3498db; text-decoration: none;">← Буцах</a>
        <h1 style="font-size: 2rem; color: #2c3e50; margin-top: 1rem;">Шинэ мэдээ нэмэх</h1>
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
    
    <form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Гарчиг *</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Товч агуулга *</label>
                <textarea name="excerpt" rows="3" required
                          style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">{{ old('excerpt') }}</textarea>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Дэлгэрэнгүй агуулга *</label>
                <textarea name="content" rows="10" required
                          style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">{{ old('content') }}</textarea>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Ангилал *</label>
                    <select name="parent_category_id" id="parent_category" required onchange="loadChildCategories(this.value)"
                            style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">
                        <option value="">-- Ангилал сонгох --</option>
                        @foreach($parentCategories as $category)
                            <option value="{{ $category->id }}" data-children="{{ $category->children->toJson() }}" {{ old('parent_category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Дэд ангилал</label>
                    <select name="category_id" id="child_category"
                            style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">
                        <option value="">-- Дэд ангилал сонгох (заавал биш) --</option>
                    </select>
                    <small style="color: #7f8c8d; font-size: 0.875rem;">Дэд ангилал сонгоогүй бол үндсэн ангилалд хадгалагдана</small>
                </div>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Зураг</label>
                <input type="file" name="featured_image" accept="image/*"
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">
                <small style="color: #7f8c8d; font-size: 0.875rem;">Хамгийн их 2MB. JPG, PNG, GIF, WEBP формат</small>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Таг</label>
                <select name="tags[]" id="tags-select" multiple>
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', [])) ? 'selected' : '' }}>
                            {{ $tag->name }}
                        </option>
                    @endforeach
                </select>
                <small style="color: #7f8c8d; font-size: 0.875rem;">Олон таг сонгох боломжтой</small>
            </div>
            
            <div style="display: flex; gap: 2rem; margin-bottom: 1.5rem;">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published') ? 'checked' : '' }}
                           style="width: 20px; height: 20px; margin-right: 0.5rem;">
                    <span style="color: #2c3e50; font-weight: 500;">Нийтлэх</span>
                </label>
                
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                           style="width: 20px; height: 20px; margin-right: 0.5rem;">
                    <span style="color: #2c3e50; font-weight: 500;">Онцлох мэдээ</span>
                </label>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" 
                        style="padding: 0.875rem 2rem; background: #27ae60; color: white; border: none; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer;">
                    Хадгалах
                </button>
                <a href="{{ route('admin.articles.index') }}" 
                   style="padding: 0.875rem 2rem; background: #95a5a6; color: white; text-decoration: none; border-radius: 6px; font-size: 1rem; font-weight: 600; display: inline-block;">
                    Цуцлах
                </a>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function loadChildCategories(parentId) {
        const childSelect = document.getElementById('child_category');
        childSelect.innerHTML = '<option value="">-- Дэд ангилал сонгох (заавал биш) --</option>';
        
        if (!parentId) return;
        
        const parentOption = document.querySelector(`#parent_category option[value="${parentId}"]`);
        if (!parentOption) return;
        
        const children = JSON.parse(parentOption.dataset.children || '[]');
        
        children.forEach(child => {
            const option = document.createElement('option');
            option.value = child.id;
            option.textContent = child.name;
            childSelect.appendChild(option);
        });
    }
    
    // Load children on page load if parent is selected
    document.addEventListener('DOMContentLoaded', function() {
        const parentSelect = document.getElementById('parent_category');
        if (parentSelect.value) {
            loadChildCategories(parentSelect.value);
        }
    });
    
    tinymce.init({
        selector: 'textarea[name="content"]',
        height: 500,
        menubar: true,
        branding: false,
        promotion: false,
        plugins: [
            'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'image', 'link', 'lists', 'media', 
            'searchreplace', 'table', 'visualblocks', 'wordcount', 'code', 'fullscreen', 'preview',
            'insertdatetime', 'pagebreak', 'nonbreaking', 'directionality', 'visualchars'
        ],
        toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | blockquote hr pagebreak | link image media table | subscript superscript | charmap emoticons | insertdatetime | code fullscreen preview | removeformat',
        block_formats: 'Paragraph=p; Heading 1=h1; Heading 2=h2; Heading 3=h3; Heading 4=h4; Preformatted=pre',
        font_size_formats: '8pt 10pt 12pt 14pt 16pt 18pt 24pt 36pt 48pt',
        color_cols: 5,
        custom_colors: false,
        color_map: [
            '#e31e24', 'News Red',
            '#2c3e50', 'Dark Blue',
            '#3498db', 'Light Blue',
            '#27ae60', 'Green',
            '#f39c12', 'Orange',
            '#e74c3c', 'Red',
            '#9b59b6', 'Purple',
            '#34495e', 'Dark Gray',
            '#95a5a6', 'Gray',
            '#000000', 'Black',
            '#ffffff', 'White'
        ],
        image_caption: true,
        image_advtab: true,
        content_style: `
            body { 
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; 
                font-size: 14px; 
                line-height: 1.6;
            }
            blockquote {
                position: relative;
                margin: 2rem 0;
                padding: 2rem 3rem;
                background: #f8f9fa;
                border-left: 4px solid #3498db;
                font-size: 1.1em;
                line-height: 1.8;
                font-style: italic;
                color: #2c3e50;
            }
            blockquote:before {
                content: '"';
                font-size: 4em;
                position: absolute;
                left: 10px;
                top: -10px;
                color: #3498db;
                font-family: Georgia, serif;
                opacity: 0.3;
            }
            blockquote:after {
                content: '"';
                font-size: 4em;
                position: absolute;
                right: 10px;
                bottom: -40px;
                color: #3498db;
                font-family: Georgia, serif;
                opacity: 0.3;
            }
            hr {
                border: none;
                border-top: 2px solid #e0e0e0;
                margin: 2rem 0;
            }
            img {
                max-width: 100%;
                height: auto;
                display: block;
                margin: 1.5rem auto;
            }
            figure {
                margin: 2rem 0;
                text-align: center;
            }
            figure img {
                margin-bottom: 0.5rem;
            }
            figcaption {
                font-size: 0.9em;
                color: #666;
                font-style: italic;
                margin-top: 0.5rem;
            }
        `
    });
    
    // Initialize Choices.js for tags
    const tagsSelect = document.getElementById('tags-select');
    if (tagsSelect) {
        new Choices(tagsSelect, {
            removeItemButton: true,
            searchEnabled: true,
            searchPlaceholderValue: 'Таг хайх...',
            noResultsText: 'Илэрц олдсонгүй',
            noChoicesText: 'Сонголт байхгүй',
            itemSelectText: 'Сонгох',
            placeholderValue: 'Таг сонгох...',
            maxItemCount: -1,
            classNames: {
                containerOuter: 'choices',
                containerInner: 'choices__inner',
                input: 'choices__input',
                inputCloned: 'choices__input--cloned',
                list: 'choices__list',
                listItems: 'choices__list--multiple',
                listSingle: 'choices__list--single',
                listDropdown: 'choices__list--dropdown',
                item: 'choices__item',
                itemSelectable: 'choices__item--selectable',
                itemDisabled: 'choices__item--disabled',
                itemChoice: 'choices__item--choice',
                placeholder: 'choices__placeholder',
                group: 'choices__group',
                groupHeading: 'choices__heading',
                button: 'choices__button',
                activeState: 'is-active',
                focusState: 'is-focused',
                openState: 'is-open',
                disabledState: 'is-disabled',
                highlightedState: 'is-highlighted',
                selectedState: 'is-selected',
                flippedState: 'is-flipped',
                loadingState: 'is-loading',
            },
        });
    }
</script>
@endpush
@endsection
