@extends('admin.layout')

@section('title', 'Мэдээ засах - Админ Хэсэг')

@push('styles')
<script src="https://cdn.tiny.cloud/1/zl0n6rd6p9js00jaej192fcm0fyxzmyc5vwes5fhpjk3fh0q/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
@endpush

@section('content')
<div>
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.articles.index') }}" style="color: #3498db; text-decoration: none;">← Буцах</a>
        <h1 style="font-size: 2rem; color: #2c3e50; margin-top: 1rem;">Мэдээ засах</h1>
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
    
    <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Гарчиг *</label>
                <input type="text" name="title" value="{{ old('title', $article->title) }}" required
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Товч агуулга *</label>
                <textarea name="excerpt" rows="3" required
                          style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">{{ old('excerpt', $article->excerpt) }}</textarea>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Дэлгэрэнгүй агуулга *</label>
                <textarea name="content" rows="10" required
                          style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">{{ old('content', $article->content) }}</textarea>
            </div>
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Ангилал *</label>
                    <select name="parent_category_id" id="parent_category" required onchange="loadChildCategories(this.value)"
                            style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">
                        <option value="">-- Ангилал сонгох --</option>
                        @foreach($parentCategories as $category)
                            <option value="{{ $category->id }}" data-children="{{ $category->children->toJson() }}" {{ old('parent_category_id', $selectedParentId) == $category->id ? 'selected' : '' }}>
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
                @if($article->featured_image)
                    <div style="margin-bottom: 0.5rem;">
                        <img src="{{ asset('storage/' . $article->featured_image) }}" alt="Current image" style="max-width: 200px; max-height: 200px; border-radius: 4px; border: 1px solid #e0e0e0;">
                        <p style="font-size: 0.875rem; color: #7f8c8d; margin-top: 0.25rem;">Одоогийн зураг</p>
                    </div>
                @endif
                <input type="file" name="featured_image" accept="image/*"
                       style="width: 100%; padding: 0.75rem; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 1rem;">
                <small style="color: #7f8c8d; font-size: 0.875rem;">Шинэ зураг сонговол хуучных оронд орно. Хамгийн их 2MB</small>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Таг</label>
                <select name="tags[]" id="tags-select" multiple>
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', $article->tags->pluck('id')->toArray())) ? 'selected' : '' }}>
                            {{ $tag->name }}
                        </option>
                    @endforeach
                </select>
                <small style="color: #7f8c8d; font-size: 0.875rem;">Олон таг сонгох боломжтой</small>
            </div>
            
            <div style="display: flex; gap: 2rem; margin-bottom: 1.5rem;">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', $article->is_published) ? 'checked' : '' }}
                           style="width: 20px; height: 20px; margin-right: 0.5rem;">
                    <span style="color: #2c3e50; font-weight: 500;">Нийтлэх</span>
                </label>
                
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $article->is_featured) ? 'checked' : '' }}
                           style="width: 20px; height: 20px; margin-right: 0.5rem;">
                    <span style="color: #2c3e50; font-weight: 500;">Онцлох мэдээ</span>
                </label>
            </div>
            
            <div style="padding: 1rem; background: #f8f9fa; border-radius: 6px; margin-bottom: 1.5rem;">
                <div style="font-size: 0.875rem; color: #7f8c8d;">
                    <p style="margin: 0.25rem 0;"><strong>Үзсэн:</strong> {{ $article->views }} удаа</p>
                    <p style="margin: 0.25rem 0;"><strong>Үүсгэсэн:</strong> {{ $article->created_at->format('Y-m-d H:i') }}</p>
                    <p style="margin: 0.25rem 0;"><strong>Шинэчилсэн:</strong> {{ $article->updated_at->format('Y-m-d H:i') }}</p>
                    @if($article->published_at)
                        <p style="margin: 0.25rem 0;"><strong>Нийтэлсэн:</strong> {{ $article->published_at->format('Y-m-d H:i') }}</p>
                    @endif
                </div>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" 
                        style="padding: 0.875rem 2rem; background: #3498db; color: white; border: none; border-radius: 6px; font-size: 1rem; font-weight: 600; cursor: pointer;">
                    Шинэчлэх
                </button>
                <a href="{{ route('admin.articles.index') }}" 
                   style="padding: 0.875rem 2rem; background: #95a5a6; color: white; text-decoration: none; border-radius: 6px; font-size: 1rem; font-weight: 600; display: inline-block;">
                    Цуцлах
                </a>
                <a href="{{ route('article.show', $article->slug) }}" target="_blank"
                   style="padding: 0.875rem 2rem; background: #6c757d; color: white; text-decoration: none; border-radius: 6px; font-size: 1rem; font-weight: 600; display: inline-block; margin-left: auto;">
                    Үзэх
                </a>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    function loadChildCategories(parentId) {
        const childSelect = document.getElementById('child_category');
        const selectedChildId = {{ $selectedChildId ?? 'null' }};
        
        childSelect.innerHTML = '<option value="">-- Дэд ангилал сонгох (заавал биш) --</option>';
        
        if (!parentId) return;
        
        const parentOption = document.querySelector(`#parent_category option[value="${parentId}"]`);
        if (!parentOption) return;
        
        const children = JSON.parse(parentOption.dataset.children || '[]');
        
        children.forEach(child => {
            const option = document.createElement('option');
            option.value = child.id;
            option.textContent = child.name;
            if (selectedChildId && child.id === selectedChildId) {
                option.selected = true;
            }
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
        plugins: [
            'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
            'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
            'insertdatetime', 'media', 'table', 'help', 'wordcount'
        ],
        toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | removeformat | help',
        content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; font-size: 14px }'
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
