@extends('admin.layout')

@section('title', 'Мэдээ - Админ Хэсэг')

@section('content')
<div>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; color: #2c3e50; margin: 0;">Мэдээний жагсаалт</h1>
        @if(Auth::user()->hasPermission('add_articles'))
        <a href="{{ route('admin.articles.create') }}" style="padding: 0.75rem 1.5rem; background: #27ae60; color: white; text-decoration: none; border-radius: 4px;">
            + Шинэ мэдээ нэмэх
        </a>
        @endif
    </div>
    
    <!-- Search and Filter Form -->
    <form method="GET" action="{{ route('admin.articles.index') }}" style="background: white; padding: 1.5rem; border-radius: 8px; margin-bottom: 2rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <!-- First Row -->
        <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Хайлт</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Гарчиг, агуулгаар хайх..."
                       style="width: 100%; padding: 0.75rem; border: 1px solid #dee2e6; border-radius: 4px; font-size: 0.95rem;">
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Үндсэн ангилал</label>
                <select name="parent_category" id="parent-category" style="width: 100%; padding: 0.75rem; border: 1px solid #dee2e6; border-radius: 4px; font-size: 0.95rem;">
                    <option value="">Бүгд</option>
                    @foreach($parentCategories as $parent)
                        <option value="{{ $parent->id }}" {{ request('parent_category') == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Дэд ангилал</label>
                <select name="category" id="sub-category" style="width: 100%; padding: 0.75rem; border: 1px solid #dee2e6; border-radius: 4px; font-size: 0.95rem;">
                    <option value="">Бүгд</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" 
                                data-parent="{{ $category->parent_id }}"
                                {{ request('category') == $category->id ? 'selected' : '' }}
                                style="{{ $category->parent_id ? '' : 'display: none;' }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Төлөв</label>
                <select name="status" style="width: 100%; padding: 0.75rem; border: 1px solid #dee2e6; border-radius: 4px; font-size: 0.95rem;">
                    <option value="">Бүгд</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Нийтлэгдсэн</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Ноорог</option>
                </select>
            </div>
        </div>
        
        <!-- Second Row -->
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr auto; gap: 1rem; align-items: end;">
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Эхлэх огноо</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" 
                       style="width: 100%; padding: 0.75rem; border: 1px solid #dee2e6; border-radius: 4px; font-size: 0.95rem;">
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Дуусах огноо</label>
                <input type="date" name="end_date" value="{{ request('end_date') }}" 
                       style="width: 100%; padding: 0.75rem; border: 1px solid #dee2e6; border-radius: 4px; font-size: 0.95rem;">
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Зохиогч</label>
                <select name="author" style="width: 100%; padding: 0.75rem; border: 1px solid #dee2e6; border-radius: 4px; font-size: 0.95rem;">
                    <option value="">Бүгд</option>
                    @foreach($authors as $author)
                        <option value="{{ $author->id }}" {{ request('author') == $author->id ? 'selected' : '' }}>
                            {{ $author->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display: block; margin-bottom: 0.5rem; color: #2c3e50; font-weight: 500;">Таг</label>
                <select name="tags[]" id="tags-filter" multiple style="width: 100%; padding: 0.75rem; border: 1px solid #dee2e6; border-radius: 4px; font-size: 0.95rem;">
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}" {{ in_array($tag->id, request('tags', [])) ? 'selected' : '' }}>
                            {{ $tag->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" style="padding: 0.75rem 1.5rem; background: #3498db; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 500;">
                    Хайх
                </button>
                @if(request()->hasAny(['search', 'parent_category', 'category', 'status', 'start_date', 'end_date', 'author', 'tags']))
                <a href="{{ route('admin.articles.index') }}" style="padding: 0.75rem 1rem; background: #95a5a6; color: white; text-decoration: none; border-radius: 4px; font-weight: 500; display: inline-block;">
                    Цэвэрлэх
                </a>
                @endif
            </div>
        </div>
    </form>
    
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const parentCategory = document.getElementById('parent-category');
            const subCategory = document.getElementById('sub-category');
            
            function filterSubCategories() {
                const parentId = parentCategory.value;
                const options = subCategory.querySelectorAll('option');
                
                options.forEach(option => {
                    if (option.value === '') {
                        option.style.display = 'block';
                        return;
                    }
                    
                    const optionParentId = option.getAttribute('data-parent');
                    
                    if (!parentId || optionParentId === parentId) {
                        option.style.display = 'block';
                    } else {
                        option.style.display = 'none';
                        if (option.selected) {
                            subCategory.value = '';
                        }
                    }
                });
            }
            
            parentCategory.addEventListener('change', filterSubCategories);
            filterSubCategories();
            
            // Initialize Choices.js for tags
            const tagsFilter = document.getElementById('tags-filter');
            if (tagsFilter) {
                new Choices(tagsFilter, {
                    removeItemButton: true,
                    searchEnabled: true,
                    searchPlaceholderValue: 'Таг хайх...',
                    noResultsText: 'Илэрц олдсонгүй',
                    noChoicesText: 'Сонголт байхгүй',
                    itemSelectText: 'Сонгох',
                    placeholderValue: 'Таг сонгох...',
                    maxItemCount: -1,
                });
            }
        });
    </script>
    @endpush
    
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; background: white;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #dee2e6;">
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">
                        <a href="{{ route('admin.articles.index', array_merge(request()->except(['sort', 'direction']), ['sort' => 'title', 'direction' => request('sort') == 'title' && request('direction') == 'asc' ? 'desc' : 'asc'])) }}" 
                           style="text-decoration: none; color: #2c3e50; display: flex; align-items: center; gap: 0.5rem;">
                            Гарчиг
                            @if(request('sort') == 'title')
                                <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }}" style="font-size: 0.75rem; color: #3498db;"></i>
                            @else
                                <i class="fas fa-sort" style="font-size: 0.75rem; color: #95a5a6;"></i>
                            @endif
                        </a>
                    </th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">Үндсэн ангилал</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">Дэд ангилал</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">
                        <a href="{{ route('admin.articles.index', array_merge(request()->except(['sort', 'direction']), ['sort' => 'author', 'direction' => request('sort') == 'author' && request('direction') == 'asc' ? 'desc' : 'asc'])) }}" 
                           style="text-decoration: none; color: #2c3e50; display: flex; align-items: center; gap: 0.5rem;">
                            Зохиогч
                            @if(request('sort') == 'author')
                                <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }}" style="font-size: 0.75rem; color: #3498db;"></i>
                            @else
                                <i class="fas fa-sort" style="font-size: 0.75rem; color: #95a5a6;"></i>
                            @endif
                        </a>
                    </th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600; color: #2c3e50;">Таг</th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: #2c3e50;">
                        <a href="{{ route('admin.articles.index', array_merge(request()->except(['sort', 'direction']), ['sort' => 'views', 'direction' => request('sort') == 'views' && request('direction') == 'asc' ? 'desc' : 'asc'])) }}" 
                           style="text-decoration: none; color: #2c3e50; display: inline-flex; align-items: center; gap: 0.5rem;">
                            Үзсэн тоо
                            @if(request('sort') == 'views')
                                <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }}" style="font-size: 0.75rem; color: #3498db;"></i>
                            @else
                                <i class="fas fa-sort" style="font-size: 0.75rem; color: #95a5a6;"></i>
                            @endif
                        </a>
                    </th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: #2c3e50;">
                        <a href="{{ route('admin.articles.index', array_merge(request()->except(['sort', 'direction']), ['sort' => 'status', 'direction' => request('sort') == 'status' && request('direction') == 'asc' ? 'desc' : 'asc'])) }}" 
                           style="text-decoration: none; color: #2c3e50; display: inline-flex; align-items: center; gap: 0.5rem;">
                            Төлөв
                            @if(request('sort') == 'status')
                                <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }}" style="font-size: 0.75rem; color: #3498db;"></i>
                            @else
                                <i class="fas fa-sort" style="font-size: 0.75rem; color: #95a5a6;"></i>
                            @endif
                        </a>
                    </th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: #2c3e50;">
                        <a href="{{ route('admin.articles.index', array_merge(request()->except(['sort', 'direction']), ['sort' => 'featured', 'direction' => request('sort') == 'featured' && request('direction') == 'asc' ? 'desc' : 'asc'])) }}" 
                           style="text-decoration: none; color: #2c3e50; display: inline-flex; align-items: center; gap: 0.5rem;">
                            Онцлох
                            @if(request('sort') == 'featured')
                                <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }}" style="font-size: 0.75rem; color: #3498db;"></i>
                            @else
                                <i class="fas fa-sort" style="font-size: 0.75rem; color: #95a5a6;"></i>
                            @endif
                        </a>
                    </th>
                    <th style="padding: 1rem; text-align: center; font-weight: 600; color: #2c3e50;">Үйлдэл</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $article)
                <tr style="border-bottom: 1px solid #dee2e6;">
                    <td style="padding: 1rem;">
                        <div style="font-weight: 500; color: #2c3e50; margin-bottom: 0.25rem;">{{ Str::limit($article->title, 50) }}</div>
                        <div style="font-size: 0.875rem; color: #7f8c8d;">{{ $article->created_at->format('Y-m-d H:i') }}</div>
                    </td>
                    <td style="padding: 1rem;">
                        @if($article->category && $article->category->parent_id)
                            <span style="padding: 0.25rem 0.75rem; background: #e8eaf6; color: #3f51b5; border-radius: 12px; font-size: 0.875rem;">
                                {{ $article->category->parent->name ?? '' }}
                            </span>
                        @elseif($article->category && !$article->category->parent_id)
                            <span style="padding: 0.25rem 0.75rem; background: #e8eaf6; color: #3f51b5; border-radius: 12px; font-size: 0.875rem;">
                                {{ $article->category->name }}
                            </span>
                        @else
                            <span style="color: #bdbdbd; font-size: 0.875rem;">—</span>
                        @endif
                    </td>
                    <td style="padding: 1rem;">
                        @if($article->category && $article->category->parent_id)
                            <span style="padding: 0.25rem 0.75rem; background: #e3f2fd; color: #1976d2; border-radius: 12px; font-size: 0.875rem;">
                                {{ $article->category->name }}
                            </span>
                        @else
                            <span style="color: #bdbdbd; font-size: 0.875rem;">—</span>
                        @endif
                    </td>
                    <td style="padding: 1rem;">
                        @if($article->author)
                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                            @if($article->author->avatar)
                                <img src="{{ asset('storage/' . $article->author->avatar) }}" 
                                     alt="{{ $article->author->name }}"
                                     style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover; border: 2px solid #e0e0e0;">
                            @else
                                <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 0.875rem;">
                                    {{ strtoupper(substr($article->author->name, 0, 1)) }}
                                </div>
                            @endif
                            <span style="color: #2c3e50; font-weight: 500;">{{ $article->author->name }}</span>
                        </div>
                        @else
                            <span style="color: #bdbdbd; font-size: 0.875rem;">Тодорхойгүй</span>
                        @endif
                    </td>
                    <td style="padding: 1rem;">
                        @if($article->tags->count() > 0)
                            <div style="display: flex; flex-wrap: wrap; gap: 0.25rem;">
                                @foreach($article->tags->take(3) as $tag)
                                    <a href="{{ route('tag.show', $tag->slug) }}" target="_blank"
                                       style="padding: 0.25rem 0.5rem; background: #f3e5f5; color: #7b1fa2; border-radius: 8px; font-size: 0.75rem; text-decoration: none; transition: all 0.2s;"
                                       onmouseover="this.style.background='#7b1fa2'; this.style.color='white'"
                                       onmouseout="this.style.background='#f3e5f5'; this.style.color='#7b1fa2'">
                                        #{{ $tag->name }}
                                    </a>
                                @endforeach
                                @if($article->tags->count() > 3)
                                    <span style="padding: 0.25rem 0.5rem; background: #f5f5f5; color: #9e9e9e; border-radius: 8px; font-size: 0.75rem;">+{{ $article->tags->count() - 3 }}</span>
                                @endif
                            </div>
                        @else
                            <span style="color: #bdbdbd; font-size: 0.875rem;">—</span>
                        @endif
                    </td>
                    <td style="padding: 1rem; text-align: center;">
                        <span style="display: inline-flex; align-items: center; gap: 0.25rem; padding: 0.25rem 0.75rem; background: #e8f5e9; color: #2e7d32; border-radius: 12px; font-size: 0.875rem; font-weight: 500;">
                            <i class="fas fa-eye" style="font-size: 0.75rem;"></i>
                            {{ number_format($article->views) }}
                        </span>
                    </td>
                    <td style="padding: 1rem; text-align: center;">
                        @if($article->is_published)
                            <span style="padding: 0.25rem 0.75rem; background: #d4edda; color: #155724; border-radius: 12px; font-size: 0.875rem;">Нийтлэгдсэн</span>
                        @else
                            <span style="padding: 0.25rem 0.75rem; background: #fff3cd; color: #856404; border-radius: 12px; font-size: 0.875rem;">Ноорог</span>
                        @endif
                    </td>
                    <td style="padding: 1rem; text-align: center;">
                        @if($article->is_featured)
                            <span style="color: #f39c12; font-size: 1.25rem;">⭐</span>
                        @else
                            <span style="color: #dee2e6; font-size: 1.25rem;">☆</span>
                        @endif
                    </td>
                    <td style="padding: 1rem; text-align: center;">
                        <div style="display: flex; gap: 0.5rem; justify-content: center;">
                            <a href="{{ route('article.show', $article->slug) }}" target="_blank" 
                               style="padding: 0.5rem 0.75rem; background: #6c757d; color: white; text-decoration: none; border-radius: 4px; font-size: 0.875rem;">
                                Үзэх
                            </a>
                            @if(Auth::user()->hasPermission('edit_articles'))
                            <a href="{{ route('admin.articles.edit', $article->id) }}" 
                               style="padding: 0.5rem 0.75rem; background: #3498db; color: white; text-decoration: none; border-radius: 4px; font-size: 0.875rem;">
                                Засах
                            </a>
                            @endif
                            @if(Auth::user()->hasPermission('delete_articles'))
                            <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" 
                                  onsubmit="return confirm('Энэ мэдээг устгахдаа итгэлтэй байна уу?');" 
                                  style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        style="padding: 0.5rem 0.75rem; background: #e74c3c; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 0.875rem;">
                                    Устгах
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="padding: 2rem; text-align: center; color: #7f8c8d;">
                        @if(request()->hasAny(['search', 'category', 'status']))
                            Хайлтын илэрц олдсонгүй. Өөр утгаар хайна уу.
                        @else
                            Мэдээ олдсонгүй. Эхний мэдээгээ нэмнэ үү!
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Custom Pagination -->
    @if($articles->hasPages())
    <div style="margin-top: 2rem; display: flex; justify-content: space-between; align-items: center;">
        <div style="color: #7f8c8d; font-size: 0.875rem;">
            Нийт {{ $articles->total() }} мэдээнээс {{ $articles->firstItem() }}-{{ $articles->lastItem() }}
        </div>
        <div style="display: flex; gap: 0.5rem;">
            {{-- Previous Page Link --}}
            @if ($articles->onFirstPage())
                <span style="padding: 0.5rem 0.75rem; background: #ecf0f1; color: #95a5a6; border-radius: 4px; font-size: 0.875rem; cursor: not-allowed;">
                    ← Өмнөх
                </span>
            @else
                <a href="{{ $articles->previousPageUrl() }}" style="padding: 0.5rem 0.75rem; background: #3498db; color: white; text-decoration: none; border-radius: 4px; font-size: 0.875rem; transition: background 0.2s;">
                    ← Өмнөх
                </a>
            @endif

            {{-- Pagination Elements --}}
            @foreach(range(1, $articles->lastPage()) as $page)
                @if($page == $articles->currentPage())
                    <span style="padding: 0.5rem 0.75rem; background: #2c3e50; color: white; border-radius: 4px; font-size: 0.875rem; font-weight: 600; min-width: 2.5rem; text-align: center;">
                        {{ $page }}
                    </span>
                @elseif($page == 1 || $page == $articles->lastPage() || ($page >= $articles->currentPage() - 2 && $page <= $articles->currentPage() + 2))
                    <a href="{{ $articles->url($page) }}" style="padding: 0.5rem 0.75rem; background: white; color: #2c3e50; text-decoration: none; border: 1px solid #dee2e6; border-radius: 4px; font-size: 0.875rem; min-width: 2.5rem; text-align: center; transition: all 0.2s;">
                        {{ $page }}
                    </a>
                @elseif($page == $articles->currentPage() - 3 || $page == $articles->currentPage() + 3)
                    <span style="padding: 0.5rem 0.75rem; color: #7f8c8d; font-size: 0.875rem;">
                        ...
                    </span>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($articles->hasMorePages())
                <a href="{{ $articles->nextPageUrl() }}" style="padding: 0.5rem 0.75rem; background: #3498db; color: white; text-decoration: none; border-radius: 4px; font-size: 0.875rem; transition: background 0.2s;">
                    Дараах →
                </a>
            @else
                <span style="padding: 0.5rem 0.75rem; background: #ecf0f1; color: #95a5a6; border-radius: 4px; font-size: 0.875rem; cursor: not-allowed;">
                    Дараах →
                </span>
            @endif
        </div>
    </div>
    @endif
</div>

@push('styles')
<style>
    /* Pagination hover effects */
    a[href*="page="]:hover {
        background: #3498db !important;
        color: white !important;
        border-color: #3498db !important;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(52, 152, 219, 0.3);
    }
    
    /* Table header sorting hover effects */
    th a:hover {
        opacity: 0.8;
    }
    
    th a:hover i.fa-sort {
        color: #3498db !important;
    }
</style>
@endpush

@endsection
